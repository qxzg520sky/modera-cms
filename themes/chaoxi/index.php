<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'home';
$cxBodyClass = 'cx-home';
$cxTitle = setting('site_name', '潮汐笔记') . ' · ' . setting('site_slogan', '把日子写成一页一页。');
$cxDesc = setting('site_description', '记录真实建站踩坑经历，也记录日子。');

$cxHeroImage = trim(cx_setting('hero_image', '/theme/assets/img/hero-city.jpg'));
$cxHeroKicker = cx_setting('hero_kicker', 'TIDE · NOTES FROM A COOL CITY');
$cxHeroTitle = cx_setting('hero_title', '把日子写成一页一页，等潮水慢慢退去。');
$cxHeroSub = cx_setting('hero_sub', '写建站，也写生活。记录技术取舍、城市里的光，以及那些值得被留下来的普通时刻。');
$cxHomePosts = !empty($homeArticles) ? $homeArticles : cx_latest(12);
$cxLead = $cxHomePosts[0] ?? null;
$cxMosaic = array_slice($cxHomePosts, 1, 4);
$cxRest = array_slice($cxHomePosts, 5);
$cxHot = cx_hot(5);
$cxRecommend = array_slice(cx_hot(12), 5, 4);
if (count($cxRecommend) < 4) {
    $cxRecommend = cx_random(4);
}
$cxSort = (($sort ?? 'new') === 'hot') ? 'hot' : 'new';
$cxFeed = function_exists('feed_sort_current') ? feed_sort_current() : 'new';
$cxFeedLabel = [
    'pz'     => 'FOR YOU / 按兴趣排',
    'hot'    => 'HOT / 按热度排',
    'follow' => 'FOLLOWING / 关注的作者',
    'new'    => 'LATEST / 最新笔记',
][$cxFeed] ?? 'LATEST / 最新笔记';
$cxSortUrls = is_array($sortUrls ?? null) ? $sortUrls : [
    'new' => lang_path('/'),
    'hot' => lang_path('/') . '?sort=hot',
];
$cxHomePager = '';
if (!empty($total) && !empty($size) && (int) $total > (int) $size) {
    $cxHomePager = pager_html((int) ($page ?? 1), (int) $total, (int) $size, $pagerBase ?? '/');
}
require __DIR__ . '/_top.php';
?>

<div class="cx-hero" style="--cx-hero:url('<?= e($cxHeroImage) ?>')">
  <div class="cx-hero-inner">
    <div class="cx-hero-copy">
      <p class="cx-eyebrow"><?= e($cxHeroKicker) ?></p>
      <h1><?= e($cxHeroTitle) ?></h1>
      <p class="cx-hero-sub"><?= e($cxHeroSub) ?></p>
      <div class="cx-hero-actions">
        <a class="cx-btn cx-btn-coral" href="#cxFeed">开始翻阅 <i>↓</i></a>
        <a class="cx-btn cx-btn-ghost" href="<?= cx_page_url('m-about') ?>">关于作者</a>
      </div>
    </div>
    <div class="cx-hero-stamp">
      <b><?= e(date('Y')) ?></b>
      <span>潮汐刊</span>
      <em>NO.<?= e(date('z') + 1) ?></em>
    </div>
  </div>
  <div class="cx-hero-grid" aria-hidden="true"></div>
</div>

