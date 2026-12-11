<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\service\ArticleService;
use think\facade\Db;

class Article extends Base
{
    public function index()
    {
        $kw    = trim((string) $this->request->get('kw', ''));
        $catId = (int) $this->request->get('cat', 0);
        $page  = max(1, (int) $this->request->get('page', 1));
        $size  = (int) setting('article_page_size', 10);
        $size  = $size > 0 ? $size : 10;

        $p = (string) config('database.connections.mysql.prefix');
        $build = static function () use ($kw, $catId, $p) {
            $q = Db::name('article');
            if ($kw !== '') {
                $q->whereLike('title', '%' . $kw . '%');
            }
            if ($catId > 0) {
                // 多栏目：后台筛选也走透视表，副栏目同样能筛到文章
                $q->whereRaw("`id` IN (SELECT `article_id` FROM `{$p}article_category` WHERE `category_id` = {$catId})");
            }
            return $q;
        };

        $total = (int) $build()->count();
        $stats = [
            'all'       => $total,
            'published' => (int) $build()->where('status', 1)->count(),
            'draft'     => (int) $build()->where('status', 0)->count(),
            'top'       => (int) $build()->where('is_top', 1)->count(),
        ];
        $rows  = $build()->order('is_top desc, id desc')->page($page, $size)->select()->toArray();
        $cats  = Db::name('category')->column('name', 'id');

        $catRows = Db::name('article_category')->whereIn('article_id', array_column($rows, 'id'))->order('sort_no asc, category_id asc')->select()->toArray();
        $rowCats = [];
        foreach ($catRows as $cr) {
            $rowCats[(int) $cr['article_id']][] = (int) $cr['category_id'];
        }
        foreach ($rows as &$row) {
            $names = [];
            foreach (($rowCats[(int) $row['id']] ?? []) as $cid) {
                if (isset($cats[$cid])) {
                    $names[] = $cats[$cid];
                }
            }
            if (!$names && isset($cats[$row['category_id']])) {
                $names[] = $cats[$row['category_id']];
            }
            $row['category_name'] = $names ? implode('、', $names) : '未分类';
        }
        unset($row);

        $baseUrl = '/admin/article?kw=' . urlencode($kw) . '&cat=' . $catId;

        return $this->view('article/index', [
            'active'   => 'article',
            'pageTitle'=> '文章管理',
            'rows'     => $rows,
            'cats'     => Db::name('category')->order('sort asc, id asc')->select()->toArray(),
            'kw'       => $kw,
            'catId'    => $catId,
            'total'    => $total,
            'stats'    => $stats,
            'pager'    => pager_html($page, $total, $size, $baseUrl),
        ]);
    }

    public function edit()
    {
        $id  = (int) $this->request->param('id', 0);
        $row = $id ? Db::name('article')->where('id', $id)->find() : [];
        if ($id && !$row) {
            return $this->back('/admin/article', '文章不存在');
        }
        \app\service\SchemaService::ensure();
        $articleCategoryIds = $id ? ArticleService::categoriesOf($id) : [];
        if (!$articleCategoryIds && (int) ($row['category_id'] ?? 0) > 0) {
            $articleCategoryIds = [(int) $row['category_id']];
        }
        $attachments = $id ? Db::name('attachment')->where('article_id', $id)->order('id asc')->select()->toArray() : [];
        foreach ($attachments as &$a) {
            $a['size_text'] = \app\controller\admin\Attachment::sizeText((int) $a['size']);
        }
        unset($a);
        return $this->view('article/edit', [
            'active'      => 'article',
            'pageTitle'   => $id ? '编辑文章' : '发布文章',
            'row'         => $row ?: [],
            'cats'        => Db::name('category')->order('sort asc, id asc')->select()->toArray(),
            'articleCategoryIds' => $articleCategoryIds,
            'contentMedia' => ArticleService::mediaFromContent((string) ($row['content'] ?? '')),
            'attachments' => $attachments,
        ]);
    }

