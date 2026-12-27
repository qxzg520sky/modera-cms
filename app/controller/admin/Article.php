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

        $build = static function () use ($kw, $catId) {
            $q = Db::name('article');
            if ($kw !== '') {
                $q->whereLike('title', '%' . $kw . '%');
            }
            if ($catId > 0) {
                // 多栏目：主栏目与副栏目都算命中
                $p = (string) config('database.connections.mysql.prefix');
                $q->whereRaw("(`category_id` = {$catId} OR `id` IN (SELECT `article_id` FROM `{$p}article_category` WHERE `category_id` = {$catId}))");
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

        foreach ($rows as &$row) {
            $row['category_name'] = $cats[$row['category_id']] ?? '未分类';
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
        $attachments = $id ? Db::name('attachment')->where('article_id', $id)->order('id asc')->select()->toArray() : [];
        foreach ($attachments as &$a) {
            $a['size_text'] = \app\controller\admin\Attachment::sizeText((int) $a['size']);
        }
        unset($a);

        // 已归属栏目（多选）：优先读透视表，老文章兜底读主栏目
        $articleCategoryIds = [];
        if ($id) {
            $articleCategoryIds = array_map('intval', Db::name('article_category')->where('article_id', $id)->order('sort_no asc, category_id asc')->column('category_id'));
            if (!$articleCategoryIds && (int) ($row['category_id'] ?? 0) > 0) {
                $articleCategoryIds = [(int) $row['category_id']];
            }
        }

        return $this->view('article/edit', [
            'active'             => 'article',
            'pageTitle'          => $id ? '编辑文章' : '发布文章',
            'row'                => $row ?: [],
            'cats'               => Db::name('category')->order('sort asc, id asc')->select()->toArray(),
            'attachments'        => $attachments,
            'articleCategoryIds' => $articleCategoryIds,
            'contentMedia'       => $this->scanContentMedia((string) ($row['content'] ?? '')),
        ]);
    }

    /**
     * 从正文 HTML 里抽出实际引用的图片/视频/音频/附件，供后台「正文媒体」展示。
     * 只在渲染时解析，不落库，正文删掉对应项就自动消失。
     */
    private function scanContentMedia(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }
        $out  = [];
        $seen = [];
        $add  = static function (string $url, string $name, string $type) use (&$out, &$seen): void {
            $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($url === '' || preg_match('/^(data|javascript|mailto|tel):/i', $url) || isset($seen[$url])) {
                return;
            }
            $seen[$url] = 1;
            $ext  = strtolower((string) pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
            if ($type === '') {
                $type = match (true) {
                    in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'avif'], true) => 'image',
                    in_array($ext, ['mp4', 'mov', 'webm', 'm4v', 'avi', 'mkv'], true)                   => 'video',
                    in_array($ext, ['mp3', 'wav', 'm4a', 'ogg', 'flac'], true)                         => 'audio',
                    default                                                                             => 'file',
                };
            }
            if ($name === '') {
                $name = $ext !== '' ? rawurldecode(basename((string) parse_url($url, PHP_URL_PATH))) : $url;
            }
            $name = trim((string) preg_replace('/\s+/u', ' ', strip_tags($name)));
            $name = (string) preg_replace('/^\[附件\]\s*/u', '', $name);
            if ($name === '') {
                $name = '媒体文件';
            }
            $out[] = ['url' => $url, 'name' => mb_substr($name, 0, 80), 'ext' => $ext, 'type' => $type];
        };

        if (preg_match_all('/<img\b[^>]*>/i', $html, $m)) {
            foreach ($m[0] as $tag) {
                if (!preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $tag, $s)) {
                    continue;
                }
                $alt = preg_match('/\balt\s*=\s*["\']([^"\']*)["\']/i', $tag, $a) ? $a[1] : '';
                $add($s[1], $alt, 'image');
            }
        }

        if (preg_match_all('/<(video|audio)\b([^>]*)>/i', $html, $m, PREG_SET_ORDER)) {
            foreach ($m as $hit) {
                if (!preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $hit[2], $s)) {
                    continue;
                }
                $add($s[1], '', strtolower($hit[1]));
            }
        }

        $fileExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', '7z', 'txt', 'csv', 'md', 'mp4', 'mov', 'webm', 'mp3', 'wav', 'm4a'];
        if (preg_match_all('/<a\b([^>]*)>(.*?)<\/a>/is', $html, $m, PREG_SET_ORDER)) {
            foreach ($m as $hit) {
                if (!preg_match('/\bhref\s*=\s*["\']([^"\']+)["\']/i', $hit[1], $s)) {
                    continue;
                }
                $ext = strtolower((string) pathinfo((string) parse_url($s[1], PHP_URL_PATH), PATHINFO_EXTENSION));
                if (!in_array($ext, $fileExts, true)) {
                    continue;
                }
                $add($s[1], strip_tags($hit[2]), '');
            }
        }

        // Markdown 编辑器（Vditor）模式：正文存的是 ![](url) / [](url)
        if (preg_match_all('/!\[([^\]]*)\]\(\s*([^)\s]+)/u', $html, $m, PREG_SET_ORDER)) {
            foreach ($m as $hit) {
                $add($hit[2], $hit[1], 'image');
            }
        }
        if (preg_match_all('/\[([^\]]*)\]\(\s*([^)\s]+)/u', $html, $m, PREG_SET_ORDER)) {
            foreach ($m as $hit) {
                $ext = strtolower((string) pathinfo((string) parse_url($hit[2], PHP_URL_PATH), PATHINFO_EXTENSION));
                if (in_array($ext, $fileExts, true)) {
                    $add($hit[2], $hit[1], '');
                }
            }
        }

        return array_slice($out, 0, 80);
    }

    public function save()
    {
        $id   = (int) $this->request->post('id', 0);
        $wasNew = $id === 0;
        // 多栏目：category_ids[] 按勾选顺序提交，第一个就是主栏目
        $catIds = array_values(array_unique(array_filter(array_map('intval', (array) $this->request->post('category_ids', [])))));
        $data = [
            'id'              => $id,
            'category_id'     => $catIds ? $catIds[0] : (int) $this->request->post('category_id', 0),
            'category_ids'    => $catIds,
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
                $n = $q->delete();
                $msg = '已删除 ' . $n . ' 篇文章';
                break;
            default:
                return $this->back('/admin/article', '未知的批量操作');
        }

        return $this->back('/admin/article', $msg);
    }
}
