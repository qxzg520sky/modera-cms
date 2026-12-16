<?php
$qySideCategories = $qyCategories ?? qy_categories();
$qySideCatCounts = $qyCatCounts ?? qy_cat_counts();
$qySideLatest = qy_latest(6);
$qySideHot = qy_hot(5);
$qySideTags = qy_tags(24);
$qySideStats = qy_stats();
$qySideAuthor = qy_author();
$qySideAvatar = qy_avatar();
$qyNoteText = trim(qy_setting('note_text', ''));
$qyNoteTitle = qy_setting('note_title', '建站历程');
$qyNoteSign = qy_setting('note_sign', '儒有不宝金玉，而忠信以为宝。 ——《礼记》');
?>
<aside class="qy-sidebar">

  <section class="qy-card qy-author-card">
    <div class="qy-card-title"><span>博主简介</span><i></i></div>
    <div class="qy-author">
      <div class="qy-author-meta">
        <dl>
          <dt>博主</dt><dd><?= e($qySideAuthor) ?></dd>
          <dt>身份</dt><dd><?= e(qy_setting('author_job', '独立开发者 / 建站笔记作者')) ?></dd>
          <dt>坐标</dt><dd><?= e(qy_setting('author_location', '甘肃 · 酒泉')) ?></dd>
          <dt>始建</dt><dd><?= e(qy_setting('author_since', '2003')) ?> 年</dd>
          <dt>爱好</dt><dd>建站 · 摄影 · 读书</dd>
        </dl>
        <a class="qy-author-avatar" href="<?= qy_page_url('m-about') ?>"><img src="<?= e($qySideAvatar) ?>" alt="<?= e($qySideAuthor) ?>"></a>
      </div>
      <p><?= e(qy_setting('author_bio', '在西北小城写代码，也拍照片。白天折腾服务器与模板，晚上读书写字。相信慢一点的东西更耐看。')) ?></p>
    </div>
  </section>

  <section class="qy-card qy-note-card">
    <div class="qy-card-title"><span><?= e($qyNoteTitle) ?></span><i></i></div>
    <div class="qy-note">
      <?php foreach (preg_split('/\r\n|\r|\n/', $qyNoteText) ?: [] as $line): ?>
        <?php if (trim($line) !== ''): ?><p><?= e(trim($line)) ?></p><?php endif; ?>
      <?php endforeach; ?>
      <small><?= e($qyNoteSign) ?></small>
    </div>
  </section>

  <section class="qy-card qy-reading-card">
    <div class="qy-card-title"><span>本月在读</span><i></i></div>
    <ul class="qy-reading-list">
      <li><span class="qy-reading-no">01</span><div><b>《置身事内》</b><small>兰小欢 · 政治经济学</small></div><em>在读</em></li>
      <li><span class="qy-reading-no">02</span><div><b>《乡土中国》</b><small>费孝通 · 社会学</small></div><em>重读</em></li>
      <li><span class="qy-reading-no">03</span><div><b>《设计中的设计》</b><small>原研哉 · 设计</small></div><em>偶尔翻</em></li>
      <li><span class="qy-reading-no">04</span><div><b>《瓦尔登湖》</b><small>梭罗 · 自然文学</small></div><em>床头</em></li>
    </ul>
  </section>

  <section class="qy-card qy-tools-card">
    <div class="qy-card-title"><span>常用工具</span><i></i></div>
    <div class="qy-tool-links">
      <a href="https://www.webfixer.cn/webtools/" target="_blank" rel="noopener"><b>站长工具箱</b><span>96 个浏览器工具</span></a>
      <a href="/ai" target="_blank" rel="noopener"><b>AI 知识库</b><span>站内问答与检索</span></a>
      <a href="https://modera.webfixer.cn/" target="_blank" rel="noopener"><b>Modera CMS</b><span>ThinkPHP 8 建站底座</span></a>
      <a href="/feed" target="_blank" rel="noopener"><b>RSS 订阅</b><span>用阅读器追更</span></a>
    </div>
  </section>

  <section class="qy-card">
    <div class="qy-card-title"><span>最新发布</span><i></i></div>
    <ol class="qy-latest-list">
      <?php foreach ($qySideLatest as $i => $a): ?>
      <li><a href="<?= qy_post_url((int) $a['id']) ?>"><em><?= sprintf('%02d', $i + 1) ?></em><span><?= e($a['title']) ?></span></a></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="qy-card">
    <div class="qy-card-title"><span>标签云</span><i></i></div>
    <div class="qy-tag-cloud">
      <?php $ti = 0; foreach ($qySideTags as $tag => $count): $ti++; ?>
      <a class="qy-tag qy-tag-<?= $ti % 6 ?>" href="/search?kw=<?= urlencode((string) $tag) ?>"><?= e((string) $tag) ?></a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="qy-card qy-stats-card">
    <div class="qy-card-title"><span>网站统计</span><i></i></div>
    <div class="qy-stats">
      <div><b><?= (int) $qySideStats['articles'] ?></b><span>文章总数</span></div>
      <div><b><?= (int) $qySideStats['categories'] ?></b><span>分类总数</span></div>
      <div><b><?= (int) $qySideStats['comments'] ?></b><span>评论总数</span></div>
      <div><b><?= (int) $qySideStats['views'] ?></b><span>阅读总数</span></div>
      <div><b><?= (int) $qySideStats['tags'] ?></b><span>标签总数</span></div>
      <div><b><?= count($qySideHot) ?></b><span>热门追踪</span></div>
    </div>
    <p class="qy-stats-foot">已经写了 <b><?= (int) $qySideStats['articles'] ?></b> 篇，慢慢更新中。</p>
  </section>

  <section class="qy-card qy-side-about">
    <div class="qy-card-title"><span>关于这个站</span><i></i></div>
    <p><?= e(setting('site_description', '把复杂的建站问题，写成可复用的笔记。')) ?></p>
    <a href="<?= qy_page_url('m-about') ?>">继续了解 <i>→</i></a>
  </section>

</aside>
