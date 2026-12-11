<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;

/**
 * 文章统一写入服务。
 *
 * 后台文章管理、AI 插件、导入脚本都应通过本服务入库，保证：
 * - 栏目必须存在，状态/排序/置顶等字段合法
 * - slug 自动生成并避免重复
 * - 摘要、SEO 标题/描述有合理默认值
 * - 多语言字段按需保存
 * - 入库后统一清理页面缓存与 AI 知识库缓存
 */
class ArticleService
{
    /**
     * 新增或更新文章。
     *
     * @param array $data 文章字段，支持 id 表示更新
     * @param array $options author/admin_id 等上下文
     * @return array{id:int,created:bool,slug:string}
     */
    public static function save(array $data, array $options = []): array
    {
        SchemaService::ensure();
        $id      = (int) ($data['id'] ?? 0);
        $now     = date('Y-m-d H:i:s');
        $existing = [];
        if ($id > 0) {
            $existing = Db::name('article')->where('id', $id)->find() ?: [];
            if (!$existing) {
                throw new \RuntimeException('文章不存在：' . $id);
            }
        }

        // 栏目支持多选：category_ids 按提交顺序排列，第一个作为主栏目（兼容旧模板/旧链接）。
        $catsGiven    = array_key_exists('category_ids', $data);
        $primaryGiven = array_key_exists('category_id', $data);
        $categoryIds  = $catsGiven ? self::normalizeCategoryIds((array) $data['category_ids']) : [];
        if ($id > 0 && !$catsGiven) {
            // 只传 category_id 的旧调用（如 AI 插件）保留文章已有的全部栏目。
            $categoryIds = self::categoriesOf($id);
        }
        $categoryId = (int) ($data['category_id'] ?? ($existing['category_id'] ?? 0));
        if ($categoryIds) {
            $categoryId = (int) $categoryIds[0];
        } elseif ($primaryGiven && $categoryId > 0) {
            $categoryIds = [$categoryId];
        }

        if ($categoryIds) {
            $validIds = Db::name('category')->whereIn('id', $categoryIds)->column('id');
            $validMap = array_fill_keys(array_map('intval', $validIds), true);
            foreach ($categoryIds as $cid) {
                if (!isset($validMap[(int) $cid])) {
                    throw new \RuntimeException('请选择有效的文章栏目');
                }
            }
        } elseif ($categoryId > 0 && !Db::name('category')->where('id', $categoryId)->find()) {
            throw new \RuntimeException('请选择有效的文章栏目');
        }

        $title = trim((string) ($data['title'] ?? ($existing['title'] ?? '')));
        if ($title === '') {
            throw new \RuntimeException('文章标题不能为空');
        }
        if (mb_strlen($title) > 200) {
            $title = mb_substr($title, 0, 200);
        }

        $content = (string) ($data['content'] ?? ($existing['content'] ?? ''));
        $summary = trim((string) ($data['summary'] ?? ($existing['summary'] ?? '')));
        if ($summary === '') {
            $summary = self::excerpt($content, 160);
        }
        if (mb_strlen($summary) > 500) {
            $summary = mb_substr($summary, 0, 500);
        }

        $slugInput = trim((string) ($data['slug'] ?? ''));
        $slug      = self::uniqueSlug(
            $slugInput !== '' ? $slugInput : (string) ($existing['slug'] ?? ''),
            $title,
            $id
        );

        $status = (int) ($data['status'] ?? ($existing['status'] ?? 1));
        $status = $status === 0 ? 0 : 1;

        $row = [
            'category_id'     => $categoryId,
            'title'           => $title,
            'slug'            => $slug,
            'cover'           => trim((string) ($data['cover'] ?? ($existing['cover'] ?? ''))) ?: '',
            'summary'         => $summary,
            'content'         => $content,
            'author'          => trim((string) ($data['author'] ?? ($existing['author'] ?? ($options['author'] ?? '管理员')))),
            'sort'            => (int) ($data['sort'] ?? ($existing['sort'] ?? 0)),
            'status'          => $status,
            'is_top'          => ((int) ($data['is_top'] ?? ($existing['is_top'] ?? 0)) === 1) ? 1 : 0,
            'seo_title'       => trim((string) ($data['seo_title'] ?? ($existing['seo_title'] ?? ''))),
            'seo_keywords'    => trim((string) ($data['seo_keywords'] ?? ($existing['seo_keywords'] ?? ''))),
            'seo_description' => trim((string) ($data['seo_description'] ?? ($existing['seo_description'] ?? ''))),
            'allow_comment'   => ((int) ($data['allow_comment'] ?? ($existing['allow_comment'] ?? 1)) === 1) ? 1 : 0,
            'update_time'     => $now,
        ];

        $publishTime = trim((string) ($data['create_time'] ?? ''));
        if ($publishTime !== '' && strtotime($publishTime) !== false) {
            $row['create_time'] = date('Y-m-d H:i:s', strtotime($publishTime));
        }

        if ($row['author'] === '') {
            $row['author'] = (string) ($options['author'] ?? '管理员');
        }
        if ($row['seo_title'] === '') {
            $row['seo_title'] = $title;
        }
        if ($row['seo_description'] === '') {
            $row['seo_description'] = mb_substr($summary !== '' ? $summary : self::excerpt($content, 160), 0, 255);
        }
        if (mb_strlen($row['seo_title']) > 255) {
            $row['seo_title'] = mb_substr($row['seo_title'], 0, 255);
        }
        if (mb_strlen($row['seo_keywords']) > 255) {
            $row['seo_keywords'] = mb_substr($row['seo_keywords'], 0, 255);
        }
        if (mb_strlen($row['seo_description']) > 255) {
            $row['seo_description'] = mb_substr($row['seo_description'], 0, 255);
        }

        // 多语言字段（由多语言插件/后台提供，存在才写，避免覆盖历史内容）
        foreach (['title_en', 'summary_en', 'content_en', 'seo_title_en', 'seo_description_en'] as $field) {
            if (array_key_exists($field, $data)) {
                $row[$field] = (string) $data[$field];
            }
        }

        Db::startTrans();
        try {
            if ($id > 0) {
                Db::name('article')->where('id', $id)->update($row);
                $savedId = $id;
                $created = false;
            } else {
                if (empty($row['create_time'])) {
                    $row['create_time'] = $now;
                }
                $savedId = (int) Db::name('article')->insertGetId($row);
                $created = true;
            }
            self::syncCategories($savedId, $categoryIds, $categoryId);
            Db::commit();
        } catch (\Throwable $e) {
            Db::rollback();
            throw $e;
        }

        self::clearCaches();

        return ['id' => $savedId, 'created' => $created, 'slug' => $row['slug']];
    }

