<?php include __DIR__ . '/_top.php'; ?>
<?php
$cat = $cat ?? ['name' => fg_t('训练日志', 'Journal'), 'slug' => ''];
$articles = $articles ?? [];
$subNav = $subNav ?? [];
$total = $total ?? count($articles);
$pager = $pager ?? '';
$catSlug = (string) ($cat['slug'] ?? '');
$catName = (string) ($cat['name'] ?? fg_t('训练日志', 'Journal'));
$isSearch = $catSlug === '' && !empty($kw);
$sideItems = [];
if ($subNav) { $sideItems = $subNav; }
elseif ($catSlug !== '') { $sideItems[] = ['id' => (int) ($cat['id'] ?? 0), 'name' => $catName, 'slug' => $catSlug]; }
else { foreach ($nav as $c) { $sideItems[] = ['id' => (int) $c['id'], 'name' => (string) $c['name'], 'slug' => (string) $c['slug']]; } }
$sideNow = (int) ($cat['id'] ?? 0);
?>
<section class="fg-page-hero fg-page-hero-sm">
  <img src="/theme/f-about.jpg" alt="<?= e($catName) ?>">
  <div class="fg-wrap">
    <small><?= e(strtoupper($catSlug ?: 'SEARCH')) ?> / INDEX</small>
    <h1><?= e($isSearch ? fg_t('搜索结果', 'Search results') : $catName) ?></h1>
    <p><?= e($isSearch ? fg_t('训练、营养与恢复', 'TRAINING · NUTRITION · RECOVERY') : fg_t('动作、力量、恢复与会员故事', 'MOVEMENT · STRENGTH · RECOVERY · STORIES')) ?></p>
  </div>
</section>

<div class="fg-page-body">
  <div class="fg-wrap">
    <div class="fg-page-grid">
      <aside class="fg-side">
        <h3><?= e(fg_t('内容导航', 'Index')) ?></h3>
        <ul>
          <?php foreach ($sideItems as $s): ?>
            <li class="<?= (!$isSearch && (int) $s['id'] === $sideNow) ? 'now' : '' ?>">
              <a href="<?= e(lang_path('/c/' . $s['slug'])) ?>"><?= e($s['name']) ?></a>
            </li>
          <?php endforeach; ?>
          <li class="fg-side-contact"><a href="<?= e($contactUrl) ?>"><?= e(fg_t('预约体验', 'Book a trial')) ?> ↗</a></li>
        </ul>
      </aside>

      <div class="fg-list-main">
        <div class="fg-crumb">
          <a href="<?= e(lang_path('/')) ?>"><?= e(fg_t('首页', 'Home')) ?></a><span>/</span><?= e($catName) ?>
          <em><?= (int) $total ?> <?= e(fg_t('篇', 'ENTRIES')) ?></em>
        </div>

        <?php if ($articles): ?>
          <div class="fg-article-grid">
            <?php foreach ($articles as $a): $t = strtotime((string) ($a['create_time'] ?? '')); ?>
            <a class="fg-article-card" href="<?= e(lang_path('/a/' . (int) $a['id'])) ?>">
              <div class="fg-article-img"><img src="<?= e(($a['cover'] ?? '') !== '' ? $a['cover'] : '/theme/f-journal1.png') ?>" alt="<?= e((string) $a['title']) ?>" loading="lazy"></div>
              <div class="fg-article-txt">
                <?php if ($t): ?><span><?= e(date('Y.m.d', $t)) ?></span><?php endif; ?>
                <h3><?= e((string) $a['title']) ?></h3>
                <p><?= e(mb_substr(trim(strip_tags((string) ($a['summary'] ?: $a['content']))), 0, 76, 'UTF-8')) ?></p>
                <em><?= e(fg_t('阅读全文', 'READ MORE')) ?> ↗</em>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="fg-empty"><?= e(fg_t('暂无内容，换个关键词试试。', 'Nothing here. Try another keyword.')) ?></div>
        <?php endif; ?>
        <?php if ($pager): ?><div class="fg-pager"><?= $pager ?></div><?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
