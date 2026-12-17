<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'page';
$cxBodyClass = 'cx-page-view';
$cxPageRow = $row ?? [];
$cxTitle = ($cxPageRow['seo_title'] ?? '') ?: (($cxPageRow['title'] ?? '页面') . ' - ' . setting('site_name', '潮汐笔记'));
$cxDesc = ($cxPageRow['seo_description'] ?? '') ?: setting('site_description', '');
require __DIR__ . '/_top.php';
?>

<section class="cx-banner cx-banner-simple">
  <div class="cx-banner-in">
    <div>
      <span class="cx-eyebrow">PAGE / 单页</span>
      <h1><?= e($cxPageRow['title'] ?? '') ?></h1>
      <p><?= e($cxDesc) ?></p>
    </div>
    <div class="cx-banner-stamp"><b>潮汐</b><span>TIDE NOTES</span></div>
  </div>
</section>

<article class="cx-article cx-static-page">
  <div class="cx-article-shell">
    <div class="cx-article-body">
      <?= $cxPageRow['content'] ?? '' ?>
    </div>
  </div>
</article>

<?= article_comments($cxPageRow) ?>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
