<?php
$atSiteName = current_lang() === 'en' ? 'ATELIER NORTH' : '北岸数字创意';
$siteName = $atSiteName;
$logo = setting('site_logo', '');
$phone = '021-5566 8899';
$email = 'studio@atelier-north.cn';
$address = current_lang() === 'en' ? '688 Shaanxi North Road, Jing’an, Shanghai' : '上海市静安区陕西北路 688 号';
$seoTitle = $seoTitle ?? ($atSiteName . ' · Digital experiences, built with intent');
$oldName = (string) setting('site_name', '');
if ($oldName !== '' && strpos($seoTitle, $oldName) !== false) { $seoTitle = str_replace($oldName, $atSiteName, $seoTitle); }
$nav = $nav ?? [];
$pages = $pages ?? \think\facade\Db::name('page')->where('status', 1)->order('id asc')->select()->toArray();
$curLang = current_lang();
$isHome = !isset($cat) && !isset($row);
$contactPage = null;
foreach ($pages as $pp) {
    if (($pp['slug'] ?? '') === 'contact') { $contactPage = $pp; }
}

if (!function_exists('at_t')) {
    function at_t(string $zh, string $en = ''): string
    {
        return current_lang() === 'en' ? ($en !== '' ? $en : $zh) : $zh;
    }
}
if (!function_exists('at_page_title')) {
    function at_page_title(string $slug, string $title): string
    {
        $map = [
            'about' => at_t('工作室', 'Studio'),
            'contact' => at_t('联系', 'Contact'),
            'culture' => at_t('工作方式', 'How we work'),
        ];
        return $map[$slug] ?? $title;
    }
}
$navLinks = [
    ['label' => at_t('作品', 'Work'), 'url' => lang_path('/') . '#work'],
    ['label' => at_t('服务', 'Services'), 'url' => lang_path('/') . '#services'],
    ['label' => at_t('方法', 'Method'), 'url' => lang_path('/') . '#method'],
    ['label' => at_t('工作室', 'Studio'), 'url' => lang_path('/p/about')],
    ['label' => at_t('日志', 'Journal'), 'url' => lang_path('/') . '#journal'],
];
$contactUrl = lang_path('/p/' . ($contactPage['slug'] ?? 'contact'));
$shopEnabled = false;
try {
    $shopEnabled = (int) \think\facade\Db::name('plugin')->where('name', 'shop')->value('enabled') === 1;
} catch (\Throwable $e) {
}
?>
<!DOCTYPE html>
<html lang="<?= e(str_replace('_', '-', $curLang ?: 'zh-cn')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($seoTitle) ?></title>
<meta name="keywords" content="<?= e($seoKeywords ?? setting('site_keywords', '')) ?>">
<meta name="description" content="<?= e($seoDesc ?? setting('site_description', '')) ?>">
<link rel="icon" type="image/svg+xml" href="<?= asset_public_url('favicon.svg') ?>?v=20261130">
<link rel="alternate icon" href="<?= asset_public_url('favicon.ico') ?>?v=20261130">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/theme/style.css?v=1.0.0">
<?php if (!empty(multilang_config()['langs'])): ?>
<?php foreach (multilang_config()['langs'] as $lc): ?>
<link rel="alternate" hreflang="<?= e($lc) ?>" href="<?= e(lang_url($lc)) ?>">
<?php endforeach; ?>
<?php endif; ?>
</head>
<body class="at-body<?= $isHome ? ' at-home' : '' ?>" id="top">

<header class="at-header" id="atHeader">
  <div class="at-wrap at-header-in">
    <a class="at-brand" href="<?= e(lang_path('/')) ?>" aria-label="<?= e($siteName) ?>">
      <span class="at-brand-dot"></span>
      <span class="at-brand-txt">ATELIER<small>NORTH / SHANGHAI</small></span>
    </a>

    <nav class="at-nav" id="atNav" aria-label="<?= e(at_t('主导航', 'Main navigation')) ?>">
      <div class="at-nav-head">
        <span>INDEX / MENU</span>
        <button type="button" class="at-nav-close" aria-label="<?= e(at_t('关闭菜单', 'Close menu')) ?>">×</button>
      </div>
      <?php foreach ($navLinks as $it): ?>
        <a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a>
      <?php endforeach; ?>
      <a href="<?= e($contactUrl) ?>"><?= e(at_t('联系', 'Contact')) ?></a>
      <div class="at-nav-extra">
        <div class="at-lang-mobile"><?= lang_switcher('at-lang-mobile-links') ?></div>
        <?php if ($shopEnabled): ?><a class="at-shop-mobile" href="/shop"><?= e(at_t('会员商城', 'Member shop')) ?> ↗</a><?php endif; ?>
        <div class="at-auth-mobile">
          <a href="/member/login"><?= e(at_t('登录', 'Sign in')) ?></a>
          <a href="/member/register"><?= e(at_t('注册', 'Create account')) ?></a>
        </div>
        <a class="at-btn at-btn-ink" href="<?= e($contactUrl) ?>"><?= e(at_t('发起项目', 'Start a project')) ?></a>
      </div>
    </nav>

    <div class="at-tools">
      <div class="at-status"><i></i><span><?= e(at_t('上海 · 10:24', 'Shanghai · 10:24')) ?></span></div>
      <?php if ($shopEnabled): ?><a class="at-shop-link" href="/shop" aria-label="<?= e(at_t('商城', 'Shop')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l-1.3 13H6.3L5 7z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M8.5 7V5.5a3.5 3.5 0 0 1 7 0V7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg><span><?= e(at_t('商城', 'Shop')) ?></span></a><?php endif; ?>
      <div class="at-lang"><?= lang_switcher('at-lang-links') ?></div>
      <form class="at-search" action="<?= e(lang_path('/search')) ?>" method="get" role="search">
        <input type="text" name="kw" value="<?= e($kw ?? '') ?>" placeholder="<?= e(at_t('搜索', 'Search')) ?>" aria-label="<?= e(at_t('搜索', 'Search')) ?>">
        <button type="submit" aria-label="<?= e(at_t('搜索', 'Search')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 5 5"></path></svg></button>
      </form>
      <a class="at-btn at-btn-outline at-project" href="<?= e($contactUrl) ?>"><?= e(at_t('发起项目', 'Start a project')) ?> ↗</a>
      <button class="at-menu-btn" type="button" aria-label="<?= e(at_t('打开菜单', 'Open menu')) ?>" aria-expanded="false" aria-controls="atNav"><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="at-mask" id="atMask"></div>

<main class="at-main">
