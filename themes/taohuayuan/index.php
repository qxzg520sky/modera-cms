<?php
include __DIR__ . '/_helpers.php';
$siteName    = thy_site_name();
$slogan      = thy_site_slogan();
$experiences = thy_experiences();
$rooms       = thy_rooms();
$journal     = thy_journal(3);
$seoTitle    = $siteName . ' · 东方山居度假';
$seoDesc     = '桃花苑，一座藏在竹海与园林之间的东方院落。住进风景里，把日子过慢一点。';
include __DIR__ . '/_top.php';
?>

<section class="thy-hero">
  <div class="thy-hero-bg"></div>
  <div class="thy-hero-shade"></div>
  <div class="thy-hero-side">A QUIET RETREAT · SHANGHAI</div>

  <div class="thy-wrap thy-hero-inner">
    <div class="thy-hero-copy">
      <div class="thy-hero-kicker" data-reveal>
        <span></span>
        <em>TAOHUAYUAN · 东方山居</em>
      </div>
      <h1 data-reveal data-delay="1">山有桃花<br><em>院藏四季</em></h1>
      <p data-reveal data-delay="2">在万亩竹海与一池春水之间，<br>住进一座会呼吸的东方院落。</p>
      <div class="thy-hero-actions" data-reveal data-delay="3">
        <a class="thy-btn thy-btn-solid" href="<?= e(lang_path('/p/contact')) ?>">预订山居 <span>→</span></a>
        <a class="thy-text-link" href="#experiences">探索山野体验 <span>↓</span></a>
      </div>
    </div>

    <div class="thy-hero-mark" aria-hidden="true">
      <span>桃</span>
      <i></i>
      <em>山<br>居</em>
    </div>
  </div>

  <div class="thy-wrap thy-booking">
    <div class="thy-booking-label">
      <span>BOOK YOUR STAY</span>
      <strong>来山里住几天</strong>
    </div>
    <div class="thy-booking-field"><label>入住</label><input type="text" value="选择日期" aria-label="入住日期"></div>
    <div class="thy-booking-field"><label>离店</label><input type="text" value="选择日期" aria-label="离店日期"></div>
    <div class="thy-booking-field"><label>人数</label><input type="text" value="2 位成人" aria-label="入住人数"></div>
    <a class="thy-booking-btn" href="<?= e(lang_path('/p/contact')) ?>">查询房态 <span>→</span></a>
  </div>

  <div class="thy-hero-bottom">
    <span>上海 · 桃花苑</span>
    <span>30°52′N / 121°28′E</span>
    <a href="#intro">向下 <i></i></a>
  </div>
</section>

<section class="thy-intro" id="intro">
  <div class="thy-wrap thy-intro-grid">
    <div class="thy-intro-aside" data-reveal>
      <span class="thy-vertical">山<br>居<br>有<br>时</span>
      <small>EST. 2016</small>
    </div>
    <div class="thy-intro-copy" data-reveal data-delay="1">
      <span class="thy-kicker">01 / 山居</span>
      <h2>把日子，<br><em>过成一首慢诗。</em></h2>
      <p>桃花苑坐落在青山与竹海之间。白墙黛瓦、曲折回廊，一池静水把天光云影收进院子里。这里没有紧促的行程，只有被重新交还给你的时间。</p>
      <p>一百间客房散落在园林深处，中式的克制与现代的舒适彼此照应。推窗见山，低头有茶，夜里听见的，是风穿过竹梢的声音。</p>
      <div class="thy-signature">桃花苑 · 山居主人</div>
    </div>
    <div class="thy-intro-stats" data-reveal data-delay="2">
      <div><strong>100</strong><span>间山景客房</span></div>
      <div><strong>20<span>万㎡</span></strong><span>竹海与园林</span></div>
      <div><strong>04</strong><span>季都有花期</span></div>
    </div>
    <div class="thy-intro-image" data-reveal>
      <img src="/theme/pavilion.jpg" alt="桃花苑园林一角" loading="lazy">
      <span>园林深处 · 一角飞檐</span>
    </div>
  </div>
</section>

