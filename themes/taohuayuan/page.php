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
    $desc = '桃花苑坐落在青山与竹海之间。一百间客房散落园林深处，白墙黛瓦、曲折回廊，把四时风景收进院子里。';
}
if ($isContact) {
    $desc = '无论是预订房间、安排一场小型婚礼，还是只想问问山里的花期，都欢迎与我们联系。';
}
$hero = $isContact ? '/theme/tea.jpg' : ($isAbout ? '/theme/hero.jpg' : '/theme/pavilion.jpg');
?>

<section class="thy-page-hero">
  <div class="thy-page-hero-bg" style="background-image:url('<?= e($hero) ?>')"></div>
  <div class="thy-wrap thy-page-hero-inner">
    <div class="thy-crumb"><a href="<?= e(lang_path('/')) ?>">首页</a><span>/</span><em><?= e($title) ?></em></div>
    <span class="thy-kicker light"><?= $isContact ? 'CONTACT & ARRIVAL' : ($isCulture ? 'OUR PHILOSOPHY' : 'ABOUT TAOHUAYUAN') ?></span>
    <h1><?= e($title) ?></h1>
    <p><?= e($desc) ?></p>
  </div>
</section>

<?php if ($isContact): ?>
<section class="thy-contact">
  <div class="thy-wrap thy-contact-grid">
    <div class="thy-contact-copy" data-reveal>
      <span class="thy-kicker">01 / 预订与抵达</span>
      <h2>山门常开，<br><em>等你慢慢来。</em></h2>
      <p>无论是预订房间、安排一场小型婚礼，还是只想问问山里的花期，都欢迎与我们联系。我们会在一个工作日内回复。</p>
      <div class="thy-contact-list">
        <?php if ($phone !== ''): ?><div><span>预订热线</span><strong><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a></strong></div><?php endif; ?>
        <?php if ($email !== ''): ?><div><span>邮箱</span><strong><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></strong></div><?php endif; ?>
        <?php if ($address !== ''): ?><div><span>地址</span><strong><?= e($address) ?></strong></div><?php endif; ?>
        <div><span>抵达</span><strong>上海市区出发约 2 小时车程 · 可预约接驳</strong></div>
        <div><span>入住 / 退房</span><strong>14:00 后入住 · 12:00 前退房</strong></div>
      </div>
  </div>

  <aside class="thy-contact-card" data-reveal data-delay="1">
      <span class="thy-kicker light">02 / 写一封短信</span>
      <h3>告诉我们，<br>你想怎样度过山里的一天。</h3>
      <form class="thy-form" action="<?= e(lang_path('/p/contact')) ?>" method="post">
        <div class="thy-form-row"><label>称呼<input type="text" name="name" placeholder="怎么称呼你"></label><label>手机<input type="tel" name="phone" placeholder="方便联系的电话"></label></div>
        <label>入住日期<input type="text" name="date" placeholder="计划哪几天来"></label>
        <label>想说的话<textarea name="message" rows="4" placeholder="人数、房型偏好，或只是想问一问"></textarea></label>
        <button class="thy-btn thy-btn-solid" type="submit">发送给山居 <span>→</span></button>
      </form>
  </aside>
  </div>
</section>
<?php elseif ($isAbout || $isCulture): ?>
<section class="thy-about">
  <div class="thy-wrap thy-about-grid">
    <div class="thy-about-copy" data-reveal>
      <span class="thy-kicker">01 / 关于桃花苑</span>
      <h2>一座院子，<br><em>和它想留住的时间。</em></h2>
      <p>桃花苑坐落在青山与竹海之间。一百间客房散落在园林深处，白墙黛瓦、曲折回廊，一池静水把天光云影收进院子里。</p>
      <p>我们相信，好的度假不是把行程排满，而是把时间重新交还给住客。可以什么都不做，只看竹影从桌面慢慢移过去；也可以沿溪入竹，走很远的路，再回来喝一杯茶。</p>
      <div class="thy-signature">桃花苑 · 山居主人</div>
    </div>
    <div class="thy-about-media" data-reveal data-delay="1">
      <img src="/theme/pavilion.jpg" alt="桃花苑园林">
      <div class="thy-about-caption"><span>园林</span><em>白墙黛瓦，曲折回廊</em></div>
    </div>
  </div>

  <div class="thy-wrap thy-values">
    <div class="thy-value" data-reveal><span>01</span><h3>留白</h3><p>房间没有多余的装饰，只把最舒服的位置留给窗外的山色。</p></div>
    <div class="thy-value" data-reveal data-delay="1"><span>02</span><h3>在地</h3><p>茶、竹、花与当季的食材，都来自这片山野与附近的村子。</p></div>
    <div class="thy-value" data-reveal data-delay="2"><span>03</span><h3>慢一点</h3><p>不催促，不安排。把一天过完，就是这里最重要的事。</p></div>
  </div>

  <div class="thy-wrap thy-about-story">
    <div class="thy-about-story-media" data-reveal>
      <img src="/theme/tea.jpg" alt="山居茶席">
    </div>
    <div class="thy-about-story-copy" data-reveal data-delay="1">
      <span class="thy-kicker">02 / 山居理念</span>
      <h2>把四时，<br><em>过成日常。</em></h2>
      <p>春天看桃花，夏天听竹风，秋天等一场桂雨，冬天围炉煮茶。桃花苑的每一年，都从花期开始，又在花期结束。</p>
      <p>我们愿意把这座院子，留给愿意慢下来的人。</p>
    </div>
  </div>

  <div class="thy-wrap thy-numbers">
    <div><strong>2016</strong><span>山居落成</span></div>
    <div><strong>100</strong><span>间客房</span></div>
    <div><strong>20<span>万㎡</span></strong><span>竹海与园林</span></div>
    <div><strong>04</strong><span>季花期</span></div>
  </div>
</section>
<?php else: ?>
<section class="thy-page">
  <div class="thy-wrap thy-page-grid">
    <article class="thy-page-article" data-reveal>
      <span class="thy-kicker"><?= e(strtoupper($slug ?: 'PAGE')) ?></span>
      <h2><?= e($title) ?></h2>
      <div class="thy-prose"><?= $content ?></div>
    </article>
    <aside class="thy-page-side">
      <div class="thy-side-list"><h3>山居</h3>
        <?php foreach ($pages as $p): ?><a href="<?= e(thy_page_url((string) $p['slug'])) ?>"><span><?= e(ml($p, 'title')) ?></span><em>→</em></a><?php endforeach; ?>
      </div>
    </aside>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/_bottom.php'; ?>
