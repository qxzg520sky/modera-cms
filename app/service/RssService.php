<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;

/**
 * RSS 2.0 输出 + 全站 RSS 入口注入。
 *
 * 不依赖任何主题：View::theme() 渲染完一页后统一在 head 里补 alternate 链接，
 * 在 </body> 前补一个固定在右下角的订阅按钮，所有现有和以后新增的模板都会生效。
 */
class RssService
{
    /** 单次输出文章数 */
    private const LIMIT = 20;

    /** 站点根地址：优先取反向代理传来的协议和域名 */
    public static function baseUrl(): string
    {
        $host = (string) ($_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'localhost');
        if (strpos($host, ',') !== false) {
            $host = trim(explode(',', $host)[0]);
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;

        return ($https ? 'https' : 'http') . '://' . $host;
    }

    public static function feedUrl(): string
    {
        return self::baseUrl() . lang_path('/feed');
    }

    /** 输出 RSS XML */
    public static function xml(): string
    {
        $base    = self::baseUrl();
        $site    = (string) setting('site_name', 'Modera CMS');
        $desc    = (string) setting('site_description', '');
        $home    = $base . lang_path('/');
        $feedUrl = self::feedUrl();
        $postPre = permalink_prefix('post');

        $rows = Db::name('article')
            ->where('status', 1)
            ->order('id desc')
            ->limit(self::LIMIT)
            ->field('id,category_id,title,slug,summary,content,cover,create_time,update_time')
            ->select()
            ->toArray();

        // 栏目名：主栏目 + article_category 透视表里的副栏目
        $catNames = [];
        if ($rows) {
            $ids = array_map(static fn ($r) => (int) $r['id'], $rows);
            $catIds = Db::name('article_category')->whereIn('article_id', $ids)->column('category_id');
            $primary = Db::name('article')->whereIn('id', $ids)->column('category_id');
            $allIds = array_values(array_unique(array_filter(array_merge(
                array_map('intval', $primary),
                array_map('intval', $catIds)
            ))));
            if ($allIds) {
                foreach (Db::name('category')->whereIn('id', $allIds)->select()->toArray() as $cat) {
                    $catNames[(int) $cat['id']] = (string) $cat['name'];
                }
            }
            $rel = [];
            foreach (Db::name('article_category')->whereIn('article_id', $ids)->select()->toArray() as $item) {
                $rel[(int) $item['article_id']][] = (int) $item['category_id'];
            }
        }

        $lastDate = null;
        $items    = '';
        foreach ($rows as $row) {
            $id     = (int) $row['id'];
            $link   = $base . lang_path('/' . $postPre . '/' . $id);
            $title  = (string) $row['title'];
            $content = (string) ($row['content'] ?? '');
            $summary = trim(strip_tags((string) $row['summary']));
            if ($summary === '') {
                $summary = self::excerpt($content, 160);
            }
            $date = (string) ($row['update_time'] ?: $row['create_time'] ?: '');
            $lastDate = $lastDate ?: $date;
            $stamp = $date !== '' ? (strtotime($date) ?: time()) : time();

            // 正文里的 /uploads、/static 等站内地址补成绝对地址，阅读器里才能加载
            $content = self::absoluteHtml($content, $base);

            $cats = [];
            $primaryId = (int) ($row['category_id'] ?? 0);
            if ($primaryId && isset($catNames[$primaryId])) {
                $cats[] = $catNames[$primaryId];
            }
            foreach ($rel[$id] ?? [] as $cid) {
                if ($cid !== $primaryId && isset($catNames[$cid])) {
                    $cats[] = $catNames[$cid];
                }
            }

            $items .= "    <item>\n"
                . '      <title>' . self::x($title) . "</title>\n"
                . '      <link>' . self::x($link) . "</link>\n"
                . '      <guid isPermaLink="true">' . self::x($link) . "</guid>\n"
                . '      <pubDate>' . date('D, d M Y H:i:s O', $stamp) . "</pubDate>\n"
                . '      <description>' . self::x($summary) . "</description>\n"
                . '      <content:encoded>' . self::cdata($content) . "</content:encoded>\n";
            if ($row['cover']) {
                $cover   = self::absUrl((string) $row['cover'], $base);
                $coverExt = strtolower(pathinfo((string) parse_url($cover, PHP_URL_PATH), PATHINFO_EXTENSION));
                $coverType = match ($coverExt) {
                    'png'          => 'image/png',
                    'gif'          => 'image/gif',
                    'webp'         => 'image/webp',
                    'svg'          => 'image/svg+xml',
                    default        => 'image/jpeg',
                };
                $items .= '      <enclosure url="' . self::x($cover) . '" type="' . $coverType
                    . '" length="0" />' . "\n";
            }
            foreach (array_unique($cats) as $catName) {
                $items .= '      <category>' . self::x($catName) . "</category>\n";
            }
            $items .= "    </item>\n";
        }

        $buildDate = $lastDate !== '' ? (strtotime($lastDate) ?: time()) : time();

        return '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<rss version="2.0" xmlns:content="http://purl.org/rss/1.0/modules/content/"'
            . ' xmlns:atom="http://www.w3.org/2005/Atom">' . "\n"
            . "  <channel>\n"
            . '    <title>' . self::x($site) . "</title>\n"
            . '    <link>' . self::x($home) . "</link>\n"
            . '    <description>' . self::x($desc !== '' ? $desc : $site) . "</description>\n"
            . "    <language>zh-CN</language>\n"
            . '    <lastBuildDate>' . date('D, d M Y H:i:s O', $buildDate) . "</lastBuildDate>\n"
            . '    <generator>Modera CMS</generator>' . "\n"
            . '    <atom:link href="' . self::x($feedUrl) . '" rel="self" type="application/rss+xml" />' . "\n"
            . $items
            . "  </channel>\n"
            . "</rss>\n";
    }

    /**
     * 给任意前台 HTML 注入 RSS 发现链接和右下角订阅按钮。
     * 已经注入过则原样返回，避免插件重复调用时出现两个按钮。
     */
    public static function inject(string $html): string
    {
        if ($html === '' || stripos($html, 'modera-rss-float') !== false) {
            return $html;
        }
        $site = (string) setting('site_name', 'Modera CMS');
        $url  = self::feedUrl();

        $head = '';
        if (stripos($html, 'application/rss+xml') === false) {
            $head = '<link rel="alternate" type="application/rss+xml" title="'
                . e($site) . ' RSS" href="' . e($url) . '">';
            if (preg_match('/<\/head>/i', $html)) {
                $html = preg_replace_callback('/<\/head>/i', static fn () => $head . "\n</head>", $html, 1);
            } elseif (preg_match('/<head[^>]*>/i', $html)) {
                $html = preg_replace_callback('/(<head[^>]*>)/i', static fn (array $m) => $m[1] . "\n" . $head, $html, 1);
            } else {
                $html = $head . "\n" . $html;
            }
        }

        $block = self::widgetHtml($url, $site);
        if (preg_match('/<\/body>/i', $html)) {
            return preg_replace('/<\/body>/i', $block . "\n</body>", $html, 1);
        }
        return $html . "\n" . $block;
    }

    private static function widgetHtml(string $url, string $site): string
    {
        $icon = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="none">'
            . '<circle cx="6" cy="18" r="2" fill="currentColor" stroke="none"/>'
            . '<path d="M4 11a9 9 0 0 1 9 9M4 5a15 15 0 0 1 15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
            . '</svg>';

        return '<style id="modera-rss-style">'
            . '.modera-rss-float{position:fixed;right:74px;bottom:26px;z-index:2147483000;display:inline-flex;'
            . 'align-items:center;gap:7px;padding:10px 14px 10px 11px;border-radius:999px;background:#f26522;'
            . 'color:#fff!important;font:600 13px/1 -apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC",'
            . '"Microsoft YaHei",sans-serif;text-decoration:none!important;box-shadow:0 8px 22px rgba(242,101,34,.35);'
            . 'border:1px solid rgba(255,255,255,.22);transition:transform .18s ease,box-shadow .18s ease;'
            . 'letter-spacing:.2px;-webkit-tap-highlight-color:transparent}'
            . '.modera-rss-float:hover{color:#fff!important;transform:translateY(-2px);box-shadow:0 12px 26px rgba(242,101,34,.45)}'
            . '.modera-rss-float svg{display:block;flex:none}'
            . '@media(max-width:768px){.modera-rss-float{right:12px;bottom:92px;width:44px;height:44px;padding:0;'
            . 'justify-content:center}.modera-rss-float span{display:none}}'
            . '@media print{.modera-rss-float{display:none!important}}'
            . '</style>'
            . '<a class="modera-rss-float" href="' . e($url) . '" target="_blank" rel="alternate noopener"'
            . ' title="' . e($site) . ' RSS 订阅" aria-label="' . e($site) . ' RSS 订阅">'
            . $icon . '<span>RSS 订阅</span></a>';
    }

    private static function excerpt(string $html, int $len): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
        if ($text === '') {
            return '';
        }
        return mb_substr($text, 0, $len, 'UTF-8');
    }

    private static function absoluteHtml(string $html, string $base): string
    {
        return preg_replace_callback(
            '/(\s(?:src|href)\s*=\s*)(["\'])\/(?!\/)/i',
            static fn (array $m) => $m[1] . $m[2] . $base . '/',
            $html
        ) ?? $html;
    }

    private static function absUrl(string $url, string $base): string
    {
        if (preg_match('#^(https?:)?//#i', $url) || strpos($url, 'data:') === 0) {
            return $url;
        }
        return $base . '/' . ltrim($url, '/');
    }

    private static function x(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private static function cdata(string $value): string
    {
        return '<![CDATA[' . str_replace(']]>', ']]]]><![CDATA[>', $value) . ']]>';
    }
}
