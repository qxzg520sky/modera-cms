<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\service\View;
use think\facade\Db;

class Index extends BaseController
{
    /**
     * 按当前语言把字段值替换成对应语言（插件未启用/没填时自动回落中文）
     */
    private function langify(array $rows, array $fields): array
    {
        foreach ($rows as &$row) {
            if (!is_array($row)) {
                continue;
            }
            foreach ($fields as $field) {
                if (array_key_exists($field, $row)) {
                    $row[$field] = ml($row, $field);
                }
            }
        }
        unset($row);
        return $rows;
    }

    /** 导航栏目树（顶级栏目带 children），已按当前语言处理 */
    private function nav(): array
    {
        $cats = Db::name('category')
            ->where('status', 1)
            ->where('type', '<>', 'link')
            ->order('sort asc, id asc')
            ->select()
            ->toArray();

        $cats = $this->langify($cats, ['name', 'seo_description', 'seo_title', 'seo_keywords']);

        $byId = [];
        foreach ($cats as $c) {
            $c['children'] = [];
            $byId[(int) $c['id']] = $c;
        }

        // 子栏目挂到父栏目下；父栏目不可用时自己升为顶级，避免丢链接
        foreach (array_keys($byId) as $id) {
            $pid = (int) $byId[$id]['pid'];
            if ($pid > 0 && isset($byId[$pid])) {
                $byId[$pid]['children'][] = $byId[$id];
            } elseif ($pid > 0) {
                $byId[$id]['pid'] = 0;
            }
        }

        $tree = [];
        foreach ($byId as $c) {
            if ((int) $c['pid'] === 0) {
                $tree[] = $c;
            }
        }
        return $tree;
    }

    public function index()
    {
        // 老主题沿用：首页固定 6 条，包含置顶
        $articles = Db::name('article')
            ->where('status', 1)
            ->order('is_top desc, id desc')
            ->limit(6)
            ->select()
            ->toArray();
        $articles = $this->langify($articles, ['title', 'summary', 'content', 'seo_title', 'seo_keywords', 'seo_description']);

        // 新变量：需要首页分页/置顶区的主题使用，老主题忽略也不受影响
        $page = max(1, (int) $this->request->get('page', 1));
        $size = (int) setting('article_page_size', 10);
        $size = $size > 0 ? $size : 10;

        // 首页排序：按兴趣 / 最新 / 热门 / 关注，档位统一交给 FeedSort 判断
        // （没装千人千面时没有「按兴趣」，自动落到「最新」；最新按发布时间，不看 id）
        $feedSort = function_exists('feed_sort_current') ? feed_sort_current() : 'new';
        if (!in_array($feedSort, ['pz', 'new', 'hot', 'follow'], true)) {
            $feedSort = 'new';
        }
        $sortOrder = $feedSort === 'hot' ? 'views desc, id desc' : 'create_time desc, id desc';
        // 翻页、排序条都沿用当前档位，避免第 2 页跳回默认档
        $sortQuery = ['pz' => '', 'new' => '?feed=new', 'hot' => '?sort=hot', 'follow' => '?sort=follow'][$feedSort];
        $sort      = $feedSort === 'hot' ? 'hot' : 'new';   // 兼容仍读 $sort 的老主题

        $homeBuild = static fn () => Db::name('article')->where('status', 1)->where('is_top', 0);
        $total = (int) $homeBuild()->count();
        $homeArticles = $homeBuild()->order($sortOrder)->page($page, $size)->select()->toArray();
        $homeArticles = $this->langify($homeArticles, ['title', 'summary', 'content', 'seo_title', 'seo_keywords', 'seo_description']);
        // 关注排序：会员关注了谁的作者，谁的文章先出来（插件不参与，核心自己算）
        $homeArticles = $this->applyFollow($homeArticles);
        $sticky = Db::name('article')->where('status', 1)->where('is_top', 1)
            ->order('id desc')->limit(5)->select()->toArray();
        $sticky = $this->langify($sticky, ['title', 'summary', 'content']);

        $pages = Db::name('page')->where('status', 1)->select()->toArray();
        $pages = $this->langify($pages, ['title', 'content']);

        return View::theme('index', [
            'nav'          => $this->nav(),
            'articles'     => $articles,
            'homeArticles' => $homeArticles,
            'sticky'       => $sticky,
            'page'         => $page,
            'size'         => $size,
            'total'        => $total,
            'pagerBase'    => lang_path('/') . $sortQuery,
            'sort'         => $sort,
            'sortKey'      => $feedSort,
            'sortQuery'    => $sortQuery,
            'sortUrls'     => [
                'pz'     => lang_path('/'),
                'new'    => lang_path('/') . '?feed=new',
                'hot'    => lang_path('/') . '?sort=hot',
                'follow' => lang_path('/') . '?sort=follow',
            ],
            'pages'        => $pages,
            'seoTitle'     => setting('site_name', '企业网站'),
            'seoKeywords'  => setting('site_keywords', ''),
            'seoDesc'      => setting('site_description', ''),
        ]);
    }

