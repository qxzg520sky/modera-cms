<?php
declare(strict_types=1);

namespace plugins\seo\service;

use think\facade\Db;

/**
 * SEO 优化服务：
 *  - TDK / canonical / OG / JSON-LD 全站自动生成
 *  - 动态 sitemap.xml（分片）、sitemap.html、robots.txt
 *  - 图片 alt 自动补全、懒加载
 *  - 相关阅读 + 关键词自动内链
 *  - 百度普通收录主动推送、IndexNow（Bing / Yandex）
 *  - SEO 体检：缺描述、标题过长、标题重复、缺图、图片缺 alt……
 * 所有能力开关都在后台，停用插件即全部失效。
 */
class Seo
{
    public const T_PUSH = 'seo_push_log';
    public const T_KW   = 'seo_keyword';

    /** 默认配置（后台按此渲染） */
    public static function defaults(): array
    {
        return [
            'enabled'          => '1',
            'site_url'         => '',
            'title_sep'        => ' - ',
            'home_title'       => '',
            'home_desc'        => '',
            'home_kw'          => '',

            /* 基础 SEO */
            'canonical'        => '1',
            'robots_meta'      => '1',
            'noindex_search'   => '1',
            'noindex_paged'    => '0',
            'og'               => '1',
            'jsonld'           => '1',
            'breadcrumb'       => '1',

            /* 内容优化 */
            'alt_fill'         => '1',
            'alt_prefix'       => '',
            'lazy'             => '1',
            'related'          => '1',
            'related_num'      => '6',
            'kw_link'          => '1',
            'kw_max'           => '3',

            /* 站点地图 */
            'sitemap'          => '1',
            'sitemap_size'     => '2000',
            'sitemap_images'   => '1',
            'sitemap_html'     => '1',
            'sitemap_page'     => '1',

            /* robots.txt */
            'robots'           => '1',
            'robots_text'      => '',

            /* 推送 */
            'baidu_token'      => '',
            'baidu_site'       => '',
            'baidu_daily'      => '10',
            'baidu_remain'     => '',
            'baidu_remain_date'=> '',
            'indexnow_key'     => '',
            'cron_key'         => '',

            /* 验证码 */
            'verify_baidu'     => '',
            'verify_google'    => '',
            'verify_bing'      => '',
        ];
    }

    public static function table(string $name): string
    {
        try {
            $prefix = (string) Db::connect('mysql')->getConfig('prefix');
        } catch (\Throwable $e) {
            $prefix = 'tp_';
        }
        return $prefix . $name;
    }

