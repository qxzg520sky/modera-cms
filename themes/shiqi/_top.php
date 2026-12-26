<?php
$sqLang = function_exists('current_lang') && current_lang() === 'en';
$siteName = $sqLang ? 'SHIQI DESIGN' : '十七设计';
$sqPhone = '176-2447-4020';
$sqTel = (string) theme_setting('phone', '17624474020');
$sqEmail = (string) theme_setting('email', 'hello@shiqi-design.cn');
$sqAddress = $sqLang ? '8F, Huakai Building, Shenghe Road, Haizhu District, Guangzhou' : '广州市海珠区胜和路华凯大厦 8 楼';
$sqHours = $sqLang ? 'Mon – Sat / 09:30 – 18:30' : '周一至周六 / 09:30 — 18:30';
$sqSince = '2013';

if (!function_exists('sq_e')) {
    function sq_e($value): string { return e((string) $value); }
}
if (!function_exists('sq_t')) {
    function sq_t(string $zh, string $en): string { $_ov = function_exists('theme_text') ? theme_text($zh, $en) : null; if ($_ov !== null) { return $_ov; } return (function_exists('current_lang') && current_lang() === 'en') ? $en : $zh; }
}
if (!function_exists('sq_url')) {
    function sq_url(string $path): string { return function_exists('lang_path') ? lang_path($path) : $path; }
}
if (!function_exists('sq_cover')) {
    function sq_cover($cover, string $fallback = 'work-brand.webp'): string
    {
        $cover = trim((string) $cover);
        if ($cover === '') { return '/theme/' . $fallback; }
        if (strpos($cover, 'http://') === 0 || strpos($cover, 'https://') === 0 || strpos($cover, '/') === 0) { return $cover; }
        return '/' . ltrim($cover, '/');
    }
}
if (!function_exists('sq_pick_page')) {
    function sq_pick_page(array $pages, array $slugs, array $words): array
    {
        foreach ($slugs as $slug) {
            foreach ($pages as $p) {
                if ((string) ($p['slug'] ?? '') === $slug) { return $p; }
            }
        }
        foreach ($pages as $p) {
            $hay = (string) ($p['slug'] ?? '') . ' ' . (string) ($p['title'] ?? '');
            foreach ($words as $w) {
                if ($w !== '' && mb_strpos($hay, $w) !== false) { return $p; }
            }
        }
        return [];
    }
}
if (!function_exists('sq_pick_cat')) {
    function sq_pick_cat(array $cats, array $slugs, array $words): array
    {
        foreach ($slugs as $slug) {
            foreach ($cats as $c) {
                if ((string) ($c['slug'] ?? '') === $slug) { return $c; }
            }
        }
        foreach ($cats as $c) {
            $hay = (string) ($c['slug'] ?? '') . ' ' . (string) ($c['name'] ?? '');
            foreach ($words as $w) {
                if ($w !== '' && mb_strpos($hay, $w) !== false) { return $c; }
            }
        }
        return [];
    }
}
if (!function_exists('sq_posts')) {
    function sq_posts(array $slugs, int $limit = 4): array
    {
        $out = [];
        try {
            $ids = \think\facade\Db::name('category')->whereIn('slug', $slugs)->where('status', 1)->column('id');
            if (!$ids) {
                $words = [];
                foreach ($slugs as $s) {
                    if (strpos($s, 'news') !== false) { $words = ['新闻', '动态', '日志', '资讯']; }
                    elseif (strpos($s, 'work') !== false) { $words = ['案例', '作品', '项目', '产品']; }
                }
                if ($words) {
                    $q = \think\facade\Db::name('category')->where('status', 1);
                    $q->where(function ($qq) use ($words) {
                        foreach ($words as $w) { $qq->whereOr('name', 'like', '%' . $w . '%'); }
                    });
                    $ids = $q->column('id');
                }
            }
            if ($ids) {
                $out = \think\facade\Db::name('article')->whereIn('category_id', $ids)->where('status', 1)
                    ->order('is_top desc, create_time desc, id desc')->limit($limit)->select()->toArray();
            }
        } catch (\Throwable $e) {
            $out = [];
        }
        return $out;
    }
}
if (!function_exists('sq_cat_name')) {
    function sq_cat_name(int $id): string
    {
        static $map = null;
        if ($map === null) {
            $map = [];
            try { $map = \think\facade\Db::name('category')->column('name,name_en', 'id'); } catch (\Throwable $e) {}
        }
        $row = $map[$id] ?? [];
        $en = function_exists('current_lang') && current_lang() === 'en';
        return $en ? (($row['name_en'] ?? '') ?: ($row['name'] ?? '')) : ($row['name'] ?? '');
    }
}
if (!function_exists('sq_services')) {
    function sq_services(): array
    {
        return [
            ['zh' => '品牌全案策划', 'en' => 'Brand strategy', 'icon' => 'strategy', 'desc_zh' => '定位、命名、口号与品牌故事', 'desc_en' => 'Positioning, naming, tagline and story'],
            ['zh' => 'VI 形象设计', 'en' => 'Visual identity', 'icon' => 'vi', 'desc_zh' => '标志、字体、色彩与应用规范', 'desc_en' => 'Logo, type, colour and guidelines'],
            ['zh' => 'LOGO 设计', 'en' => 'Logo design', 'icon' => 'logo', 'desc_zh' => '一个能记住、能注册的符号', 'desc_en' => 'A mark that is memorable and registrable'],
            ['zh' => '画册 / PPT', 'en' => 'Brochure / deck', 'icon' => 'book', 'desc_zh' => '企业画册、产品册与提案模板', 'desc_en' => 'Company books, catalogues and decks'],
            ['zh' => '包装设计', 'en' => 'Packaging', 'icon' => 'pack', 'desc_zh' => '从结构到货架效果的整套落地', 'desc_en' => 'Structure, graphics and shelf impact'],
            ['zh' => '终端专卖店', 'en' => 'Retail space', 'icon' => 'store', 'desc_zh' => '门头、动线与陈列的连锁标准', 'desc_en' => 'Facade, flow and display standards'],
        ];
    }
}
if (!function_exists('sq_clients')) {
    function sq_clients(): array
    {
        return [
            ['name' => '辰天集团', 'en' => 'CHENTIAN', 'cat' => 'brand', 'style' => 'serif'],
            ['name' => '中投装饰', 'en' => 'ZHONGTOU', 'cat' => 'brand', 'style' => 'sans'],
            ['name' => '喆华电子', 'en' => 'ZHEHUA', 'cat' => 'vi', 'style' => 'mono'],
            ['name' => '悠路户外', 'en' => 'YUROAD', 'cat' => 'pack', 'style' => 'wide'],
            ['name' => 'KOWI 耳机', 'en' => 'KOWI AUDIO', 'cat' => 'vi', 'style' => 'mono'],
            ['name' => '饰之宝', 'en' => 'SHIZHIDAO', 'cat' => 'store', 'style' => 'sans'],
            ['name' => '灵柔跆拳道', 'en' => 'LINGROU TKD', 'cat' => 'brand', 'style' => 'bold'],
            ['name' => '劲盛光电', 'en' => 'JINSHENG', 'cat' => 'vi', 'style' => 'wide'],
            ['name' => '民兴电缆', 'en' => 'MINXING CABLE', 'cat' => 'book', 'style' => 'serif'],
            ['name' => '宇力木业', 'en' => 'YULI WOOD', 'cat' => 'book', 'style' => 'sans'],
            ['name' => '友昂电子', 'en' => 'YOAN', 'cat' => 'pack', 'style' => 'mono'],
            ['name' => '椰芝吉', 'en' => 'YESI', 'cat' => 'pack', 'style' => 'bold'],
        ];
    }
}
if (!function_exists('sq_cases')) {
    function sq_cases(int $limit = 8): array
    {
        return sq_posts(['shiqi-works', 'sq-brand', 'sq-vi', 'sq-pack', 'sq-store'], $limit);
    }
}
if (!function_exists('sq_news')) {
    function sq_news(int $limit = 4): array
    {
        return sq_posts(['shiqi-news', 'sq-company', 'sq-insight'], $limit);
    }
}

