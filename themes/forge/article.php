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
?>
<section class="fg-page-hero fg-page-hero-sm">
  <img src="<?= e($cover !== '' ? $cover : '/theme/f-journal1.png') ?>" alt="<?= e($title) ?>">
  <div class="fg-wrap">
    <small><?= e(strtoupper((string) ($cat['slug'] ?? 'JOURNAL'))) ?> / ENTRY</small>
    <h1><?= e($title) ?></h1>
    <?php if ($t): ?><p><?= e(date('Y.m.d', $t)) ?><?php if (!empty($row['author'])): ?> · <?= e((string) $row['author']) ?><?php endif; ?></p><?php endif; ?>
  </div>
</section>

<div class="fg-page-body">
  <div class="fg-wrap fg-article-body">
    <div class="fg-crumb">
      <a href="<?= e(lang_path('/')) ?>"><?= e(fg_t('首页', 'Home')) ?></a><span>/</span>
      <?php if ($cat): ?><a href="<?= e(lang_path('/c/' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a><span>/</span><?php endif; ?>
      <?= e(fg_t('日志', 'Journal')) ?>
    </div>
    <article class="fg-article">
      <?php if ($showCover): ?><img class="fg-cover" src="<?= e($cover) ?>" alt="<?= e($title) ?>"><?php endif; ?>
      <div class="fg-content"><?= $content ?></div>
      <div class="fg-prevnext">
        <a href="<?= e($prev ? lang_path('/a/' . (int) $prev['id']) : 'javascript:;') ?>"<?= $prev ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(fg_t('上一篇', 'PREVIOUS')) ?></span><?= e($prev['title'] ?? fg_t('没有了', 'Nothing here')) ?>
        </a>
        <a href="<?= e($next ? lang_path('/a/' . (int) $next['id']) : 'javascript:;') ?>"<?= $next ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(fg_t('下一篇', 'NEXT')) ?></span><?= e($next['title'] ?? fg_t('没有了', 'Nothing here')) ?>
        </a>
      </div>
    </article>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
