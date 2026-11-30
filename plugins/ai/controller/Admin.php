<?php
declare(strict_types=1);

namespace plugins\ai\controller;

use app\controller\admin\Base;
use app\service\PluginManager;
use app\service\View;
use plugins\ai\service\Batch;
use plugins\ai\service\Config;
use plugins\ai\service\Generator;
use plugins\ai\service\Knowledge;
use plugins\ai\service\Llm;
use plugins\ai\service\Logger;
use plugins\ai\service\Schedule;
use plugins\ai\service\SourceFile;
use think\facade\Db;

class Admin extends Base
{
    private const PAGE = '/admin/plugin/ai';

    public function index()
    {
        $meta = PluginManager::manifest('ai');
        $cfg  = Config::forAdmin();
        $flash = (string) session('ai_flash', '');
        if ($flash !== '') {
            session('ai_flash', null);
        }

        Batch::ensureTables();
        $autoRun = null;
        if (Config::bool('schedule_auto')) {
            try {
                $autoRun = Schedule::runDue(3);
            } catch (\Throwable $e) {
                $autoRun = ['ok' => false, 'error' => $e->getMessage(), 'published' => 0];
            }
        }

        return View::fetch(__DIR__ . '/../view/admin.php', [
            'meta'       => $meta,
            'cfg'        => $cfg,
            'categories' => Db::name('category')->order('sort asc, id asc')->select()->toArray(),
            'articles'   => Db::name('article')->order('id desc')->limit(50)->field('id,title,category_id')->select()->toArray(),
            'kb'         => Knowledge::stats(),
            'logs'       => Logger::recent(20),
            'actions'    => Generator::ACTIONS,
            'flash'      => $flash,
            'batches'    => Batch::listBatches(12),
            'schedules'  => Schedule::listSchedules(20),
            'cronUrl'    => Schedule::cronUrl((string) $this->request->domain()),
            'autoRun'    => $autoRun,
            'admin'      => $this->admin,
            'active'     => 'plugin-' . md5(self::PAGE),
            'pageTitle'  => 'AI 写作与知识库',
        ]);
    }

    public function config()
    {
        if (!$this->request->isPost()) {
            return redirect(self::PAGE);
        }
        Config::save($this->request->post());
        session('ai_flash', '模型与插件设置已保存');
        return redirect(self::PAGE . '#settings');
    }

