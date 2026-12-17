<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'archive';
$cxBodyClass = 'cx-archive-page';
$cxPageRow = $row ?? [];
$cxTitle = '文章归档 - ' . setting('site_name', '潮汐笔记');
$cxDesc = '按年份翻看全部文章，像沿海岸线往回走。';
$cxArchive = cx_archive();
require __DIR__ . '/_top.php';
?>

<section class="cx-banner">
  <div class="cx-banner-in">
    <div>
      <span class="cx-eyebrow">ARCHIVE / 文章归档</span>
      <h1>写下的，和更早以前写下的。</h1>
      <p>按时间往回翻。每一条都是一个当时没想明白、后来写清楚了的问题。</p>
    </div>
    <div class="cx-banner-num"><b><?= (int) cx_stats()['articles'] ?></b><span>篇在册</span></div>
  </div>
</section>

<div class="cx-archive">
  <?php foreach ($cxArchive as $year => $posts): ?>
  <section class="cx-year">
    <div class="cx-year-head"><h2><?= e((string) $year) ?></h2><span><?= count($posts) ?> 篇</span><i></i></div>
    <ul>
      <?php foreach ($posts as $p): ?>
      <li>
        <time><?= e(cx_date($p['create_time'], 'm-d')) ?></time>
        <span class="cx-archive-cat"><?= e(cx_cat_name((int) ($p['category_id'] ?? 0))) ?></span>
        <a href="<?= cx_post_url((int) $p['id']) ?>"><?= e($p['title']) ?></a>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endforeach; ?>
  <?php if (!$cxArchive): ?><div class="cx-empty">还没有文章可归档。</div><?php endif; ?>
</div>

<?php if (!empty($cxPageRow['content'])): ?>
<article class="cx-article cx-page-extra"><div class="cx-article-shell"><div class="cx-article-body"><?= $cxPageRow['content'] ?></div></div></article>
<?php endif; ?>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
