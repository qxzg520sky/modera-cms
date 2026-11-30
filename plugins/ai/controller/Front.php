<?php
declare(strict_types=1);

namespace plugins\ai\controller;

use app\service\View;
use plugins\ai\service\Config;
use plugins\ai\service\Knowledge;
use plugins\ai\service\Llm;
use plugins\ai\service\RateLimit;
use plugins\ai\service\Schedule;

class Front
{
    public function index()
    {
        if (!Config::bool('front_enabled')) {
            return response('AI 问答未开启', 404);
        }
        $cfg = Config::all();

        return View::fetch(__DIR__ . '/../view/front.php', [
            'siteName'   => (string) setting('site_name', '本站'),
            'kb'         => Knowledge::stats(),
            'cfg'        => [
                'model' => $cfg['model'],
            ],
        ]);
    }

    public function ask()
    {
        if (!Config::bool('front_enabled')) {
            return json(['ok' => false, 'error' => 'AI 问答未开启']);
        }
        if (!$this->isPost()) {
            return json(['ok' => false, 'error' => '请求方式错误'], 405);
        }

        $question = trim((string) $this->post('question', ''));
        if ($question === '') {
            return json(['ok' => false, 'error' => '请输入问题']);
        }
        if (mb_strlen($question) > 1000) {
            return json(['ok' => false, 'error' => '问题过长，请精简到 1000 字以内']);
        }

        $limit = (int) Config::all()['rate_limit'];
        $rl = RateLimit::hit('ask:' . $this->ip(), $limit);
        if (!$rl['allowed']) {
            return json([
                'ok'          => false,
                'error'       => '提问太频繁，请稍后再试',
                'retry_after' => max(0, $rl['reset'] - time()),
            ], 429);
        }

        $chunks = [];
        if (Config::bool('kb_enabled')) {
            $chunks = Knowledge::search($question, (int) Config::all()['kb_limit']);
        }
        $context = $chunks ? Knowledge::context($chunks) : '';
        $system = (string) Config::all()['system_prompt'];
        if ($system === '') {
            $system = '你是本站内容助手，回答要准确、具体，不编造。';
        }
        $system .= "\n规则：优先依据【本站资料】回答；资料没有覆盖的部分，明确说明“站内资料暂未覆盖”，可以补充通用建议但必须标注为通用建议。回答使用简洁的中文，分点说明时不超过 5 点。";

        $user = $context !== ''
            ? "【本站资料】\n" . $context . "\n\n【用户问题】\n" . $question
            : "【本站资料】暂无可用资料。\n\n【用户问题】\n" . $question;

        $ret = Llm::chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $user],
        ], [
            'kind'        => 'front_ask',
            'temperature' => 0.3,
            'max_tokens'  => min(1024, (int) Config::all()['max_tokens']),
            'ip'          => $this->ip(),
        ]);

        if (!$ret['ok']) {
            return json(['ok' => false, 'error' => $ret['error']]);
        }

        return json([
            'ok'        => true,
            'answer'    => $ret['content'],
            'sources'   => Knowledge::sources($chunks),
            'model'     => $ret['model'],
            'remaining' => $rl['remaining'],
        ]);
    }

    /** 给系统 cron 调用的定时发布入口，凭 token 访问 */
    public function cron()
    {
        $token = trim((string) request()->get('token', ''));
        if ($token === '' || !hash_equals(Schedule::token(), $token)) {
            return json(['ok' => false, 'error' => 'token 不正确'], 403);
        }
        try {
            $ret = Schedule::runDue(20);
            return json(['ok' => true, 'time' => date('Y-m-d H:i:s')] + $ret);
        } catch (\Throwable $e) {
            return json(['ok' => false, 'error' => $e->getMessage()], 500);
        }
    }

    private function isPost(): bool
    {
        return request()->isPost();
    }

    private function post(string $key, $default = null)
    {
        return request()->post($key, $default);
    }

    private function ip(): string
    {
        return (string) request()->ip();
    }
}
