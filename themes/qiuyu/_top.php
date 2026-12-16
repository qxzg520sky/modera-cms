<?php
require_once __DIR__ . '/_helpers.php';

$qyPageType = $qyPageType ?? 'page';
$qyBodyClass = $qyBodyClass ?? '';
$qyTitle = $qyTitle ?? ($seoTitle ?? setting('site_name', '秋屿手记'));
$qyDesc = $qyDesc ?? ($seoDesc ?? setting('site_description', ''));
$qyBrand = qy_brand();
$qyBrandEn = qy_setting('brand_en', 'AUTUMN NOTES');
$qyLogo = trim(qy_setting('logo', ''));
$qyNav = qy_nav_items();
$qyCategories = qy_categories();
$qyCatCounts = qy_cat_counts();
$qyAuthor = qy_author();
$qyAdHeader = trim(qy_setting('ad_header', ''));
$qyDate = date('Y.m.d');
$qyWeek = ['周日', '周一', '周二', '周三', '周四', '周五', '周六'][(int) date('w')];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($qyTitle) ?></title>
<meta name="keywords" content="<?= e($seoKeywords ?? setting('site_keywords', '')) ?>">
<meta name="description" content="<?= e($qyDesc) ?>">
<meta name="theme-color" content="#f3f0e8">
<link rel="icon" href="/theme/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/theme/style.css?v=1.0.0">
<?= theme_setting('inject_head', '') ?>
</head>
<body class="qy-body qy-<?= e($qyPageType) ?> <?= e($qyBodyClass) ?>">
<div class="qy-grain" aria-hidden="true"></div>

<header class="qy-header" id="qyTop">
  <div class="qy-wrap qy-head-main">
    <h1 class="qy-sr-only"><?= e($qyBrand) ?> · <?= e(setting('site_slogan', '记录真实建站踩坑，也记录日子。')) ?></h1>
    <a class="qy-brand" href="/" aria-label="<?= e($qyBrand) ?>">
      <?php if ($qyLogo !== ''): ?>
      <img class="qy-logo-img" src="<?= e($qyLogo) ?>" alt="<?= e($qyBrand) ?>">
      <?php else: ?>
      <span class="qy-logo-seal"><i></i><b>秋</b></span>
      <?php endif; ?>
      <span class="qy-brand-copy">
        <strong><?= e($qyBrand) ?></strong>
        <small><?= e($qyBrandEn) ?></small>
      </span>
    </a>

    <div class="qy-masthead-note">
      <span><?= e(setting('site_slogan', '记录真实建站踩坑，也记录日子。')) ?></span>
      <em><?= e(qy_setting('author_location', '甘肃 · 酒泉')) ?> / <?= e($qyDate) ?></em>
    </div>

    <div class="qy-head-tools">
      <a class="qy-head-about" href="<?= qy_page_url('m-about') ?>">关于本站</a>
      <button class="qy-menu-btn" type="button" aria-label="打开菜单" aria-expanded="false" aria-controls="qyDrawer">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <div class="qy-navline">
    <div class="qy-wrap qy-navline-in">
      <nav class="qy-nav" aria-label="主导航">
        <?php foreach ($qyNav as $item):
          $path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
          $isHome = $qyPageType === 'home' && ($item['url'] === '/' || $item['url'] === '');
          $isCat = $qyPageType === 'category' && str_starts_with($item['url'], '/c/');
          $isPage = in_array($qyPageType, ['page', 'categories', 'archive'], true) && $item['url'] !== '/' && str_starts_with($path, rtrim((string) parse_url($item['url'], PHP_URL_PATH), '/'));
        ?>
        <a class="<?= $isHome || $isCat || $isPage ? 'is-active' : '' ?>" href="<?= e($item['url']) ?>" target="<?= e($item['target']) ?>"><?= e($item['name']) ?></a>
        <?php endforeach; ?>
        <?php if ($qyCategories): ?>
        <div class="qy-nav-drop">
          <button type="button">栏目 <span>▾</span></button>
          <div class="qy-nav-drop-panel">
            <?php foreach ($qyCategories as $c): ?>
            <a href="<?= qy_cat_url($c['slug']) ?>"><span><?= e($c['name']) ?></span><em><?= (int) ($qyCatCounts[(int) $c['id']] ?? 0) ?></em></a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </nav>
      <div class="qy-nav-tools">
        <span class="qy-today"><?= e($qyWeek) ?> · <?= e($qyDate) ?></span>
        <a class="qy-weather" href="<?= qy_page_url('m-about') ?>"><i></i>酒泉 · 冬日</a>
        <form class="qy-search" action="/search" method="get" role="search">
          <input type="search" name="kw" value="<?= e((string) request()->get('kw', '')) ?>" placeholder="输入关键词搜索" aria-label="搜索">
          <button type="submit" aria-label="搜索">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.6"></circle><path d="m16 16 4 4"></path></svg>
          </button>
        </form>
      </div>
    </div>
  </div>
</header>

<?php if ($qyAdHeader !== ''): ?>
<div class="qy-wrap qy-ad-head"><?= $qyAdHeader ?></div>
<?php endif; ?>

<div class="qy-drawer" id="qyDrawer" aria-hidden="true">
  <div class="qy-drawer-panel">
    <div class="qy-drawer-head">
      <span><?= e($qyBrand) ?> / <?= e($qyBrandEn) ?></span>
      <button type="button" class="qy-drawer-close" aria-label="关闭菜单">×</button>
    </div>
    <nav class="qy-drawer-nav">
      <?php foreach ($qyNav as $item): ?><a href="<?= e($item['url']) ?>" target="<?= e($item['target']) ?>"><?= e($item['name']) ?><i>↗</i></a><?php endforeach; ?>
    </nav>
    <div class="qy-drawer-cats">
      <h4>栏目</h4>
      <?php foreach ($qyCategories as $c): ?><a href="<?= qy_cat_url($c['slug']) ?>"><?= e($c['name']) ?><em><?= (int) ($qyCatCounts[(int) $c['id']] ?? 0) ?></em></a><?php endforeach; ?>
    </div>
    <form class="qy-drawer-search" action="/search" method="get">
      <input type="search" name="kw" placeholder="搜索文章">
      <button type="submit">搜索</button>
    </form>
    <p class="qy-drawer-foot"><?= e(qy_setting('author_location', '甘肃 · 酒泉')) ?> · 写作与建站笔记</p>
  </div>
</div>
<div class="qy-drawer-mask" id="qyDrawerMask" aria-hidden="true"></div>

<main class="qy-main">
