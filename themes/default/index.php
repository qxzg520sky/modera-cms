<?php include __DIR__ . '/_top.php'; ?>
<?php
// 空白内容站首页：站点名 + 简介 + 栏目入口 + 文章列表（支持排序 / 分页 / 置顶）
// 所有内容都来自后台（站点设置 / 栏目 / 文章），模板内不写死演示文案
$feedRows   = feed_sort_apply(array_values((array) ($homeArticles ?? $articles ?? [])), 'home');
$pins       = array_slice(array_values((array) ($sticky ?? [])), 0, max(0, (int) theme_setting('home_pins', 3)));
$intro      = trim((string) setting('site_description', ''));
$catList    = array_slice(array_values((array) $nav), 0, max(1, (int) theme_setting('cat_chips', 8)));
$curPage    = (int) ($page ?? 1);
$totalRows  = (int) ($total ?? count($feedRows));
$pageSize   = (int) ($size ?? 10);
$pageBase   = (string) ($pagerBase ?? lang_path('/'));
?>
<section class="wrap intro">
  <h1><?= e($siteName) ?></h1>
  <?php if ($intro !== '' && $intro !== $siteName): ?><p><?= e($intro) ?></p><?php endif; ?>
  <?php if ($catList): ?>
    <div class="cat-tabs intro-cats">
      <?php foreach ($catList as $c): ?>
        <a class="cat-tab" href="<?= e(lang_path('/c/' . $c['slug'])) ?>"><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="wrap sec-list">
  <div class="list-bar">
    <h2><?= e(lang('最新文章')) ?></h2>
    <?php if (function_exists('feed_sort_tabs')): echo feed_sort_tabs(); endif; ?>
  </div>

  <?php if ($pins): ?>
    <div class="pin-list">
      <?php foreach ($pins as $p): ?>
        <a class="pin" href="<?= e(lang_path('/a/' . (int) $p['id'])) ?>">
          <span class="pin-tag"><?= e(lang('置顶')) ?></span>
          <span class="pin-title"><?= e($p['title']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="news">
    <?php foreach ($feedRows as $a): ?>
      <a class="news-item" href="<?= e(lang_path('/a/' . (int) $a['id'])) ?>">
        <div class="news-date"><?= e(date('m-d', strtotime((string) $a['create_time']))) ?></div>
        <div class="news-body">
          <h3><?= e($a['title']) ?></h3>
          <p><?= e(mb_substr(strip_tags((string) $a['summary']), 0, 110)) ?></p>
        </div>
        <div class="news-more">→</div>
      </a>
    <?php endforeach; ?>
    <?php if (!$feedRows): ?><div class="empty"><?= e(lang('暂无内容，请到后台发布文章')) ?></div><?php endif; ?>
  </div>

  <?php if (function_exists('pager_html')): echo pager_html($curPage, $totalRows, $pageSize, $pageBase); endif; ?>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
