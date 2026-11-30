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
<section class="ae-page-hero ae-page-hero-sm">
  <div class="ae-page-hero-bg"><img src="<?= e($cover !== '' ? $cover : '/theme/aether-sol1.jpg') ?>" alt="<?= e($title) ?>"></div>
  <div class="ae-wrap">
    <span class="ae-kicker light"><?= e(strtoupper((string) ($cat['slug'] ?? 'INSIGHT'))) ?></span>
    <h1><?= e($title) ?></h1>
    <?php if ($t): ?><p><?= e(date('Y.m.d', $t)) ?><?php if (!empty($row['author'])): ?> · <?= e((string) $row['author']) ?><?php endif; ?></p><?php endif; ?>
  </div>
</section>

<div class="ae-page-body ae-article-body">
  <div class="ae-wrap">
    <div class="ae-crumb">
      <a href="<?= e(lang_path('/')) ?>"><?= e(ae_t('首页', 'Home')) ?></a><span>/</span>
      <?php if ($cat): ?><a href="<?= e(lang_path('/c/' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a><span>/</span><?php endif; ?>
      <?= e(ae_t('详情', 'Article')) ?>
    </div>
    <article class="ae-article">
      <?php if ($showCover): ?><img class="ae-cover" src="<?= e($cover) ?>" alt="<?= e($title) ?>"><?php endif; ?>
      <div class="ae-content"><?= $content ?></div>
      <div class="ae-prevnext">
        <a href="<?= e($prev ? lang_path('/a/' . (int) $prev['id']) : 'javascript:;') ?>"<?= $prev ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(ae_t('上一篇', 'Previous')) ?></span><b><?= e($prev['title'] ?? ae_t('没有了', 'Nothing here')) ?></b>
        </a>
        <a href="<?= e($next ? lang_path('/a/' . (int) $next['id']) : 'javascript:;') ?>"<?= $next ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(ae_t('下一篇', 'Next')) ?></span><b><?= e($next['title'] ?? ae_t('没有了', 'Nothing here')) ?></b>
        </a>
      </div>
    </article>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