$pages = $pages ?? [];
$pageMap = [];
foreach ($pages as $pp) { $pageMap[(string) ($pp['slug'] ?? '')] = $pp; }

$isHome = !isset($cat) && !isset($row);
$path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$path = '/' . trim(preg_replace('#^/(en)(/|$)#', '/', $path), '/');

if ($isHome) {
    $seoTitle = $sqLang ? 'SHIQI DESIGN · Brand identity, packaging and retail design in Guangzhou' : '十七设计 · 广州品牌VI / LOGO / 画册 / 包装设计公司';
    $seoKeywords = $sqLang
        ? 'brand identity Guangzhou, logo design, VI design, packaging design, brochure design'
        : '广州品牌设计公司,VI设计,LOGO设计,画册设计,包装设计,品牌全案策划,终端专卖店设计,十七设计';
    $seoDesc = $sqLang
        ? 'SHIQI DESIGN is a Guangzhou brand consultancy working on strategy, identity, packaging and retail spaces for growing companies.'
        : '十七设计，广州品牌整合设计公司。品牌全案、VI 形象、LOGO、画册、包装与终端专卖店设计，服务 300 余家成长型企业。';
}

$memberEnabled = false;
$shopEnabled = false;
try {
    $memberEnabled = (int) \think\facade\Db::name('plugin')->where('name', 'member')->value('enabled') === 1;
    $shopEnabled = (int) \think\facade\Db::name('plugin')->where('name', 'shop')->value('enabled') === 1;
} catch (\Throwable $e) {
}

