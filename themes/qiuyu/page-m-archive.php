<?php
require_once __DIR__ . '/_helpers.php';
$qyPageType = 'archive';
$qyBodyClass = 'qy-archive-page';
$qyPageRow = $row ?? [];
$qyTitle = '文章归档 - ' . setting('site_name', '秋屿手记');
$qyDesc = '按年份翻看全部文章，像翻一本旧笔记。';
$qyArchive = qy_archive();
require __DIR__ . '/_top.php';
?>

<section class="qy-page-banner qy-archive-banner">
  <div class="qy-wrap qy-banner-in">
    <div class="qy-banner-copy">
      <span class="qy-eyebrow">ARCHIVE / 文章归档</span>
      <h1>今年写下的，和更早以前写下的。</h1>
      <p>按时间往回翻。每一条都是一个当时没想明白、后来写清楚了的问题。</p>
    </div>
    <div class="qy-banner-count"><b><?= (int) qy_stats()['articles'] ?></b><span>篇在册</span></div>
  </div>
</section>

<div class="qy-wrap qy-layout qy-page-layout">
  <div class="qy-content">
    <div class="qy-archive">
      <?php foreach ($qyArchive as $year => $posts): ?>
      <section class="qy-year">
        <div class="qy-year-head"><h2><?= e((string) $year) ?></h2><span><?= count($posts) ?> 篇</span><i></i></div>
        <ul>
          <?php foreach ($posts as $p): ?>
          <li>
            <time><?= e(qy_date($p['create_time'], 'm-d')) ?></time>
            <span class="qy-archive-cat"><?= e(qy_cat_name((int) ($p['category_id'] ?? 0))) ?></span>
            <a href="<?= qy_post_url((int) $p['id']) ?>"><?= e($p['title']) ?></a>
          </li>
          <?php endforeach; ?>
        </ul>
      </section>
      <?php endforeach; ?>
      <?php if (!$qyArchive): ?><div class="qy-empty">还没有文章可归档。</div><?php endif; ?>
    </div>
    <?php if (!empty($qyPageRow['content'])): ?>
    <article class="qy-article qy-page-extra"><?= $qyPageRow['content'] ?></article>
    <?php endif; ?>
  </div>
  <?php include __DIR__ . '/_sidebar.php'; ?>
</div>

<?php include __DIR__ . '/_bottom.php'; ?>
