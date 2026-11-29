<?php include __DIR__ . '/_top.php'; ?>
<?php
$cat      = $cat ?? ['name' => '山居手记', 'slug' => 'retreat', 'seo_description' => ''];
$articles = $articles ?? [];
$total    = $total ?? count($articles);
$pager    = $pager ?? '';
$catName  = (string) ml($cat, 'name');
$catDesc  = trim((string) ml($cat, 'seo_description'));
if ($catDesc === '') {
    $catDesc = '山里的花期、茶事、客房与来往的人。把慢慢发生的事，写成一封封手记。';
}
$catSlug  = (string) ($cat['slug'] ?? 'retreat');
?>

<section class="thy-page-hero">
  <div class="thy-page-hero-bg" style="background-image:url('/theme/pavilion.jpg')"></div>
  <div class="thy-wrap thy-page-hero-inner">
    <div class="thy-crumb"><a href="<?= e(lang_path('/')) ?>">首页</a><span>/</span><em><?= e($catName) ?></em></div>
    <span class="thy-kicker light">JOURNAL OF THE MOUNTAIN</span>
    <h1><?= e($catName) ?></h1>
    <p><?= e($catDesc) ?></p>
  </div>
</section>

<section class="thy-list">
  <div class="thy-wrap">
    <div class="thy-list-head" data-reveal>
      <div><span class="thy-kicker">STORIES</span><h2>山中无别事，只有四时</h2></div>
      <span class="thy-count">共 <?= (int) $total ?> 篇</span>
    </div>

    <?php if ($articles): ?>
    <div class="thy-list-grid">
      <?php foreach ($articles as $i => $a): ?>
      <article class="thy-post-card" data-reveal data-delay="<?= $i % 3 ?>">
        <a class="thy-post-media" href="<?= e(thy_article_url($a)) ?>">
          <img src="<?= e(thy_cover($a)) ?>" alt="<?= e(thy_title($a)) ?>" loading="lazy">
          <span><?= e(thy_date($a, 'm.d')) ?></span>
        </a>
        <div class="thy-post-body">
          <div class="thy-journal-meta"><span><?= e($catName) ?></span><em><?= e(thy_date($a, 'Y.m.d')) ?></em></div>
          <h3><a href="<?= e(thy_article_url($a)) ?>"><?= e(thy_title($a)) ?></a></h3>
          <p><?= e(thy_summary($a, 92)) ?></p>
          <a class="thy-text-link" href="<?= e(thy_article_url($a)) ?>">阅读手记 <span>→</span></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <div class="thy-empty">山里的第一封手记，正在写。</div>
    <?php endif; ?>

    <?php if ($pager): ?><div class="thy-pager"><?= $pager ?></div><?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
