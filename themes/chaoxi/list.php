<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'category';
$cxBodyClass = 'cx-list';
$cxCat = $cat ?? ['name' => '文章', 'slug' => '', 'seo_description' => ''];
$cxCatName = (string) ($cxCat['name'] ?? '文章');
$cxIsSearch = isset($_GET['kw']) || mb_strpos($cxCatName, '搜索') !== false;
$cxTitle = ($cxCat['seo_title'] ?? '') ?: ($cxCatName . ' - ' . setting('site_name', '潮汐笔记'));
$cxDesc = (string) ($cxCat['seo_description'] ?? '') ?: setting('site_description', '');
$cxList = $articles ?? [];
$cxTotal = (int) ($total ?? count($cxList));
$cxSub = $subNav ?? [];
require __DIR__ . '/_top.php';
?>

<section class="cx-banner">
  <div class="cx-banner-in">
    <div>
      <span class="cx-eyebrow"><?= $cxIsSearch ? 'SEARCH / 检索结果' : 'CATEGORY / 栏目' ?></span>
      <h1><?= e($cxCatName) ?></h1>
      <p><?= e($cxDesc !== '' ? $cxDesc : '这里收着与这个栏目有关的笔记、踩坑和现场记录。') ?></p>
    </div>
    <div class="cx-banner-num"><b><?= $cxTotal ?></b><span>篇在册</span></div>
  </div>
</section>

<div class="cx-list-head">
  <div class="cx-crumb"><a href="/">首页</a><i>/</i><span><?= e($cxCatName) ?></span></div>
  <?php if (!empty($cxSub)): ?>
  <div class="cx-cat-tabs">
    <?php foreach ($cxSub as $s): ?>
    <a class="<?= (int) ($s['id'] ?? 0) === (int) ($cxCat['id'] ?? 0) ? 'is-active' : '' ?>" href="<?= cx_cat_url((string) $s['slug']) ?>"><?= e($s['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<div class="cx-list">
  <?php if (function_exists('feed_sort_tabs')): ?>
  <div style="margin:0 0 18px"><?= feed_sort_tabs() ?></div>
  <?php endif; ?>
  <?php foreach ($cxList as $i => $a): $aid = (int) $a['id']; ?>
  <article class="cx-list-item">
    <div class="cx-list-no"><?= sprintf('%02d', $i + 1) ?></div>
    <a class="cx-list-img" href="<?= cx_post_url($aid) ?>"><img src="<?= e(cx_cover($a['cover'] ?? '', $aid)) ?>" alt="<?= e($a['title']) ?>" loading="lazy"></a>
    <div class="cx-list-txt">
      <div class="cx-feed-meta">
        <span class="cx-feed-cat"><?= e(cx_cat_name((int) ($a['category_id'] ?? 0))) ?></span>
        <time><?= e(cx_date($a['create_time'])) ?></time>
        <em><?= (int) ($a['views'] ?? 0) ?> 阅读</em>
        <em><?= cx_reading_time($a) ?> 分钟</em>
      </div>
      <h2><a href="<?= cx_post_url($aid) ?>"><?= e($a['title']) ?></a></h2>
      <p><?= e(cx_excerpt($a, 150)) ?></p>
      <a class="cx-read-more" href="<?= cx_post_url($aid) ?>">阅读全文 <i>→</i></a>
    </div>
  </article>
  <?php endforeach; ?>

  <?php if (!$cxList): ?>
  <div class="cx-empty">
    <b>这里还没有内容</b>
    <p><?= $cxIsSearch ? '换个关键词再试，或者回首页看看最近更新。' : '这个栏目还在整理，先去首页翻翻。' ?></p>
    <a href="/">回首页</a>
  </div>
  <?php endif; ?>
</div>

<?php if (!empty($pager)): ?><div class="cx-pager"><?= $pager ?></div><?php endif; ?>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
