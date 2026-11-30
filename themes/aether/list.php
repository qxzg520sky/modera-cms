<?php include __DIR__ . '/_top.php'; ?>
<?php
$cat = $cat ?? ['name' => ae_t('洞察', 'Insights'), 'slug' => ''];
$articles = $articles ?? [];
$subNav = $subNav ?? [];
$total = $total ?? count($articles);
$pager = $pager ?? '';
$catSlug = (string) ($cat['slug'] ?? '');
$catName = (string) ($cat['name'] ?? ae_t('洞察', 'Insights'));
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
<section class="ae-page-hero">
  <div class="ae-page-hero-bg"><img src="/theme/aether-about.jpg" alt=""></div>
  <div class="ae-wrap">
    <span class="ae-kicker light"><?= e(strtoupper($catSlug ?: 'INSIGHTS')) ?></span>
    <h1><?= e($isSearch ? ae_t('搜索结果', 'Search results') : $catName) ?></h1>
    <p><?= e($isSearch ? ae_t('与 AI 基础设施、产品与工程相关的内容', 'Notes on AI infrastructure, product and engineering') : ae_t('工程复盘、产品方法与安全合规', 'Engineering reviews, product methods and safety')) ?></p>
  </div>
</section>

<div class="ae-page-body">
  <div class="ae-wrap">
    <?php if ($sideItems): ?>
    <div class="ae-page-grid">
      <aside class="ae-side">
        <span class="ae-kicker">EXPLORE</span>
        <h3><?= e(ae_t('内容导航', 'Topics')) ?></h3>
        <ul>
          <?php foreach ($sideItems as $s): ?>
            <li class="<?= (!$isSearch && (int) $s['id'] === $sideNow) ? 'now' : '' ?>"><a href="<?= e(lang_path('/c/' . $s['slug'])) ?>"><?= e($s['name']) ?><i>→</i></a></li>
          <?php endforeach; ?>
        </ul>
        <a class="ae-side-cta" href="<?= e($contactUrl) ?>"><?= e(ae_t('预约技术咨询', 'Book a technical call')) ?> ↗</a>
      </aside>
      <div class="ae-list-main">
    <?php else: ?>
      <div class="ae-list-main">
    <?php endif; ?>

        <div class="ae-crumb">
          <a href="<?= e(lang_path('/')) ?>"><?= e(ae_t('首页', 'Home')) ?></a><span>/</span><?= e($catName) ?>
          <em><?= e(ae_t('共', 'Total')) ?> <?= (int) $total ?> <?= e(ae_t('篇', 'articles')) ?></em>
        </div>

        <?php if ($articles): ?>
        <div class="ae-article-grid">
          <?php foreach ($articles as $a): $t = strtotime((string) ($a['create_time'] ?? '')); ?>
          <a class="ae-article-card" href="<?= e(lang_path('/a/' . (int) $a['id'])) ?>">
            <div class="ae-article-img"><img src="<?= e(($a['cover'] ?? '') !== '' ? $a['cover'] : '/theme/aether-sol2.jpg') ?>" alt="<?= e((string) $a['title']) ?>" loading="lazy"></div>
            <div class="ae-article-txt">
              <div class="ae-article-meta"><?php if ($t): ?><time><?= e(date('Y.m.d', $t)) ?></time><?php endif; ?><span><?= e(ae_t('洞察', 'INSIGHT')) ?></span></div>
              <h3><?= e((string) $a['title']) ?></h3>
              <p><?= e(mb_substr(trim(strip_tags((string) ($a['summary'] ?: $a['content']))), 0, 76, 'UTF-8')) ?></p>
              <em><?= e(ae_t('阅读全文', 'Read article')) ?> ↗</em>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="ae-empty"><?= e(ae_t('暂无内容，换个关键词试试。', 'Nothing here yet. Try another keyword.')) ?></div>
        <?php endif; ?>
        <?php if ($pager): ?><div class="ae-pager"><?= $pager ?></div><?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
