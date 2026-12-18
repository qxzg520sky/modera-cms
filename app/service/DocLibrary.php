<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;

/**
 * 系统级文档库：媒体库里的文档，管理员勾选公开后进入前台资料库，
 * 同时抽取正文写入 doc_index 分片，供 AI 问答检索。
 *
 * 这一层不依赖 AI 插件；插件停用、卸载都不影响文档和前台展示。
 */
class DocLibrary
{
    public const CHUNK_SIZE = 900;
    public const CHUNK_OVERLAP = 120;

    public static function docExts(): array
    {
        return DocExtractor::allExts();
    }

    public static function isDocExt(string $ext): bool
    {
        return in_array(strtolower($ext), self::docExts(), true);
    }

    public static function enabled(): bool
    {
        return (string) setting('docs_enabled', '1') === '1';
    }

    public static function title(): string
    {
        $title = trim((string) setting('docs_title', '资料库'));
        return $title !== '' ? $title : '资料库';
    }

    public static function intro(): string
    {
        return (string) setting('docs_intro', '可在线阅读、可下载的站内文档。');
    }

    public static function perPage(): int
    {
        return max(1, min(60, (int) setting('docs_per_page', '12')));
    }

    public static function categories(bool $onlyActive = true)
    {
        $q = Db::name('doc_category');
        if ($onlyActive) {
            $q->where('status', 1);
        }
        return $q->order('sort desc,id asc');
    }

    public static function categoryMap(): array
    {
        $map = [];
        try {
            foreach (Db::name('doc_category')->select()->toArray() as $row) {
                $map[(int) $row['id']] = $row;
            }
        } catch (\Throwable $e) {
        }
        return $map;
    }

    public static function publicQuery(string $catSlug = '', string $kw = '')
    {
        $q = Db::name('attachment')->alias('a')
            ->leftJoin('doc_category c', 'a.doc_category_id = c.id')
            ->where('a.doc_public', 1)
            ->whereIn('a.ext', self::docExts())
            ->field('a.*,c.name as category_name,c.slug as category_slug');

        if ($catSlug !== '') {
            $q->where('c.slug', $catSlug);
        }
        if ($kw !== '') {
            $like = '%' . $kw . '%';
            $prefix = (string) config('database.connections.mysql.prefix');
            $q->where(function ($sub) use ($like, $prefix) {
                $sub->where('a.doc_title', 'like', $like)
                    ->whereOr('a.name', 'like', $like)
                    ->whereOr('a.doc_summary', 'like', $like)
                    ->whereRaw("a.id IN (SELECT attachment_id FROM `{$prefix}doc_index` WHERE content LIKE ?)", [$like]);
            });
        }
        return $q;
    }

