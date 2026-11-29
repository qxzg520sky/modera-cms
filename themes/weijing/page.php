<?php include __DIR__ . '/_top.php'; ?>
<?php
$row     = $row ?? [];
$pages   = $pages ?? [];
$slug    = (string) ($row['slug'] ?? '');
$isContact = $slug === 'contact';
$isAbout   = $slug === 'about';
$isCulture = $slug === 'culture';
$title   = (string) ml($row, 'title');
$content = (string) ($row['content'] ?? '');
$desc    = trim((string) ml($row, 'seo_description'));
if ($desc === '') {
    $plain = trim(strip_tags($content));
    $desc = mb_strlen($plain, 'UTF-8') > 100 ? mb_substr($plain, 0, 100, 'UTF-8') . '…' : $plain;
}
if ($isAbout || $isCulture) {
    $desc = '维京游轮把酒店、餐厅与交通，放在同一条河轮上。白天靠岸，夜晚航行，让风景慢慢靠近。';
}
if ($isContact) {
    $desc = '获取完整航次表、早鸟价格与定制建议，欢迎联系维京游轮航线顾问。';
}
$hero = $isContact ? '/theme/deck.jpg' : ($isAbout ? '/theme/hero.jpg' : '/theme/suite.jpg');
?>

<section class="wj-page-hero">
  <div class="wj-page-hero-bg" style="background-image:url('<?= e($hero) ?>')"></div>
  <div class="wj-wrap wj-page-hero-inner">
    <div class="wj-crumb"><a href="<?= e(lang_path('/')) ?>">首页</a><span>/</span><em><?= e($title) ?></em></div>
    <span class="wj-kicker light"><?= $isContact ? 'CONTACT & VOYAGE' : ($isCulture ? 'OUR PHILOSOPHY' : 'ON BOARD') ?></span>
    <h1><?= e($title) ?></h1>
    <p><?= e($desc) ?></p>
  </div>
</section>

<?php if ($isContact): ?>
<section class="wj-contact">
  <div class="wj-wrap wj-contact-grid">
    <div class="wj-contact-copy" data-reveal>
      <span class="wj-kicker">01 / 航线顾问</span>
      <h2>把假期，<br><em>交给一条河。</em></h2>
      <p>告诉我们你想出发的时间、想看的风景和同行的人。航线顾问会给你一份更具体的航次与舱房建议。</p>
      <div class="wj-contact-list">
        <?php if ($phone !== ''): ?><div><span>航线咨询</span><strong><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a></strong></div><?php endif; ?>
        <?php if ($email !== ''): ?><div><span>邮箱</span><strong><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></strong></div><?php endif; ?>
        <?php if ($address !== ''): ?><div><span>办公地址</span><strong><?= e($address) ?></strong></div><?php endif; ?>
        <div><span>服务时间</span><strong>周一至周日 · 09:00–21:00</strong></div>
      </div>
    </div>

    <aside class="wj-contact-card" data-reveal data-delay="1">
      <span class="wj-kicker light">02 / 获取航次表</span>
      <h3>留下你的旅行计划，<br>我们回一封具体的信。</h3>
      <form class="wj-form" action="<?= e(lang_path('/p/contact')) ?>" method="post">
        <div class="wj-form-row"><label>称呼<input type="text" name="name" placeholder="怎么称呼你"></label><label>手机<input type="tel" name="phone" placeholder="方便联系的电话"></label></div>
        <label>想去的河<input type="text" name="river" placeholder="莱茵河 / 多瑙河 / 塞纳河 / 杜罗河"></label>
        <label>计划与人数<textarea name="message" rows="4" placeholder="出发月份、同行人数，或想了解的舱房"></textarea></label>
        <button class="wj-btn wj-btn-gold" type="submit">发送咨询 <span>→</span></button>
      </form>
    </aside>
  </div>
</section>
<?php elseif ($isAbout || $isCulture): ?>
<section class="wj-about">
  <div class="wj-wrap wj-about-grid">
    <div class="wj-about-copy" data-reveal>
      <span class="wj-kicker">01 / 河轮体验</span>
      <h2>把酒店、餐厅与风景，<br><em>放在同一条船上。</em></h2>
      <p>维京游轮把酒店、餐厅与交通，放在同一条河轮上。白天，你上岸走进一座欧洲小城；夜晚，船在河上安静航行。醒来时，窗外已经换了一片葡萄园。</p>
      <p>没有每天搬行李，没有长途巴士。只有一条河，和沿岸慢慢展开的生活。</p>
      <div class="wj-signature">VIKING · EUROPE RIVER CRUISES</div>
    </div>
    <div class="wj-about-media" data-reveal data-delay="1">
      <img src="/theme/suite.jpg" alt="河轮客房">
      <div class="wj-about-caption"><span>SUITE</span><em>落地窗，把河景留在房间里</em></div>
    </div>
  </div>

  <div class="wj-wrap wj-values">
    <div class="wj-value" data-reveal><span>01</span><h3>一价全含</h3><p>船票、岸上游览、餐饮与酒水，一次说清。没有隐藏消费，也没有匆忙购物。</p></div>
    <div class="wj-value" data-reveal data-delay="1"><span>02</span><h3>中文礼宾</h3><p>全程中文服务，从接机到登船，把语言与文化差异提前处理好。</p></div>
    <div class="wj-value" data-reveal data-delay="2"><span>03</span><h3>慢速航行</h3><p>白天靠岸，夜晚航行。把旅行还给风景，而不是路程。</p></div>
  </div>

  <div class="wj-wrap wj-about-story">
    <div class="wj-about-story-media" data-reveal><img src="/theme/deck.jpg" alt="河轮甲板"></div>
    <div class="wj-about-story-copy" data-reveal data-delay="1">
      <span class="wj-kicker">02 / 船上生活</span>
      <h2>一觉醒来，<br><em>窗外已是另一座城。</em></h2>
      <p>河轮不大，刚好装下一次安静的旅行。房间有落地窗，餐厅有当地食材，甲板上有风。</p>
      <p>你不需要赶路，河流会替你安排方向。</p>
    </div>
  </div>

  <div class="wj-wrap wj-numbers">
    <div><strong>1997</strong><span>品牌创立</span></div>
    <div><strong>04</strong><span>条欧洲内河航线</span></div>
    <div><strong>100<span>%</span></strong><span>中文礼宾</span></div>
    <div><strong>24<span>h</span></strong><span>航线顾问响应</span></div>
  </div>
</section>
<?php else: ?>
<section class="wj-page">
  <div class="wj-wrap wj-page-grid">
    <article class="wj-page-article" data-reveal>
      <span class="wj-kicker"><?= e(strtoupper($slug ?: 'PAGE')) ?></span>
      <h2><?= e($title) ?></h2>
      <div class="wj-prose"><?= $content ?></div>
    </article>
    <aside class="wj-page-side">
      <div class="wj-side-list"><h3>维京</h3>
        <?php foreach ($pages as $p): ?><a href="<?= e(wj_page_url((string) $p['slug'])) ?>"><span><?= e(ml($p, 'title')) ?></span><em>→</em></a><?php endforeach; ?>
      </div>
    </aside>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/_bottom.php'; ?>