    public function test()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        $ret = Llm::test();
        return json([
            'code'    => $ret['ok'] ? 0 : 1,
            'msg'     => $ret['ok'] ? '连接成功：' . mb_substr($ret['content'], 0, 80) : $ret['error'],
            'model'   => $ret['model'],
            'http'    => $ret['http'],
            'latency' => $ret['latency'],
            'endpoint'=> $ret['endpoint'],
        ]);
    }

    public function generate()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }

        $action = trim((string) $this->request->post('action', 'article'));
        $input  = [
            'topic'        => (string) $this->request->post('topic', ''),
            'category_id'  => (int) $this->request->post('category_id', 0),
            'keywords'     => (string) $this->request->post('keywords', ''),
            'tone'         => (string) $this->request->post('tone', '专业可信'),
            'length'       => (string) $this->request->post('length', 'medium'),
            'mode'         => (string) $this->request->post('mode', 'polish'),
            'instruction'  => (string) $this->request->post('instruction', ''),
            'product_name' => (string) $this->request->post('product_name', ''),
            'product_info' => (string) $this->request->post('product_info', ''),
            'article_id'   => (int) $this->request->post('article_id', 0),
            'source_text'  => (string) $this->request->post('source_text', ''),
            'model'        => (string) $this->request->post('model', ''),
            'temperature'  => (string) $this->request->post('temperature', ''),
            'status'       => (int) $this->request->post('status', 0),
        ];

        $source = null;
        $sourceFile = null;
        if (!empty($_FILES['source_file']) && (int) ($_FILES['source_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $sourceFile = $this->request->file('source_file');
            } catch (\Throwable $e) {
                return json(['code' => 1, 'msg' => '资料读取失败：' . $e->getMessage()]);
            }
        }
        if ($sourceFile) {
            try {
                $source = SourceFile::extract($sourceFile);
                $input['source_file_text'] = $source['text'];
                $input['source_file_name'] = $source['name'];
            } catch (\Throwable $e) {
                return json(['code' => 1, 'msg' => '资料读取失败：' . $e->getMessage()]);
            }
        }

        $ret = Generator::generate(
            $action,
            $input,
            (string) $this->request->ip(),
            (int) ($this->admin['id'] ?? 0)
        );
        if (!$ret['ok']) {
            return json(['code' => 1, 'msg' => $ret['error'], 'source' => $source]);
        }

        $saved = null;
        if ((int) $this->request->post('save', 0) === 1) {
            try {
                $draft = $ret['draft'];
                $draft['status'] = $input['status'];
                $saved = Generator::save($draft, (string) ($this->admin['nickname'] ?? $this->admin['username'] ?? '管理员'));
            } catch (\Throwable $e) {
                return json([
                    'code'  => 1,
                    'msg'   => 'AI 已生成，但入库失败：' . $e->getMessage(),
                    'draft' => $ret['draft'],
                ]);
            }
        }

        return json([
            'code'          => 0,
            'msg'           => $saved ? '已生成并入库' : '生成完成，可预览修改后入库',
            'draft'         => $ret['draft'],
            'saved'         => $saved,
            'model'         => $ret['model'],
            'latency'       => $ret['latency'],
            'context_count' => $ret['context_count'],
            'source'        => $source,
        ]);
    }

    /** 预览面板点击“保存到文章库” */
    public function save()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        $draft = [
            'article_id'      => (int) $this->request->post('article_id', 0),
            'category_id'     => (int) $this->request->post('category_id', 0),
            'title'           => (string) $this->request->post('title', ''),
            'summary'         => (string) $this->request->post('summary', ''),
            'content_html'    => (string) $this->request->post('content', ''),
            'seo_title'       => (string) $this->request->post('seo_title', ''),
            'seo_keywords'    => (string) $this->request->post('seo_keywords', ''),
            'seo_description' => (string) $this->request->post('seo_description', ''),
            'status'          => (int) $this->request->post('status', 0),
            'is_top'          => (int) $this->request->post('is_top', 0),
        ];

        try {
            $ret = Generator::save($draft, (string) ($this->admin['nickname'] ?? $this->admin['username'] ?? '管理员'));
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => $e->getMessage()]);
        }

        return json([
            'code' => 0,
            'msg'  => ($draft['article_id'] > 0 ? '文章已更新' : '文章已发布') . '（ID ' . $ret['id'] . '）',
            'id'   => $ret['id'],
            'url'  => '/admin/article/edit?id=' . $ret['id'],
            'view' => '/a/' . $ret['id'],
        ]);
    }

    public function batchCreate()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }

        $sourceText = '';
        $sourceName = '粘贴资料';
        $sourceMeta = null;

        try {
            if (!empty($_FILES['source_file']) && (int) ($_FILES['source_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $source = SourceFile::extract($this->request->file('source_file'));
                $sourceText = (string) $source['text'];
                $sourceName = (string) $source['name'];
                $sourceMeta = $source;
            } else {
                $sourceText = trim((string) $this->request->post('source_text', ''));
                $sourceName = trim((string) $this->request->post('source_name', '')) ?: '粘贴资料';
                if ($sourceText !== '') {
                    $sourceMeta = [
                        'name' => $sourceName,
                        'ext' => 'txt',
                        'chars' => mb_strlen($sourceText),
                        'used_chars' => mb_strlen($sourceText),
                        'truncated' => false,
                    ];
                }
            }
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => '资料读取失败：' . $e->getMessage()]);
        }

        try {
            $ret = Batch::create([
                'name'          => (string) $this->request->post('name', ''),
                'count'         => (int) $this->request->post('count', 0),
                'angles'        => (string) $this->request->post('angles', ''),
                'tone'          => (string) $this->request->post('tone', '专业可信'),
                'length'        => (string) $this->request->post('length', 'medium'),
                'keywords'      => (string) $this->request->post('keywords', ''),
                'instruction'   => (string) $this->request->post('instruction', ''),
                'model'         => (string) $this->request->post('model', ''),
                'temperature'   => (string) $this->request->post('temperature', ''),
                'publish_mode'  => (string) $this->request->post('publish_mode', 'draft'),
            ], $sourceText, $sourceName, (int) $this->request->post('category_id', 0), (int) ($this->admin['id'] ?? 0));

            return json([
                'code'   => 0,
                'msg'    => '批次已创建，开始逐篇生成',
                'batch'  => $ret['batch'],
                'items'  => $ret['items'],
                'source' => $sourceMeta,
            ]);
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => $e->getMessage()]);
        }
    }

    public function batchNext()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        $batchId = (int) $this->request->post('batch_id', 0);
        if ($batchId <= 0) {
            return json(['code' => 1, 'msg' => '缺少批次 ID']);
        }

        try {
            $ret = Batch::next($batchId, (string) ($this->admin['nickname'] ?? $this->admin['username'] ?? '管理员'));
            return json(array_merge(['code' => 0, 'msg' => $ret['done'] ? '本批次已生成完毕' : '已生成一篇'], $ret));
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => $e->getMessage()]);
        }
    }

    public function batchDetail()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        $batchId = (int) $this->request->post('batch_id', 0);
        try {
            $ret = Batch::detail($batchId);
            return json(['code' => 0, 'batch' => $ret['batch'], 'items' => $ret['items']]);
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => $e->getMessage()]);
        }
    }

    public function scheduleCreate()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        try {
            $row = Schedule::create(
                (int) $this->request->post('batch_id', 0),
                (string) $this->request->post('start_at', ''),
                (int) $this->request->post('interval_minutes', 1440),
                (int) $this->request->post('per_run', 1)
            );
            return json(['code' => 0, 'msg' => '发布计划已创建', 'schedule' => $row]);
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => $e->getMessage()]);
        }
    }

    public function scheduleToggle()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        try {
            $row = Schedule::toggle((int) $this->request->post('id', 0), (int) $this->request->post('enabled', 1) === 1);
            return json(['code' => 0, 'msg' => $row['enabled'] ? '计划已启用' : '计划已暂停', 'schedule' => $row]);
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => $e->getMessage()]);
        }
    }

    public function scheduleRun()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        try {
            $ret = Schedule::runDue(20);
            return json(['code' => 0, 'msg' => '到期计划已处理，发布 ' . (int) $ret['published'] . ' 篇', 'result' => $ret]);
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => $e->getMessage()]);
        }
    }

    public function rebuild()
    {
        if (!$this->request->isPost()) {
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }
        @unlink(Knowledge::cacheFile());
        try {
            Knowledge::rebuild();
            return json(['code' => 0, 'msg' => '知识库索引已重建', 'stats' => Knowledge::stats()]);
        } catch (\Throwable $e) {
            return json(['code' => 1, 'msg' => '重建失败：' . $e->getMessage()]);
        }
    }
}
