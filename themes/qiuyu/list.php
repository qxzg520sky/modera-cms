<?php
require_once __DIR__ . '/_helpers.php';
$qyPageType = 'category';
$qyBodyClass = 'qy-list';
$qyCat = $cat ?? ['name' => '文章', 'slug' => '', 'seo_description' => ''];
$qyCatName = (string) ($qyCat['name'] ?? '文章');
$qyIsSearch = isset($_GET['kw']) || mb_strpos($qyCatName, '搜索') !== false;
$qyTitle = ($qyCat['seo_title'] ?? '') ?: ($qyCatName . ' - ' . setting('site_name', '秋屿手记'));
$qyDesc = (string) ($qyCat['seo_description'] ?? '') ?: setting('site_description', '');
$qyListPosts = $articles ?? [];
$qySub = $subNav ?? [];
$qyTotal = (int) ($total ?? count($qyListPosts));
require __DIR__ . '/_top.php';
?>

<section class="qy-page-banner">
  <div class="qy-wrap qy-banner-in">
    <div class="qy-banner-copy">
      <span class="qy-eyebrow"><?= $qyIsSearch ? 'SEARCH / 检索' : 'CATEGORY / 栏目' ?></span>
      <h1><?= e($qyCatName) ?></h1>
      <p><?= e($qyDesc !== '' ? $qyDesc : '这里收着与这个栏目有关的笔记、踩坑和现场记录。') ?></p>
    </div>
    <div class="qy-banner-count"><b><?= $qyTotal ?></b><span>篇在册</span></div>
  </div>
</section>

<div class="qy-wrap qy-layout qy-list-layout">
  <div class="qy-content">
    <div class="qy-list-head">
      <div class="qy-crumb"><a href="/">首页</a><i>/</i><span><?= e($qyCatName) ?></span></div>
      <?php if (!empty($qySub)): ?>
      <div class="qy-cat-tabs">
        <?php foreach ($qySub as $s): ?>
        <a class="<?= (int) ($s['id'] ?? 0) === (int) ($qyCat['id'] ?? 0) ? 'is-active' : '' ?>" href="<?= qy_cat_url($s['slug']) ?>"><?= e($s['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="qy-post-list qy-post-list-page">
      <?php if (function_exists('feed_sort_tabs')): ?>
      <div style="margin:0 0 18px"><?= feed_sort_tabs() ?></div>
      <?php endif; ?>
      <?php foreach ($qyListPosts as $idx => $a):
        $cid = (int) ($a['category_id'] ?? 0);
        $cover = trim((string) ($a['cover'] ?? ''));
        $showCover = $cover !== '';
      ?>
      <article class="qy-post-card">
        <div class="qy-post-cat qy-cat-<?= $cid % 5 ?>"><?= e(qy_cat_name($cid)) ?></div>
        <div class="qy-post-inner">
          <h2><a href="<?= qy_post_url((int) $a['id']) ?>"><?= e($a['title']) ?></a><span class="qy-bookmark">◇</span></h2>
          <div class="qy-post-meta">
            <span><?= e(qy_date($a['create_time'])) ?></span>
            <span><?= e(qy_author()) ?></span>
            <span><?= (int) ($a['views'] ?? 0) ?> 阅读</span>
            <span><?= qy_reading_time($a) ?> 分钟</span>
          </div>
          <div class="qy-post-body<?= $showCover ? '' : ' is-text' ?>">
            <?php if ($showCover): ?>
            <a class="qy-post-thumb" href="<?= qy_post_url((int) $a['id']) ?>"><img src="<?= e(qy_cover($cover, (int) $a['id'])) ?>" alt="<?= e($a['title']) ?>" loading="lazy"></a>
            <?php endif; ?>
            <div class="qy-post-text">
              <p><?= e(qy_excerpt($a, $showCover ? 140 : 230)) ?></p>
              <a class="qy-post-more" href="<?= qy_post_url((int) $a['id']) ?>">阅读全文 <i>→</i></a>
            </div>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
      <?php if (!$qyListPosts): ?>
      <div class="qy-empty">
        <b>这里还没有内容</b>
        <p><?= $qyIsSearch ? '换个关键词再试，或者回首页看看最近更新。' : '这个栏目还在整理，先去首页翻翻。' ?></p>
        <a href="/">回首页</a>
      </div>
      <?php endif; ?>
    </div>

    <?php if (!empty($pager)): ?><div class="qy-pager"><?= $pager ?></div><?php endif; ?>
  </div>

  <?php include __DIR__ . '/_sidebar.php'; ?>
</div>

<?php include __DIR__ . '/_bottom.php'; ?>
