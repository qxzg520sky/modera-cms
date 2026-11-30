<?php
declare(strict_types=1);

namespace plugins\ai\controller;

use app\controller\admin\Base;
use app\service\PluginManager;
use app\service\View;
use plugins\ai\service\Config;
use plugins\ai\service\Generator;
use plugins\ai\service\Knowledge;
use plugins\ai\service\Llm;
use plugins\ai\service\Logger;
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

        return View::fetch(__DIR__ . '/../view/admin.php', [
            'meta'       => $meta,
            'cfg'        => $cfg,
            'categories' => Db::name('category')->order('sort asc, id asc')->select()->toArray(),
            'articles'   => Db::name('article')->order('id desc')->limit(50)->field('id,title,category_id')->select()->toArray(),
            'kb'         => Knowledge::stats(),
            'logs'       => Logger::recent(20),
            'actions'    => Generator::ACTIONS,
            'flash'      => $flash,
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
