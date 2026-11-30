<?php include __DIR__ . '/_top.php'; ?>
<?php
$cat = $cat ?? ['name' => at_t('日志', 'Journal'), 'slug' => ''];
$articles = $articles ?? [];
$subNav = $subNav ?? [];
$total = $total ?? count($articles);
$pager = $pager ?? '';
$catSlug = (string) ($cat['slug'] ?? '');
$catName = (string) ($cat['name'] ?? at_t('日志', 'Journal'));
$isSearch = $catSlug === '' && !empty($kw);
$sideItems = [];
if ($subNav) {
    $sideItems = $subNav;
} elseif ($catSlug !== '') {
    $sideItems[] = ['id' => (int) ($cat['id'] ?? 0), 'name' => $catName, 'slug' => $catSlug];
} else {
    foreach ($nav as $c) {
        $sideItems[] = ['id' => (int) $c['id'], 'name' => (string) $c['name'], 'slug' => (string) $c['slug']];
    }
}
$sideNow = (int) ($cat['id'] ?? 0);
?>
<section class="at-page-hero">
  <div class="at-wrap at-page-hero-in">
    <div>
      <span class="at-kicker">JOURNAL / INDEX</span>
      <h1><?= e($isSearch ? at_t('搜索结果', 'Search results') : $catName) ?></h1>
    </div>
    <div class="at-page-hero-side">
      <p><?= e(at_t('关于品牌、产品、代码与工作室的笔记。写给正在做决定的人。', 'Notes on brands, products, code and studio life. For people making decisions.')) ?></p>
      <span>2024 — 2026</span>
    </div>
  </div>
</section>

<div class="at-page-body">
  <div class="at-wrap">
    <div class="at-crumb">
      <a href="<?= e(lang_path('/')) ?>"><?= e(at_t('首页', 'Home')) ?></a><span>/</span><?= e($catName) ?>
      <em><?= e(at_t('共', 'Total')) ?> <?= (int) $total ?> <?= e(at_t('篇', 'notes')) ?></em>
    </div>

    <?php if ($sideItems): ?>
    <div class="at-filter">
      <?php foreach ($sideItems as $s): ?>
      <a class="<?= (!$isSearch && (int) $s['id'] === $sideNow) ? 'now' : '' ?>" href="<?= e(lang_path('/c/' . $s['slug'])) ?>"><?= e($s['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($articles): ?>
    <div class="at-article-grid">
      <?php foreach ($articles as $a): $t = strtotime((string) ($a['create_time'] ?? '')); ?>
      <a class="at-article-card" href="<?= e(lang_path('/a/' . (int) $a['id'])) ?>">
        <div class="at-article-img"><img src="<?= e(($a['cover'] ?? '') !== '' ? $a['cover'] : '/theme/atelier-work2.jpg') ?>" alt="<?= e((string) $a['title']) ?>" loading="lazy"></div>
        <div class="at-article-txt">
          <div class="at-article-meta"><?php if ($t): ?><time><?= e(date('Y.m.d', $t)) ?></time><?php endif; ?><span><?= e(at_t('笔记', 'NOTE')) ?></span></div>
          <h3><?= e((string) $a['title']) ?></h3>
          <p><?= e(mb_substr(trim(strip_tags((string) ($a['summary'] ?: $a['content']))), 0, 94, 'UTF-8')) ?></p>
          <em><?= e(at_t('阅读全文', 'Read note')) ?> ↗</em>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="at-empty"><?= e(at_t('暂无内容，换个关键词试试。', 'Nothing here yet. Try another keyword.')) ?></div>
    <?php endif; ?>
    <?php if ($pager): ?><div class="at-pager"><?= $pager ?></div><?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
