<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\service\SchemaService;
use think\facade\Db;

class Comment extends Base
{
    protected function initialize()
    {
        parent::initialize();
        SchemaService::ensure();
    }

    public function index()
    {
        $status = (string) $this->request->get('status', 'all');
        $kw     = trim((string) $this->request->get('kw', ''));
        $page   = max(1, (int) $this->request->get('page', 1));
        $size   = 20;

        $build = static function () use ($status, $kw) {
            $q = Db::name('comment');
            if (in_array($status, ['0', '1', '2'], true)) {
                $q->where('status', (int) $status);
            }
            if ($kw !== '') {
                $q->where(function ($w) use ($kw) {
                    $w->whereLike('author', '%' . $kw . '%')->whereOr('content', 'like', '%' . $kw . '%');
                });
            }
            return $q;
        };

        $total = (int) $build()->count();
        $rows  = $build()->order('id desc')->page($page, $size)->select()->toArray();

        $articleIds = array_values(array_unique(array_filter(array_column($rows, 'article_id'))));
        $titles = $articleIds ? Db::name('article')->whereIn('id', $articleIds)->column('title', 'id') : [];

        foreach ($rows as &$r) {
            $r['article_title'] = $titles[(int) $r['article_id']] ?? '文章已删除';
            $r['parent_author'] = '';
            if ((int) $r['parent_id'] > 0) {
                $p = Db::name('comment')->where('id', (int) $r['parent_id'])->find();
                $r['parent_author'] = $p ? (string) $p['author'] : '';
            }
        }
        unset($r);

        $counts = [
            'all'       => (int) Db::name('comment')->count(),
            'pending'   => (int) Db::name('comment')->where('status', 0)->count(),
            'approved'  => (int) Db::name('comment')->where('status', 1)->count(),
            'spam'      => (int) Db::name('comment')->where('status', 2)->count(),
        ];

        $base = '/admin/comment?status=' . urlencode($status) . '&kw=' . urlencode($kw);

        return $this->view('comment/index', [
            'active'    => 'comment',
            'pageTitle' => '评论管理',
            'rows'      => $rows,
            'status'    => $status,
            'kw'        => $kw,
            'counts'    => $counts,
            'total'     => $total,
            'pager'     => pager_html($page, $total, $size, $base),
        ]);
    }

    public function action()
    {
        $id = (int) $this->request->post('id', 0);
        $op = (string) $this->request->post('op', '');
        $row = $id ? Db::name('comment')->where('id', $id)->find() : null;
        if (!$row) {
            return $this->back('/admin/comment', '评论不存在');
        }

        switch ($op) {
            case 'approve':
                Db::name('comment')->where('id', $id)->update(['status' => 1]);
                $msg = '评论已通过';
                break;
            case 'pending':
                Db::name('comment')->where('id', $id)->update(['status' => 0]);
                $msg = '评论已转为待审';
                break;
            case 'spam':
                Db::name('comment')->where('id', $id)->update(['status' => 2]);
                $msg = '已标记为垃圾评论';
                break;
            case 'delete':
                $this->deleteTree($id);
                $msg = '评论已删除';
                break;
            default:
                $msg = '未知操作';
        }
        return $this->back('/admin/comment', $msg);
    }

    public function reply()
    {
        $articleId = (int) $this->request->post('article_id', 0);
        $parentId  = (int) $this->request->post('parent_id', 0);
        $content   = trim((string) $this->request->post('content', ''));
        if ($content === '') {
            return $this->back('/admin/comment', '回复内容不能为空');
        }
        $article = Db::name('article')->where('id', $articleId)->find();
        if (!$article) {
            return $this->back('/admin/comment', '文章不存在');
        }
        if ($parentId > 0 && !Db::name('comment')->where('id', $parentId)->where('article_id', $articleId)->find()) {
            return $this->back('/admin/comment', '父评论不存在');
        }

        Db::name('comment')->insert([
            'article_id'  => $articleId,
            'parent_id'   => $parentId,
            'author'      => (string) ($this->admin['nickname'] ?? $this->admin['username'] ?? '管理员'),
            'email'       => (string) ($this->admin['email'] ?? ''),
            'url'         => '',
            'content'     => $content,
            'status'      => 1,
            'ip'          => (string) $this->request->ip(),
            'ua'          => 'admin',
            'create_time' => date('Y-m-d H:i:s'),
        ]);
        return $this->back('/admin/comment', '回复已发布');
    }

    private function deleteTree(int $id): void
    {
        $children = Db::name('comment')->where('parent_id', $id)->column('id');
        foreach ($children as $cid) {
            $this->deleteTree((int) $cid);
        }
        Db::name('comment')->where('id', $id)->delete();
    }
}
