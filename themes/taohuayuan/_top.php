<?php
if (!function_exists('thy_en_filter')) {
    function thy_en_filter(string $html): string {
        return preg_replace_callback('/>([^<>]*)</u', static function (array $m): string {
            $text = $m[1];
            $trim = trim($text);
            if ($trim === '' || !preg_match('/\p{Han}/u', $trim)) { return $m[0]; }
            $en = lang($trim);
            if ($en === $trim) { return $m[0]; }
            $pos = strpos($text, $trim);
            return '>' . substr($text, 0, $pos) . $en . substr($text, $pos + strlen($trim)) . '<';
        }, $html);
    }
}
if (current_lang() === 'en' && !isset($GLOBALS['__themeOb'])) {
    ob_start('thy_en_filter');
    $GLOBALS['__themeOb'] = ob_get_level();
}
include __DIR__ . '/_helpers.php';

$siteName = thy_site_name();
$slogan   = thy_site_slogan();
$phone    = thy_site_phone();
$email    = thy_site_email();
$address  = thy_site_address();
$seoTitle = thy_seo_title((string) ($seoTitle ?? ''));
$seoDesc  = $seoDesc ?? '桃花苑，一座藏在竹海与园林之间的东方院落。住进风景里，把日子过慢一点。';
$navItems = thy_nav();
$isHome   = !isset($cat) && !isset($row);
$active   = $active ?? '';
?>
<!DOCTYPE html>
<html lang="<?= e(str_replace('_', '-', current_lang() ?: 'zh-CN')) ?>">
<head>
<link rel="icon" type="image/svg+xml" href="<?= asset_public_url('favicon.svg') ?>?v=20261130">
<link rel="alternate icon" href="<?= asset_public_url('favicon.ico') ?>?v=20261130">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($seoTitle) ?></title>
<meta name="keywords" content="<?= e($seoKeywords ?? '桃花苑,山居度假,精品民宿,竹海,园林,东方美学') ?>">
<meta name="description" content="<?= e($seoDesc) ?>">
<meta name="theme-color" content="#1f3a32">
<link rel="preload" as="image" href="/theme/hero.jpg">
<link rel="stylesheet" href="/theme/style.css?v=1.1.0">
<noscript><style>[data-reveal]{opacity:1!important;transform:none!important}.thy-hero-bg{opacity:1!important}</style></noscript>
</head>
<body class="<?= $isHome ? 'thy-home' : 'thy-sub' ?>">

<header class="thy-header" id="thyHeader">
  <div class="thy-wrap thy-header-inner">
    <a class="thy-brand" href="<?= e(lang_path('/')) ?>" aria-label="<?= e($siteName) ?>">
      <span class="thy-brand-seal">桃</span>
      <span class="thy-brand-word">
        <strong><?= e($siteName) ?></strong>
        <em>TAOHUAYUAN · RETREAT</em>
      </span>
    </a>

    <nav class="thy-nav" aria-label="主导航">
      <?php foreach ($navItems as $i => $it): ?>
        <a href="<?= e($it['url']) ?>" class="<?= ($active === (string) $i) ? 'on' : '' ?>"><?= e($it['name']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="thy-header-tools">
      <?= lang_switcher('thy-lang') ?>
      <?php if ($phone !== ''): ?>
      <a class="thy-phone" href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>">
        <span>预订热线</span>
        <strong><?= e($phone) ?></strong>
      </a>
      <?php endif; ?>
      <a class="thy-head-cta" href="<?= e(lang_path('/p/contact')) ?>">预订山居 <span>→</span></a>
      <button class="thy-menu-btn" type="button" aria-label="打开菜单" aria-expanded="false" aria-controls="thyMobileNav">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<div class="thy-mobile" id="thyMobileNav" aria-hidden="true">
  <div class="thy-mobile-head">
    <span class="thy-brand-seal">桃</span>
    <strong><?= e($siteName) ?></strong>
    <button class="thy-mobile-close" type="button" aria-label="关闭菜单">×</button>
  </div>
  <nav aria-label="移动端导航">
    <?php foreach ($navItems as $i => $it): ?>
      <a href="<?= e($it['url']) ?>"><i><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></i><?= e($it['name']) ?><span>→</span></a>
    <?php endforeach; ?>
  </nav>
  <div class="thy-mobile-foot">
    <?php if ($phone !== ''): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
    <p>山门常开 · 09:00–21:00</p>
  </div>
</div>

<main id="thyMain">
