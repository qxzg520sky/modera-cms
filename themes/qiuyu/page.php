<?php
require_once __DIR__ . '/_helpers.php';
$qyPageType = 'page';
$qyBodyClass = 'qy-page-view';
$qyPageRow = $row ?? [];
$qyTitle = ($qyPageRow['seo_title'] ?? '') ?: (($qyPageRow['title'] ?? '页面') . ' - ' . setting('site_name', '秋屿手记'));
$qyDesc = ($qyPageRow['seo_description'] ?? '') ?: setting('site_description', '');
require __DIR__ . '/_top.php';
?>

<section class="qy-page-banner qy-simple-banner">
  <div class="qy-wrap qy-banner-in">
    <div class="qy-banner-copy">
      <span class="qy-eyebrow">PAGE / 单页</span>
      <h1><?= e($qyPageRow['title'] ?? '') ?></h1>
      <p><?= e($qyDesc) ?></p>
    </div>
    <div class="qy-banner-stamp"><span>秋屿</span><b>手记</b></div>
  </div>
</section>

<div class="qy-wrap qy-layout qy-page-layout">
  <div class="qy-content">
    <article class="qy-article qy-static-page">
      <div class="qy-article-body">
        <?= $qyPageRow['content'] ?? '' ?>
      </div>
    </article>
    <?= article_comments($qyPageRow) ?>
  </div>
  <?php include __DIR__ . '/_sidebar.php'; ?>
</div>

<?php include __DIR__ . '/_bottom.php'; ?>
