<?php include __DIR__ . '/_top.php'; ?>
<?php
$catName = ($sqLang && !empty($cat['name_en'])) ? $cat['name_en'] : (string) ($cat['name'] ?? '案例');
$tabs = $subNav ?? [];
$rootSlug = (string) ($tabs[0]['slug'] ?? ($cat['slug'] ?? ''));
$isWork = ($rootSlug === 'shiqi-works');
$currentId = (int) ($cat['id'] ?? 0);
$total = (int) ($total ?? count($articles ?? []));
if (!empty($articles)) {
    usort($articles, function ($a, $b) use ($isWork) {
        if ($isWork) {
            $ta = (int) ($a['is_top'] ?? 0); $tb = (int) ($b['is_top'] ?? 0);
            if ($ta !== $tb) { return $tb <=> $ta; }
        }
        return strtotime((string) ($b['create_time'] ?? 'now')) <=> strtotime((string) ($a['create_time'] ?? 'now'));
    });
}
?>
<?php if ($isWork): ?>
<section class="sq-list-hero">
  <div class="sq-wrap">
    <div class="sq-crumb"><a href="<?= sq_e(sq_url('/')) ?>"><?= sq_t('首页','Home') ?></a><i>/</i><span><?= sq_e($catName) ?></span></div>
    <div class="sq-list-head">
      <h1><span>WORK</span> / <?= $sqLang ? 'Selected' : '案例' ?></h1>
      <p><?= $sqLang ? 'Identity, packaging and retail projects. Filter by what you need, not by industry.' : '品牌形象、包装与终端项目。按你要解决的问题筛，不按行业堆。' ?></p>
    </div>
    <?php if ($tabs): ?>
    <div class="sq-chips">
      <a class="sq-chip<?= $currentId === (int) $tabs[0]['id'] ? ' is-active' : '' ?>" href="<?= sq_e(sq_url('/c/' . $tabs[0]['slug'])) ?>"><?= $sqLang ? 'All' : '全部' ?><em><?= $total ?></em></a>
      <?php foreach (array_slice($tabs, 1) as $t): ?>
      <a class="sq-chip<?= $currentId === (int) $t['id'] ? ' is-active' : '' ?>" href="<?= sq_e(sq_url('/c/' . $t['slug'])) ?>"><?= sq_e($t['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php else: ?>
<section class="sqx-news-banner">
  <div class="sq-wrap">
    <h1><?= $sqLang ? 'Insight shared, in real time.' : '实时聚焦　资讯共享' ?></h1>
    <p><?= $sqLang ? 'With you, better because of you.' : '与您一起，为出色而更出色' ?></p>
  </div>
</section>
<section class="sqx-news-head">
  <div class="sq-wrap">
    <div class="sq-list-head">
      <h1>NEWS / <?= $sqLang ? 'Journal' : '动态' ?></h1>
      <p><?= $sqLang ? 'Notes from the studio: method, production, mistakes and things we learned on site.' : '工作室里的笔记：方法、制作、踩过的坑，以及现场学到的事。' ?></p>
    </div>
    <?php if ($tabs): ?>
    <div class="sq-chips">
      <a class="sq-chip<?= $currentId === (int) $tabs[0]['id'] ? ' is-active' : '' ?>" href="<?= sq_e(sq_url('/c/' . $tabs[0]['slug'])) ?>"><?= $sqLang ? 'All' : '全部' ?><em><?= $total ?></em></a>
      <?php foreach (array_slice($tabs, 1) as $t): ?>
      <a class="sq-chip<?= $currentId === (int) $t['id'] ? ' is-active' : '' ?>" href="<?= sq_e(sq_url('/c/' . $t['slug'])) ?>"><?= sq_e($t['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($isWork): ?>
<section class="sq-works-page">
  <div class="sq-wrap">
    <?php if (!empty($articles)): ?>
    <div class="sq-work-grid">
      <?php foreach ($articles as $idx => $a):
        $t = ($sqLang && !empty($a['title_en'])) ? $a['title_en'] : (string) $a['title'];
        $cn = sq_cat_name((int) ($a['category_id'] ?? 0));
        $cover = sq_cover($a['cover'] ?? '', ['work-brand.webp','work-pack.webp','work-store.webp','work-book.webp'][$idx % 4]);
      ?>
      <a class="sq-work" href="<?= sq_e(sq_url('/a/' . (int) $a['id'])) ?>">
        <img src="<?= sq_e($cover) ?>" alt="<?= sq_e($t) ?>" loading="lazy">
        <span class="sq-work-shade"></span>
        <span class="sq-work-cap"><i><?= sq_e($cn) ?></i><b><?= sq_e($t) ?></b><em><?= sprintf('%02d', $idx + 1) ?> / VIEW CASE ↗</em></span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="sq-empty"><?= $sqLang ? 'No projects in this category yet.' : '这个分类还没有案例，先看看全部。' ?> <a href="<?= sq_e(sq_url('/c/shiqi-works')) ?>" style="border-bottom:1px solid"><?= sq_t('全部案例','All work') ?></a></p>
    <?php endif; ?>
    <?php if (!empty($pager)): ?><div class="sq-pager"><?= $pager ?></div><?php endif; ?>
  </div>
</section>

<?php else: ?>
<section class="sq-news-page">
  <div class="sq-wrap">
    <?php if (!empty($articles)): ?>
    <div class="sq-news-list">
      <?php foreach ($articles as $idx => $a):
        $t = ($sqLang && !empty($a['title_en'])) ? $a['title_en'] : (string) $a['title'];
        $sum = ($sqLang && !empty($a['summary_en'])) ? $a['summary_en'] : (string) ($a['summary'] ?? '');
        $nd = strtotime((string) ($a['create_time'] ?? 'now'));
        $cn = sq_cat_name((int) ($a['category_id'] ?? 0));
        $cover = sq_cover($a['cover'] ?? '', ['work-brand.webp','work-book.webp','work-pack.webp'][$idx % 3]);
      ?>
      <a class="sq-news-item" href="<?= sq_e(sq_url('/a/' . (int) $a['id'])) ?>">
        <figure><img src="<?= sq_e($cover) ?>" alt="<?= sq_e($t) ?>" loading="lazy"></figure>
        <div>
          <h2><?= sq_e($t) ?></h2>
          <p><?= sq_e(mb_substr(strip_tags($sum), 0, 110)) ?></p>
          <div class="sq-news-meta"><span><?= sq_e($cn) ?></span><span><?= date('Y.m.d', $nd) ?></span><span><?= (int) ($a['views'] ?? 0) ?> <?= sq_t('次阅读','views') ?></span></div>
        </div>
        <time><b><?= date('m-d', $nd) ?></b><span><?= date('Y', $nd) ?></span></time>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="sq-empty"><?= $sqLang ? 'No notes in this category yet.' : '这个分类还没有内容，先看看全部动态。' ?> <a href="<?= sq_e(sq_url('/c/shiqi-news')) ?>" style="border-bottom:1px solid"><?= sq_t('全部动态','All notes') ?></a></p>
    <?php endif; ?>
    <?php if (!empty($pager)): ?><div class="sq-pager"><?= $pager ?></div><?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/_bottom.php'; ?>

