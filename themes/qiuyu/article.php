<?php
require_once __DIR__ . '/_helpers.php';
$qyPageType = 'article';
$qyBodyClass = 'qy-article-page';
$qyRow = $row ?? [];
$qyCat = $cat ?? null;
$qyTitle = ($qyRow['seo_title'] ?? '') ?: (($qyRow['title'] ?? '文章') . ' - ' . setting('site_name', '秋屿手记'));
$qyDesc = ($qyRow['seo_description'] ?? '') ?: ($qyRow['summary'] ?? '');
$qyTags = [];
foreach (preg_split('/[,，、\s]+/u', (string) ($qyRow['seo_keywords'] ?? '')) ?: [] as $t) {
    if (trim($t) !== '') { $qyTags[] = trim($t); }
}
$qyRel = $relRows ?? [];
require __DIR__ . '/_top.php';
?>

<section class="qy-page-banner qy-article-banner">
  <div class="qy-wrap qy-banner-in">
    <div class="qy-banner-copy">
      <span class="qy-eyebrow"><?= $qyCat ? e($qyCat['name']) : 'NOTE / 笔记' ?> · <?= e(qy_date($qyRow['create_time'] ?? 'now')) ?></span>
      <h1><?= e($qyRow['title'] ?? '') ?></h1>
      <div class="qy-banner-meta">
        <span><?= e(qy_author()) ?></span>
        <span><?= (int) ($qyRow['views'] ?? 0) ?> 阅读</span>
        <span><?= qy_reading_time($qyRow) ?> 分钟</span>
      </div>
    </div>
    <div class="qy-banner-count qy-banner-cat"><b><?= e($qyCat ? $qyCat['name'] : '笔记') ?></b><span>栏目</span></div>
  </div>
</section>

<div class="qy-wrap qy-layout qy-article-layout">
  <div class="qy-content">
    <article class="qy-article">
      <?php if (!empty($qyRow['cover'])): ?>
      <figure class="qy-article-cover"><img src="<?= e(qy_cover($qyRow['cover'], (int) ($qyRow['id'] ?? 0))) ?>" alt="<?= e($qyRow['title'] ?? '') ?>"></figure>
      <?php endif; ?>

      <div class="qy-article-body">
        <?= $qyRow['content'] ?? '' ?>
      </div>

      <?php if ($qyTags): ?>
      <div class="qy-article-tags">
        <span>标签</span>
        <?php foreach ($qyTags as $tag): ?><a href="/search?kw=<?= urlencode($tag) ?>"><?= e($tag) ?></a><?php endforeach; ?>
      </div>
      <?php endif; ?>

      <div class="qy-article-end">
        <span>— 完 —</span>
        <p>如果这篇对你有用，欢迎通过 RSS 订阅，或者到关于页留言。</p>
      </div>
    </article>

    <nav class="qy-post-nav" aria-label="上一篇下一篇">
      <?php if (!empty($prev)): ?>
      <a class="qy-nav-prev" href="<?= qy_post_url((int) $prev['id']) ?>"><span>上一篇</span><b><?= e($prev['title']) ?></b></a>
      <?php else: ?><span class="qy-nav-empty"></span><?php endif; ?>
      <?php if (!empty($next)): ?>
      <a class="qy-nav-next" href="<?= qy_post_url((int) $next['id']) ?>"><span>下一篇</span><b><?= e($next['title']) ?></b></a>
      <?php endif; ?>
    </nav>

    <?php if (!empty($qyRel)): ?>
    <section class="qy-related">
      <div class="qy-section-head"><h3>相关阅读</h3><i></i></div>
      <div class="qy-related-grid">
        <?php foreach (array_slice($qyRel, 0, 3) as $r): ?>
        <a href="<?= qy_post_url((int) $r['id']) ?>">
          <img src="<?= e(qy_cover($r['cover'] ?? '', (int) $r['id'])) ?>" alt="<?= e($r['title']) ?>" loading="lazy">
          <span><?= e(qy_cat_name((int) ($r['category_id'] ?? 0))) ?></span>
          <b><?= e($r['title']) ?></b>
        </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <?= article_comments($qyRow) ?>
  </div>

  <?php include __DIR__ . '/_sidebar.php'; ?>
</div>

<?php include __DIR__ . '/_bottom.php'; ?>
