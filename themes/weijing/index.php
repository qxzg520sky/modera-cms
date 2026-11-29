<?php
include __DIR__ . '/_helpers.php';
$siteName     = wj_site_name();
$itineraries  = wj_itineraries();
$destinations = wj_destinations();
$features     = wj_features();
$journal      = wj_journal(3);
$seoTitle     = $siteName . ' · 欧洲内河游轮';
$seoDesc      = '维京游轮，欧洲内河游轮旅行。沿着莱茵河、多瑙河、塞纳河与杜罗河，慢下来，住进风景里。';
include __DIR__ . '/_top.php';
?>

<section class="wj-hero">
  <div class="wj-hero-bg"></div>
  <div class="wj-hero-shade"></div>
  <div class="wj-hero-rail"><span>48°N</span><i></i><span>EUROPE</span></div>

  <div class="wj-wrap wj-hero-inner">
    <div class="wj-hero-copy">
      <div class="wj-hero-kicker" data-reveal><span></span><em>VIKING RIVER CRUISES · EUROPE</em></div>
      <h1 data-reveal data-delay="1">沿着河流<br><em>遇见欧洲</em></h1>
      <p data-reveal data-delay="2">白天靠岸，夜晚航行。<br>让一条河，带你慢慢穿过大陆。</p>
      <div class="wj-hero-actions" data-reveal data-delay="3">
        <a class="wj-btn wj-btn-gold" href="#itineraries">探索航线 <span>→</span></a>
        <a class="wj-text-link light" href="<?= e(lang_path('/p/about')) ?>">了解河轮体验 <span>↗</span></a>
      </div>
    </div>

    <div class="wj-hero-year" aria-hidden="true">
      <span>EST.</span>
      <strong>1997</strong>
      <em>RIVER<br>VOYAGES</em>
    </div>
  </div>

  <div class="wj-wrap wj-search">
    <div class="wj-search-head">
      <span>FIND YOUR RIVER</span>
      <strong>寻找一条适合你的河</strong>
    </div>
    <label class="wj-search-field"><span>目的地</span><input type="text" value="欧洲 · 莱茵河" aria-label="目的地"></label>
    <label class="wj-search-field"><span>出发月份</span><input type="text" value="2027 年 4 月" aria-label="出发月份"></label>
    <label class="wj-search-field"><span>行程天数</span><input type="text" value="8–11 天" aria-label="行程天数"></label>
    <a class="wj-search-btn" href="#itineraries">搜索航次 <span>→</span></a>
  </div>

  <div class="wj-hero-bottom">
    <span>AMSTERDAM · BASEL</span>
    <span>47.5596° N, 7.5886° E</span>
    <a href="#intro">向下 <i></i></a>
  </div>
</section>

<section class="wj-intro" id="intro">
  <div class="wj-wrap wj-intro-grid">
    <div class="wj-intro-label" data-reveal>
      <span class="wj-vertical">A RIVER,<br>A CONTINENT</span>
      <em>01</em>
    </div>
    <div class="wj-intro-copy" data-reveal data-delay="1">
      <span class="wj-kicker">THE VIKING WAY</span>
      <h2>旅行不是赶路，<br><em>是让风景慢慢靠近。</em></h2>
      <p>维京游轮把酒店、餐厅与交通，放在同一条河轮上。白天，你上岸走进一座欧洲小城；夜晚，船在河上安静航行。醒来时，窗外已经换了一片葡萄园。</p>
      <p>没有每天搬行李，没有长途巴士。只有一条河，和沿岸慢慢展开的生活。</p>
      <div class="wj-signature">VIKING · EUROPE RIVER CRUISES</div>
    </div>
    <div class="wj-intro-side" data-reveal data-delay="2">
      <div class="wj-intro-image"><img src="/theme/suite.jpg" alt="河轮客房" loading="lazy"><span>SUITE WITH A VIEW</span></div>
      <div class="wj-stats">
        <div><strong>04</strong><span>条欧洲内河航线</span></div>
        <div><strong>1997</strong><span>品牌创立</span></div>
        <div><strong>100<span>%</span></strong><span>中文礼宾服务</span></div>
      </div>
    </div>
  </div>
</section>

