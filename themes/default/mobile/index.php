<?php include __DIR__ . '/_top.php'; ?>
<?php
// 移动端内容站首页：站点名 + 简介 + 栏目入口 + 文章列表（排序 / 置顶 / 分页）
$feedRows  = function_exists('feed_sort_apply')
    ? feed_sort_apply(array_values((array) ($homeArticles ?? $articles ?? [])), 'home')
    : array_values((array) ($articles ?? []));
$pins      = array_slice(array_values((array) ($sticky ?? [])), 0, 2);
$intro     = trim((string) setting('site_description', ''));
$catList   = array_slice(array_values((array) $nav), 0, 8);
$curPage   = (int) ($page ?? 1);
$totalRows = (int) ($total ?? count($feedRows));
$pageSize  = (int) ($size ?? 10);
$pageBase  = (string) ($pagerBase ?? lang_path('/'));
?>
<section class="mintro">
  <h1><?= e($siteName) ?></h1>
  <?php if ($intro !== '' && $intro !== $siteName): ?><p><?= e($intro) ?></p><?php endif; ?>
  <?php if ($catList): ?>
    <div class="mchips">
      <?php foreach ($catList as $c): ?>
        <a class="mchip" href="<?= e(lang_path('/c/' . $c['slug'])) ?>"><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="msec">
  <div class="msec-head">
    <h2><?= e(lang('最新文章')) ?></h2>
    <?php if (function_exists('feed_sort_tabs')): echo feed_sort_tabs(); endif; ?>
  </div>

  <?php if ($pins): ?>
    <div class="mpins">
      <?php foreach ($pins as $p): ?>
        <a class="mpin" href="<?= e(lang_path('/a/' . (int) $p['id'])) ?>">
          <span class="mpin-tag"><?= e(lang('置顶')) ?></span>
          <span class="mpin-title"><?= e($p['title']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="mlist">
    <?php foreach ($feedRows as $a): ?>
      <a class="mitem" href="<?= e(lang_path('/a/' . (int) $a['id'])) ?>">
        <div class="mitem-time"><?= e(date('m-d', strtotime((string) $a['create_time']))) ?></div>
        <div class="mitem-body">
          <h3><?= e($a['title']) ?></h3>
          <p><?= e(mb_substr(strip_tags((string) $a['summary']), 0, 60)) ?></p>
        </div>
      </a>
    <?php endforeach; ?>
    <?php if (!$feedRows): ?><div class="mempty"><?= e(lang('暂无内容，请到后台发布文章')) ?></div><?php endif; ?>
  </div>

  <?php if (function_exists('pager_html')): echo pager_html($curPage, $totalRows, $pageSize, $pageBase); endif; ?>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