$sqCats = [];
$sqPageList = $pages ?? [];
try {
    $sqCats = \think\facade\Db::name('category')->where('status', 1)->order('sort asc,id asc')->select()->toArray();
    if (!$sqPageList) {
        $sqPageList = \think\facade\Db::name('page')->where('status', 1)->select()->toArray();
    }
} catch (\Throwable $e) {}

$sqWorkCat  = sq_pick_cat($sqCats, ['shiqi-works', 'works', 'work', 'portfolio', 'cases'], ['案例', '作品', '项目']);
$sqWorkIsCase = (bool) $sqWorkCat;
if (!$sqWorkCat) {
    $sqWorkCat = sq_pick_cat($sqCats, ['product', 'products', 'solution', 'solutions'], ['产品', '方案']);
}
$sqWorkLabel = $sqLang ? 'Work' : '案例';
if ($sqWorkCat && !$sqWorkIsCase) {
    $sqWorkLabel = $sqLang ? ((string) ($sqWorkCat['name_en'] ?? '') ?: (string) $sqWorkCat['name']) : (string) $sqWorkCat['name'];
}
$sqNewsCat  = sq_pick_cat($sqCats, ['shiqi-news', 'news', 'journal', 'blog'], ['动态', '新闻', '日志', '资讯']);
$sqService  = sq_pick_page($sqPageList, ['service', 'services'], ['服务']);
$sqServiceCat = sq_pick_cat($sqCats, ['service', 'services'], ['服务']);
$sqServiceUrl = $sqService ? '/p/' . (string) $sqService['slug'] : ($sqServiceCat ? '/c/' . (string) $sqServiceCat['slug'] : '');
$sqAbout    = sq_pick_page($sqPageList, ['about', 'studio'], ['关于', '工作室']);
$sqContact  = sq_pick_page($sqPageList, ['contact'], ['联系']);
$sqContactUrl = $sqContact ? '/p/' . (string) $sqContact['slug'] : ($sqAbout ? '/p/' . (string) $sqAbout['slug'] : '/');

