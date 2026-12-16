<?php
require_once __DIR__ . '/_helpers.php';
$qyPageType = 'categories';
$qyBodyClass = 'qy-categories-page';
$qyPageRow = $row ?? [];
$qyTitle = '分类总览 - ' . setting('site_name', '秋屿手记');
$qyDesc = '按栏目浏览全部文章：服务器运维、建站教程、本地 AI、开源资源与生活记录。';
$qyCats = qy_categories();
$qyCounts = qy_cat_counts();
require __DIR__ . '/_top.php';
?>

<section class="qy-page-banner qy-cat-banner">
  <div class="qy-wrap qy-banner-in">
    <div class="qy-banner-copy">
      <span class="qy-eyebrow">INDEX / 分类总览</span>
      <h1>从一个栏目，翻到另一段日子。</h1>
      <p>这里按主题把文章重新排了一遍。想找什么，就从下面挑一个入口。</p>
    </div>
    <div class="qy-banner-count"><b><?= count($qyCats) ?></b><span>个栏目</span></div>
  </div>
</section>

<div class="qy-wrap qy-layout qy-page-layout">
  <div class="qy-content">
    <div class="qy-cat-grid">
      <?php foreach ($qyCats as $i => $c):
        $cid = (int) $c['id'];
        $posts = [];
        try { $posts = \think\facade\Db::name('article')->where('status', 1)->where('category_id', $cid)->order('is_top desc,create_time desc')->limit(3)->select()->toArray(); } catch (\Throwable $e) {}
      ?>
      <article class="qy-cat-card qy-cat-card-<?= $i % 4 ?>">
        <div class="qy-cat-card-head">
          <span><?= sprintf('%02d', $i + 1) ?></span>
          <h2><a href="<?= qy_cat_url($c['slug']) ?>"><?= e($c['name']) ?></a></h2>
          <em><?= (int) ($qyCounts[$cid] ?? 0) ?> 篇</em>
        </div>
        <p><?= e($c['seo_description'] ?: '这个栏目下的全部笔记与记录。') ?></p>
        <ul>
          <?php foreach ($posts as $p): ?>
          <li><a href="<?= qy_post_url((int) $p['id']) ?>"><?= e($p['title']) ?></a><time><?= e(qy_date($p['create_time'], 'm-d')) ?></time></li>
          <?php endforeach; ?>
          <?php if (!$posts): ?><li class="is-empty">还没有文章</li><?php endif; ?>
        </ul>
        <a class="qy-cat-more" href="<?= qy_cat_url($c['slug']) ?>">进入栏目 <i>→</i></a>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if (!empty($qyPageRow['content'])): ?>
    <article class="qy-article qy-page-extra"><?= $qyPageRow['content'] ?></article>
    <?php endif; ?>
  </div>
  <?php include __DIR__ . '/_sidebar.php'; ?>
</div>

<?php include __DIR__ . '/_bottom.php'; ?>
