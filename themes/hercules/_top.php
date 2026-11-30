<?php
$hcSiteName = current_lang() === 'en' ? 'HERCULES FITNESS CLUB' : '赫拉克勒斯健身俱乐部';
$siteName = $hcSiteName;
$logo = setting('site_logo', '');
$phone = '0937-266 8888';
$email = 'hello@herculesgym.cn';
$address = current_lang() === 'en' ? 'No. 18 Donghuan North Road, Suzhou District, Jiuquan' : '甘肃省酒泉市肃州区东环北路 18 号';
$seoTitle = $seoTitle ?? ($hcSiteName . ' · Fitness for life');
$oldName = (string) setting('site_name', '');
if ($oldName !== '' && strpos($seoTitle, $oldName) !== false) { $seoTitle = str_replace($oldName, $hcSiteName, $seoTitle); }
$nav = $nav ?? [];
$pages = $pages ?? \think\facade\Db::name('page')->where('status', 1)->order('id asc')->select()->toArray();
$curLang = current_lang();
$isHome = !isset($cat) && !isset($row);
$contactPage = null;
foreach ($pages as $pp) {
    if (($pp['slug'] ?? '') === 'contact') { $contactPage = $pp; }
}

if (!function_exists('hc_t')) {
    function hc_t(string $zh, string $en = ''): string
    {
        if (current_lang() === 'en') {
            return $en !== '' ? $en : $zh;
        }
        return $zh;
    }
}
if (!function_exists('hc_page_title')) {
    function hc_page_title(string $slug, string $title): string
    {
        $map = [
            'about' => hc_t('关于我们', 'About Us'),
            'contact' => hc_t('联系我们', 'Contact'),
            'culture' => hc_t('训练理念', 'Our Philosophy'),
        ];
        return $map[$slug] ?? $title;
    }
}
$navLinks = [
    ['key' => 'home', 'label' => hc_t('首页', 'Home'), 'url' => lang_path('/') . ($isHome ? '' : '#top')],
    ['key' => 'programs', 'label' => hc_t('训练项目', 'Programs'), 'url' => lang_path('/') . '#programs'],
    ['key' => 'schedule', 'label' => hc_t('课程表', 'Schedule'), 'url' => lang_path('/') . '#schedule'],
    ['key' => 'coaches', 'label' => hc_t('教练团队', 'Coaches'), 'url' => lang_path('/') . '#coaches'],
    ['key' => 'membership', 'label' => hc_t('会员价格', 'Membership'), 'url' => lang_path('/') . '#membership'],
    ['key' => 'journal', 'label' => hc_t('健身日志', 'Journal'), 'url' => lang_path('/') . '#journal'],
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
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/theme/style.css?v=1.0.0">
<?php if (!empty(multilang_config()['langs'])): ?>
<?php foreach (multilang_config()['langs'] as $lc): ?>
<link rel="alternate" hreflang="<?= e($lc) ?>" href="<?= e(lang_url($lc)) ?>">
<?php endforeach; ?>
<?php endif; ?>
</head>
<body class="hc-body<?= $isHome ? ' hc-home' : '' ?>" id="top">

<header class="hc-header" id="hcHeader">
  <div class="hc-wrap hc-header-in">
    <a class="hc-brand" href="<?= e(lang_path('/')) ?>" aria-label="<?= e($siteName) ?>">
      <span class="hc-brand-mark"><i></i></span>
      <span class="hc-brand-txt">HERCULES<small>FITNESS CLUB</small></span>
    </a>

    <nav class="hc-nav" id="hcNav" aria-label="<?= e(hc_t('主导航', 'Main navigation')) ?>">
      <div class="hc-nav-head">
        <span>MENU</span>
        <button type="button" class="hc-nav-close" aria-label="<?= e(hc_t('关闭菜单', 'Close menu')) ?>">×</button>
      </div>
      <?php foreach ($navLinks as $it): ?>
        <a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a>
      <?php endforeach; ?>
      <a href="<?= e($contactUrl) ?>"><?= e(hc_t('联系我们', 'Contact')) ?></a>
      <div class="hc-nav-extra">
        <div class="hc-lang-mobile"><?= lang_switcher('hc-lang-mobile-links') ?></div>
        <?php if ($shopEnabled): ?><a class="hc-shop-mobile" href="/shop"><?= e(hc_t('会员商城', 'Member shop')) ?> ↗</a><?php endif; ?>
        <div class="hc-auth-mobile">
          <a href="/member/login"><?= e(hc_t('登录', 'Sign in')) ?></a>
          <a href="/member/register"><?= e(hc_t('注册', 'Join')) ?></a>
        </div>
        <a class="hc-btn hc-btn-solid" href="<?= e($contactUrl) ?>"><?= e(hc_t('免费体验', 'Free trial')) ?></a>
      </div>
    </nav>

    <div class="hc-tools">
      <?php if ($shopEnabled): ?><a class="hc-shop-link" href="/shop" aria-label="<?= e(hc_t('商城', 'Shop')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l-1.2 12H7.2L6 8z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8" fill="none" stroke="currentColor" stroke-width="1.7"/></svg><span><?= e(hc_t('商城', 'Shop')) ?></span></a><?php endif; ?>
      <div class="hc-lang"><?= lang_switcher('hc-lang-links') ?></div>
      <form class="hc-search" action="<?= e(lang_path('/search')) ?>" method="get" role="search">
        <input type="text" name="kw" value="<?= e($kw ?? '') ?>" placeholder="<?= e(hc_t('搜索', 'Search')) ?>" aria-label="<?= e(hc_t('搜索', 'Search')) ?>">
        <button type="submit" aria-label="<?= e(hc_t('搜索', 'Search')) ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16.5 16.5 5 5"></path></svg>
        </button>
      </form>
      <a class="hc-btn hc-btn-line hc-join" href="<?= e($contactUrl) ?>"><?= e(hc_t('成为会员', 'Join now')) ?></a>
      <button class="hc-menu-btn" type="button" aria-label="<?= e(hc_t('打开菜单', 'Open menu')) ?>" aria-expanded="false" aria-controls="hcNav"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="hc-mask" id="hcMask"></div>

<main class="hc-main">




