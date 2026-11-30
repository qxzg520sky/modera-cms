<?php
$aeSiteName = current_lang() === 'en' ? 'AETHER CLOUD' : '埃瑟云智';
$siteName = $aeSiteName;
$logo = setting('site_logo', '');
$phone = '400-880-2026';
$email = 'hello@aethercloud.cn';
$address = current_lang() === 'en' ? '2879 Longteng Avenue, Xuhui, Shanghai' : '上海市徐汇区龙腾大道 2879 号';
$seoTitle = $seoTitle ?? ($aeSiteName . ' · Cloud intelligence, orchestrated');
$oldName = (string) setting('site_name', '');
if ($oldName !== '' && strpos($seoTitle, $oldName) !== false) { $seoTitle = str_replace($oldName, $aeSiteName, $seoTitle); }
$nav = $nav ?? [];
$pages = $pages ?? \think\facade\Db::name('page')->where('status', 1)->order('id asc')->select()->toArray();
$curLang = current_lang();
$isHome = !isset($cat) && !isset($row);
$contactPage = null;
foreach ($pages as $pp) {
    if (($pp['slug'] ?? '') === 'contact') { $contactPage = $pp; }
}

if (!function_exists('ae_t')) {
    function ae_t(string $zh, string $en = ''): string
    {
        return current_lang() === 'en' ? ($en !== '' ? $en : $zh) : $zh;
    }
}
if (!function_exists('ae_page_title')) {
    function ae_page_title(string $slug, string $title): string
    {
        $map = [
            'about' => ae_t('关于埃瑟', 'About Aether'),
            'contact' => ae_t('联系我们', 'Contact'),
            'culture' => ae_t('公司文化', 'Culture'),
        ];
        return $map[$slug] ?? $title;
    }
}
$navLinks = [
    ['label' => ae_t('平台', 'Platform'), 'url' => lang_path('/') . '#platform'],
    ['label' => ae_t('解决方案', 'Solutions'), 'url' => lang_path('/') . '#solutions'],
    ['label' => ae_t('价格', 'Pricing'), 'url' => lang_path('/') . '#pricing'],
    ['label' => ae_t('洞察', 'Insights'), 'url' => lang_path('/') . '#insights'],
    ['label' => ae_t('公司', 'Company'), 'url' => lang_path('/p/about')],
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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/theme/style.css?v=1.0.0">
<?php if (!empty(multilang_config()['langs'])): ?>
<?php foreach (multilang_config()['langs'] as $lc): ?>
<link rel="alternate" hreflang="<?= e($lc) ?>" href="<?= e(lang_url($lc)) ?>">
<?php endforeach; ?>
<?php endif; ?>
</head>
<body class="ae-body<?= $isHome ? ' ae-home' : '' ?>" id="top">

<header class="ae-header" id="aeHeader">
  <div class="ae-wrap ae-header-in">
    <a class="ae-brand" href="<?= e(lang_path('/')) ?>" aria-label="<?= e($siteName) ?>">
      <span class="ae-brand-mark" aria-hidden="true">
        <i></i><i></i><i></i><i></i>
      </span>
      <span class="ae-brand-txt">AETHER<small>CLOUD INTELLIGENCE</small></span>
    </a>

    <div class="ae-status"><i></i><span><?= e(ae_t('全部系统运行正常', 'All systems operational')) ?></span></div>

    <nav class="ae-nav" id="aeNav" aria-label="<?= e(ae_t('主导航', 'Main navigation')) ?>">
      <div class="ae-nav-head">
        <span>MENU / 2026</span>
        <button type="button" class="ae-nav-close" aria-label="<?= e(ae_t('关闭菜单', 'Close menu')) ?>">×</button>
      </div>
      <?php foreach ($navLinks as $it): ?>
        <a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a>
      <?php endforeach; ?>
      <a href="<?= e($contactUrl) ?>"><?= e(ae_t('联系', 'Contact')) ?></a>
      <div class="ae-nav-extra">
        <div class="ae-lang-mobile"><?= lang_switcher('ae-lang-mobile-links') ?></div>
        <?php if ($shopEnabled): ?><a class="ae-shop-mobile" href="/shop"><?= e(ae_t('会员商城', 'Member shop')) ?> ↗</a><?php endif; ?>
        <div class="ae-auth-mobile">
          <a href="/member/login"><?= e(ae_t('登录', 'Sign in')) ?></a>
          <a href="/member/register"><?= e(ae_t('注册', 'Create account')) ?></a>
        </div>
        <a class="ae-btn ae-btn-acid" href="<?= e($contactUrl) ?>"><?= e(ae_t('预约演示', 'Book a demo')) ?></a>
      </div>
    </nav>

    <div class="ae-tools">
      <?php if ($shopEnabled): ?><a class="ae-shop-link" href="/shop" aria-label="<?= e(ae_t('商城', 'Shop')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l-1.3 13H6.3L5 7z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M8.5 7V5.5a3.5 3.5 0 0 1 7 0V7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg><span><?= e(ae_t('商城', 'Shop')) ?></span></a><?php endif; ?>
      <div class="ae-lang"><?= lang_switcher('ae-lang-links') ?></div>
      <form class="ae-search" action="<?= e(lang_path('/search')) ?>" method="get" role="search">
        <button type="submit" aria-label="<?= e(ae_t('搜索', 'Search')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 5 5"></path></svg></button>
        <input type="text" name="kw" value="<?= e($kw ?? '') ?>" placeholder="<?= e(ae_t('搜索', 'Search')) ?>" aria-label="<?= e(ae_t('搜索', 'Search')) ?>">
      </form>
      <a class="ae-btn ae-btn-glass ae-demo" href="<?= e($contactUrl) ?>"><?= e(ae_t('预约演示', 'Book a demo')) ?></a>
      <button class="ae-menu-btn" type="button" aria-label="<?= e(ae_t('打开菜单', 'Open menu')) ?>" aria-expanded="false" aria-controls="aeNav"><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="ae-mask" id="aeMask"></div>

<main class="ae-main">