$sqNav = [
    ['zh' => '首页', 'en' => 'Home', 'url' => '/', 'key' => 'home'],
];
if ($sqWorkCat) {
    $sqNav[] = ['zh' => $sqWorkLabel, 'en' => $sqWorkLabel, 'url' => '/c/' . (string) $sqWorkCat['slug'], 'key' => 'works'];
}
if ($sqServiceUrl) {
    $sqNav[] = ['zh' => '服务', 'en' => 'Services', 'url' => $sqServiceUrl, 'key' => 'service'];
}
if ($sqNewsCat) {
    $sqNav[] = ['zh' => '动态', 'en' => 'Journal', 'url' => '/c/' . (string) $sqNewsCat['slug'], 'key' => 'news'];
}
if ($sqAbout) {
    $sqNav[] = ['zh' => '关于', 'en' => 'Studio', 'url' => '/p/' . (string) $sqAbout['slug'], 'key' => 'about'];
}
if ($sqContact) {
    $sqNav[] = ['zh' => '联系', 'en' => 'Contact', 'url' => '/p/' . (string) $sqContact['slug'], 'key' => 'contact'];
}

$activeKey = 'home';
if (isset($cat)) {
    $cid = (int) ($cat['id'] ?? 0);
    $isWorkCat = $sqWorkCat && $cid === (int) $sqWorkCat['id'];
    $cur = $cat;
    for ($i = 0; $i < 10 && !$isWorkCat && (int) ($cur['pid'] ?? 0) > 0; $i++) {
        foreach ($sqCats as $c) {
            if ((int) $c['id'] === (int) $cur['pid']) { $cur = $c; break; }
        }
        $isWorkCat = $sqWorkCat && (int) $cur['id'] === (int) $sqWorkCat['id'];
    }
    $activeKey = $isWorkCat ? 'works' : (($sqServiceCat && $cid === (int) $sqServiceCat['id']) ? 'service' : 'news');
} elseif (isset($row)) {
    $rowId = (int) ($row['id'] ?? 0);
    if ($sqContact && $rowId === (int) $sqContact['id']) { $activeKey = 'contact'; }
    elseif ($sqAbout && $rowId === (int) $sqAbout['id']) { $activeKey = 'about'; }
    elseif ($sqService && $rowId === (int) $sqService['id']) { $activeKey = 'service'; }
}
if (isset($row) && !isset($cat) && !empty($row['category_id'])) {
    $activeKey = 'news';
    try {
        $rc = \think\facade\Db::name('category')->where('id', (int) $row['category_id'])->find();
        if ($rc) {
            for ($i = 0; $i < 10 && (int) ($rc['pid'] ?? 0) > 0; $i++) {
                $parent = \think\facade\Db::name('category')->where('id', (int) $rc['pid'])->find();
                if (!$parent) { break; }
                $rc = $parent;
            }
            $activeKey = ($sqWorkCat && (int) $rc['id'] === (int) $sqWorkCat['id']) ? 'works' : 'news';
        }
    } catch (\Throwable $e) {}
}
?>
<!DOCTYPE html>
<html lang="<?= $sqLang ? 'en' : 'zh-CN' ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= sq_e($seoTitle) ?></title>
<meta name="keywords" content="<?= sq_e($seoKeywords ?? '') ?>">
<meta name="description" content="<?= sq_e($seoDesc ?? '') ?>">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%23e60012'/%3E%3Cpath d='M17 18h8v28h-8zM31 18h17v7H38v6h8v7h-8v8h10v7H31z' fill='%23fff'/%3E%3C/svg%3E">
<link rel="stylesheet" href="/theme/style.css?v=1.1.0">
<link rel="stylesheet" href="/theme/classic.css?v=1.1.0">
</head>
<body class="sq-body<?= $isHome ? ' sq-home' : ' sq-inner' ?>" id="top">

