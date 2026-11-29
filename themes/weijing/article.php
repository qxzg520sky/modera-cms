<?php include __DIR__ . '/_top.php'; ?>
<?php
$row     = $row ?? [];
$cat     = $cat ?? null;
$prev    = $prev ?? null;
$next    = $next ?? null;
if (!empty($row['category_id'])) {
    try {
        $prev = \think\facade\Db::name('article')->where('status', 1)->where('category_id', (int) $row['category_id'])->where('id', '<', (int) $row['id'])->order('id', 'desc')->find() ?: null;
        $next = \think\facade\Db::name('article')->where('status', 1)->where('category_id', (int) $row['category_id'])->where('id', '>', (int) $row['id'])->order('id', 'asc')->find() ?: null;
    } catch (\Throwable $e) {
    }
}
$content = (string) ($row['content'] ?? '');
$cover   = trim((string) ($row['cover'] ?? ''));
$showCover = $cover !== '' && ($content === '' || strpos($content, $cover) === false);
$catName = $cat ? (string) ml($cat, 'name') : '旅行手记';
$date    = wj_date($row, 'Y.m.d');
$related = wj_journal(3);
?>

<section class="wj-article-hero">
  <div class="wj-article-hero-bg" style="background-image:url('<?= e($cover !== '' ? $cover : '/theme/dest-rhine.jpg') ?>')"></div>
  <div class="wj-wrap wj-article-hero-inner">
    <div class="wj-crumb"><a href="<?= e(lang_path('/')) ?>">首页</a><span>/</span><a href="<?= e(wj_cat_url((string) ($cat['slug'] ?? 'voyage')) ) ?>"><?= e($catName) ?></a></div>
    <div class="wj-article-meta"><span><?= e($catName) ?></span><em><?= e($date) ?></em><em><?= (int) ($row['views'] ?? 0) ?> 次阅读</em></div>
    <h1><?= e(wj_title($row)) ?></h1>
    <p><?= e(wj_summary($row, 120)) ?></p>
  </div>
</section>

<section class="wj-article-wrap">
  <div class="wj-wrap wj-article-layout">
    <article class="wj-article">
      <?php if ($showCover): ?>
        <figure class="wj-article-cover"><img src="<?= e($cover) ?>" alt="<?= e(wj_title($row)) ?>"></figure>
      <?php endif; ?>
      <div class="wj-prose"><?= $content ?></div>
      <div class="wj-article-foot">
        <span>写于 <?= e($date) ?></span>
        <div class="wj-share"><em>分享</em><a href="#">微信</a><a href="#">微博</a></div>
      </div>
      <div class="wj-prevnext">
        <?php if ($prev): ?><a href="<?= e(wj_article_url($prev)) ?>"><span>上一篇</span><strong><?= e(wj_title($prev)) ?></strong></a><?php else: ?><span class="disabled"><span>上一篇</span><strong>没有更早的手记了</strong></span><?php endif; ?>
        <?php if ($next): ?><a class="next" href="<?= e(wj_article_url($next)) ?>"><span>下一篇</span><strong><?= e(wj_title($next)) ?></strong></a><?php else: ?><span class="next disabled"><span>下一篇</span><strong>没有更新的手记了</strong></span><?php endif; ?>
      </div>
    </article>
    <aside class="wj-article-side">
      <div class="wj-side-quote">
        <span class="wj-kicker light">ON THE RIVER</span>
        <p>“真正的旅行，让我们看到世界，也看到自己在其中的位置。”</p>
        <em>维京游轮 · 品牌手记</em>
      </div>
      <div class="wj-side-list">
        <h3>继续读</h3>
        <?php foreach ($related as $r): if ((int) ($r['id'] ?? 0) === (int) ($row['id'] ?? 0)) continue; ?>
          <a href="<?= e($r['id'] ? wj_article_url($r) : lang_path('/c/voyage')) ?>"><em><?= e(wj_date($r, 'm.d')) ?></em><span><?= e(wj_title($r)) ?></span></a>
        <?php endforeach; ?>
      </div>
      <div class="wj-side-book">
        <span class="wj-kicker light">PLAN A VOYAGE</span>
        <h3>把下一次旅行，交给一条河</h3>
        <p>获取完整航次表与早鸟价格。</p>
        <a class="wj-btn wj-btn-gold" href="<?= e(lang_path('/p/contact')) ?>">查询航次 <span>→</span></a>
      </div>
    </aside>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