<section class="wj-itineraries" id="itineraries">
  <div class="wj-wrap">
    <div class="wj-section-head" data-reveal>
      <div>
        <span class="wj-kicker">02 / 精选航线</span>
        <h2>选一条河，<br><em>开始你的欧洲。</em></h2>
      </div>
      <div class="wj-head-side">
        <p>从 7 天到 11 天，从莱茵河到杜罗河。每一条航线，都留出足够的时间上岸。</p>
        <a class="wj-text-link" href="<?= e(lang_path('/p/contact')) ?>">获取完整航次表 <span>→</span></a>
      </div>
    </div>

    <div class="wj-itin-list">
      <?php foreach ($itineraries as $i => $it): ?>
      <a class="wj-itin-row" href="<?= e(lang_path('/p/contact')) ?>" data-reveal data-delay="<?= $i % 3 ?>">
        <span class="wj-itin-no">0<?= $i + 1 ?></span>
        <div class="wj-itin-thumb"><img src="<?= e($it['img']) ?>" alt="<?= e($it['title']) ?>" loading="lazy"></div>
        <div class="wj-itin-main">
          <div class="wj-itin-tag"><span><?= e($it['tag']) ?></span><em><?= e($it['nights']) ?></em></div>
          <h3><?= e($it['title']) ?></h3>
          <p><?= e($it['route']) ?></p>
        </div>
        <div class="wj-itin-note"><span><?= e($it['note']) ?></span></div>
        <div class="wj-itin-price"><small>每人起</small><strong><?= e($it['price']) ?><em>→</em></strong></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="wj-destinations" id="destinations">
  <div class="wj-wrap">
    <div class="wj-dest-head" data-reveal>
      <div><span class="wj-kicker light">03 / 目的地</span><h2>四条河，<br><em>四种欧洲。</em></h2></div>
      <p>每一条河都有自己的性格。城堡与葡萄园，帝国与音乐，艺术与海岸，或者梯田与酒庄。</p>
    </div>
    <div class="wj-dest-grid">
      <?php foreach ($destinations as $i => $d): ?>
      <a class="wj-dest-card" href="<?= e(lang_path('/p/contact')) ?>" data-reveal data-delay="<?= $i ?>">
        <img src="<?= e($d['img']) ?>" alt="<?= e($d['name']) ?>" loading="lazy">
        <div class="wj-dest-shade"></div>
        <div class="wj-dest-copy">
          <span><?= e($d['en']) ?></span>
          <h3><?= e($d['name']) ?></h3>
          <p><?= e($d['desc']) ?></p>
          <em>VIEW ROUTES ↗</em>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="wj-experience">
  <div class="wj-exp-media" data-reveal>
    <img src="/theme/deck.jpg" alt="河轮甲板黄昏" loading="lazy">
    <div class="wj-exp-media-tag"><span>ON BOARD</span><em>把房间，搬进风景里</em></div>
  </div>
  <div class="wj-exp-copy" data-reveal data-delay="1">
    <span class="wj-kicker light">04 / 河轮体验</span>
    <h2>一觉醒来，<br><em>窗外已是另一座城。</em></h2>
    <p>河轮不大，刚好装下一次安静的旅行。房间有落地窗，餐厅有当地食材，甲板上有风。你不需要赶路，河流会替你安排方向。</p>
    <div class="wj-features">
      <?php foreach ($features as $f): ?>
      <div class="wj-feature"><span><?= e($f['no']) ?></span><div><h3><?= e($f['title']) ?><em><?= e($f['en']) ?></em></h3><p><?= e($f['desc']) ?></p></div></div>
      <?php endforeach; ?>
    </div>
    <a class="wj-btn wj-btn-outline" href="<?= e(lang_path('/p/about')) ?>">了解船上生活 <span>→</span></a>
  </div>
</section>

<section class="wj-journal" id="journal">
  <div class="wj-wrap">
    <div class="wj-section-head" data-reveal>
      <div><span class="wj-kicker">05 / 旅行手记</span><h2>河流写下的，<br><em>欧洲侧记。</em></h2></div>
      <a class="wj-text-link" href="<?= e(lang_path('/c/voyage')) ?>">全部手记 <span>→</span></a>
    </div>
    <div class="wj-journal-grid">
      <?php foreach ($journal as $i => $a): ?>
      <article class="wj-journal-card <?= $i === 0 ? 'lead' : '' ?>" data-reveal data-delay="<?= $i ?>">
        <a class="wj-journal-media" href="<?= e($a['id'] ? wj_article_url($a) : lang_path('/c/voyage')) ?>">
          <img src="<?= e(wj_cover($a)) ?>" alt="<?= e(wj_title($a)) ?>" loading="lazy">
          <span>0<?= $i + 1 ?></span>
        </a>
        <div class="wj-journal-body">
          <div class="wj-journal-meta"><span>旅行手记</span><em><?= e(wj_date($a, 'Y.m.d')) ?></em></div>
          <h3><a href="<?= e($a['id'] ? wj_article_url($a) : lang_path('/c/voyage')) ?>"><?= e(wj_title($a)) ?></a></h3>
          <p><?= e(wj_summary($a, $i === 0 ? 120 : 80)) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="wj-quote">
  <div class="wj-quote-media"></div>
  <div class="wj-wrap wj-quote-inner" data-reveal>
    <span class="wj-kicker light">TRAVEL, SLOWLY</span>
    <blockquote>“旅行不是一次出行，<br><em>也不只是一个假期。</em>”</blockquote>
    <p>旅行是一个过程，一次发现。是让我们重新看见世界，也重新看见自己的过程。</p>
    <cite>维京游轮 · 品牌手记</cite>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