<div class="sq-topline">
  <div class="sq-wrap sq-topline-in">
    <p><?= $sqLang ? 'Brand strategy / identity / packaging / retail · Guangzhou since 2013' : '品牌策划 · VI 设计 · 画册包装 · 终端门店 · 广州自 2013 年' ?></p>
    <div>
      <span><?= sq_t('咨询热线', 'Hotline') ?></span>
      <a href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a>
      <i></i>
      <a href="<?= sq_e(sq_url($sqContactUrl)) ?>"><?= sq_t('预约面谈', 'Book a meeting') ?></a>
    </div>
  </div>
</div>

<header class="sq-header<?= $isHome ? '' : ' is-solid' ?>" id="sqHeader">
  <div class="sq-wrap sq-header-in">
    <a class="sq-brand" href="<?= sq_e(sq_url('/')) ?>" aria-label="<?= sq_e($siteName) ?>">
      <span class="sq-brand-mark">17</span>
      <span class="sq-brand-text">
        <b><?= $sqLang ? 'SHIQI' : '十七设计' ?></b>
        <i><?= $sqLang ? 'BRAND DESIGN · GZ' : '品牌整合设计 · 广州' ?></i>
      </span>
    </a>

    <nav class="sq-nav" aria-label="<?= sq_t('主导航', 'Main navigation') ?>">
      <?php foreach ($sqNav as $item): ?>
      <a class="sq-nav-link<?= $activeKey === $item['key'] ? ' is-active' : '' ?>" href="<?= sq_e(sq_url($item['url'])) ?>"><?= sq_e($sqLang ? $item['en'] : $item['zh']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="sq-tools">
      <?php if (function_exists('lang_switcher')): ?><div class="sq-lang"><?= lang_switcher('sq-lang-in') ?></div><?php endif; ?>
      <?php if ($shopEnabled): ?><a class="sq-tool-shop" href="/shop" title="<?= sq_t('会员商城', 'Shop') ?>"><i></i><span><?= sq_t('商城', 'Shop') ?></span></a><?php endif; ?>
      <div class="sq-account" id="sqMemberSlot" data-member-slot aria-label="<?= sq_t('会员入口', 'Member') ?>"></div>
      <a class="sq-call" href="tel:<?= sq_e($sqTel) ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h4l2 5-3 2a12 12 0 0 0 5 5l2-3 5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 4 5a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.7"/></svg>
        <span><?= sq_t('电话咨询', 'Call us') ?></span>
      </a>
      <button class="sq-burger" type="button" aria-label="<?= sq_t('打开菜单', 'Open menu') ?>" aria-expanded="false" aria-controls="sqDrawer"><span></span><span></span></button>
    </div>
  </div>
</header>

<div class="sq-drawer" id="sqDrawer" aria-hidden="true">
  <div class="sq-drawer-head">
    <span>SHIQI DESIGN / 17</span>
    <button class="sq-drawer-close" type="button" aria-label="<?= sq_t('关闭菜单', 'Close menu') ?>">×</button>
  </div>
  <nav aria-label="<?= sq_t('移动导航', 'Mobile navigation') ?>">
    <?php foreach ($sqNav as $item): ?>
    <a class="sq-drawer-link" href="<?= sq_e(sq_url($item['url'])) ?>"><span><?= sq_e($sqLang ? $item['en'] : $item['zh']) ?></span><i>↗</i></a>
    <?php endforeach; ?>
  </nav>
  <div class="sq-drawer-foot">
    <?php if ($shopEnabled): ?><a class="sq-drawer-btn" href="/shop"><?= sq_t('会员商城', 'Online shop') ?></a><?php endif; ?>
    <?php if ($memberEnabled): ?><a class="sq-drawer-btn" href="/member"><?= sq_t('会员中心', 'Member center') ?></a><?php endif; ?>
    <a class="sq-drawer-tel" href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a>
    <p><?= sq_e($sqAddress) ?></p>
    <?php if (function_exists('lang_switcher')): ?><?= lang_switcher('sq-lang sq-lang-drawer') ?><?php endif; ?>
  </div>
</div>
<div class="sq-mask" id="sqMask" aria-hidden="true"></div>

<main class="sq-main">
