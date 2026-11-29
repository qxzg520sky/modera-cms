<?php include __DIR__ . '/_top.php'; ?>
<?php
$cat      = $cat ?? ['name' => '旅行手记', 'slug' => 'voyage', 'seo_description' => ''];
$articles = $articles ?? [];
$total    = $total ?? count($articles);
$pager    = $pager ?? '';
$catName  = (string) ml($cat, 'name');
$catDesc  = trim((string) ml($cat, 'seo_description'));
if ($catDesc === '') {
    $catDesc = '航线上的城市、河岸的清晨、甲板上的黄昏。把旅行中值得记下的事，写在这里。';
}
?>

<section class="wj-page-hero">
  <div class="wj-page-hero-bg" style="background-image:url('/theme/dest-rhine.jpg')"></div>
  <div class="wj-wrap wj-page-hero-inner">
    <div class="wj-crumb"><a href="<?= e(lang_path('/')) ?>">首页</a><span>/</span><em><?= e($catName) ?></em></div>
    <span class="wj-kicker light">JOURNAL OF THE RIVER</span>
    <h1><?= e($catName) ?></h1>
    <p><?= e($catDesc) ?></p>
  </div>
</section>

<section class="wj-list">
  <div class="wj-wrap">
    <div class="wj-list-head" data-reveal>
      <div><span class="wj-kicker">STORIES</span><h2>河流写下的，欧洲侧记</h2></div>
      <span class="wj-count">共 <?= (int) $total ?> 篇</span>
    </div>
    <?php if ($articles): ?>
    <div class="wj-list-grid">
      <?php foreach ($articles as $i => $a): ?>
      <article class="wj-post-card" data-reveal data-delay="<?= $i % 3 ?>">
        <a class="wj-post-media" href="<?= e(wj_article_url($a)) ?>">
          <img src="<?= e(wj_cover($a)) ?>" alt="<?= e(wj_title($a)) ?>" loading="lazy">
          <span><?= e(wj_date($a, 'm.d')) ?></span>
        </a>
        <div class="wj-post-body">
          <div class="wj-journal-meta"><span><?= e($catName) ?></span><em><?= e(wj_date($a, 'Y.m.d')) ?></em></div>
          <h3><a href="<?= e(wj_article_url($a)) ?>"><?= e(wj_title($a)) ?></a></h3>
          <p><?= e(wj_summary($a, 92)) ?></p>
          <a class="wj-text-link" href="<?= e(wj_article_url($a)) ?>">阅读手记 <span>→</span></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <div class="wj-empty">第一封信，还在河上。</div>
    <?php endif; ?>
    <?php if ($pager): ?><div class="wj-pager"><?= $pager ?></div><?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