    public static function row(): array
    {
        try {
            return Db::name('plugin')->where('name', 'seo')->find() ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    private static $cache = null;

    public static function cfg(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $cfg = self::defaults();
        $row = self::row();
        if (!empty($row['config'])) {
            $j = json_decode((string) $row['config'], true);
            if (is_array($j)) {
                $cfg = array_merge($cfg, $j);
            }
        }
        self::$cache = $cfg;
        return $cfg;
    }

    public static function saveCfg(array $data): void
    {
        $cfg = array_merge(self::cfg(), $data);
        self::$cache = $cfg;
        Db::name('plugin')->where('name', 'seo')->update([
            'config' => json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    /** 站点根地址（不带末尾斜杠） */
    public static function base(): string
    {
        $cfg = self::cfg();
        if (!empty($cfg['site_url'])) {
            return rtrim((string) $cfg['site_url'], '/');
        }
        $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
        if ($host === '') {
            return '';
        }
        $scheme = 'http';
        if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
            $scheme = 'https';
        }
        return $scheme . '://' . $host;
    }

    /** 只取主机名（百度推送的 site 参数要这种形式，不能带协议和路径） */
    public static function host(): string
    {
        $cfg  = self::cfg();
        $site = trim((string) $cfg['baidu_site']);
        if ($site === '') {
            $site = self::base();
        }
        if ($site === '') {
            return '';
        }
        if (!preg_match('#^https?://#i', $site)) {
            $site = 'http://' . $site;
        }
        $host = (string) parse_url($site, PHP_URL_HOST);
        return $host !== '' ? $host : trim((string) preg_replace('#^https?://#i', '', rtrim($site, '/')));
    }

    public static function siteName(): string
    {
        return (string) setting('site_name', '网站');
    }

    /* ==================== 安装 / 卸载 ==================== */

    public static function install(): array
    {
        $log = [];
        $t1  = self::table(self::T_PUSH);
        $t2  = self::table(self::T_KW);

        Db::execute("CREATE TABLE IF NOT EXISTS `{$t1}` (
            `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
            `engine` varchar(20) NOT NULL DEFAULT 'baidu',
            `url` varchar(255) NOT NULL DEFAULT '',
            `status` tinyint(3) NOT NULL DEFAULT 0,
            `http_code` int(11) NOT NULL DEFAULT 0,
            `message` varchar(500) NOT NULL DEFAULT '',
            `created_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `engine` (`engine`),
            KEY `url` (`url`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $log[] = '推送日志表就绪：' . $t1;

        Db::execute("CREATE TABLE IF NOT EXISTS `{$t2}` (
            `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
            `keyword` varchar(60) NOT NULL DEFAULT '',
            `url` varchar(255) NOT NULL DEFAULT '',
            `status` tinyint(3) NOT NULL DEFAULT 1,
            `hits` int(11) NOT NULL DEFAULT 0,
            `created_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `keyword` (`keyword`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $log[] = '关键词内链表就绪：' . $t2;

        // 首次安装生成 cron_key / indexnow_key，方便直接配计划任务
        $cfg = self::cfg();
        if (($cfg['cron_key'] ?? '') === '') {
            $cfg['cron_key'] = substr(md5('seo-cron-' . microtime(true)), 0, 16);
        }
        if (($cfg['indexnow_key'] ?? '') === '') {
            $cfg['indexnow_key'] = md5('indexnow-' . md5((string) self::siteName()));
        }
        self::saveCfg($cfg);

        // 插件保存配置后清一次页面缓存，避免旧 head 被缓存
        self::clearCache();
        $log[] = '默认配置已写入';
        return $log;
    }

    public static function uninstall(): array
    {
        $log = [];
        foreach ([self::T_PUSH, self::T_KW] as $t) {
            try {
                Db::execute('DROP TABLE IF EXISTS `' . self::table($t) . '`');
                $log[] = '已删除表：' . self::table($t);
            } catch (\Throwable $e) {
            }
        }
        self::clearCache();
        return $log;
    }

    public static function clearCache(): void
    {
        try {
            if (class_exists('\plugins\cache\service\Cache')) {
                \plugins\cache\service\Cache::clear();
            }
        } catch (\Throwable $e) {
        }
        try {
            $dir = root_path() . 'runtime/pagecache';
            if (is_dir($dir)) {
                foreach ((array) glob($dir . '/*') as $f) {
                    if (is_file($f)) {
                        @unlink($f);
                    }
                }
            }
        } catch (\Throwable $e) {
        }
    }

    /* ==================== 环境检查 ==================== */

    /** 核心是否带整页输出钩子（老版本 CMS 需要在 View.php 里加一行） */
    public static function hookReady(): bool
    {
        try {
            $file = root_path() . 'app/service/View.php';
            if (!is_file($file)) {
                return false;
            }
            $code = (string) file_get_contents($file);
            return strpos($code, "plugin_filter('theme_output'") !== false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /* ==================== 数据读取 ==================== */

    public static function articles(int $limit = 0, int $offset = 0): array
    {
        try {
            $q = Db::name('article')->where('status', 1)->order('id desc');
            if ($limit > 0) {
                $q->limit($offset, $limit);
            }
            return $q->field('id,title,slug,category_id,cover,summary,content,author,seo_title,seo_keywords,seo_description,update_time,create_time')->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function articleCount(): int
    {
        try {
            return (int) Db::name('article')->where('status', 1)->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function cats(): array
    {
        try {
            return Db::name('category')->where('status', 1)->where('type', '<>', 'link')
                ->order('sort asc, id asc')->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function pages(): array
    {
        try {
            return Db::name('page')->where('status', 1)->order('id asc')->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function keywords(bool $onlyOn = true): array
    {
        try {
            $q = Db::name(self::T_KW);
            if ($onlyOn) {
                $q->where('status', 1);
            }
            return $q->order('id asc')->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /* ==================== URL ==================== */

    public static function artUrl(array $row): string
    {
        $prefix = function_exists('permalink_prefix') ? permalink_prefix('post') : 'a';
        return self::base() . '/' . $prefix . '/' . (int) $row['id'];
    }

    public static function catUrl(array $row): string
    {
        $prefix = function_exists('permalink_prefix') ? permalink_prefix('cat') : 'c';
        return self::base() . '/' . $prefix . '/' . rawurlencode((string) $row['slug']);
    }

    public static function pageUrl(array $row): string
    {
        $prefix = function_exists('permalink_prefix') ? permalink_prefix('page') : 'p';
        return self::base() . '/' . $prefix . '/' . rawurlencode((string) $row['slug']);
    }

    public static function absUrl(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        if ($path === '') {
            return self::base() . '/';
        }
        return self::base() . '/' . ltrim($path, '/');
    }

    /**
     * 结构化数据里的机构 logo：site_logo 未设置时回退 favicon，
     * 绝不把首页 URL 当成图片地址（那是无效的 Organization.logo）。
     */
    private static function orgLogo(): string
    {
        $logo = trim((string) setting('site_logo', ''));
        if ($logo !== '' && $logo !== '/') {
            return self::absUrl($logo);
        }
        foreach (['favicon.svg', 'favicon.png', 'favicon.ico'] as $icon) {
            if (is_file(root_path() . 'public/' . $icon)) {
                return self::absUrl('/' . $icon);
            }
        }
        return '';
    }

    public static function lastmod($row): string
    {
        $t = (string) ($row['update_time'] ?? $row['create_time'] ?? '');
        return $t !== '' ? date('Y-m-d', strtotime($t)) : date('Y-m-d');
    }

    /* ==================== 站点地图 ==================== */

    /** 需要分片的文章数 */
    public static function sitemapChunks(): int
    {
        $size = max(200, (int) self::cfg()['sitemap_size']);
        return max(1, (int) ceil(self::articleCount() / $size));
    }

    public static function sitemapIndex(): string
    {
        $base  = self::base();
        $parts = [];
        $parts[] = ['loc' => $base . '/sitemap.xml?t=categories', 'last' => date('Y-m-d')];
        $parts[] = ['loc' => $base . '/sitemap.xml?t=pages', 'last' => date('Y-m-d')];
        for ($i = 1; $i <= self::sitemapChunks(); $i++) {
            $parts[] = ['loc' => $base . '/sitemap.xml?t=articles&p=' . $i, 'last' => date('Y-m-d')];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($parts as $p) {
            $xml .= '  <sitemap><loc>' . self::x($p['loc']) . '</loc><lastmod>' . $p['last'] . "</lastmod></sitemap>\n";
        }
        return $xml . '</sitemapindex>';
    }

    public static function sitemapPart(string $type, int $page = 1): string
    {
        return self::sitemapUrlset(self::sitemapItems($type, $page));
    }

    /** 站点不大时直接把首页、栏目、单页、文章输出成一个 urlset，避免根地址只看到 3 个子地图 */
    public static function sitemapAll(): string
    {
        $urls = array_merge(
            self::sitemapItems('categories'),
            self::sitemapItems('pages'),
            self::sitemapItems('articles', 1)
        );
        return self::sitemapUrlset($urls);
    }

    private static function sitemapItems(string $type, int $page = 1): array
    {
        $cfg   = self::cfg();
        $size  = max(200, (int) $cfg['sitemap_size']);
        $urls  = [];

        if ($type === 'categories') {
            $urls[] = ['loc' => self::base() . '/', 'last' => date('Y-m-d'), 'pri' => '1.0', 'freq' => 'daily'];
            foreach (self::cats() as $c) {
                $urls[] = ['loc' => self::catUrl($c), 'last' => self::lastmod($c), 'pri' => '0.8', 'freq' => 'daily'];
            }
        } elseif ($type === 'pages') {
            foreach (self::pages() as $p) {
                $urls[] = ['loc' => self::pageUrl($p), 'last' => self::lastmod($p), 'pri' => '0.5', 'freq' => 'monthly'];
            }
        } else {
            $rows = self::articles($size, ($page - 1) * $size);
            $withImg = ($cfg['sitemap_images'] ?? '1') === '1';
            foreach ($rows as $r) {
                $urls[] = [
                    'loc' => self::artUrl($r), 'last' => self::lastmod($r), 'pri' => '0.7', 'freq' => 'weekly',
                    'img' => $withImg ? self::imageOf($r) : '',
                ];
            }
        }

        return $urls;
    }

    private static function sitemapUrlset(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'
            . ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . self::x($u['loc']) . '</loc><lastmod>' . $u['last'] . '</lastmod>'
                . '<changefreq>' . ($u['freq'] ?? 'weekly') . '</changefreq>'
                . '<priority>' . ($u['pri'] ?? '0.7') . '</priority>';
            if (!empty($u['img'])) {
                $xml .= '<image:image><image:loc>' . self::x($u['img']) . '</image:loc>'
                    . '<image:title>' . self::x($u['img_title'] ?? '') . '</image:title></image:image>';
            }
            $xml .= "</url>\n";
        }
        return $xml . '</urlset>';
    }

    public static function imageOf(array $row): string
    {
        $cover = (string) ($row['cover'] ?? '');
        if ($cover !== '' && preg_match('#^(https?:)?//#i', $cover)) {
            return $cover;
        }
        if ($cover !== '') {
            return self::absUrl($cover);
        }
        // 没封面就在正文里找第一张图
        if (preg_match('#<img[^>]+src=["\']([^"\']+)#i', (string) ($row['content'] ?? ''), $m)) {
            return self::absUrl(html_entity_decode($m[1]));
        }
        return '';
    }

    public static function sitemapHtml(): string
    {
        $cfg  = self::cfg();
        $name = self::siteName();
        $out  = [];
        $out[] = '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>站点地图 - ' . self::e($name) . '</title>'
            . '<meta name="robots" content="noindex,follow">'
            . '<style>body{font:14px/1.7 -apple-system,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;'
            . 'color:#1f2937;background:#f7f8fa;margin:0}main{max-width:1080px;margin:0 auto;padding:40px 20px 80px}'
            . 'h1{font-size:24px;margin:0 0 6px}.sub{color:#6b7280;font-size:13px;margin-bottom:28px}'
            . 'h2{font-size:16px;margin:30px 0 12px;padding-left:10px;border-left:3px solid #a67c3f}'
            . 'ul{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:4px 18px}'
            . 'li{padding:5px 0;border-bottom:1px dashed #e5e7eb}'
            . 'a{color:#111827;text-decoration:none}a:hover{color:#a67c3f}'
            . '.d{color:#9ca3af;font-size:12px;margin-left:6px}</style></head><body><main>'
            . '<h1>站点地图</h1><div class="sub">' . self::e($name) . ' · 共 '
            . self::articleCount() . ' 篇内容，最后更新 ' . date('Y-m-d H:i') . '</div>';

        $out[] = '<h2>栏目</h2><ul><li><a href="' . self::e(self::base() . '/') . '">首页</a></li>';
        foreach (self::cats() as $c) {
            $out[] = '<li><a href="' . self::e(self::catUrl($c)) . '">' . self::e((string) $c['name']) . '</a>'
                . '<span class="d">' . self::lastmod($c) . '</span></li>';
        }
        $out[] = '</ul>';

        $out[] = '<h2>最新内容</h2><ul>';
        foreach (self::articles(200) as $r) {
            $out[] = '<li><a href="' . self::e(self::artUrl($r)) . '">' . self::e((string) $r['title']) . '</a>'
                . '<span class="d">' . self::lastmod($r) . '</span></li>';
        }
        $out[] = '</ul>';

        $pages = self::pages();
        if ($pages) {
            $out[] = '<h2>单页</h2><ul>';
            foreach ($pages as $p) {
                $out[] = '<li><a href="' . self::e(self::pageUrl($p)) . '">' . self::e((string) $p['title']) . '</a></li>';
            }
            $out[] = '</ul>';
        }

        $out[] = ($cfg['sitemap'] ?? '1') === '1'
            ? '<p class="sub" style="margin-top:36px">XML 站点地图：<a href="/sitemap.xml">/sitemap.xml</a></p>'
            : '';
        $out[] = '</main></body></html>';
        return implode('', $out);
    }

    /* ==================== robots.txt ==================== */

    public static function robots(): string
    {
        $cfg  = self::cfg();
        $text = trim((string) $cfg['robots_text']);
        if ($text === '') {
            $text = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /search\nDisallow: /install\n\n"
                . "User-agent: Baiduspider\nAllow: /\nDisallow: /admin\nDisallow: /search\n\n"
                . "User-agent: Googlebot\nAllow: /\nDisallow: /admin\nDisallow: /search\n\n"
                . "Sitemap: {sitemap}";
        }
        $text = str_replace(
            ['{sitemap}', '{site}', '{host}'],
            [self::base() . '/sitemap.xml', self::base(), self::host()],
            $text
        );
        if (($cfg['sitemap'] ?? '1') === '1' && stripos($text, 'sitemap.xml') === false) {
            $text = rtrim($text) . "\n\nSitemap: " . self::base() . "/sitemap.xml\n";
        }
        return rtrim($text) . "\n";
    }

    /* ==================== 推送 ==================== */

    public static function todayCount(string $engine = 'baidu'): int
    {
        try {
            return (int) Db::name(self::T_PUSH)->where('engine', $engine)
                ->where('status', 1)
                ->where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function pushedUrls(string $engine = 'baidu'): array
    {
        try {
            return (array) Db::name(self::T_PUSH)->where('engine', $engine)->where('status', 1)
                ->order('id desc')->limit(5000)->column('url');
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** 待推送（已发布但没成功推送过的）文章 */
    public static function pending(int $limit = 20, bool $withCats = true): array
    {
        $done = self::pushedUrls();
        $rows = self::articles(0);
        $out  = [];
        foreach ($rows as $r) {
            $url = self::artUrl($r);
            if (in_array($url, $done, true)) {
                continue;
            }
            $out[] = ['url' => $url, 'title' => (string) $r['title']];
            if (count($out) >= $limit) {
                break;
            }
        }
        if ($withCats && count($out) < $limit) {
            foreach (self::cats() as $c) {
                $url = self::catUrl($c);
                if (in_array($url, $done, true)) {
                    continue;
                }
                $out[] = ['url' => $url, 'title' => (string) $c['name']];
                if (count($out) >= $limit) {
                    break;
                }
            }
        }
        return $out;
    }

    /**
     * 百度主动推送。
     * 百度是「整批算额度」：一次提交 30 条而当天只剩 6 条，会整批返回 over quota，
     * 一条都不进。所以这里按单次批量上限分批提交，并依据返回的 remain 随时停手。
     */
    public static function pushBaidu(array $urls): array
    {
        $cfg = self::cfg();
        $tok = trim((string) $cfg['baidu_token']);
        if ($tok === '') {
            return ['ok' => false, 'msg' => '还没填百度推送 token'];
        }
        $urls = array_values(array_unique(array_filter(array_map('trim', $urls))));
        if (!$urls) {
            return ['ok' => false, 'msg' => '没有要推送的地址'];
        }

        // 百度只收完整 URL；pending() 在命令行或没配 site_url 时会给出相对地址
        $base = self::base();
        if ($base === '') {
            $h = self::host();
            $base = $h !== '' ? 'https://' . $h : '';
        }
        if ($base !== '') {
            $urls = array_map(static function ($u) use ($base) {
                return preg_match('#^https?://#i', $u) ? $u : $base . '/' . ltrim((string) $u, '/');
            }, $urls);
        }

        // 单批上限：配置值就是每批最多提交多少条，10 条比较稳
        $chunk = max(1, min(10, (int) $cfg['baidu_daily']));
        $endpoint = 'http://data.zz.baidu.com/urls?site=' . rawurlencode(self::host()) . '&token=' . rawurlencode($tok);

        $attempted = [];
        $success   = [];
        $failed    = 0;
        $msgParts  = [];
        $lastCode  = 200;
        $lastBody  = '';
        $remain    = null;

        $queue = $urls;
        $chunk = max(1, min(10, (int) $cfg['baidu_daily']));
        while ($queue) {
            // 还不知道真实剩余额度时先推 1 条探路，拿到 remain 后再决定每批多少
            $size = $chunk;
            if ($remain === null && !$attempted) {
                $size = 1;
            } elseif ($remain !== null) {
                $size = min($chunk, $remain);
            }
            if ($size < 1) {
                $msgParts[] = '今日额度已用完，剩下的明天再推';
                break;
            }
            $batch = array_splice($queue, 0, $size);

            $res  = self::httpPost($endpoint, implode("\n", $batch), 'text/plain');
            $json = json_decode($res['body'], true);
            $lastCode = (int) $res['code'];
            $lastBody = (string) $res['body'];

            if (!is_array($json)) {
                $msgParts[] = '返回无法解析：' . mb_substr($lastBody, 0, 120);
                $attempted  = array_merge($attempted, $batch);
                $failed    += count($batch);
                break;
            }
            if (isset($json['remain'])) {
                $remain = (int) $json['remain'];
            }

            if (isset($json['success'])) {
                $n = (int) $json['success'];
                $okUrls = array_slice($batch, 0, $n);
                $success = array_merge($success, $okUrls);
                $attempted = array_merge($attempted, $batch);
                $failed += count($batch) - count($okUrls);
                $msgParts[] = '本批提交 ' . count($batch) . ' 条，成功 ' . $n . ' 条'
                    . ($remain !== null ? '，剩余额度 ' . $remain : '');

                if (!empty($json['not_same_site'])) {
                    $msgParts[] = '站点不匹配 ' . count((array) $json['not_same_site']);
                }
                if (!empty($json['not_valid'])) {
                    $msgParts[] = '无效 ' . count((array) $json['not_valid']);
                }
                if ($remain !== null && $remain <= 0) {
                    $msgParts[] = '今日额度已用完，剩下的明天再推';
                    break;
                }
                continue;
            }

            // 失败：百度常见返回 {"error":400,"message":"over quota"}
            $err = (string) ($json['message'] ?? '推送失败');
            $msgParts[] = '本批 ' . count($batch) . ' 条失败：' . self::friendlyPushError($err);
            // 失败只记一条，避免一次额度不足刷几十条失败日志
            $attempted = array_merge($attempted, array_slice($batch, 0, 1));
            $failed   += count($batch);
            break;
        }

        if ($remain !== null) {
            self::saveCfg([
                'baidu_remain'      => (string) $remain,
                'baidu_remain_date' => date('Y-m-d'),
            ]);
        }

        $msg = implode('；', $msgParts);
        if ($attempted) {
            self::logPush('baidu', $attempted, $success, $lastCode, $msg);
        }

        return [
            'ok'      => count($success) > 0,
            'msg'     => $msg,
            'code'    => $lastCode,
            'body'    => $lastBody,
            'success' => count($success),
            'failed'  => $failed,
            'remain'  => $remain,
        ];
    }

    /** 把百度返回的英文错误翻译成后台能看懂的提示 */
    public static function friendlyPushError(string $err): string
    {
        $low = strtolower($err);
        if (strpos($low, 'over quota') !== false || strpos($low, 'quota') !== false) {
            return '百度今日推送配额已用完（接口原文 over quota），不是 token / site 配错；明天 0 点后自动恢复，今天再点也会失败';
        }
        if (strpos($low, 'site') !== false && strpos($low, 'error') !== false) {
            return '百度认为站点不匹配：site 只填域名（如 www.webfixer.cn），不要带 https:// 或路径；token 要和这个域名对应';
        }
        if (strpos($low, 'token') !== false && (strpos($low, 'invalid') !== false || strpos($low, 'error') !== false)) {
            return '百度 token 无效：到百度搜索资源平台重新复制推送 token';
        }
        if (strpos($low, 'empty') !== false) {
            return '提交内容为空：没有可推送的 URL';
        }
        return $err;
    }

    /** 百度今日剩余额度：只信当天缓存，过期就当未知 */
    public static function baiduRemain(): ?int
    {
        $cfg = self::cfg();
        if (!empty($cfg['baidu_remain_date']) && $cfg['baidu_remain'] !== ''
            && $cfg['baidu_remain_date'] === date('Y-m-d')) {
            return (int) $cfg['baidu_remain'];
        }
        return null;
    }

    public static function pushIndexNow(array $urls): array
    {
        $cfg = self::cfg();
        $key = trim((string) $cfg['indexnow_key']);
        if ($key === '') {
            return ['ok' => false, 'msg' => '还没有 IndexNow key'];
        }
        $urls = array_values(array_filter(array_map('trim', $urls)));
        if (!$urls) {
            return ['ok' => false, 'msg' => '没有要推送的地址'];
        }
        $payload = json_encode([
            'host'        => self::host(),
            'key'         => $key,
            'keyLocation' => self::base() . '/' . $key . '.txt',
            'urlList'     => array_slice($urls, 0, 10000),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $res = self::httpPost('https://api.indexnow.org/indexnow', (string) $payload, 'application/json; charset=utf-8');
        $ok  = in_array((int) $res['code'], [200, 202], true);
        $msg = $ok ? '已提交 IndexNow' : ((int) $res['code'] === 0
            ? '网络不通：' . mb_substr((string) $res['body'], 0, 80)
            : 'IndexNow 返回 ' . $res['code'] . ' ' . mb_substr((string) $res['body'], 0, 100));
        self::logPush('indexnow', $urls, $ok ? $urls : [], (int) $res['code'], $msg);
        return ['ok' => $ok, 'msg' => $ok ? '已提交 ' . count($urls) . ' 条给 IndexNow' : $msg, 'code' => (int) $res['code']];
    }

    public static function logPush(string $engine, array $urls, array $successUrls, int $code, string $msg): void
    {
        try {
            $now = date('Y-m-d H:i:s');
            foreach ($urls as $u) {
                Db::name(self::T_PUSH)->insert([
                    'engine'     => $engine,
                    'url'        => mb_substr((string) $u, 0, 250),
                    'status'     => in_array($u, $successUrls, true) ? 1 : 0,
                    'http_code'  => $code,
                    'message'    => mb_substr($msg, 0, 480),
                    'created_at' => $now,
                ]);
            }
        } catch (\Throwable $e) {
        }
    }

    public static function logs(int $limit = 30): array
    {
        try {
            return Db::name(self::T_PUSH)->order('id desc')->limit($limit)->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function httpPost(string $url, string $body, string $type = 'text/plain'): array
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $body,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_HTTPHEADER     => ['Content-Type: ' . $type],
                CURLOPT_USERAGENT      => 'ModeraCMS-SEO/1.0',
            ]);
            $res  = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err  = curl_error($ch);
            curl_close($ch);
            return ['code' => $code, 'body' => $res === false ? $err : (string) $res];
        }

        $ctx = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: {$type}\r\nUser-Agent: ModeraCMS-SEO/1.0\r\n",
            'content' => $body,
            'timeout' => 15,
            'ignore_errors' => true,
        ]]);
        $res = @file_get_contents($url, false, $ctx);
        $code = 0;
        if (!empty($http_response_header) && preg_match('#HTTP/\S+\s+(\d+)#', (string) $http_response_header[0], $m)) {
            $code = (int) $m[1];
        }
        return ['code' => $code, 'body' => (string) $res];
    }

    /* ==================== 前台 HTML 改造 ==================== */

    /**
     * @param string $html 主题渲染结果
     * @param array  $ctx  ['tpl'=>'index|list|article|page', 'data'=>模板变量]
     */
    public static function apply(string $html, array $ctx = []): string
    {
        $cfg = self::cfg();
        if (($cfg['enabled'] ?? '1') !== '1' || $html === '' || stripos($html, '</head>') === false) {
            return $html;
        }
        $tpl  = (string) ($ctx['tpl'] ?? '');
        $data = (array) ($ctx['data'] ?? []);
        $path = self::path();

        $isSearch = strpos($path, 'search') === 0;
        $page     = max(1, (int) ($_GET['page'] ?? 1));

        // 上下文里的目标信息
        $row = (array) ($data['row'] ?? []);
        $cat = (array) ($data['cat'] ?? []);

        /* ---------- 标题 ---------- */
        $title = trim((string) ($data['seoTitle'] ?? ''));
        // 后台自定义 seo_title 已含站点名时，去掉重复追加的后缀
        $brandName = self::siteName();
        if ($brandName !== '' && mb_substr_count($title, $brandName) > 1) {
            $suffix = (string) ($cfg['title_sep'] ?? ' - ') . $brandName;
            while (mb_substr_count($title, $brandName) > 1 && mb_strpos($title, $suffix) !== false) {
                $pos = mb_strrpos($title, $suffix);
                $title = trim(mb_substr($title, 0, $pos) . mb_substr($title, $pos + mb_strlen($suffix)));
            }
        }
        if ($title === '') {
            if ($tpl === 'article' && !empty($row['title'])) {
                $title = $row['title'] . $cfg['title_sep'] . self::siteName();
            } elseif ($tpl === 'list' && !empty($cat['name'])) {
                $title = $cat['name'] . $cfg['title_sep'] . self::siteName();
            } elseif (!empty($cfg['home_title'])) {
                $title = (string) $cfg['home_title'];
            } else {
                $title = self::siteName() . ($page > 1 ? ' · 第 ' . $page . ' 页' : '');
            }
        }
        if ($page > 1 && mb_strpos($title, '第 ' . $page . ' 页') === false && $tpl !== 'article') {
            $title .= ' · 第 ' . $page . ' 页';
        }

        /* ---------- 描述 ---------- */
        $desc = trim((string) ($data['seoDesc'] ?? ''));
        if ($desc === '') {
            if ($tpl === 'article') {
                $desc = trim((string) ($row['summary'] ?? ''));
                if ($desc === '') {
                    $desc = self::plain((string) ($row['content'] ?? ''), 150);
                }
            } elseif ($tpl === 'page') {
                $desc = self::plain((string) ($row['content'] ?? ''), 150);
            } elseif ($tpl === 'list' && !empty($cat['seo_description'])) {
                $desc = (string) $cat['seo_description'];
            } elseif ($tpl === 'index') {
                $desc = trim((string) $cfg['home_desc']) !== ''
                    ? (string) $cfg['home_desc']
                    : (string) setting('site_description', '');
            }
        }

        /* ---------- 关键词 ---------- */
        $kw = trim((string) ($data['seoKeywords'] ?? ''));
        if ($kw === '') {
            if ($tpl === 'index') {
                $kw = trim((string) $cfg['home_kw']) !== '' ? (string) $cfg['home_kw'] : (string) setting('site_keywords', '');
            } elseif ($tpl === 'article') {
                $kw = trim((string) ($cat['name'] ?? ''));
                if ($kw === '') {
                    $kw = trim((string) setting('site_keywords', ''));
                }
            } elseif ($tpl === 'list') {
                $kw = trim((string) ($cat['seo_keywords'] ?? ''));
                if ($kw === '') {
                    $kw = trim((string) ($cat['name'] ?? ''));
                }
                if ($kw === '') {
                    $kw = trim((string) setting('site_keywords', ''));
                }
            } else {
                $kw = trim((string) setting('site_keywords', ''));
            }
        }

        /* ---------- robots ---------- */
        $robots = 'index,follow';
        if ($isSearch && ($cfg['noindex_search'] ?? '1') === '1') {
            $robots = 'noindex,follow';
        } elseif ($page > 1 && ($cfg['noindex_paged'] ?? '0') === '1' && $tpl !== 'article') {
            $robots = 'noindex,follow';
        }
        if (($cfg['sitemap_page'] ?? '1') === '0' && $path === 'sitemap') {
            $robots = 'noindex,follow';
        }

        /* ---------- canonical ---------- */
        $canonical = self::base() . '/' . $path;
        if ($path === '' ) {
            $canonical = self::base() . '/';
        }
        if ($isSearch) {
            $kwq = (string) ($_GET['kw'] ?? '');
            $canonical = self::base() . '/search' . ($kwq !== '' ? '?kw=' . rawurlencode($kwq) : '')
                . ($page > 1 ? (($kwq !== '' ? '&' : '?') . 'page=' . $page) : '');
        } elseif ($page > 1 && $tpl !== 'article') {
            // 分页页规范到它自己，和标题里的「第 N 页」保持一致
            $canonical .= '?page=' . $page;
        }

        /* ---------- OG / 结构化 ---------- */
        $img = '';
        if ($tpl === 'article') {
            $img = self::imageOf($row);
        } elseif (!empty($cat['cover'])) {
            $img = self::absUrl((string) $cat['cover']);
        } else {
            $logo = (string) setting('site_logo', '');
            $img  = $logo !== '' ? self::absUrl($logo) : '';
        }

        $head = '';

        // 标题
        if (preg_match('#<title[^>]*>.*?</title>#is', $html)) {
            $html = preg_replace('#<title[^>]*>.*?</title>#is', '<title>' . self::e($title) . '</title>', $html, 1);
        } else {
            $head .= '<title>' . self::e($title) . '</title>' . "\n";
        }

        if ($desc !== '') {
            $tag = '<meta name="description" content="' . self::e($desc) . '">';
            $head .= self::putMeta($html, 'name="description"', $tag) . "\n";
        }
        if ($kw !== '') {
            $head .= self::putMeta($html, 'name="keywords"', '<meta name="keywords" content="' . self::e($kw) . '">') . "\n";
        }

        if (($cfg['robots_meta'] ?? '1') === '1') {
            $head .= self::putMeta($html, 'name="robots"', '<meta name="robots" content="' . $robots . '">') . "\n";
        }
        if (($cfg['canonical'] ?? '1') === '1') {
            $head .= self::putLink($html, 'rel="canonical"', '<link rel="canonical" href="' . self::e($canonical) . '">') . "\n";
        }

        if (($cfg['og'] ?? '1') === '1') {
            // 先摘掉旧 OG / Twitter 标签，避免重复
            $html = preg_replace('#<meta\s+(?:property|name)="(?:og:|twitter:)[^"]*"[^>]*>\s*#i', '', $html);
            $ogType = $tpl === 'article' ? 'article' : 'website';
            $lines  = [
                '<meta property="og:type" content="' . $ogType . '">',
                '<meta property="og:site_name" content="' . self::e(self::siteName()) . '">',
                '<meta property="og:title" content="' . self::e($title) . '">',
                '<meta property="og:description" content="' . self::e(mb_substr($desc, 0, 160)) . '">',
                '<meta property="og:url" content="' . self::e($canonical) . '">',
            ];
            if ($img !== '') {
                $lines[] = '<meta property="og:image" content="' . self::e($img) . '">';
            }
            if ($tpl === 'article') {
                if (!empty($row['create_time'])) {
                    $lines[] = '<meta property="article:published_time" content="' . date('c', strtotime((string) $row['create_time'])) . '">';
                }
                if (!empty($row['update_time'])) {
                    $lines[] = '<meta property="article:modified_time" content="' . date('c', strtotime((string) $row['update_time'])) . '">';
                }
                if (!empty($cat['name'])) {
                    $lines[] = '<meta property="article:section" content="' . self::e((string) $cat['name']) . '">';
                }
            }
            $lines[] = '<meta name="twitter:card" content="' . ($img !== '' ? 'summary_large_image' : 'summary') . '">';
            $lines[] = '<meta name="twitter:title" content="' . self::e($title) . '">';
            $lines[] = '<meta name="twitter:description" content="' . self::e(mb_substr($desc, 0, 160)) . '">';
            if ($img !== '') {
                $lines[] = '<meta name="twitter:image" content="' . self::e($img) . '">';
            }
            $head .= implode("\n", $lines) . "\n";
        }

        /* ---------- JSON-LD ---------- */
        if (($cfg['jsonld'] ?? '1') === '1') {
            $ld = [];
            $ld[] = [
                '@context' => 'https://schema.org',
                '@type'    => 'WebSite',
                'name'     => self::siteName(),
                'url'      => self::base() . '/',
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => self::base() . '/search?kw={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ];
            $brand = (string) setting('site_name', '');
            $org = [
                '@context' => 'https://schema.org',
                '@type'    => 'Organization',
                'name'     => $brand,
                'url'      => self::base() . '/',
            ];
            $orgLogo = self::orgLogo();
            if ($orgLogo !== '') {
                $org['logo'] = $orgLogo;
            }
            $ld[] = $org;

            if ($tpl === 'article' && $row) {
                $ld[] = [
                    '@context'         => 'https://schema.org',
                    '@type'            => 'Article',
                    'headline'         => (string) ($row['title'] ?? ''),
                    'description'      => $desc,
                    'image'            => $img !== '' ? [$img] : [],
                    'datePublished'    => !empty($row['create_time']) ? date('c', strtotime((string) $row['create_time'])) : '',
                    'dateModified'     => !empty($row['update_time']) ? date('c', strtotime((string) $row['update_time'])) : '',
                    'author'           => ['@type' => 'Person', 'name' => (string) ($row['author'] ?: self::siteName())],
                    'publisher'        => $orgLogo !== ''
                        ? ['@type' => 'Organization', 'name' => self::siteName(), 'logo' => ['@type' => 'ImageObject', 'url' => $orgLogo]]
                        : ['@type' => 'Organization', 'name' => self::siteName()],
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonical],
                    'articleSection'   => (string) ($cat['name'] ?? ''),
                    'inLanguage'       => 'zh-CN',
                ];
            } elseif ($tpl === 'list') {
                $ld[] = [
                    '@context'    => 'https://schema.org',
                    '@type'       => 'CollectionPage',
                    'name'        => $title,
                    'description' => $desc,
                    'url'         => $canonical,
                ];
            }

            // 面包屑
            if (($cfg['breadcrumb'] ?? '1') === '1') {
                $crumbs = [['首页', self::base() . '/']];
                if ($tpl === 'article' && $cat) {
                    $crumbs[] = [(string) $cat['name'], self::catUrl($cat)];
                    $crumbs[] = [(string) ($row['title'] ?? ''), $canonical];
                } elseif ($tpl === 'list') {
                    $crumbs[] = [(string) ($cat['name'] ?? '列表'), $canonical];
                } elseif ($tpl === 'page') {
                    $crumbs[] = [(string) ($row['title'] ?? '单页'), $canonical];
                }
                if (count($crumbs) > 1) {
                    $items = [];
                    foreach ($crumbs as $i => $c) {
                        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]];
                    }
                    $ld[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
                }
            }

            $head .= '<script type="application/ld+json">'
                . json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        }

        // 统一插到 </head> 前
        if ($head !== '') {
            $html = preg_replace('#</head>#i', $head . '</head>', $html, 1);
        }

        /* ---------- 图片 alt / 懒加载 ---------- */
        if (($cfg['alt_fill'] ?? '1') === '1' || ($cfg['lazy'] ?? '1') === '1') {
            $fallback = '';
            if ($tpl === 'article') {
                $fallback = (string) ($row['title'] ?? '');
            } elseif (!empty($cat['name'])) {
                $fallback = (string) $cat['name'];
            }
            $prefix = trim((string) $cfg['alt_prefix']);
            $altOn  = ($cfg['alt_fill'] ?? '1') === '1';
            $lazyOn = ($cfg['lazy'] ?? '1') === '1';

            // 只给文章正文里的图片补 alt，站点 logo、导航、页脚、侧栏等一律不动。
            // 以正文 HTML 中的图片文件名为白名单，主题怎么换皮都能对准正文图。
            $isArticle   = $tpl === 'article';
            $contentImgs = [];
            if ($isArticle && $altOn) {
                $content = (string) ($row['content'] ?? '');
                if (preg_match_all('#<img\b[^>]*>#i', $content, $cm)) {
                    foreach ($cm[0] as $ctag) {
                        $cpath = '';
                        if (preg_match('#\bdata-src=["\']([^"\']+)#i', $ctag, $sm)) {
                            $cpath = $sm[1];
                        } elseif (preg_match('#\bsrc=["\']([^"\']+)#i', $ctag, $sm)) {
                            $cpath = $sm[1];
                        }
                        $name = strtolower(urldecode(basename((string) (parse_url($cpath, PHP_URL_PATH) ?: ''))));
                        if ($name !== '') {
                            $contentImgs[$name] = true;
                        }
                    }
                }
            }

            $html = preg_replace_callback('#<img\b[^>]*>#i', static function ($m) use ($altOn, $lazyOn, $fallback, $prefix, $isArticle, $contentImgs) {
                $tag = $m[0];
                $src = '';
                if (preg_match('#\bdata-src=["\']([^"\']+)#i', $tag, $sm)) {
                    $src = $sm[1];
                } elseif (preg_match('#\bsrc=["\']([^"\']+)#i', $tag, $sm)) {
                    $src = $sm[1];
                }
                $srcName = strtolower(urldecode(basename((string) (parse_url($src, PHP_URL_PATH) ?: ''))));
                $isContentImg = $isArticle && $srcName !== '' && isset($contentImgs[$srcName]);

                // 头像 / logo / 图标不动，避免破坏原有语义
                if (preg_match('#(logo|avatar|icon|emoji|qrcode)#i', $src)) {
                    return $tag;
                }
                if ($altOn && $isContentImg && (!preg_match('#\balt=#i', $tag) || preg_match('#\balt=["\']\s*["\']#i', $tag))) {
                    $alt = $fallback;
                    if ($alt === '') {
                        $base = basename(parse_url($src, PHP_URL_PATH) ?: '');
                        $alt  = $base !== '' ? preg_replace('#\.(jpg|jpeg|png|webp|gif|svg)$#i', '', $base) : '图片';
                        $alt  = str_replace(['-', '_'], ' ', $alt);
                    }
                    $alt = $prefix . $alt;
                    $alt = self::e(mb_substr($alt, 0, 80));
                    if (preg_match('#\balt=["\'][^"\']*["\']#i', $tag)) {
                        $tag = preg_replace('#\balt=["\'][^"\']*["\']#i', 'alt="' . $alt . '"', $tag, 1);
                    } else {
                        $tag = preg_replace('#<img#i', '<img alt="' . $alt . '"', $tag, 1);
                    }
                }
                if ($lazyOn) {
                    if (!preg_match('#\bloading=#i', $tag)) {
                        $tag = preg_replace('#<img#i', '<img loading="lazy"', $tag, 1);
                    }
                    if (!preg_match('#\bdecoding=#i', $tag)) {
                        $tag = preg_replace('#<img#i', '<img decoding="async"', $tag, 1);
                    }
                }
                return $tag;
            }, $html);
        }

        /* ---------- 面包屑（HTML，可选） ---------- */
        // 主题自己已有面包屑时不重复插（JSON-LD 里的 BreadcrumbList 仍然保留）
        $hasOwnCrumb = (bool) preg_match('#(class|aria-label|id)=["\'][^"\']*(crumb|breadcrumb|面包屑)#i', $html);
        if (($cfg['breadcrumb'] ?? '1') === '1' && !$hasOwnCrumb && in_array($tpl, ['article', 'list', 'page'], true)) {
            $crumbs = [['首页', self::base() . '/']];
            if ($tpl === 'article' && $cat) {
                $crumbs[] = [(string) $cat['name'], self::catUrl($cat)];
                $crumbs[] = [mb_substr((string) ($row['title'] ?? ''), 0, 24), ''];
            } elseif ($tpl === 'list') {
                $crumbs[] = [(string) ($cat['name'] ?? ''), ''];
            } elseif ($tpl === 'page') {
                $crumbs[] = [(string) ($row['title'] ?? ''), ''];
            }
            if (count($crumbs) > 1) {
                $bits = [];
                foreach ($crumbs as $i => $c) {
                    $txt = self::e($c[0]);
                    $bits[] = $c[1] !== ''
                        ? '<a href="' . self::e($c[1]) . '" style="color:inherit;text-decoration:none">' . $txt . '</a>'
                        : '<span>' . $txt . '</span>';
                }
                $bc = '<nav class="seo-crumb" aria-label="面包屑" style="max-width:1200px;margin:0 auto;'
                    . 'padding:10px 20px 0;font-size:13px;color:#8a8f98;display:flex;gap:8px;flex-wrap:wrap;align-items:center">'
                    . implode('<span style="opacity:.45">/</span>', $bits) . '</nav>';
                if (preg_match('#</header>#i', $html)) {
                    $html = preg_replace('#</header>#i', '</header>' . $bc, $html, 1);
                } elseif (preg_match('#<body[^>]*>#i', $html)) {
                    $html = preg_replace('#<body[^>]*>#i', '$0' . $bc, $html, 1);
                }
            }
        }

        /* ---------- 相关阅读 ---------- */
        if (($cfg['related'] ?? '1') === '1' && $tpl === 'article' && !empty($row['id'])) {
            $num  = max(3, min(12, (int) $cfg['related_num']));
            $rel  = self::related((int) $row['id'], (int) ($row['category_id'] ?? 0), $num);
            if ($rel) {
                $items = '';
                foreach ($rel as $r) {
                    $items .= '<li style="padding:8px 0;border-bottom:1px dashed rgba(128,128,128,.25)">'
                        . '<a href="' . self::e(self::artUrl($r)) . '" style="color:inherit;text-decoration:none">'
                        . self::e((string) $r['title']) . '</a></li>';
                }
                $block = '<section class="seo-related" style="max-width:1200px;margin:36px auto;padding:20px 22px;'
                    . 'border:1px solid rgba(128,128,128,.28);border-radius:10px;color:inherit">'
                    . '<h3 style="margin:0 0 10px;font-size:16px;color:inherit">相关阅读</h3>'
                    . '<ul style="list-style:none;margin:0;padding:0;font-size:14px">' . $items . '</ul></section>';
                if (preg_match('#</article>#i', $html)) {
                    $html = preg_replace('#</article>#i', $block . '</article>', $html, 1);
                } elseif (preg_match('#<footer#i', $html)) {
                    $html = preg_replace('#<footer#i', $block . '<footer', $html, 1);
                } else {
                    $html = str_replace('</body>', $block . '</body>', $html);
                }
            }
        }

        /* ---------- 关键词自动内链：交给主题数据钩子，只处理正文 ---------- */
        // 旧版在这里对整个 $html 做替换，会把 <title>、面包屑、摘要、H1 一起加上链接。
        // 现在由 hook/filter_theme_data.php 在渲染前只改 $row['content']。

        return $html;
    }

    /**
     * 主题渲染前的数据过滤：只对文章正文做关键词内链。
     * 主题可能把正文输出到 <title>、面包屑、摘要等位置，直接改整页 HTML 必然误伤。
     */
    public static function filterThemeData(array $data): array
    {
        $cfg = self::cfg();
        $tpl = (string) ($data['__tpl'] ?? '');
        if (($cfg['enabled'] ?? '1') !== '1' || ($cfg['kw_link'] ?? '1') !== '1' || $tpl !== 'article') {
            return $data;
        }
        if (empty($data['row']) || !is_array($data['row']) || empty($data['row']['content'])) {
            return $data;
        }

        $max = max(1, (int) ($cfg['kw_max'] ?? 3));
        $data['row']['content'] = self::autoLink((string) $data['row']['content'], $max);
        return $data;
    }

    public static function related(int $id, int $catId, int $num = 6): array
    {
        try {
            $rows = Db::name('article')->where('status', 1)->where('id', '<>', $id)
                ->where('category_id', $catId)->order('id desc')->limit($num)
                ->field('id,title,summary,cover,category_id,update_time,create_time')->select()->toArray();
            if (count($rows) < $num) {
                $more = Db::name('article')->where('status', 1)->where('id', '<>', $id)
                    ->where('category_id', '<>', $catId)->order('id desc')->limit($num - count($rows))
                    ->field('id,title,summary,cover,category_id,update_time,create_time')->select()->toArray();
                $rows = array_merge($rows, $more);
            }
            return $rows;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** 只在正文文本节点里替换关键词，跳过链接、代码、标题和语义外壳 */
    public static function autoLink(string $html, int $max = 3): string
    {
        $kws = self::keywords();
        if (!$kws) {
            return $html;
        }

        $parts = preg_split('#(<[^>]+>)#', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (!is_array($parts)) {
            return $html;
        }

        $skipTags = 'a|script|style|h1|h2|h3|h4|h5|h6|code|pre|kbd|samp|textarea|button|select|option|header|nav|aside|footer|figcaption|time';
        $skip = 0;         // 在 a / script / h1-h6 / code / header 等标签里
        $linked = [];      // 已用过的关键词
        $count = 0;
        $byKw = [];
        foreach ($kws as $k) {
            $kw = trim((string) $k['keyword']);
            if ($kw === '') {
                continue;
            }
            $byKw[mb_strtolower($kw)] = ['kw' => $kw, 'url' => self::absUrl((string) $k['url']), 'row' => $k];
        }

        foreach ($parts as $i => $p) {
            if ($p === '') {
                continue;
            }
            if ($p[0] === '<') {
                if (preg_match('#^<(' . $skipTags . ')\b#i', $p) && !preg_match('#/\s*>$#', $p)) {
                    $skip++;
                } elseif (preg_match('#^</(' . $skipTags . ')\b#i', $p)) {
                    $skip = max(0, $skip - 1);
                }
                continue;
            }
            if ($skip > 0 || $count >= $max) {
                continue;
            }
            foreach ($byKw as $lk => $item) {
                if (isset($linked[$lk])) {
                    continue;
                }
                $kw = $item['kw'];
                $pos = mb_stripos($p, $kw);
                if ($pos === false) {
                    continue;
                }
                $p = mb_substr($p, 0, $pos) . '<a href="' . self::e($item['url']) . '" target="_blank" rel="noopener" '
                    . 'style="color:inherit;text-decoration:underline;text-underline-offset:2px">'
                    . self::e($kw) . '</a>' . mb_substr($p, $pos + mb_strlen($kw));
                $parts[$i] = $p;
                $linked[$lk] = true;
                $count++;
                try {
                    Db::name(self::T_KW)->where('id', (int) $item['row']['id'])->inc('hits')->update();
                } catch (\Throwable $e) {
                }
                break;
            }
            if ($count >= $max) {
                continue;
            }
        }

        return implode('', $parts);
    }

    /* ==================== 体检 ==================== */

    public static function check(): array
    {
        $art   = self::articles(0);
        $cats  = self::cats();
        $pages = self::pages();
        $issues = [];

        $noDesc = $shortTitle = $longTitle = $noCover = $thin = $noImgAlt = [];
        $titles = [];

        foreach ($art as $r) {
            $t = trim((string) $r['title']);
            $titles[$t][] = (int) $r['id'];
            $d = trim((string) $r['seo_description']);
            if ($d === '' || mb_strlen($d) < 20) {
                $noDesc[] = ['id' => (int) $r['id'], 'title' => $t];
            }
            if (mb_strlen($t) < 8) {
                $shortTitle[] = ['id' => (int) $r['id'], 'title' => $t];
            }
            if (mb_strlen($t) > 40) {
                $longTitle[] = ['id' => (int) $r['id'], 'title' => $t];
            }
            if ((string) $r['cover'] === '') {
                $noCover[] = ['id' => (int) $r['id'], 'title' => $t];
            }
            if (mb_strlen(self::plain((string) $r['content'])) < 300) {
                $thin[] = ['id' => (int) $r['id'], 'title' => $t];
            }
            if (preg_match_all('#<img\b[^>]*>#i', (string) $r['content'], $m)) {
                foreach ($m[0] as $tag) {
                    if (!preg_match('#\balt=["\'][^"\']{2,}#i', $tag)) {
                        $noImgAlt[] = ['id' => (int) $r['id'], 'title' => $t];
                        break;
                    }
                }
            }
        }

        $dupTitle = [];
        foreach ($titles as $t => $ids) {
            if (count($ids) > 1) {
                $dupTitle[] = ['title' => $t, 'ids' => $ids];
            }
        }

        $catNoDesc = [];
        foreach ($cats as $c) {
            if (trim((string) $c['seo_description']) === '') {
                $catNoDesc[] = ['id' => (int) $c['id'], 'title' => (string) $c['name']];
            }
        }

        $pageNoDesc = [];
        foreach ($pages as $p) {
            if (trim((string) $p['seo_description']) === '') {
                $pageNoDesc[] = ['id' => (int) $p['id'], 'title' => (string) $p['title']];
            }
        }

        $issues[] = ['key' => 'no_desc', 'label' => '文章缺 SEO 描述', 'count' => count($noDesc), 'items' => array_slice($noDesc, 0, 10), 'fix' => 'desc', 'tip' => '描述会显示在搜索结果里，建议 60~150 字'];
        $issues[] = ['key' => 'long_title', 'label' => '标题超过 40 字', 'count' => count($longTitle), 'items' => array_slice($longTitle, 0, 10), 'tip' => '搜索结果的标题一般只显示 30 字左右'];
        $issues[] = ['key' => 'short_title', 'label' => '标题少于 8 字', 'count' => count($shortTitle), 'items' => array_slice($shortTitle, 0, 10), 'tip' => '太短不利于匹配长尾词'];
        $issues[] = ['key' => 'dup_title', 'label' => '重复标题', 'count' => count($dupTitle), 'items' => array_slice($dupTitle, 0, 10), 'tip' => '重复标题会互相抢排名'];
        $issues[] = ['key' => 'no_cover', 'label' => '文章没有封面图', 'count' => count($noCover), 'items' => array_slice($noCover, 0, 10), 'tip' => '封面会作为分享缩略图和 sitemap 图片'];
        $issues[] = ['key' => 'thin', 'label' => '正文少于 300 字', 'count' => count($thin), 'items' => array_slice($thin, 0, 10), 'tip' => '内容太薄，收录和排名都吃亏'];
        $issues[] = ['key' => 'img_alt', 'label' => '正文图片缺 alt', 'count' => count($noImgAlt), 'items' => array_slice($noImgAlt, 0, 10), 'fix' => 'alt', 'tip' => '插件会在前台自动补 alt，但最好在后台写准'];
        $issues[] = ['key' => 'cat_desc', 'label' => '栏目缺描述', 'count' => count($catNoDesc), 'items' => array_slice($catNoDesc, 0, 10), 'tip' => '栏目页描述默认取站点描述，容易被判重复'];
        $issues[] = ['key' => 'page_desc', 'label' => '单页缺描述', 'count' => count($pageNoDesc), 'items' => array_slice($pageNoDesc, 0, 10), 'tip' => '关于我们、联系我们这类页面也要描述'];

        return [
            'issues'  => $issues,
            'score'   => self::score($issues, count($art)),
            'articles' => count($art),
            'cats'     => count($cats),
            'pages'    => count($pages),
        ];
    }

    public static function score(array $issues, int $articles): int
    {
        if ($articles === 0) {
            return 100;
        }
        $deduct = 0;
        foreach ($issues as $i) {
            $rate = min(1, $i['count'] / max(1, $articles));
            $w    = [
                'no_desc' => 30, 'long_title' => 10, 'short_title' => 6, 'dup_title' => 12,
                'no_cover' => 10, 'thin' => 12, 'img_alt' => 10, 'cat_desc' => 6, 'page_desc' => 4,
            ][$i['key']] ?? 5;
            $deduct += (int) round($rate * $w);
        }
        return max(0, min(100, 100 - $deduct));
    }

    /** 一键用摘要/正文补 seo_description */
    public static function fillDescriptions(): int
    {
        $n = 0;
        foreach (self::articles(0) as $r) {
            if (trim((string) $r['seo_description']) !== '') {
                continue;
            }
            $d = trim((string) $r['summary']);
            if ($d === '') {
                $d = self::plain((string) $r['content'], 130);
            }
            if ($d === '') {
                continue;
            }
            try {
                Db::name('article')->where('id', (int) $r['id'])->update(['seo_description' => mb_substr($d, 0, 240)]);
                $n++;
            } catch (\Throwable $e) {
            }
        }
        self::clearCache();
        return $n;
    }

    /* ==================== 小工具 ==================== */

    public static function path(): string
    {
        try {
            $p = (string) request()->pathinfo();
        } catch (\Throwable $e) {
            $p = trim((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/');
        }
        return trim($p, '/');
    }

    public static function plain(string $html, int $len = 0): string
    {
        $t = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', ' ', $html) ?? $html;
        $t = strip_tags((string) $t);
        $t = html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $t = preg_replace('#[\s\x{00A0}]+#u', ' ', $t) ?? $t;
        $t = trim($t);
        return $len > 0 ? mb_substr($t, 0, $len) : $t;
    }

    public static function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function x(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** 替换已有 meta 或返回待插入片段 */
    private static function putMeta(string &$html, string $needle, string $tag): string
    {
        if (preg_match('#<meta\s+[^>]*' . preg_quote($needle, '#') . '[^>]*>#i', $html)) {
            $html = preg_replace('#<meta\s+[^>]*' . preg_quote($needle, '#') . '[^>]*>#i', $tag, $html, 1);
            return '';
        }
        return $tag;
    }

    private static function putLink(string &$html, string $needle, string $tag): string
    {
        if (preg_match('#<link\s+[^>]*' . preg_quote($needle, '#') . '[^>]*>#i', $html)) {
            $html = preg_replace('#<link\s+[^>]*' . preg_quote($needle, '#') . '[^>]*>#i', $tag, $html, 1);
            return '';
        }
        return $tag;
    }
}
