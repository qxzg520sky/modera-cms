<?php
$cxSideAuthor = cx_author();
$cxSideAvatar = cx_avatar();
$cxSideRandom = cx_random(4);
$cxSideTags = cx_tags(20);
$cxSideStats = cx_stats();
$cxSideAd = trim(cx_setting('ad_sidebar', ''));
$cxNoteTitle = cx_setting('note_title', '写在岸上');
$cxNoteText = trim(cx_setting('note_text', ''));
$cxNoteSign = cx_setting('note_sign', '潮起潮落，写下来就不算白过。');
?>
<aside class="cx-side">
  <section class="cx-card cx-author">
    <div class="cx-author-cover">
      <span class="cx-author-wave"></span>
      <span class="cx-card-label">作者简介</span>
    </div>
    <div class="cx-author-body">
      <a class="cx-author-ava" href="<?= cx_page_url('m-about') ?>"><img src="<?= e($cxSideAvatar) ?>" alt="<?= e($cxSideAuthor) ?>"></a>
      <h3><?= e($cxSideAuthor) ?></h3>
      <p class="cx-author-job"><?= e(cx_setting('author_job', '独立开发者 / 建站笔记作者')) ?></p>
      <p class="cx-author-bio"><?= e(cx_setting('author_bio', '在西北小城写代码，也拍照片。白天折腾服务器与模板，晚上读书写字。')) ?></p>
      <dl class="cx-author-facts">
        <div><dt>坐标</dt><dd><?= e(cx_setting('author_location', '甘肃 · 酒泉')) ?></dd></div>
        <div><dt>始建</dt><dd><?= e(cx_setting('author_since', '2003')) ?> 年</dd></div>
        <div><dt>文章</dt><dd><?= (int) $cxSideStats['articles'] ?> 篇</dd></div>
      </dl>
      <a class="cx-author-link" href="<?= cx_page_url('m-about') ?>">认识一下 <i>→</i></a>
    </div>
  </section>

  <section class="cx-card cx-search">
    <div class="cx-card-title"><span>站内搜索</span><i></i></div>
    <form action="/search" method="get" role="search">
      <label class="cx-sr-only" for="cxSideKw">输入关键词</label>
      <div class="cx-search-row">
        <input id="cxSideKw" type="search" name="kw" value="<?= e((string) request()->get('kw', '')) ?>" placeholder="输入关键词">
        <button type="submit">搜索</button>
      </div>
    </form>
  </section>

  <section class="cx-card cx-note">
    <div class="cx-card-title"><span><?= e($cxNoteTitle) ?></span><i></i></div>
    <div class="cx-note-body">
      <?php foreach (preg_split('/\r\n|\r|\n/', $cxNoteText) ?: [] as $line): ?>
        <?php if (trim($line) !== ''): ?><p><?= e(trim($line)) ?></p><?php endif; ?>
      <?php endforeach; ?>
      <small><?= e($cxNoteSign) ?></small>
    </div>
  </section>

  <section class="cx-card cx-random">
    <div class="cx-card-title"><span>随机推荐</span><i></i></div>
    <ul class="cx-random-list">
      <?php foreach ($cxSideRandom as $a): $aid = (int) $a['id']; ?>
      <li>
        <a href="<?= cx_post_url($aid) ?>">
          <span class="cx-random-txt"><b><?= e($a['title']) ?></b><em>阅读(<?= (int) ($a['views'] ?? 0) ?>)</em></span>
          <img src="<?= e(cx_cover($a['cover'] ?? '', $aid)) ?>" alt="<?= e($a['title']) ?>" loading="lazy">
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <?php if ($cxSideAd !== ''): ?>
  <section class="cx-card cx-ad-card"><?= $cxSideAd ?></section>
  <?php endif; ?>

  <section class="cx-card cx-tags">
    <div class="cx-card-title"><span>热门标签</span><i></i></div>
    <div class="cx-tag-cloud">
      <?php $ci = 0; foreach ($cxSideTags as $tag => $count): $ci++; ?>
      <a class="cx-tag cx-tag-<?= $ci % 5 ?>" href="/search?kw=<?= urlencode((string) $tag) ?>"><?= e((string) $tag) ?></a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="cx-card cx-stats">
    <div class="cx-card-title"><span>本站数据</span><i></i></div>
    <div class="cx-stat-grid">
      <div><b><?= (int) $cxSideStats['articles'] ?></b><span>文章</span></div>
      <div><b><?= (int) $cxSideStats['categories'] ?></b><span>栏目</span></div>
      <div><b><?= (int) $cxSideStats['comments'] ?></b><span>评论</span></div>
      <div><b><?= (int) $cxSideStats['views'] ?></b><span>阅读</span></div>
    </div>
  </section>
</aside>