    public function save()
    {
        $id   = (int) $this->request->post('id', 0);
        $wasNew = $id === 0;
        $categoryIds = ArticleService::normalizeCategoryIds((array) $this->request->post('category_ids', []));
        $data = [
            'id'              => $id,
            'category_id'     => $categoryIds ? (int) $categoryIds[0] : 0,
            'category_ids'    => $categoryIds,
            'title'           => trim((string) $this->request->post('title', '')),
            'slug'            => trim((string) $this->request->post('slug', '')),
            'cover'           => trim((string) $this->request->post('cover', '')),
            'summary'         => trim((string) $this->request->post('summary', '')),
            'content'         => (string) $this->request->post('content', ''),
            'author'          => trim((string) $this->request->post('author', '')),
            'sort'            => (int) $this->request->post('sort', 0),
            'status'          => (int) $this->request->post('status', 1),
            'is_top'          => (int) $this->request->post('is_top', 0),
            'seo_title'       => trim((string) $this->request->post('seo_title', '')),
            'seo_keywords'    => trim((string) $this->request->post('seo_keywords', '')),
            'seo_description' => trim((string) $this->request->post('seo_description', '')),
            'allow_comment'   => (string) $this->request->post('allow_comment', '0') === '1' ? 1 : 0,
            'create_time'     => trim((string) $this->request->post('publish_time', '')),
        ];

        try {
            \app\service\SchemaService::ensure();
            $saved = ArticleService::save($data, [
                'author' => (string) ($this->admin['nickname'] ?? $this->admin['username'] ?? '管理员'),
            ]);

            // 新文章先上传的附件，保存后绑定到文章
            $rawIds = (string) $this->request->post('attachment_ids', '');
            $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $rawIds)))));
            if ($ids) {
                Db::name('attachment')->whereIn('id', $ids)->where('article_id', 0)->update(['article_id' => (int) $saved['id']]);
            }
            $id = (int) $saved['id'];
        } catch (\Throwable $e) {
            return $this->back('/admin/article', $e->getMessage());
        }

        return $this->back('/admin/article/edit/' . $id, $wasNew ? '文章已发布' : '文章已更新');
    }

    public function delete()
    {
        $id = (int) $this->request->post('id', 0);
        if ($id) {
            Db::name('article')->where('id', $id)->delete();
            Db::name('article_category')->where('article_id', $id)->delete();
        }
        return $this->back('/admin/article', '已删除');
    }

    public function batch()
    {
        $raw    = (string) $this->request->post('ids', '');
        $action = (string) $this->request->post('action', '');
        $ids    = array_values(array_unique(array_filter(array_map('intval', explode(',', $raw)))));
        if (!$ids) {
            return $this->back('/admin/article', '请先选择文章');
        }

        $q   = Db::name('article')->whereIn('id', $ids);
        $now = date('Y-m-d H:i:s');

        switch ($action) {
            case 'publish':
                $q->update(['status' => 1, 'update_time' => $now]);
                $msg = '已发布选中的 ' . count($ids) . ' 篇文章';
                break;
            case 'draft':
                $q->update(['status' => 0, 'update_time' => $now]);
                $msg = '已转为草稿 ' . count($ids) . ' 篇';
                break;
            case 'top':
                $q->update(['is_top' => 1]);
                $msg = '已置顶选中的 ' . count($ids) . ' 篇文章';
                break;
            case 'untop':
                $q->update(['is_top' => 0]);
                $msg = '已取消置顶 ' . count($ids) . ' 篇文章';
                break;
            case 'delete':
                Db::name('article_category')->whereIn('article_id', $ids)->delete();
                $n = $q->delete();
                $msg = '已删除 ' . $n . ' 篇文章';
                break;
            default:
                return $this->back('/admin/article', '未知的批量操作');
        }

        return $this->back('/admin/article', $msg);
    }

}
