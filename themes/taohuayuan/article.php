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
$catName = $cat ? (string) ml($cat, 'name') : '山居手记';
$date    = thy_date($row, 'Y.m.d');
$related = thy_journal(3);
?>

<section class="thy-article-hero">
  <div class="thy-wrap thy-article-hero-inner">
    <div class="thy-crumb"><a href="<?= e(lang_path('/')) ?>">首页</a><span>/</span><a href="<?= e(thy_cat_url((string) ($cat['slug'] ?? 'retreat')) ) ?>"><?= e($catName) ?></a></div>
    <div class="thy-article-meta"><span><?= e($catName) ?></span><em><?= e($date) ?></em><em><?= (int) ($row['views'] ?? 0) ?> 次阅读</em></div>
    <h1><?= e(thy_title($row)) ?></h1>
    <p><?= e(thy_summary($row, 120)) ?></p>
  </div>
</section>

<section class="thy-article-wrap">
  <div class="thy-wrap thy-article-layout">
    <article class="thy-article">
      <?php if ($showCover): ?>
        <figure class="thy-article-cover"><img src="<?= e($cover) ?>" alt="<?= e(thy_title($row)) ?>"></figure>
      <?php endif; ?>
      <div class="thy-prose"><?= $content ?></div>

      <div class="thy-article-foot">
        <span>写于 <?= e($date) ?></span>
        <div class="thy-share"><em>分享</em><a href="#" aria-label="分享到微信">微信</a><a href="#" aria-label="分享到微博">微博</a></div>
      </div>

      <div class="thy-prevnext">
        <?php if ($prev): ?><a href="<?= e(thy_article_url($prev)) ?>"><span>上一篇</span><strong><?= e(thy_title($prev)) ?></strong></a><?php else: ?><span class="disabled"><span>上一篇</span><strong>没有更早的手记了</strong></span><?php endif; ?>
        <?php if ($next): ?><a class="next" href="<?= e(thy_article_url($next)) ?>"><span>下一篇</span><strong><?= e(thy_title($next)) ?></strong></a><?php else: ?><span class="next disabled"><span>下一篇</span><strong>没有更新的手记了</strong></span><?php endif; ?>
      </div>
    </article>

    <aside class="thy-article-side">
      <div class="thy-side-quote">
        <span class="thy-quote-seal">山居</span>
        <p>“山色无非清净身，溪声便是广长舌。”</p>
        <em>东坡居士</em>
      </div>
      <div class="thy-side-list">
        <h3>继续读</h3>
        <?php foreach ($related as $r): if ((int) ($r['id'] ?? 0) === (int) ($row['id'] ?? 0)) continue; ?>
          <a href="<?= e($r['id'] ? thy_article_url($r) : lang_path('/c/retreat')) ?>"><em><?= e(thy_date($r, 'm.d')) ?></em><span><?= e(thy_title($r)) ?></span></a>
        <?php endforeach; ?>
      </div>
      <div class="thy-side-book">
        <span class="thy-kicker light">BOOK A STAY</span>
        <h3>来山里住几天</h3>
        <p>听风、看云、等一场雨。</p>
        <a class="thy-btn thy-btn-paper" href="<?= e(lang_path('/p/contact')) ?>">预订山居 <span>→</span></a>
      </div>
    </aside>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
