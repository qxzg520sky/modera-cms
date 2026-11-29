<?php
if (!function_exists('wj_en_filter')) {
    function wj_en_filter(string $html): string {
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
    ob_start('wj_en_filter');
    $GLOBALS['__themeOb'] = ob_get_level();
}
include __DIR__ . '/_helpers.php';

$siteName = wj_site_name();
$slogan   = wj_site_slogan();
$phone    = wj_site_phone();
$email    = wj_site_email();
$address  = wj_site_address();
$seoTitle = wj_seo_title((string) ($seoTitle ?? ''));
$seoDesc  = $seoDesc ?? '维京游轮，欧洲内河游轮旅行。沿着莱茵河、多瑙河、塞纳河与杜罗河，慢下来，住进风景里。';
$navItems = wj_nav();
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
<meta name="keywords" content="<?= e($seoKeywords ?? '维京游轮,欧洲河轮,莱茵河,多瑙河,塞纳河,杜罗河,内河游轮') ?>">
<meta name="description" content="<?= e($seoDesc) ?>">
<meta name="theme-color" content="#0b1b2a">
<link rel="preload" as="image" href="/theme/hero.jpg">
<link rel="stylesheet" href="/theme/style.css?v=1.1.0">
<noscript><style>[data-reveal]{opacity:1!important;transform:none!important}.wj-hero-bg{opacity:1!important}</style></noscript>
</head>
<body class="<?= $isHome ? 'wj-home' : 'wj-sub' ?>">

<header class="wj-header" id="wjHeader">
  <div class="wj-wrap wj-header-inner">
    <a class="wj-brand" href="<?= e(lang_path('/')) ?>" aria-label="<?= e($siteName) ?>">
      <span class="wj-brand-mark">V</span>
      <span class="wj-brand-word">
        <strong>VIKING</strong>
        <em><?= e($siteName) ?> · 欧洲河轮</em>
      </span>
    </a>

    <nav class="wj-nav" aria-label="主导航">
      <?php foreach ($navItems as $i => $it): ?>
        <a href="<?= e($it['url']) ?>" class="<?= ($active === (string) $i) ? 'on' : '' ?>"><?= e($it['name']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="wj-header-tools">
      <?= lang_switcher('wj-lang') ?>
      <?php if ($phone !== ''): ?>
      <a class="wj-phone" href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>">
        <span>航线顾问</span>
        <strong><?= e($phone) ?></strong>
      </a>
      <?php endif; ?>
      <a class="wj-head-cta" href="<?= e(lang_path('/p/contact')) ?>">查询航次 <span>→</span></a>
      <button class="wj-menu-btn" type="button" aria-label="打开菜单" aria-expanded="false" aria-controls="wjMobileNav">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<div class="wj-mobile" id="wjMobileNav" aria-hidden="true">
  <div class="wj-mobile-head">
    <span class="wj-brand-mark">V</span>
    <strong>VIKING</strong>
    <button class="wj-mobile-close" type="button" aria-label="关闭菜单">×</button>
  </div>
  <nav aria-label="移动端导航">
    <?php foreach ($navItems as $i => $it): ?>
      <a href="<?= e($it['url']) ?>"><i><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></i><?= e($it['name']) ?><span>→</span></a>
    <?php endforeach; ?>
  </nav>
  <div class="wj-mobile-foot">
    <?php if ($phone !== ''): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
    <p>周一至周日 · 09:00–21:00</p>
  </div>
</div>

<main id="wjMain">