<?php if ($cxLead): ?>
<section class="cx-mosaic-wrap" aria-label="本期头条">
  <div class="cx-mosaic">
    <?php
      $leadId = (int) $cxLead['id'];
    ?>
    <a class="cx-tile cx-tile-lead" href="<?= cx_post_url($leadId) ?>">
      <img src="<?= e(cx_cover($cxLead['cover'] ?? '', $leadId)) ?>" alt="<?= e($cxLead['title']) ?>">
      <span class="cx-tile-shade"></span>
      <span class="cx-tile-cat"><?= e(cx_cat_name((int) ($cxLead['category_id'] ?? 0))) ?></span>
      <span class="cx-tile-copy">
        <b><?= e($cxLead['title']) ?></b>
        <em><?= e(cx_excerpt($cxLead, 54)) ?></em>
        <i><?= (int) ($cxLead['views'] ?? 0) ?> 阅读 · <?= e(cx_date($cxLead['create_time'], 'm-d')) ?></i>
      </span>
    </a>
    <?php foreach ($cxMosaic as $idx => $a): $aid = (int) $a['id']; ?>
    <a class="cx-tile cx-tile-sm cx-tile-<?= $idx % 4 ?>" href="<?= cx_post_url($aid) ?>">
      <img src="<?= e(cx_cover($a['cover'] ?? '', $aid)) ?>" alt="<?= e($a['title']) ?>" loading="lazy">
      <span class="cx-tile-shade"></span>
      <span class="cx-tile-copy">
        <b><?= e($a['title']) ?></b>
      </span>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<div class="cx-board">
  <section class="cx-rank" aria-label="一周热门排行">
    <div class="cx-block-head">
      <h2>一周热门排行</h2>
      <span>WEEKLY / 阅读最多</span>
    </div>
    <ol class="cx-rank-list">
      <?php foreach ($cxHot as $i => $a): ?>
      <li class="cx-rank-<?= $i + 1 ?>">
        <span class="cx-rank-no"><?= $i + 1 ?></span>
        <a href="<?= cx_post_url((int) $a['id']) ?>"><?= e($a['title']) ?></a>
        <em>阅读 (<?= (int) ($a['views'] ?? 0) ?>)</em>
      </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="cx-picks" aria-label="热门推荐">
    <div class="cx-block-head">
      <h2>热门推荐</h2>
      <span>PICKS / 编辑挑的</span>
    </div>
    <div class="cx-pick-grid">
      <?php foreach ($cxRecommend as $a): $aid = (int) $a['id']; ?>
      <a class="cx-pick" href="<?= cx_post_url($aid) ?>">
        <img src="<?= e(cx_cover($a['cover'] ?? '', $aid)) ?>" alt="<?= e($a['title']) ?>" loading="lazy">
        <b><?= e($a['title']) ?></b>
        <em><?= e(cx_cat_name((int) ($a['category_id'] ?? 0))) ?> · <?= (int) ($a['views'] ?? 0) ?> 阅读</em>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<section class="cx-feed-head" id="cxFeed">
  <div>
    <span class="cx-eyebrow"><?= e($cxFeedLabel) ?></span>
    <h2><?= $cxFeed === 'hot' ? '被读得最多的那些字，先翻到这一页。' : ($cxFeed === 'follow' ? '你关注的作者，最近又写下了这些。' : '潮水刚退，岸上还留着这些字。') ?></h2>
  </div>
  <div class="cx-feed-side">
    <?php if (function_exists('feed_sort_tabs')): ?>
    <div style="margin-right:10px"><?= feed_sort_tabs() ?></div>
    <?php endif; ?>
    <a class="cx-archive-link" href="<?= cx_page_url('m-archive') ?>">全部归档 <i>→</i></a>
  </div>
</section>

<div class="cx-feed-list">
  <?php foreach ($cxRest as $a):
    $cid = (int) ($a['category_id'] ?? 0);
    $aid = (int) $a['id'];
  ?>
  <article class="cx-feed-item">
    <div class="cx-feed-img">
      <a href="<?= cx_post_url($aid) ?>"><img src="<?= e(cx_cover($a['cover'] ?? '', $aid)) ?>" alt="<?= e($a['title']) ?>" loading="lazy"></a>
    </div>
    <div class="cx-feed-txt">
      <div class="cx-feed-meta">
        <span class="cx-feed-cat"><?= e(cx_cat_name($cid)) ?></span>
        <time><?= e(cx_date($a['create_time'])) ?></time>
        <em><?= (int) ($a['views'] ?? 0) ?> 阅读</em>
      </div>
      <h3><a href="<?= cx_post_url($aid) ?>"><?= e($a['title']) ?></a></h3>
      <p><?= e(cx_excerpt($a, 118)) ?></p>
      <a class="cx-read-more" href="<?= cx_post_url($aid) ?>">继续阅读 <i>→</i></a>
    </div>
  </article>
  <?php endforeach; ?>
  <?php if (!$cxRest): ?>
  <div class="cx-empty"><b>还没有更多文章</b><p>去后台发布一篇，或者把首页头条往下翻。</p></div>
  <?php endif; ?>
</div>

<?php if ($cxHomePager !== ''): ?><div class="cx-pager"><?= $cxHomePager ?></div><?php endif; ?>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
