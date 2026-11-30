<?php include __DIR__ . '/_top.php'; ?>
<?php
$cat = $cat ?? ['name' => hc_t('健身日志', 'Journal'), 'slug' => ''];
$articles = $articles ?? [];
$subNav = $subNav ?? [];
$total = $total ?? count($articles);
$pager = $pager ?? '';
$catSlug = (string) ($cat['slug'] ?? '');
$catName = (string) ($cat['name'] ?? hc_t('健身日志', 'Journal'));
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
$heroImg = '/theme/gym-about-b.jpg';
?>
<section class="hc-page-hero hc-page-hero-sm">
  <img src="<?= e($heroImg) ?>" alt="<?= e($catName) ?>">
  <div class="hc-wrap">
    <small><?= e(strtoupper($catSlug ?: 'SEARCH')) ?></small>
    <h1><?= e($isSearch ? hc_t('搜索结果', 'Search results') : $catName) ?></h1>
    <p><?= e($isSearch ? hc_t('与训练、营养和恢复有关的内容', 'Notes on training, nutrition and recovery') : hc_t('训练方法、营养建议与会员故事', 'Training methods, nutrition advice and member stories')) ?></p>
  </div>
</section>

<div class="hc-page-body">
  <div class="hc-wrap">
    <?php if ($sideItems): ?>
    <div class="hc-page-grid">
      <aside class="hc-side">
        <h3><?= e(hc_t('内容导航', 'Explore')) ?></h3>
        <ul>
          <?php foreach ($sideItems as $s): ?>
            <li class="<?= (!$isSearch && (int) $s['id'] === $sideNow) ? 'now' : '' ?>">
              <a href="<?= e(lang_path('/c/' . $s['slug'])) ?>"><?= e($s['name']) ?></a>
            </li>
          <?php endforeach; ?>
          <li class="hc-side-contact"><a href="<?= e($contactUrl) ?>"><?= e(hc_t('预约体验课', 'Book a trial')) ?> →</a></li>
        </ul>
      </aside>
      <div class="hc-list-main">
    <?php else: ?>
      <div class="hc-list-main">
    <?php endif; ?>

        <div class="hc-crumb">
          <a href="<?= e(lang_path('/')) ?>"><?= e(hc_t('首页', 'Home')) ?></a><span>/</span><?= e($catName) ?>
          <em><?= e(hc_t('共', 'Total')) ?> <?= (int) $total ?> <?= e(hc_t('篇', 'posts')) ?></em>
        </div>

        <?php if ($articles): ?>
          <div class="hc-article-grid">
            <?php foreach ($articles as $a): $t = strtotime((string) ($a['create_time'] ?? '')); ?>
            <a class="hc-article-card" href="<?= e(lang_path('/a/' . (int) $a['id'])) ?>">
              <div class="hc-article-img"><img src="<?= e(($a['cover'] ?? '') !== '' ? $a['cover'] : '/theme/gym-program1.jpg') ?>" alt="<?= e((string) $a['title']) ?>" loading="lazy"></div>
              <div class="hc-article-txt">
                <?php if ($t): ?><span><?= e(date('Y.m.d', $t)) ?></span><?php endif; ?>
                <h3><?= e((string) $a['title']) ?></h3>
                <p><?= e(mb_substr(trim(strip_tags((string) ($a['summary'] ?: $a['content']))), 0, 80, 'UTF-8')) ?></p>
                <em><?= e(hc_t('阅读全文', 'Read more')) ?> →</em>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="hc-empty"><?= e(hc_t('暂无内容，换个关键词试试。', 'Nothing here yet. Try another keyword.')) ?></div>
        <?php endif; ?>
        <?php if ($pager): ?><div class="hc-pager"><?= $pager ?></div><?php endif; ?>

    <?php if ($sideItems): ?>
      </div>
    </div>
    <?php else: ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>

