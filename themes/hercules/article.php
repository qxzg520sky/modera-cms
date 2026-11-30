<?php include __DIR__ . '/_top.php'; ?>
<?php
$row = $row ?? [];
$cat = $cat ?? null;
$prev = $prev ?? null;
$next = $next ?? null;
$t = strtotime((string) ($row['create_time'] ?? ''));
$content = (string) ($row['content'] ?? '');
$cover = trim((string) ($row['cover'] ?? ''));
$showCover = $cover !== '' && ($content === '' || strpos($content, $cover) === false);
$title = (string) ($row['title'] ?? '');
$fallback = '/theme/gym-blog1.png';
?>
<section class="hc-page-hero hc-page-hero-sm">
  <img src="<?= e($cover !== '' ? $cover : $fallback) ?>" alt="<?= e($title) ?>">
  <div class="hc-wrap">
    <small><?= e(strtoupper((string) ($cat['slug'] ?? 'JOURNAL'))) ?></small>
    <h1><?= e($title) ?></h1>
    <?php if ($t): ?><p><?= e(date('Y.m.d', $t)) ?><?php if (!empty($row['author'])): ?> · <?= e((string) $row['author']) ?><?php endif; ?></p><?php endif; ?>
  </div>
</section>

<div class="hc-page-body">
  <div class="hc-wrap hc-article-body">
    <div class="hc-crumb">
      <a href="<?= e(lang_path('/')) ?>"><?= e(hc_t('首页', 'Home')) ?></a><span>/</span>
      <?php if ($cat): ?><a href="<?= e(lang_path('/c/' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a><span>/</span><?php endif; ?>
      <?= e(hc_t('详情', 'Article')) ?>
    </div>
    <article class="hc-article">
      <?php if ($showCover): ?><img class="hc-cover" src="<?= e($cover) ?>" alt="<?= e($title) ?>"><?php endif; ?>
      <div class="hc-content"><?= $content ?></div>
      <div class="hc-prevnext">
        <a href="<?= e($prev ? lang_path('/a/' . (int) $prev['id']) : 'javascript:;') ?>"<?= $prev ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(hc_t('上一篇', 'Previous')) ?></span><?= e($prev['title'] ?? hc_t('没有了', 'Nothing here')) ?>
        </a>
        <a href="<?= e($next ? lang_path('/a/' . (int) $next['id']) : 'javascript:;') ?>"<?= $next ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(hc_t('下一篇', 'Next')) ?></span><?= e($next['title'] ?? hc_t('没有了', 'Nothing here')) ?>
        </a>
      </div>
    </article>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