<section class="thy-experiences" id="experiences">
  <div class="thy-wrap">
    <div class="thy-section-head" data-reveal>
      <div>
        <span class="thy-kicker">02 / 山野体验</span>
        <h2>山间的三件小事</h2>
      </div>
      <p>不用把一天排满。选一件小事，慢慢去做，就够了。</p>
    </div>

    <div class="thy-exp-grid">
      <?php foreach ($experiences as $i => $x): ?>
      <article class="thy-exp-card thy-exp-<?= $i + 1 ?>" data-reveal data-delay="<?= $i ?>">
        <div class="thy-exp-media">
          <img src="<?= e($x['img']) ?>" alt="<?= e($x['title']) ?>" loading="lazy">
          <span class="thy-exp-no"><?= e($x['no']) ?></span>
          <span class="thy-exp-meta"><?= e($x['meta']) ?></span>
        </div>
        <div class="thy-exp-body">
          <div class="thy-exp-en"><?= e($x['en']) ?></div>
          <h3><?= e($x['title']) ?></h3>
          <p><?= e($x['desc']) ?></p>
          <a href="<?= e(lang_path('/c/retreat')) ?>">继续读 <span>→</span></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="thy-quote">
  <div class="thy-wrap thy-quote-inner" data-reveal>
    <span class="thy-quote-seal">归园田居</span>
    <blockquote>久在樊笼里，<br><em>复得返自然。</em></blockquote>
    <cite>陶渊明 · 归园田居</cite>
    <div class="thy-quote-line"></div>
  </div>
</section>

<section class="thy-rooms" id="rooms">
  <div class="thy-wrap thy-rooms-grid">
    <div class="thy-rooms-media" data-reveal>
      <img src="/theme/room.jpg" alt="桃花苑客房" loading="lazy">
      <div class="thy-room-stamp"><span>栖</span><em>山<br>而<br>居</em></div>
    </div>
    <div class="thy-rooms-copy" data-reveal data-delay="1">
      <span class="thy-kicker light">03 / 客房</span>
      <h2>住进风景里，<br><em>把山色留在窗前。</em></h2>
      <p>木格栅、亚麻床品、临窗的茶席。房间没有多余的装饰，只把最舒服的位置留给窗外的竹影和山色。</p>

      <div class="thy-room-list">
        <?php foreach ($rooms as $i => $r): ?>
        <div class="thy-room-row <?= $i === 0 ? 'on' : '' ?>">
          <span class="thy-room-index">0<?= $i + 1 ?></span>
          <div class="thy-room-name"><h3><?= e($r['name']) ?></h3><small><?= e($r['size']) ?> · <?= e($r['guest']) ?></small></div>
          <strong><?= e($r['price']) ?><small>/ 晚起</small></strong>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="thy-room-actions">
        <a class="thy-btn thy-btn-paper" href="<?= e(lang_path('/p/contact')) ?>">查看全部房型 <span>→</span></a>
        <a class="thy-text-link light" href="<?= e(lang_path('/p/contact')) ?>">预订咨询</a>
      </div>
    </div>
  </div>
</section>

<section class="thy-journal" id="journal">
  <div class="thy-wrap">
    <div class="thy-section-head" data-reveal>
      <div>
        <span class="thy-kicker">04 / 山居手记</span>
        <h2>山中无别事，<br><em>只有四时。</em></h2>
      </div>
      <a class="thy-text-link" href="<?= e(lang_path('/c/retreat')) ?>">全部手记 <span>→</span></a>
    </div>

    <div class="thy-journal-grid">
      <?php foreach ($journal as $i => $a): ?>
      <article class="thy-journal-card <?= $i === 0 ? 'lead' : '' ?>" data-reveal data-delay="<?= $i ?>">
        <a class="thy-journal-media" href="<?= e($a['id'] ? thy_article_url($a) : lang_path('/c/retreat')) ?>">
          <img src="<?= e(thy_cover($a)) ?>" alt="<?= e(thy_title($a)) ?>" loading="lazy">
          <span class="thy-journal-no">0<?= $i + 1 ?></span>
        </a>
        <div class="thy-journal-body">
          <div class="thy-journal-meta"><span>山居手记</span><em><?= e(thy_date($a, 'Y.m.d')) ?></em></div>
          <h3><a href="<?= e($a['id'] ? thy_article_url($a) : lang_path('/c/retreat')) ?>"><?= e(thy_title($a)) ?></a></h3>
          <p><?= e(thy_summary($a, $i === 0 ? 120 : 80)) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/_bottom.php'; ?>