    public static function paginate(string $catSlug = '', string $kw = '', int $page = 1, int $size = 0): array
    {
        $size = $size > 0 ? $size : self::perPage();
        $page = max(1, $page);
        $base = self::publicQuery($catSlug, $kw);
        $total = (int) (clone $base)->count();
        $rows = self::publicQuery($catSlug, $kw)
            ->order('a.doc_sort desc,a.id desc')
            ->page($page, $size)
            ->select()
            ->toArray();

        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'size' => $size, 'pages' => max(1, (int) ceil($total / $size))];
    }

    public static function recent(int $limit = 6): array
    {
        try {
            return self::publicQuery()
                ->order('a.doc_sort desc,a.id desc')
                ->limit(max(1, $limit))
                ->select()
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function findPublic(string $key): ?array
    {
        $q = Db::name('attachment')->alias('a')
            ->leftJoin('doc_category c', 'a.doc_category_id = c.id')
            ->where('a.doc_public', 1)
            ->whereIn('a.ext', self::docExts())
            ->field('a.*,c.name as category_name,c.slug as category_slug');

        // 先按 doc_slug 找：后台允许把 slug 设成纯数字（1、2、3…），
        // 这种 slug 不能和附件自增 id 混在一起按 id 查，否则 /docs/3 会去查 id=3 的视频。
        $row = null;
        if ($key !== '') {
            $row = (clone $q)->where('a.doc_slug', $key)->find();
        }
        // 没有匹配的 slug，再兼容老链接 /docs/{附件id}
        if (!$row && ctype_digit($key)) {
            $row = (clone $q)->where('a.id', (int) $key)->find();
        }
        return $row ?: null;
    }

    /** 按附件 id 找公开文档（下载/预览接口专用，不能用 slug） */
    public static function findPublicById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }
        $row = Db::name('attachment')->alias('a')
            ->leftJoin('doc_category c', 'a.doc_category_id = c.id')
            ->where('a.id', $id)
            ->where('a.doc_public', 1)
            ->whereIn('a.ext', self::docExts())
            ->field('a.*,c.name as category_name,c.slug as category_slug')
            ->find();
        return $row ?: null;
    }

    public static function find(int $id): ?array
    {
        $row = Db::name('attachment')->where('id', $id)->find();
        return $row ?: null;
    }

    /** 前台地址 */
    public static function url(array $doc): string
    {
        $slug = trim((string) ($doc['doc_slug'] ?? ''));
        if ($slug === '' || preg_match('/[^\x20-\x7E]/', $slug)) {
            $slug = (string) (int) ($doc['id'] ?? 0);
        }
        return '/docs/' . rawurlencode($slug);
    }

    public static function downloadUrl(array $doc): string
    {
        $id = (int) ($doc['id'] ?? 0);
        if (class_exists('\plugins\member\service\Member') && \plugins\member\service\Member::contentLocked('doc', $id)) {
            return self::url($doc);
        }
        return '/docs/download/' . $id;
    }

    public static function titleOf(array $doc): string
    {
        $title = trim((string) ($doc['doc_title'] ?? ''));
        if ($title !== '') {
            return $title;
        }
        return (string) pathinfo((string) ($doc['name'] ?? '未命名文档'), PATHINFO_FILENAME);
    }

    public static function summaryOf(array $doc, int $len = 120): string
    {
        $summary = trim((string) ($doc['doc_summary'] ?? ''));
        if ($summary !== '') {
            return mb_substr($summary, 0, $len);
        }
        $text = trim((string) ($doc['doc_text'] ?? ''));
        // 列表摘要不能把 Markdown 符号直接露出来，先把标题号、代码围栏、链接语法清掉
        $text = preg_replace('/```.*?```/s', ' ', $text) ?? $text;
        $text = preg_replace('/!\[[^\]]*\]\([^)]*\)/u', ' ', $text) ?? $text;
        $text = preg_replace('/\[([^\]]+)\]\([^)]*\)/u', '$1', $text) ?? $text;
        $text = preg_replace('/^#{1,6}\s*/mu', '', $text) ?? $text;
        $text = preg_replace('/^\s*[-+*]\s+/mu', '', $text) ?? $text;
        $text = preg_replace('/^\s*\d+[.、]\s*/mu', '', $text) ?? $text;
        $text = preg_replace('/[`*_~>#]/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';
        return mb_substr(trim($text), 0, $len);
    }

    public static function typeLabel(string $ext): string
    {
        return match (strtolower($ext)) {
            'md', 'markdown' => 'Markdown',
            'txt'            => '纯文本',
            'csv'            => 'CSV 表格',
            'doc', 'docx'    => 'Word 文档',
            'xls', 'xlsx'    => 'Excel 表格',
            'ppt', 'pptx'    => 'PPT 演示',
            'pdf'            => 'PDF 文档',
            default          => strtoupper($ext) . ' 文件',
        };
    }

    public static function icon(string $ext): string
    {
        return match (strtolower($ext)) {
            'md', 'markdown', 'txt' => '📝',
            'csv', 'xls', 'xlsx'    => '📊',
            'doc', 'docx'           => '📄',
            'ppt', 'pptx'           => '📽',
            'pdf'                   => '📕',
            default                 => '📎',
        };
    }

    /** 前台正文渲染方式 */
    public static function renderMode(string $ext): string
    {
        $ext = strtolower($ext);
        if (in_array($ext, ['md', 'markdown'], true)) {
            return 'markdown';
        }
        if ($ext === 'pdf') {
            return 'pdf';
        }
        return 'plain';
    }

    /**
     * 把 Excel / Word 抽出来的制表符文本转成 HTML。
     * 连续带 \t 的行按表格渲染，其余行按段落渲染，避免整页都是“项目 | 参数”的纯文本。
     */
    public static function textToHtml(string $text): string
    {
        $lines = preg_split('/\R/u', $text) ?: [];
        $html = [];
        $rows = [];
        $flush = static function () use (&$html, &$rows): void {
            if (!$rows) {
                return;
            }
            $html[] = '<div class="md-table-wrap"><table>';
            foreach ($rows as $i => $cells) {
                $tag = $i === 0 ? 'th' : 'td';
                $html[] = '<tr>';
                foreach ($cells as $cell) {
                    $html[] = '<' . $tag . '>' . e(trim((string) $cell)) . '</' . $tag . '>';
                }
                $html[] = '</tr>';
            }
            $html[] = '</table></div>';
            $rows = [];
        };

        foreach ($lines as $line) {
            if (strpos($line, "\t") !== false) {
                $rows[] = explode("\t", rtrim($line, "\r\n"));
                continue;
            }
            $flush();
            $line = trim($line);
            if ($line !== '') {
                $html[] = '<p>' . e($line) . '</p>';
            }
        }
        $flush();

        return implode("\n", $html);
    }

    public static function chunks(int $attachmentId): array
    {
        try {
            return Db::name('doc_index')->where('attachment_id', $attachmentId)->order('chunk_no asc')->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function fullText(array $doc): string
    {
        $text = (string) ($doc['doc_text'] ?? '');
        if ($text !== '') {
            return $text;
        }
        $chunks = self::chunks((int) ($doc['id'] ?? 0));
        return implode("\n\n", array_column($chunks, 'content'));
    }

    /** 媒体库物理路径，拒绝跳出 public */
    public static function absolutePath(array $row): string
    {
        $rel = ltrim((string) ($row['path'] ?? ''), '/\\');
        if ($rel === '') {
            throw new \RuntimeException('这是外链媒体，没有本地文件可解析');
        }
        $base = realpath(root_path() . 'public');
        $abs  = realpath(root_path() . 'public' . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $rel));
        if ($base === false || $abs === false || !is_file($abs)) {
            throw new \RuntimeException('本地文件不存在，可能已被移动或删除');
        }
        $base = rtrim(str_replace('\\', '/', $base), '/') . '/';
        $norm = str_replace('\\', '/', $abs);
        if (!str_starts_with($norm, $base)) {
            throw new \RuntimeException('文件路径不安全，已拒绝读取');
        }
        return $abs;
    }

    public static function fileHash(array $row, string $abs): string
    {
        return sha1($abs . '|' . (int) @filesize($abs) . '|' . (int) @filemtime($abs) . '|' . strtolower((string) ($row['ext'] ?? '')));
    }

    /** 保存公开信息；公开后自动建索引 */
    public static function publish(int $id, array $data): array
    {
        $row = self::find($id);
        if (!$row) {
            throw new \RuntimeException('附件不存在');
        }
        $ext = strtolower((string) ($row['ext'] ?? ''));
        if (!self::isDocExt($ext)) {
            throw new \RuntimeException('这个附件不是文档类型，不能加入文档库');
        }

        $public = (int) ($data['doc_public'] ?? 0) === 1 ? 1 : 0;
        $title  = trim((string) ($data['doc_title'] ?? ''));
        if ($title === '') {
            $title = (string) pathinfo((string) ($row['name'] ?? ''), PATHINFO_FILENAME);
        }
        $title = mb_substr($title, 0, 190);

        $slug = trim((string) ($data['doc_slug'] ?? ''));
        $slug = self::slugify($slug !== '' ? $slug : $title);
        if ($slug === '') {
            $slug = 'doc-' . $id;
        }
        $slug = self::uniqueSlug($slug, $id);

        $update = [
            'doc_public'      => $public,
            'doc_category_id' => max(0, (int) ($data['doc_category_id'] ?? 0)),
            'doc_title'       => $title,
            'doc_summary'     => mb_substr(trim((string) ($data['doc_summary'] ?? '')), 0, 480),
            'doc_slug'        => $slug,
            'doc_sort'        => (int) ($data['doc_sort'] ?? 0),
        ];
        Db::name('attachment')->where('id', $id)->update($update);

        if ($public === 1) {
            self::indexOne($id, true);
        } else {
            self::clearIndex($id);
            Db::name('attachment')->where('id', $id)->update([
                'doc_indexed_at'  => null,
                'doc_index_hash'  => '',
                'doc_index_chars' => 0,
                'doc_index_error' => '',
                'doc_text'        => null,
            ]);
        }

        return self::find($id) ?: [];
    }

    public static function unpublish(int $id): void
    {
        Db::name('attachment')->where('id', $id)->update(['doc_public' => 0]);
        self::clearIndex($id);
        Db::name('attachment')->where('id', $id)->update([
            'doc_indexed_at'  => null,
            'doc_index_hash'  => '',
            'doc_index_chars' => 0,
            'doc_index_error' => '',
            'doc_text'        => null,
        ]);
    }

    /** 单篇建索引（公开文档才建） */
    public static function indexOne(int $id, bool $force = false): array
    {
        $row = self::find($id);
        if (!$row) {
            return ['ok' => false, 'message' => '附件不存在'];
        }
        if ((int) ($row['doc_public'] ?? 0) !== 1) {
            return ['ok' => false, 'message' => '文档未公开，跳过索引'];
        }

        $ext = strtolower((string) ($row['ext'] ?? ''));
        if (!self::isDocExt($ext)) {
            return ['ok' => false, 'message' => '不是可解析的文档类型'];
        }

        try {
            $abs = self::absolutePath($row);
            $hash = self::fileHash($row, $abs);
            if (!$force
                && (string) ($row['doc_file_hash'] ?? '') === $hash
                && (int) ($row['doc_indexed_at'] ?? 0) > 0
                && (string) ($row['doc_index_error'] ?? '') === '') {
                return ['ok' => true, 'skipped' => true, 'message' => '内容未变化，跳过'];
            }

            $parsed = DocExtractor::extractPath($abs, $ext, (string) ($row['name'] ?? ''));
            $text   = (string) $parsed['text'];
            $chunks = self::splitChunks($text);
            if (!$chunks) {
                throw new \RuntimeException('文档里没有可索引的文字');
            }

            $catName = '';
            $cid = (int) ($row['doc_category_id'] ?? 0);
            if ($cid > 0) {
                $catName = (string) Db::name('doc_category')->where('id', $cid)->value('name');
            }
            $title = self::titleOf($row);
            $slug  = (string) ($row['doc_slug'] ?? '');
            $now   = date('Y-m-d H:i:s');

            Db::transaction(function () use ($id, $chunks, $title, $catName, $ext, $slug, $now) {
                Db::name('doc_index')->where('attachment_id', $id)->delete();
                $rows = [];
                foreach ($chunks as $i => $chunk) {
                    $rows[] = [
                        'attachment_id' => $id,
                        'chunk_no'      => $i,
                        'title'         => $title,
                        'category'      => $catName,
                        'ext'           => $ext,
                        'slug'          => $slug,
                        'content'       => $chunk,
                        'chars'         => mb_strlen($chunk),
                        'create_time'   => $now,
                    ];
                }
                Db::name('doc_index')->insertAll($rows);
            });

            Db::name('attachment')->where('id', $id)->update([
                'doc_file_hash'   => $hash,
                'doc_index_hash'  => $hash,
                'doc_indexed_at'  => $now,
                'doc_index_chars' => mb_strlen($text),
                'doc_index_error' => '',
                'doc_text'        => $text,
            ]);
            // 单篇公开/重建也更新“上次索引”，避免统计显示已索引、设置页却说没跑过。
            self::saveSetting('docs_index_last_run', $now);
            self::clearKnowledgeCache();

            return [
                'ok'      => true,
                'chunks'  => count($chunks),
                'chars'   => mb_strlen($text),
                'warning' => (string) ($parsed['warning'] ?? ''),
            ];
        } catch (\Throwable $e) {
            self::clearIndex($id);
            Db::name('attachment')->where('id', $id)->update([
                'doc_file_hash'   => (string) (isset($hash) ? $hash : ''),
                'doc_index_hash'  => (string) (isset($hash) ? $hash : ''),
                'doc_indexed_at'  => date('Y-m-d H:i:s'),
                'doc_index_chars' => 0,
                'doc_index_error' => mb_substr($e->getMessage(), 0, 240),
                'doc_text'        => null,
            ]);
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    /** 重建全部公开文档；返回统计 */
    public static function rebuildAll(bool $force = false, int $limit = 500): array
    {
        @set_time_limit(300);
        $rows = Db::name('attachment')
            ->where('doc_public', 1)
            ->whereIn('ext', self::docExts())
            ->order('id asc')
            ->limit($limit)
            ->select()
            ->toArray();

        $ok = 0;
        $skip = 0;
        $fail = 0;
        $errors = [];
        foreach ($rows as $row) {
            $result = self::indexOne((int) $row['id'], $force);
            if (!empty($result['ok'])) {
                if (!empty($result['skipped'])) {
                    $skip++;
                } else {
                    $ok++;
                }
            } else {
                $fail++;
                if (!empty($result['message'])) {
                    $errors[] = self::titleOf($row) . '：' . $result['message'];
                }
            }
        }
        self::saveSetting('docs_index_last_run', date('Y-m-d H:i:s'));
        self::clearKnowledgeCache();

        return ['total' => count($rows), 'ok' => $ok, 'skip' => $skip, 'fail' => $fail, 'errors' => array_slice($errors, 0, 10)];
    }

    public static function clearIndex(?int $attachmentId = null): void
    {
        if ($attachmentId === null) {
            Db::name('doc_index')->where('1=1')->delete();
        } else {
            Db::name('doc_index')->where('attachment_id', $attachmentId)->delete();
        }
        self::clearKnowledgeCache();
    }

    public static function clearKnowledgeCache(): void
    {
        $file = root_path() . 'runtime/ai_kb.json';
        if (is_file($file)) {
            @unlink($file);
        }
    }

    public static function stats(): array
    {
        $docCount = 0;
        $public = 0;
        $indexed = 0;
        $chunks = 0;
        $errors = 0;
        try {
            $docCount = (int) Db::name('attachment')->whereIn('ext', self::docExts())->count();
            $public = (int) Db::name('attachment')->where('doc_public', 1)->whereIn('ext', self::docExts())->count();
            $indexed = (int) Db::name('attachment')->where('doc_public', 1)->whereNotNull('doc_indexed_at')->where('doc_index_error', '')->whereIn('ext', self::docExts())->count();
            $chunks = (int) Db::name('doc_index')->count();
            $errors = (int) Db::name('attachment')->where('doc_public', 1)->where('doc_index_error', '<>', '')->count();
        } catch (\Throwable $e) {
        }
        return compact('docCount', 'public', 'indexed', 'chunks', 'errors');
    }

    public static function saveCategory(array $data): array
    {
        $id = (int) ($data['id'] ?? 0);
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            throw new \RuntimeException('分类名称不能为空');
        }
        $slug = self::slugify((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = 'cat-' . ($id > 0 ? $id : substr(md5($name . microtime(true)), 0, 8));
        }
        $slug = self::uniqueCategorySlug($slug, $id);
        $row = [
            'name'        => mb_substr($name, 0, 60),
            'slug'        => $slug,
            'description' => mb_substr(trim((string) ($data['description'] ?? '')), 0, 240),
            'sort'        => (int) ($data['sort'] ?? 0),
            'status'      => (int) ($data['status'] ?? 1) === 1 ? 1 : 0,
        ];
        if ($id > 0) {
            Db::name('doc_category')->where('id', $id)->update($row);
            return ['id' => $id];
        }
        $row['create_time'] = date('Y-m-d H:i:s');
        $newId = (int) Db::name('doc_category')->insertGetId($row);
        return ['id' => $newId];
    }

    public static function deleteCategory(int $id): void
    {
        Db::name('doc_category')->where('id', $id)->delete();
        Db::name('attachment')->where('doc_category_id', $id)->update(['doc_category_id' => 0]);
    }

    public static function splitChunks(string $text): array
    {
        $text = trim($text);
        if ($text === '') {
            return [];
        }
        $len = mb_strlen($text);
        if ($len <= self::CHUNK_SIZE) {
            return [$text];
        }
        $chunks = [];
        $start = 0;
        while ($start < $len) {
            $chunks[] = mb_substr($text, $start, self::CHUNK_SIZE);
            $start += max(1, self::CHUNK_SIZE - self::CHUNK_OVERLAP);
        }
        return $chunks;
    }

    public static function slugify(string $text): string
    {
        $text = trim(mb_strtolower($text));
        if ($text === '') {
            return '';
        }
        $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text) ?? '';
        $text = trim($text, '-');
        // 地址标识只用 ASCII：中文标题直接回退 doc-{id}，避免复制出来的链接变成一串编码
        $text = preg_replace('/[^\x20-\x7E]+/', '-', $text) ?? '';
        $text = trim(preg_replace('/-+/', '-', $text) ?? '', '-');
        if ($text === '' || preg_match('/^[\-]+$/', $text)) {
            return '';
        }
        return mb_substr($text, 0, 150);
    }

    private static function uniqueSlug(string $slug, int $id): string
    {
        $base = $slug;
        $i = 2;
        while (true) {
            $exists = Db::name('attachment')->where('doc_slug', $slug)->where('id', '<>', $id)->count();
            if (!$exists) {
                return $slug;
            }
            $slug = $base . '-' . $i;
            $i++;
            if ($i > 1000) {
                return 'doc-' . $id;
            }
        }
    }

    private static function uniqueCategorySlug(string $slug, int $id): string
    {
        $base = $slug;
        $i = 2;
        while (true) {
            $query = Db::name('doc_category')->where('slug', $slug);
            if ($id > 0) {
                $query->where('id', '<>', $id);
            }
            if (!(int) $query->count()) {
                return $slug;
            }
            $slug = $base . '-' . $i;
            $i++;
            if ($i > 1000) {
                return $base . '-' . substr(md5(microtime(true)), 0, 6);
            }
        }
    }

    public static function humanSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024) . ' KB';
        }
        return $bytes . ' B';
    }

    public static function token(): string
    {
        $token = trim((string) setting('docs_index_token', ''));
        if ($token === '') {
            $token = bin2hex(random_bytes(16));
            self::saveSetting('docs_index_token', $token);
        }
        return $token;
    }

    /** 写入设置项；老站可能还没有这条设置，update 会静默失败，所以不存在就插入 */
    private static function saveSetting(string $name, string $value, string $group = 'docs'): void
    {
        $id = (int) Db::name('setting')->where('name', $name)->value('id');
        if ($id > 0) {
            Db::name('setting')->where('id', $id)->update(['value' => $value]);
            return;
        }
        try {
            Db::name('setting')->insert(['name' => $name, 'value' => $value, 'group' => $group]);
        } catch (\Throwable $e) {
            Db::name('setting')->where('name', $name)->update(['value' => $value]);
        }
    }
}
