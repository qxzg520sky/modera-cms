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
<section class="at-page-hero at-page-hero-article">
  <div class="at-wrap at-page-hero-in">
    <div>
      <span class="at-kicker"><?= e(strtoupper((string) ($cat['slug'] ?? 'JOURNAL'))) ?> / NOTE</span>
      <h1><?= e($title) ?></h1>
    </div>
    <div class="at-page-hero-side">
      <?php if ($t): ?><p><?= e(date('Y.m.d', $t)) ?><?php if (!empty($row['author'])): ?><br><?= e((string) $row['author']) ?><?php endif; ?></p><?php endif; ?>
      <span>READ / 6 MIN</span>
    </div>
  </div>
</section>

<div class="at-page-body at-article-body">
  <div class="at-wrap">
    <div class="at-crumb">
      <a href="<?= e(lang_path('/')) ?>"><?= e(at_t('首页', 'Home')) ?></a><span>/</span>
      <?php if ($cat): ?><a href="<?= e(lang_path('/c/' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a><span>/</span><?php endif; ?>
      <?= e(at_t('阅读', 'Note')) ?>
    </div>
    <article class="at-article">
      <?php if ($showCover): ?><img class="at-cover" src="<?= e($cover) ?>" alt="<?= e($title) ?>"><?php endif; ?>
      <div class="at-content"><?= $content ?></div>
      <div class="at-prevnext">
        <a href="<?= e($prev ? lang_path('/a/' . (int) $prev['id']) : 'javascript:;') ?>"<?= $prev ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(at_t('上一篇', 'Previous')) ?></span><b><?= e($prev['title'] ?? at_t('没有了', 'Nothing here')) ?></b>
        </a>
        <a href="<?= e($next ? lang_path('/a/' . (int) $next['id']) : 'javascript:;') ?>"<?= $next ? '' : ' aria-disabled="true"' ?>>
          <span><?= e(at_t('下一篇', 'Next')) ?></span><b><?= e($next['title'] ?? at_t('没有了', 'Nothing here')) ?></b>
        </a>
      </div>
    </article>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
