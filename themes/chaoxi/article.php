<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'article';
$cxBodyClass = 'cx-article-page';
$cxRow = $row ?? [];
$cxCat = $cat ?? null;
$cxTitle = ($cxRow['seo_title'] ?? '') ?: (($cxRow['title'] ?? '文章') . ' - ' . setting('site_name', '潮汐笔记'));
$cxDesc = ($cxRow['seo_description'] ?? '') ?: ($cxRow['summary'] ?? '');
$cxTags = [];
foreach (preg_split('/[,，、\s]+/u', (string) ($cxRow['seo_keywords'] ?? '')) ?: [] as $t) {
    if (trim($t) !== '') { $cxTags[] = trim($t); }
}
$cxRel = $relRows ?? [];
$cxAid = (int) ($cxRow['id'] ?? 0);
$cxHasCover = trim((string) ($cxRow['cover'] ?? '')) !== '';
require __DIR__ . '/_top.php';
?>

<article class="cx-article">
  <header class="cx-article-head<?= $cxHasCover ? ' has-cover' : '' ?>"<?= $cxHasCover ? ' style="--cx-cover:url(\'' . e(cx_cover($cxRow['cover'] ?? '', $cxAid)) . '\')"' : '' ?>>
    <?php if ($cxHasCover): ?>
    <div class="cx-article-cover"></div>
    <?php endif; ?>
    <div class="cx-article-head-in">
      <div class="cx-crumb"><a href="/">首页</a><i>/</i><?php if ($cxCat): ?><a href="<?= cx_cat_url((string) $cxCat['slug']) ?>"><?= e($cxCat['name']) ?></a><i>/</i><?php endif; ?><span>正文</span></div>
      <h1><?= e($cxRow['title'] ?? '') ?></h1>
      <div class="cx-article-meta">
        <span class="cx-article-cat"><?= $cxCat ? e($cxCat['name']) : '笔记' ?></span>
        <span><?= e(cx_date($cxRow['create_time'] ?? 'now', 'Y.m.d')) ?></span>
        <span><?= e(cx_author()) ?></span>
        <span><?= (int) ($cxRow['views'] ?? 0) ?> 阅读</span>
        <span><?= cx_reading_time($cxRow) ?> 分钟</span>
      </div>
    </div>
  </header>

  <div class="cx-article-shell">
    <div class="cx-article-body">
      <?= $cxRow['content'] ?? '' ?>
    </div>

    <?php if ($cxTags): ?>
    <div class="cx-article-tags">
      <span>标签</span>
      <?php foreach ($cxTags as $tag): ?><a href="/search?kw=<?= urlencode($tag) ?>"><?= e($tag) ?></a><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="cx-article-author">
      <img src="<?= e(cx_avatar()) ?>" alt="<?= e(cx_author()) ?>">
      <div>
        <b><?= e(cx_author()) ?></b>
        <p><?= e(cx_setting('author_bio', '在西北小城写代码，也拍照片。白天折腾服务器与模板，晚上读书写字。')) ?></p>
      </div>
      <a href="<?= cx_page_url('m-about') ?>">关于作者 →</a>
    </div>

    <div class="cx-article-end">
      <span>— 完 —</span>
      <p>如果这篇对你有用，欢迎通过 RSS 订阅，或者到关于页留言。</p>
    </div>
  </div>
</article>

<nav class="cx-post-nav" aria-label="上一篇下一篇">
  <?php if (!empty($prev)): ?>
  <a class="cx-nav-prev" href="<?= cx_post_url((int) $prev['id']) ?>"><span>上一篇</span><b><?= e($prev['title']) ?></b></a>
  <?php else: ?><span class="cx-nav-empty"></span><?php endif; ?>
  <?php if (!empty($next)): ?>
  <a class="cx-nav-next" href="<?= cx_post_url((int) $next['id']) ?>"><span>下一篇</span><b><?= e($next['title']) ?></b></a>
  <?php endif; ?>
</nav>

<?php if (!empty($cxRel)): ?>
<section class="cx-related">
  <div class="cx-block-head"><h2>相关阅读</h2><span>KEEP READING</span></div>
  <div class="cx-related-grid">
    <?php foreach (array_slice($cxRel, 0, 3) as $r): $rid = (int) $r['id']; ?>
    <a href="<?= cx_post_url($rid) ?>">
      <img src="<?= e(cx_cover($r['cover'] ?? '', $rid)) ?>" alt="<?= e($r['title']) ?>" loading="lazy">
      <span><?= e(cx_cat_name((int) ($r['category_id'] ?? 0))) ?></span>
      <b><?= e($r['title']) ?></b>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?= article_comments($cxRow) ?>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
