<?php
require_once __DIR__ . '/_helpers.php';

$cxPageType = $cxPageType ?? 'page';
$cxBodyClass = $cxBodyClass ?? '';
$cxTitle = $cxTitle ?? ($seoTitle ?? setting('site_name', '潮汐笔记'));
$cxDesc = $cxDesc ?? ($seoDesc ?? setting('site_description', ''));
$cxBrand = cx_brand();
$cxBrandEn = cx_setting('brand_en', 'TIDE NOTES');
$cxLogo = trim(cx_setting('logo', ''));
$cxNav = cx_nav_items();
$cxCategories = cx_categories();
$cxCatCounts = cx_cat_counts();
$cxAdRail = trim(cx_setting('ad_rail', ''));
$cxDate = date('Y.m.d');
$cxWeek = ['周日', '周一', '周二', '周三', '周四', '周五', '周六'][(int) date('w')];
$cxPath = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($cxTitle) ?></title>
<meta name="keywords" content="<?= e($seoKeywords ?? setting('site_keywords', '')) ?>">
<meta name="description" content="<?= e($cxDesc) ?>">
<meta name="theme-color" content="#101d26">
<link rel="icon" href="/theme/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/theme/style.css?v=1.0.0">
<?= theme_setting('inject_head', '') ?>
</head>
<body class="cx-body cx-<?= e($cxPageType) ?> <?= e($cxBodyClass) ?>">
<a class="cx-skip" href="#cxMain">跳到正文</a>

<div class="cx-app">

  <aside class="cx-rail" id="cxRail">
    <div class="cx-rail-top">
      <a class="cx-brand" href="/" aria-label="<?= e($cxBrand) ?>">
        <?php if ($cxLogo !== ''): ?>
        <img class="cx-brand-img" src="<?= e($cxLogo) ?>" alt="<?= e($cxBrand) ?>">
        <?php else: ?>
        <span class="cx-brand-mark" aria-hidden="true">
          <svg viewBox="0 0 44 44"><path d="M6 27c5-7 9-7 14 0s9 7 14 0" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/><path d="M6 35c5-7 9-7 14 0s9 7 14 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".55"/><circle cx="33" cy="12" r="5" fill="currentColor"/></svg>
        </span>
        <?php endif; ?>
        <span class="cx-brand-txt">
          <b><?= e($cxBrand) ?></b>
          <i><?= e($cxBrandEn) ?></i>
        </span>
      </a>
      <button class="cx-rail-close" type="button" aria-label="关闭菜单">×</button>
    </div>

    <nav class="cx-nav" aria-label="主导航">
      <?php foreach ($cxNav as $index => $item):
        $itemPath = (string) parse_url((string) $item['url'], PHP_URL_PATH);
        $isHome = $cxPageType === 'home' && ($itemPath === '/' || $itemPath === '');
        $isActive = $isHome || ($itemPath !== '/' && $itemPath !== '' && str_starts_with($cxPath, rtrim($itemPath, '/')));
      ?>
      <a class="<?= $isActive ? 'is-active' : '' ?>" href="<?= e($item['url']) ?>" target="<?= e($item['target']) ?>">
        <span class="cx-nav-dot"></span>
        <em><?= sprintf('%02d', $index + 1) ?></em>
        <b><?= e($item['name']) ?></b>
      </a>
      <?php endforeach; ?>
    </nav>

    <form class="cx-rail-search" action="/search" method="get" role="search">
      <label for="cxRailKw" class="cx-sr-only">搜索站内文章</label>
      <input id="cxRailKw" type="search" name="kw" value="<?= e((string) request()->get('kw', '')) ?>" placeholder="搜一搜，潮里有什么">
      <button type="submit" aria-label="搜索">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.6"></circle><path d="m16 16 4 4"></path></svg>
      </button>
    </form>

    <div class="cx-rail-social">
      <a href="/feed" target="_blank" rel="noopener" title="RSS 订阅">RSS</a>
      <a href="<?= cx_page_url('m-about') ?>" title="关于本站">关于</a>
      <a href="https://www.webfixer.cn/webtools/" target="_blank" rel="noopener" title="站长工具箱">工具</a>
    </div>

    <?php if ($cxAdRail !== ''): ?>
    <div class="cx-rail-ad"><?= $cxAdRail ?></div>
    <?php endif; ?>

    <div class="cx-rail-foot">
      <span><?= e($cxWeek) ?> · <?= e($cxDate) ?></span>
      <em><?= e(cx_setting('author_location', '甘肃 · 酒泉')) ?></em>
    </div>
  </aside>

  <div class="cx-rail-mask" id="cxRailMask" aria-hidden="true"></div>

  <div class="cx-stage">
    <header class="cx-topbar">
      <button class="cx-menu-btn" type="button" aria-label="打开菜单" aria-expanded="false" aria-controls="cxRail">
        <span></span><span></span><span></span>
      </button>
      <a class="cx-topbar-brand" href="/"><?= e($cxBrand) ?><i><?= e($cxBrandEn) ?></i></a>
      <div class="cx-ticker">
        <b>今日更新</b>
        <span><?= e(setting('site_slogan', '记录真实建站踩坑，也记录日子。')) ?></span>
      </div>
      <div class="cx-topbar-right">
        <span class="cx-member-slot" data-member-slot></span>
        <span class="cx-topbar-date"><?= e($cxDate) ?></span>
        <a class="cx-topbar-search" href="/search" aria-label="搜索">搜索</a>
      </div>
    </header>

    <div class="cx-layout">
      <main class="cx-content" id="cxMain">
