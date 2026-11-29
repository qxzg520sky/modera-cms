<?php
declare(strict_types=1);

namespace plugins\ai\service;

use think\facade\Db;

/**
 * 轻量站内知识库：
 * 从已发布单页 + 文章抽取纯文本，按 700 字切块，关键词打分检索最相关片段。
 * 不依赖向量库，适合 Ollama 小模型和普通企业站；后续可替换为 embedding 检索。
 */
class Knowledge
{
    private const TTL = 600;
    private const MAX_CHARS_PER_DOC = 12000;

    public static function cacheFile(): string
    {
        return root_path() . 'runtime/ai_kb.json';
    }

    /** 读取索引，过期或不存在则重建 */
    public static function docs(bool $force = false): array
    {
        $file = self::cacheFile();
        if (!$force && is_file($file)) {
            $raw = @file_get_contents($file);
            $data = $raw !== false ? json_decode($raw, true) : null;
            if (is_array($data) && !empty($data['built_at']) && (time() - (int) $data['built_at'] < self::TTL)) {
                return $data['docs'] ?? [];
            }
        }
        return self::rebuild();
    }

    /** 重建索引，返回 docs */
    public static function rebuild(): array
    {
        $docs = [];
        $now  = time();

        try {
            $pages = Db::name('page')->where('status', 1)->order('id asc')->select()->toArray();
            foreach ($pages as $page) {
                $title = trim((string) ($page['title'] ?? ''));
                if ($title === '') {
                    continue;
                }
                $body = Text::plain((string) ($page['content'] ?? ''));
                if (mb_strlen($body) > self::MAX_CHARS_PER_DOC) {
                    $body = mb_substr($body, 0, self::MAX_CHARS_PER_DOC);
                }
                foreach (Text::chunk($body) as $i => $chunk) {
                    $docs[] = [
                        'id'       => 'page:' . (int) $page['id'] . ':' . $i,
                        'source'   => 'page:' . (int) $page['id'],
                        'type'     => 'page',
                        'title'    => $title,
                        'category' => '单页',
                        'url'      => '/p/' . rawurlencode((string) ($page['slug'] ?? '')),
                        'content'  => $chunk,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // 表不存在时跳过
        }

        try {
            $catIds = Config::kbCategoryIds();
            $q = Db::name('article')->where('status', 1);
            if ($catIds) {
                $q->whereIn('category_id', $catIds);
            }
            $articles = $q->order('id desc')->select()->toArray();
            $cats = Db::name('category')->column('name', 'id');

            foreach ($articles as $article) {
                $title = trim((string) ($article['title'] ?? ''));
                if ($title === '') {
                    continue;
                }
                $body = Text::plain(
                    (string) ($article['summary'] ?? '') . "\n" .
                    (string) ($article['content'] ?? '') . "\n" .
                    (string) ($article['seo_keywords'] ?? '')
                );
                if (mb_strlen($body) > self::MAX_CHARS_PER_DOC) {
                    $body = mb_substr($body, 0, self::MAX_CHARS_PER_DOC);
                }
                $catName = (string) ($cats[(int) ($article['category_id'] ?? 0)] ?? '文章');
                foreach (Text::chunk($body) as $i => $chunk) {
                    $docs[] = [
                        'id'       => 'article:' . (int) $article['id'] . ':' . $i,
                        'source'   => 'article:' . (int) $article['id'],
                        'type'     => 'article',
                        'title'    => $title,
                        'category' => $catName,
                        'url'      => '/a/' . (int) $article['id'],
                        'content'  => $chunk,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // 忽略
        }

        $payload = ['built_at' => $now, 'docs' => $docs];
        $file = self::cacheFile();
        $dir = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($file, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return $docs;
    }

    /** 关键词检索，返回最相关片段 */
    public static function search(string $question, int $limit = 5): array
    {
        $limit = max(1, min(12, $limit));
        $docs  = self::docs();
        if (!$docs) {
            return [];
        }
        $terms = self::terms($question);
        if (!$terms) {
            return self::fallback($docs, $limit);
        }

        $scored = [];
        foreach ($docs as $doc) {
            $title   = mb_strtolower((string) $doc['title']);
            $content = mb_strtolower((string) $doc['content']);
            $score   = 0.0;
            $coverage = 0;
            foreach ($terms as $term) {
                $tc = substr_count($title, $term);
                $cc = substr_count($content, $term);
                if ($tc > 0 || $cc > 0) {
                    $coverage++;
                }
                $score += min(2, $tc) * 3.0 + min(3, $cc) * 0.8;
            }
            // 主题短语直接出现在标题/正文时加分，减少“只命中一个通用词”的噪声
            $phrase = trim(mb_strtolower($question));
            if (mb_strlen($phrase) >= 4 && mb_strlen($phrase) <= 40) {
                if (str_contains($title, $phrase)) {
                    $score += 8.0;
                } elseif (str_contains($content, $phrase)) {
                    $score += 4.0;
                }
            }
            if ($score > 0 && ($coverage >= 2 || $score >= 4.0)) {
                $scored[] = ['doc' => $doc, 'score' => $score];
            }
        }

        if (!$scored) {
            return self::fallback($docs, $limit);
        }

        usort($scored, static fn($a, $b) => $b['score'] <=> $a['score']);

        $selected = [];
        $perSource = [];
        foreach ($scored as $item) {
            $source = (string) $item['doc']['source'];
            $count = (int) ($perSource[$source] ?? 0);
            if ($count >= 2) {
                continue;
            }
            $perSource[$source] = $count + 1;
            $selected[] = $item['doc'] + ['score' => round((float) $item['score'], 2)];
            if (count($selected) >= $limit) {
                break;
            }
        }
        return $selected;
    }

    /** 没有任何关键词命中时，给模型少量基础资料，避免完全空上下文 */
    private static function fallback(array $docs, int $limit): array
    {
        $selected = [];
        $seen = [];
        foreach ($docs as $doc) {
            if (isset($seen[$doc['source']])) {
                continue;
            }
            $seen[$doc['source']] = true;
            $selected[] = $doc + ['score' => 0];
            if (count($selected) >= min(2, $limit)) {
                break;
            }
        }
        return $selected;
    }

    /** 中文按 2 字滑窗 + 英文/数字词，去掉常见停用词 */
    public static function terms(string $question): array
    {
        $clean = mb_strtolower($question);
        $clean = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $clean) ?? '';
        $words = preg_split('/\s+/u', trim($clean)) ?: [];
        $stop = ['我们', '你们', '他们', '这个', '那个', '什么', '怎么', '如何', '可以', '是否', '以及', '并且', '进行', '关于', '一下', '请问', '需要', '支持', '的是', '了吗', '有没有'];
        $terms = [];
        foreach ($words as $word) {
            $word = trim($word);
            if ($word === '') {
                continue;
            }
            if (preg_match('/^[a-z0-9\-]{2,}$/', $word)) {
                $terms[$word] = true;
                continue;
            }
            $len = mb_strlen($word);
            if ($len < 2) {
                continue;
            }
            if ($len <= 4 && !in_array($word, $stop, true)) {
                $terms[$word] = true;
            }
            for ($i = 0; $i + 2 <= $len; $i++) {
                $gram = mb_substr($word, $i, 2);
                if (!in_array($gram, $stop, true)) {
                    $terms[$gram] = true;
                }
            }
        }
        $list = array_map('strval', array_keys($terms));
        return array_slice($list, 0, 48);
    }

    /** 拼成提示词上下文 */
    public static function context(array $chunks): string
    {
        $blocks = [];
        foreach ($chunks as $i => $doc) {
            $n = $i + 1;
            $blocks[] = '【资料 ' . $n . '】' . $doc['title'] . '（' . $doc['category'] . "）\n" . $doc['content'];
        }
        return implode("\n\n", $blocks);
    }

    /** 去重来源，给前台展示 */
    public static function sources(array $chunks): array
    {
        $list = [];
        $seen = [];
        foreach ($chunks as $doc) {
            if (isset($seen[$doc['source']])) {
                continue;
            }
            $seen[$doc['source']] = true;
            $list[] = [
                'title'    => $doc['title'],
                'url'      => $doc['url'],
                'type'     => $doc['type'],
                'category' => $doc['category'],
            ];
        }
        return $list;
    }

    public static function stats(): array
    {
        $docs = self::docs();
        $sources = [];
        $types = [];
        foreach ($docs as $doc) {
            $sources[$doc['source']] = true;
            $types[$doc['type']] = ($types[$doc['type']] ?? 0) + 1;
        }
        $builtAt = 0;
        if (is_file(self::cacheFile())) {
            $data = json_decode((string) @file_get_contents(self::cacheFile()), true);
            $builtAt = (int) ($data['built_at'] ?? 0);
        }
        return [
            'sources'  => count($sources),
            'chunks'   => count($docs),
            'pages'    => (int) ($types['page'] ?? 0),
            'articles' => (int) ($types['article'] ?? 0),
            'built_at' => $builtAt,
        ];
    }
}