    /**
     * RSS 2.0 订阅源：/feed、/feed.xml、/rss、/rss.xml 都走这里
     */
    public function feed()
    {
        \app\service\SchemaService::ensure();
        $xml = \app\service\RssService::xml();
        return response($xml, 200, [
            'Content-Type'  => 'application/rss+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    public function lists(string $slug = '')
    {
        \app\service\SchemaService::ensure();
        $cat = Db::name('category')->where('slug', $slug)->where('status', 1)->find();
        if (!$cat) {
            return redirect(lang_path('/'));
        }
        $cat = $this->langify([$cat], ['name', 'seo_title', 'seo_keywords', 'seo_description'])[0];

        $page = max(1, (int) $this->request->get('page', 1));
        $size = (int) setting('article_page_size', 10);
        $size = $size > 0 ? $size : 10;

        // 父栏目自动聚合子栏目文章
        $catIds = array_merge([(int) $cat['id']], array_map('intval', Db::name('category')->where('pid', $cat['id'])->column('id')));
        $catIds = array_values(array_unique(array_filter($catIds)));
        $idsSql = implode(',', $catIds);
        $p = (string) config('database.connections.mysql.prefix');
        // 多栏目：主栏目和透视表里的副栏目都要算进来
        $build  = static fn () => Db::name('article')->where('status', 1)
            ->whereRaw("(`category_id` IN ({$idsSql}) OR `id` IN (SELECT `article_id` FROM `{$p}article_category` WHERE `category_id` IN ({$idsSql})))");
        $total  = (int) $build()->count();
        $listOrder = function_exists('feed_sort_order') ? feed_sort_order('is_top desc, id desc') : 'is_top desc, id desc';
        $rows   = $build()->order($listOrder)->page($page, $size)->select()->toArray();
        $rows   = $this->langify($rows, ['title', 'summary', 'content']);
        $rows   = $this->applyFollow($rows);

        // 同级栏目切换条：当前栏目所在的那一组（父栏目 + 它的子栏目），只有一个栏目时不显示
        $rootId = (int) $cat['pid'];
        if ($rootId > 0) {
            $root = Db::name('category')->where('id', $rootId)->find();
            $root = $root ? $this->langify([$root], ['name'])[0] : $cat;
        } else {
            $root = $cat;
        }
        $subNav = [];
        if ($root) {
            $subNav[] = ['id' => (int) $root['id'], 'name' => $root['name'], 'slug' => $root['slug']];
            $kids     = Db::name('category')->where('pid', $root['id'])->where('status', 1)->order('sort asc, id asc')->select()->toArray();
            $kids     = $this->langify($kids, ['name']);
            foreach ($kids as $k) {
                $subNav[] = ['id' => (int) $k['id'], 'name' => $k['name'], 'slug' => $k['slug']];
            }
        }
        if (count($subNav) < 2) {
            $subNav = [];
        }

        return View::theme('list', [
            'nav'         => $this->nav(),
            'cat'         => $cat,
            'subNav'      => $subNav,
            'articles'    => $rows,
            'total'       => $total,
            'pager'       => pager_html($page, $total, $size, lang_path('/' . permalink_prefix('cat') . '/' . $slug)),
            'seoTitle'    => seo_page_title(($cat['seo_title'] ?: $cat['name']) . ' - ' . setting('site_name', '')),
            'seoKeywords' => $cat['seo_keywords'],
            'seoDesc'     => $cat['seo_description'],
        ]);
    }

    public function show($key = 0)
    {
        \app\service\SchemaService::ensure();
        $key = trim((string) $key);

        // slug 与数字 id 都是规范地址：填了 slug 的文章直接渲染 /a/{slug}，
        // 不再 301 退化成 /a/{id}，保留关键词与可读性；旧 /a/{id} 继续可用。
        if ($key !== '' && !ctype_digit($key)) {
            $row = Db::name('article')->where('slug', $key)->where('status', 1)->find();
        } else {
            $id  = (int) $key;
            $row = Db::name('article')->where('id', $id)->where('status', 1)->find();
        }
        if (!$row) {
            return redirect(lang_path('/'));
        }
        $id = (int) $row['id'];
        Db::name('article')->where('id', $id)->inc('views')->update();
        $row = $this->langify([$row], ['title', 'summary', 'content', 'seo_title', 'seo_keywords', 'seo_description'])[0];

        $cat  = Db::name('category')->where('id', $row['category_id'])->find();
        $cat  = $cat ? $this->langify([$cat], ['name'])[0] : null;
        $prev = Db::name('article')->where('status', 1)->where('id', '<', $id)->order('id desc')->find();
        $next = Db::name('article')->where('status', 1)->where('id', '>', $id)->order('id asc')->find();
        $prev = $prev ? $this->langify([$prev], ['title'])[0] : null;
        $next = $next ? $this->langify([$next], ['title'])[0] : null;

        // 相关阅读：优先同栏目（含副栏目），最多 4 篇；栏目文章不足时用最新文章补齐
        $relRows = [];
        $relCatIds = array_unique(array_filter(array_merge(
            [(int) ($row['category_id'] ?? 0)],
            array_map('intval', Db::name('article_category')->where('article_id', $id)->column('category_id'))
        )));
        if ($relCatIds) {
            $relIdsSql = implode(',', $relCatIds);
            $p = (string) config('database.connections.mysql.prefix');
            $relRows = Db::name('article')->where('status', 1)
                ->where('id', '<>', $id)
                ->whereRaw("(`category_id` IN ({$relIdsSql}) OR `id` IN (SELECT `article_id` FROM `{$p}article_category` WHERE `category_id` IN ({$relIdsSql})))")
                ->order('is_top desc, id desc')->limit(4)->select()->toArray();
        }
        if (count($relRows) < 4) {
            $more = Db::name('article')->where('status', 1)
                ->where('id', '<>', $id)
                ->order('id desc')->limit(4)->select()->toArray();
            $have = array_column($relRows, 'id');
            foreach ($more as $mRow) {
                if (!in_array($mRow['id'], $have, true)) {
                    $relRows[] = $mRow;
                }
                if (count($relRows) >= 4) {
                    break;
                }
            }
        }
        $relRows = $this->langify($relRows, ['title', 'summary', 'content']);

        // 评论区在渲染前交给模板，模板自己决定挂在哪里；老主题不输出时下面再兜底。
        // 只生成一次，兜底注入复用同一段 HTML，避免评论查询整段跑两遍。
        $comments = \app\service\CommentService::section((int) $row['id'], (int) ($row['allow_comment'] ?? 1), $row);

        $html = View::theme('article', [
            'nav'         => $this->nav(),
            'row'         => $row,
            'cat'         => $cat,
            'prev'        => $prev,
            'next'        => $next,
            'relRows'     => $relRows,
            'comments'    => $comments,
            'seoTitle'    => seo_page_title(($row['seo_title'] ?: $row['title']) . ' - ' . setting('site_name', '')),
            'seoKeywords' => $row['seo_keywords'],
            'seoDesc'     => $row['seo_description'] ?: $row['summary'],
        ]);

        // 评论区统一由模板钩子输出；老主题没钩子时这里兜底注入，避免重复
        if ($comments !== '' && is_string($html) && strpos($html, '<!--modera-comments-section-->') === false) {
            // 优先插在页脚前，评论区跟着文章内容；不同主题页脚标签不统一，逐个探测
            // 优先用语义化 <footer>；没有再用常见页脚 div（取第一个，避免命中页脚内部子块）
            $footerPos = stripos($html, '<footer');
            if ($footerPos === false && preg_match('/<div[^>]+class="[^"]*(?:footer|site-footer|xt-ft)[^"]*"[^>]*>/i', $html, $m, PREG_OFFSET_CAPTURE)) {
                $footerPos = (int) $m[0][1];
            }
            if ($footerPos === false) {
                $footerPos = stripos($html, '</body>');
            }
            $html = $footerPos !== false ? substr($html, 0, $footerPos) . $comments . substr($html, $footerPos) : $html . $comments;
        }

        return $html;
    }

    /** 老文章前缀（默认 /a/）301 到当前前缀，保留 slug / id 两种老地址 */
    public function legacyPost(string $key = '')
    {
        $key = trim((string) $key);
        $id  = ctype_digit($key) ? (int) $key : 0;

        if ($id === 0 && $key !== '') {
            $row = Db::name('article')->where('slug', $key)->where('status', 1)->find();
            if ($row) {
                return redirect(lang_path('/' . permalink_prefix('post') . '/' . rawurlencode((string) $row['slug'])) . $this->legacyQuery(), 301);
            }
        }
        if ($id === 0) {
            return redirect(lang_path('/'));
        }
        return redirect(lang_path('/' . permalink_prefix('post') . '/' . $id) . $this->legacyQuery(), 301);
    }

    /** 老栏目前缀（默认 /c/）301 到当前前缀 */
    public function legacyCat(string $slug = '')
    {
        $url = lang_path('/' . permalink_prefix('cat') . '/' . $slug);
        return redirect($url . $this->legacyQuery(), 301);
    }

    /** 老单页前缀（默认 /p/）301 到当前前缀 */
    public function legacyPage(string $slug = '')
    {
        $url = lang_path('/' . permalink_prefix('page') . '/' . rawurlencode($slug));
        return redirect($url . $this->legacyQuery(), 301);
    }

    /** 301 时只保留分页等业务参数，剔除框架内部参数 s，避免 ?s=/category/build&s=... 反复叠加 */
    private function legacyQuery(): string
    {
        $query = [];
        $raw   = (string) ($_SERVER['QUERY_STRING'] ?? '');
        if ($raw !== '') {
            parse_str($raw, $parsed);
            if (is_array($parsed)) {
                $query = $parsed;
            }
        }
        unset($query['s'], $query['S']);
        foreach ($query as $k => $v) {
            if (str_starts_with((string) $k, 's/')) {
                unset($query[$k]);
            }
        }
        $qs = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        return $qs === '' ? '' : '?' . $qs;
    }

    public function page(string $slug = '')
    {
        return $this->renderPage($slug);
    }

    /** 单页的伪静态地址：/movie.html（与 /p/movie 内容一致） */
    public function pageHtml(string $slug = '')
    {
        return $this->renderPage($slug);
    }

    /** /movie、/movie.html 这类按 slug 直接注册的地址：从当前路径反推 slug */
    public function pageAlias()
    {
        $path = trim((string) $this->request->pathinfo(), '/');
        $path = preg_replace('/\.html$/i', '', $path);
        return $this->renderPage($path);
    }

    private function renderPage(string $slug)
    {
        $row = Db::name('page')->where('slug', $slug)->where('status', 1)->find();
        if (!$row) {
            return redirect(lang_path('/'));
        }
        $row = $this->langify([$row], ['title', 'content', 'seo_title', 'seo_keywords', 'seo_description'])[0];

        return View::theme($this->pageTemplate((string) ($row['template'] ?? '')), [
            'nav'         => $this->nav(),
            'row'         => $row,
            'seoTitle'    => seo_page_title(($row['seo_title'] ?: $row['title']) . ' - ' . setting('site_name', '')),
            'seoKeywords' => $row['seo_keywords'],
            'seoDesc'     => $row['seo_description'],
        ]);
    }

    /** 单页模板：空 = page.php；填 movie = page-movie.php；文件不存在时回落 page.php */
    private function pageTemplate(string $raw): string
    {
        $raw = preg_replace('/\.php$/i', '', trim($raw));
        $raw = preg_replace('/[^a-z0-9\-_]/i', '', $raw);

        if ($raw === '' || $raw === 'page') {
            return 'page';
        }

        $theme  = \app\service\ThemeManager::current();
        $bases  = [$raw];
        if (!str_starts_with($raw, 'page-')) {
            $bases[] = 'page-' . $raw;
        }

        $mobile = function_exists('is_mobile') && is_mobile() && setting('mobile_enable', '1') === '1';

        foreach ($bases as $base) {
            $hasPc = is_file(root_path() . 'themes/' . $theme . '/' . $base . '.php')
                || is_file(root_path() . 'themes/default/' . $base . '.php');
            if ($hasPc || ($mobile && is_file(root_path() . 'themes/' . $theme . '/mobile/' . $base . '.php'))) {
                return $base;
            }
        }

        return 'page';
    }

    /**
     * 搜索结果的命中片段：优先摘要，其次正文；正文命中时截取关键词附近的内容。
     */
    private function searchExcerpt(array $row, string $kw): string
    {
        $summary = trim(preg_replace('/\s+/u', ' ', strip_tags((string) ($row['summary'] ?? ''))) ?? '');
        if ($summary !== '' && mb_stripos($summary, $kw) !== false) {
            return mb_substr($summary, 0, 120);
        }

        $content = html_entity_decode(strip_tags((string) ($row['content'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $content = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $content) ?? '');
        $pos     = $content !== '' ? mb_stripos($content, $kw) : false;

        if ($pos === false) {
            $text = $summary !== '' ? $summary : $content;
            return mb_substr($text, 0, 120);
        }

        $start   = max(0, $pos - 45);
        $snippet = mb_substr($content, $start, 130);
        if ($start > 0) {
            $snippet = '…' . $snippet;
        }
        if (mb_strlen($content) > $start + 130) {
            $snippet .= '…';
        }
        return $snippet;
    }

    /** 关注排序：列表里把我关注的作者的文章提到前面（其他排序档原样返回） */
    private function applyFollow(array $rows): array
    {
        try {
            if (count($rows) < 2) {
                return $rows;
            }
            if (\app\service\FeedSort::current() !== 'follow') {
                return $rows;
            }
            return \app\service\FeedSort::followRank($rows);
        } catch (\Throwable $e) {
            return $rows;
        }
    }

    public function search()
    {
        $kw   = trim((string) $this->request->get('kw', ''));
        $page = max(1, (int) $this->request->get('page', 1));
        $size = 10;

        $like  = '%' . $kw . '%';
        $hidden = [];
        if (class_exists('\plugins\member\service\Member') && !\plugins\member\service\Member::currentMember()) {
            $hidden = \plugins\member\service\Member::hiddenArticleIds();
        }
        $build = static function () use ($kw, $like, $hidden) {
            $q = Db::name('article')->where('status', 1);
            if ($hidden) {
                $q->whereNotIn('id', $hidden);
            }
            if ($kw !== '') {
                // 标题、摘要、正文都查；正文命中后列表里会替换成命中片段
                $q->where(function ($sub) use ($like) {
                    $sub->whereLike('title', $like)
                        ->whereOr('summary', 'like', $like)
                        ->whereOr('content', 'like', $like);
                });
            }
            return $q;
        };
        $total = $kw === '' ? 0 : (int) $build()->count();
        $sOrder = function_exists('feed_sort_order') ? feed_sort_order('id desc') : 'id desc';
        $rows  = $kw === '' ? [] : $build()->order($sOrder)->page($page, $size)->select()->toArray();
        $rows  = $this->langify($rows, ['title', 'summary', 'content']);
        $rows  = $this->applyFollow($rows);
        foreach ($rows as &$row) {
            if ($kw !== '') {
                $row['summary'] = $this->searchExcerpt($row, $kw);
            }
        }
        unset($row);

        return View::theme('list', [
            'nav'         => $this->nav(),
            'subNav'      => [],
            'cat'         => ['name' => lang('搜索') . '：' . $kw, 'slug' => '', 'seo_title' => '', 'seo_keywords' => '', 'seo_description' => ''],
            'articles'    => $rows,
            'total'       => $total,
            'pager'       => $kw === '' ? '' : pager_html($page, $total, $size, lang_path('/search?kw=' . urlencode($kw))),
            'seoTitle'    => seo_page_title(lang('搜索') . ' - ' . setting('site_name', '')),
            'seoKeywords' => $kw,
            'seoDesc'     => '',
        ]);
    }

    /** 输出当前主题内的静态文件：/theme/style.css、/theme/assets/classic/xxx.jpg */
    public function asset(string $file = '')
    {
        $file = ltrim(str_replace('\\', '/', $file), '/');
        if ($file === '' || strpos($file, '..') !== false) {
            return response('', 404);
        }
        // 兼容旧页面缓存里的 cover-1.jpg / cover_1.jpg，统一映射到 cover1.jpg
        $file = preg_replace('/^cover[-_](\d+)\.(jpg|jpeg|png)$/i', 'cover$1.$2', $file);
        if (!preg_match('#^[\w\-\./]+\.(css|js|png|jpg|jpeg|gif|svg|webp)$#i', $file)) {
            return response('', 404);
        }
        $theme = \app\service\ThemeManager::current();
        // 模板文件回退到 default 时，/theme/style.css 等资源也要从 default 取，
        // 否则会出现「默认模板的 HTML + 当前主题缺失的 CSS」导致整页裸 HTML。
        $candidates = [$theme];
        $renderTheme = (string) (\app\service\View::$context['theme'] ?? '');
        if ($renderTheme !== '' && !in_array($renderTheme, $candidates, true)) {
            $candidates[] = $renderTheme;
        }
        if (!in_array('default', $candidates, true)) {
            $candidates[] = 'default';
        }

        $path = '';
        $usedTheme = $theme;
        foreach ($candidates as $candidate) {
            $base = realpath(root_path() . 'themes/' . $candidate);
            if ($base === false) {
                continue;
            }
            $hit = realpath($base . '/' . $file);
            if ($this->request->get('m')) {
                $mPath = realpath($base . '/mobile/' . $file);
                if ($mPath !== false && strpos($mPath, $base . DIRECTORY_SEPARATOR) === 0 && is_file($mPath)) {
                    $hit = $mPath;
                }
            }
            if ($hit !== false && strpos($hit, $base . DIRECTORY_SEPARATOR) === 0 && is_file($hit)) {
                $path = $hit;
                $usedTheme = $candidate;
                break;
            }
        }
        if ($path === '') {
            return response('', 404);
        }
        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = [
            'css' => 'text/css', 'js' => 'application/javascript', 'png' => 'image/png',
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
            'svg' => 'image/svg+xml', 'webp' => 'image/webp',
        ][$ext] ?? 'application/octet-stream';

        // 主题静态文件必须每次回源校验：不同主题共用 /theme/style.css 这个 URL，
        // 若按普通静态资源缓存，切换主题后浏览器会继续用上一套 CSS，页面直接错版。
        $mtime = (int) filemtime($path);
        $size  = (int) filesize($path);
        $etag  = '"' . md5($usedTheme . '|' . $file . '|' . $mtime . '|' . $size) . '"';
        $headers = [
            'Content-Type'  => $mime,
            'Cache-Control' => 'no-cache, must-revalidate',
            'ETag'          => $etag,
            'Last-Modified' => gmdate('D, d M Y H:i:s', $mtime) . ' GMT',
        ];
        $ifNoneMatch = (string) $this->request->header('if-none-match', '');
        if ($ifNoneMatch !== '' && trim($ifNoneMatch) === $etag) {
            return response('', 304, $headers);
        }

        return response((string) file_get_contents($path), 200, $headers);
    }

    /**
     * 上传文件兜底：站点根目录指向项目根而不是 public 时，/uploads 由 PHP 输出
     */
    public function uploadsAsset(string $file = '')
    {
        $file = ltrim(str_replace('\\', '/', (string) $file), '/');
        if ($file === '' || strpos($file, '..') !== false) {
            return response('', 404);
        }
        if (!preg_match('#^[\w\-\./]+$#', $file)) {
            return response('', 404);
        }
        $base = realpath(public_path() . 'uploads');
        if ($base === false) {
            return response('', 404);
        }
        $path = realpath($base . '/' . $file);
        if ($path === false || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
            return response('', 404);
        }
        $mime = 'application/octet-stream';
        if (function_exists('finfo_open')) {
            $fi = finfo_open(FILEINFO_MIME_TYPE);
            if ($fi) {
                $mime = (string) finfo_file($fi, $path) ?: $mime;
                finfo_close($fi);
            }
        }
        return response((string) file_get_contents($path), 200, [
            'Content-Type'   => $mime,
            'Content-Length' => (string) filesize($path),
            'Cache-Control'  => 'public, max-age=86400',
        ]);
    }

    /**
     * 后台静态资源：部分服务器未放行 public/static 直连，这里兜底输出
     */
    public function adminAsset(string $file = 'admin.css')
    {
        $file = basename(str_replace('\\', '/', $file));
        if (!preg_match('/^[\w\-\.]+\.(css|js|png|jpg|jpeg|gif|svg|webp|woff|woff2)$/i', $file)) {
            return response('', 404);
        }
        $path = public_path() . 'static' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . $file;
        if (!is_file($path)) {
            return response('', 404);
        }
        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = [
            'css' => 'text/css', 'js' => 'application/javascript', 'png' => 'image/png',
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
            'svg' => 'image/svg+xml', 'webp' => 'image/webp',
            'woff' => 'font/woff', 'woff2' => 'font/woff2',
        ][$ext] ?? 'application/octet-stream';
        return response((string) file_get_contents($path), 200, ['Content-Type' => $mime]);
    }

    /**
     * 编辑器静态资源兜底（站点根目录指向项目根而不是 public 时）
     */
    public function editorAsset(string $dir = '', string $file = '')
    {
        $dir = strtolower($dir);
        if (!in_array($dir, ['wangeditor', 'vendor'], true)) {
            return response('', 404);
        }
        $file = basename(str_replace('\\', '/', $file));
        if (!preg_match('/^[\w\-\.]+\.(css|js|png|jpg|jpeg|gif|svg|webp|woff|woff2)$/i', $file)) {
            return response('', 404);
        }
        $path = public_path() . 'static' . DIRECTORY_SEPARATOR . 'editor' . DIRECTORY_SEPARATOR . $dir . DIRECTORY_SEPARATOR . $file;
        if (!is_file($path)) {
            return response('', 404);
        }
        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = [
            'css' => 'text/css', 'js' => 'application/javascript', 'png' => 'image/png',
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
            'svg' => 'image/svg+xml', 'webp' => 'image/webp',
            'woff' => 'font/woff', 'woff2' => 'font/woff2',
        ][$ext] ?? 'application/octet-stream';
        return response((string) file_get_contents($path), 200, [
            'Content-Type'  => $mime,
            'Cache-Control' => 'public, max-age=43200',
        ]);
    }
}
