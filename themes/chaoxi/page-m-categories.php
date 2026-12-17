<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'categories';
$cxBodyClass = 'cx-categories-page';
$cxPageRow = $row ?? [];
$cxTitle = '分类总览 - ' . setting('site_name', '潮汐笔记');
$cxDesc = '按栏目浏览全部文章：技术笔记、生活随笔、设计摄影、建站笔记与主题展示。';
$cxCats = cx_categories();
$cxCounts = cx_cat_counts();
require __DIR__ . '/_top.php';
?>

<section class="cx-banner">
  <div class="cx-banner-in">
    <div>
      <span class="cx-eyebrow">INDEX / 分类总览</span>
      <h1>从一个栏目，翻到另一段日子。</h1>
      <p>这里按主题把文章重新排了一遍。想找什么，就从下面挑一个入口。</p>
    </div>
    <div class="cx-banner-num"><b><?= count($cxCats) ?></b><span>个栏目</span></div>
  </div>
</section>

<div class="cx-cat-grid">
  <?php foreach ($cxCats as $i => $c):
    $cid = (int) $c['id'];
    $posts = [];
    try {
        $posts = \think\facade\Db::name('article')->where('status', 1)->where('category_id', $cid)->order('is_top desc,create_time desc')->limit(3)->select()->toArray();
    } catch (\Throwable $e) {}
  ?>
  <article class="cx-cat-card cx-cat-card-<?= $i % 4 ?>">
    <div class="cx-cat-head">
      <span><?= sprintf('%02d', $i + 1) ?></span>
      <h2><a href="<?= cx_cat_url((string) $c['slug']) ?>"><?= e($c['name']) ?></a></h2>
      <em><?= (int) ($cxCounts[$cid] ?? 0) ?> 篇</em>
    </div>
    <p><?= e($c['seo_description'] ?: '这个栏目下的全部笔记与记录。') ?></p>
    <ul>
      <?php foreach ($posts as $p): ?>
      <li><a href="<?= cx_post_url((int) $p['id']) ?>"><?= e($p['title']) ?></a><time><?= e(cx_date($p['create_time'], 'm-d')) ?></time></li>
      <?php endforeach; ?>
      <?php if (!$posts): ?><li class="is-empty">还没有文章</li><?php endif; ?>
    </ul>
    <a class="cx-cat-more" href="<?= cx_cat_url((string) $c['slug']) ?>">进入栏目 <i>→</i></a>
  </article>
  <?php endforeach; ?>
</div>

<?php if (!empty($cxPageRow['content'])): ?>
<article class="cx-article cx-page-extra"><div class="cx-article-shell"><div class="cx-article-body"><?= $cxPageRow['content'] ?></div></div></article>
<?php endif; ?>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