    /**
     * 扫描正文里的图片、音视频和文件链接，供后台编辑页「正文媒体」展示。
     * 只做展示，不改正文；同一地址只保留一次。
     */
    public static function mediaFromContent(string $html): array
    {
        $items = [];
        $seen  = [];
        $fileExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', '7z', 'txt', 'csv', 'mp3', 'wav', 'm4a', 'mp4', 'mov', 'webm', 'avi', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp'];

        $push = function (string $url, string $name, string $type) use (&$items, &$seen, $fileExts): void {
            $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($url === '' || str_starts_with($url, 'data:') || str_starts_with($url, 'javascript:')) {
                return;
            }
            if (isset($seen[$url])) {
                return;
            }
            $seen[$url] = true;
            $path = (string) parse_url($url, PHP_URL_PATH);
            $base = urldecode(basename($path));
            $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $name = trim(preg_replace('/^\[附件\]\s*/u', '', strip_tags($name)) ?? $name);
            $name = mb_substr($name !== '' ? $name : ($base !== '' ? $base : '媒体文件'), 0, 80);
            if ($type === '') {
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp'], true)) {
                    $type = 'image';
                } elseif (in_array($ext, ['mp4', 'mov', 'webm', 'avi'], true)) {
                    $type = 'video';
                } elseif (in_array($ext, ['mp3', 'wav', 'm4a'], true)) {
                    $type = 'audio';
                } elseif (in_array($ext, $fileExts, true)) {
                    $type = 'file';
                } else {
                    $type = 'link';
                }
            }
            $items[] = ['url' => $url, 'name' => $name, 'ext' => $ext, 'type' => $type];
        };

        if (preg_match_all('/<img\b[^>]*>/i', $html, $matches)) {
            foreach ($matches[0] as $tag) {
                if (!preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/is', $tag, $src)) {
                    continue;
                }
                $alt = '';
                if (preg_match('/\balt\s*=\s*(["\'])(.*?)\1/is', $tag, $altMatch)) {
                    $alt = $altMatch[2];
                }
                $push($src[2], $alt, 'image');
            }
        }

        if (preg_match_all('/<a\b[^>]*href\s*=\s*(["\'])(.*?)\1[^>]*>(.*?)<\/a>/is', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $path = (string) parse_url($m[2], PHP_URL_PATH);
                $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                if (!in_array($ext, $fileExts, true)) {
                    continue;
                }
                $push($m[2], $m[3], '');
            }
        }

        if (preg_match_all('/<(video|audio)\b[^>]*src\s*=\s*(["\'])(.*?)\2[^>]*>/is', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $push($m[3], '', $m[1] === 'video' ? 'video' : 'audio');
            }
        }

        return array_slice($items, 0, 80);
    }

    /** 把任意输入整理成去重、去 0 的栏目 ID 列表 */
    public static function normalizeCategoryIds(array $ids): array
    {
        $out = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id > 0 && !in_array($id, $out, true)) {
                $out[] = $id;
            }
        }
        return $out;
    }

    /** 读取文章的全部栏目（按 sort_no 排序） */
    public static function categoriesOf(int $articleId): array
    {
        if ($articleId <= 0) {
            return [];
        }
        return self::normalizeCategoryIds(
            Db::name('article_category')->where('article_id', $articleId)->order('sort_no asc, category_id asc')->column('category_id')
        );
    }

    /**
     * 同步文章-栏目透视表。
     * category_id 字段保留主栏目，透视表存全部栏目，供前台列表、侧栏计数和后台筛选使用。
     */
    public static function syncCategories(int $articleId, array $categoryIds, int $primaryId = 0): void
    {
        Db::name('article_category')->where('article_id', $articleId)->delete();
        $ids = self::normalizeCategoryIds($categoryIds);
        if ($primaryId > 0 && !in_array($primaryId, $ids, true)) {
            array_unshift($ids, $primaryId);
        }
        if (!$ids) {
            return;
        }
        $rows = [];
        foreach ($ids as $i => $cid) {
            $rows[] = ['article_id' => $articleId, 'category_id' => $cid, 'sort_no' => $i];
        }
        Db::name('article_category')->insertAll($rows);
    }

    /** 生成唯一 slug */
    public static function uniqueSlug(string $slug, string $title, int $ignoreId = 0): string
    {
        $base = self::slugify($slug);
        if ($base === '') {
            $base = self::slugify($title);
        }
        if ($base === '') {
            $base = 'ai-' . date('YmdHis') . '-' . substr((string) mt_rand(1000, 9999), 0, 4);
        }

        $candidate = $base;
        $i         = 2;
        while (true) {
            $q = Db::name('article')->where('slug', $candidate);
            if ($ignoreId > 0) {
                $q->where('id', '<>', $ignoreId);
            }
            if (!$q->find()) {
                break;
            }
            $candidate = $base . '-' . $i;
            $i++;
        }
        return mb_substr($candidate, 0, 110);
    }

    /** 只保留字母、数字、连字符；中文标题会回退为时间 slug */
    public static function slugify(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        // 含中文的标题不做半截拼音/英文 slug（例如“AI 视觉检测”只剩 ai），
        // 统一交给 uniqueSlug 生成时间 slug，避免大量文章抢同一个短别名。
        if (preg_match('/\p{Han}/u', $value)) {
            return '';
        }
        $value = mb_strtolower($value);
        // 常见全角连字符统一
        $value = str_replace(['——', '—', '–'], '-', $value);
        $value = preg_replace('/[^a-z0-9\-]+/u', '-', $value) ?? '';
        $value = preg_replace('/\-+/', '-', $value) ?? '';
        return trim($value, '-');
    }

    /** 从 HTML 提取纯文本摘要 */
    public static function excerpt(string $html, int $length = 160): string
    {
        $text = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], ' ', $html));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';
        $text = trim($text);
        return mb_substr($text, 0, max(1, $length));
    }

    /** 入库后清理页面缓存和 AI 知识库缓存 */
    public static function clearCaches(): void
    {
        try {
            if (class_exists('\plugins\cache\service\Cache')) {
                \plugins\cache\service\Cache::clear();
            }
        } catch (\Throwable $e) {
            // 缓存插件未启用时忽略
        }

        $kb = root_path() . 'runtime/ai_kb.json';
        if (is_file($kb)) {
            @unlink($kb);
        }
    }
}
