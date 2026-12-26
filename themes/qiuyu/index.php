<?php
require_once __DIR__ . '/_helpers.php';
$qyPageType = 'home';
$qyBodyClass = 'qy-home';
$qyTitle = setting('site_name', '秋屿手记') . ' · ' . setting('site_slogan', '把复杂的建站问题，写成可复用的笔记。');
$qyDesc = setting('site_description', '记录真实建站踩坑经历，也记录日子。');
$qyCurrentArticleId = 0;

$qyHeroImage = trim(qy_setting('hero_image', '/theme/assets/img/autumn-field.webp'));
$qyHeroKicker = qy_setting('hero_kicker', 'AUTUMN · NOTES FROM A SMALL CITY');
$qyHeroTitle = qy_setting('hero_title', '在平凡的日子里，发现不凡的瞬间，便是生活的精彩所在。');
$qyHeroSub = qy_setting('hero_sub', '写建站，也写日子。记录技术取舍、镜头里的光，以及小城里值得被记下的人和事。');
$qyHomePosts = !empty($homeArticles) ? $homeArticles : qy_latest(10);
$qySticky = $sticky ?? [];
$qyHomePager = '';
if (!empty($total) && !empty($size) && (int) $total > (int) $size) {
    $qyHomePager = pager_html((int) ($page ?? 1), (int) $total, (int) $size, $pagerBase ?? '/');
}
require __DIR__ . '/_top.php';
?>

<section class="qy-kaitou">
  <div class="qy-kaitou-media">
    <img src="<?= e($qyHeroImage) ?>" alt="<?= e(qy_brand()) ?>">
    <span class="qy-kaitou-shade"></span>
    <div class="qy-kaitou-copy">
      <p class="qy-kaitou-kicker"><?= e($qyHeroKicker) ?></p>
      <h2><?= e($qyHeroTitle) ?></h2>
      <p><?= e($qyHeroSub) ?></p>
      <a href="#latest">往下翻 <i>↓</i></a>
    </div>
    <div class="qy-kaitou-stamp">
      <b><?= e(date('Y')) ?></b>
      <span>秋日刊</span>
      <em>NO.<?= e(date('z') + 1) ?></em>
    </div>
  </div>
</section>

<section class="qy-wrap qy-intro-strip" id="latest">
  <div class="qy-intro-copy">
    <span class="qy-eyebrow">LATEST NOTES / 最近更新</span>
    <h2>把踩过的坑，写成下一次能用的路。</h2>
  </div>
  <p><?= e(setting('site_description', '记录真实建站踩坑经历，内置站长工具箱，网站故障可找二三四五建站助手处理修复。')) ?></p>
</section>

<div class="qy-wrap qy-layout">
  <div class="qy-content">

    <?php if (!empty($qySticky) && max(1, (int) ($page ?? 1)) === 1): ?>
      <?php $stickyFirst = $qySticky[0]; ?>
      <article class="qy-sticky-card">
        <a class="qy-sticky-media" href="<?= qy_post_url((int) $stickyFirst['id']) ?>">
          <img src="<?= e(qy_cover($stickyFirst['cover'] ?? '', (int) $stickyFirst['id'])) ?>" alt="<?= e($stickyFirst['title']) ?>">
          <span>置顶</span>
        </a>
        <div class="qy-sticky-copy">
          <span class="qy-post-cat qy-cat-<?= ((int) ($stickyFirst['category_id'] ?? 0)) % 5 ?>"><?= e(qy_cat_name((int) ($stickyFirst['category_id'] ?? 0))) ?></span>
          <h2><a href="<?= qy_post_url((int) $stickyFirst['id']) ?>"><?= e($stickyFirst['title']) ?></a></h2>
          <p><?= e(qy_excerpt($stickyFirst, 160)) ?></p>
          <div class="qy-post-meta"><span><?= e(qy_date($stickyFirst['create_time'])) ?></span><span><?= e(qy_author()) ?></span><span><?= (int) ($stickyFirst['views'] ?? 0) ?> 阅读</span></div>
          <a class="qy-more" href="<?= qy_post_url((int) $stickyFirst['id']) ?>">读这一篇 <i>→</i></a>
        </div>
      </article>
    <?php endif; ?>

    <?php if (($page ?? 1) <= 1 && function_exists('feed_sort_tabs')): ?>
    <div style="margin:0 0 16px"><?= feed_sort_tabs() ?></div>
    <?php endif; ?>

    <div class="qy-post-list">
      <?php foreach ($qyHomePosts as $idx => $a):
        $cid = (int) ($a['category_id'] ?? 0);
        $cat = qy_cat_name($cid);
        $cover = trim((string) ($a['cover'] ?? ''));
        $hasCover = $cover !== '';
        $showCover = $hasCover || ($idx % 4 !== 3);
      ?>
      <article class="qy-post-card">
        <div class="qy-post-cat qy-cat-<?= $cid % 5 ?>"><?= e($cat) ?></div>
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
            <a class="qy-post-thumb" href="<?= qy_post_url((int) $a['id']) ?>">
              <img src="<?= e(qy_cover($cover, (int) $a['id'])) ?>" alt="<?= e($a['title']) ?>" loading="lazy">
            </a>
            <?php endif; ?>
            <div class="qy-post-text">
              <p><?= e(qy_excerpt($a, $showCover ? 128 : 210)) ?></p>
              <a class="qy-post-more" href="<?= qy_post_url((int) $a['id']) ?>">阅读全文 <i>→</i></a>
            </div>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
      <?php if (!$qyHomePosts): ?><div class="qy-empty">还没有文章，去后台发布第一篇。</div><?php endif; ?>
    </div>

    <div class="qy-home-foot">
      <a class="qy-archive-link" href="<?= qy_page_url('m-archive') ?>">查看全部文章 <i>→</i></a>
      <?php if ($qyHomePager !== ''): ?><div class="qy-pager"><?= $qyHomePager ?></div><?php endif; ?>
    </div>
  </div>

  <?php include __DIR__ . '/_sidebar.php'; ?>
</div>

<?php include __DIR__ . '/_bottom.php'; ?>
