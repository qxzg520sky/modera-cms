<?php
$siteName = hc_t('赫拉克勒斯健身俱乐部', 'HERCULES FITNESS CLUB');
$logo = setting('site_logo', '');
$phone = '0937-266 8888';
$email = 'hello@herculesgym.cn';
$address = current_lang() === 'en' ? 'No. 18 Donghuan North Road, Suzhou District, Jiuquan' : '甘肃省酒泉市肃州区东环北路 18 号';
$copyright = setting('site_copyright', '© ' . date('Y') . ' ' . $siteName . ' 版权所有');
$copyright = str_replace(['某某实业有限公司','XX Industrial Co., Ltd.'], [$siteName, $siteName], $copyright);
$icp = setting('site_icp', '');
$contactUrl = lang_path('/p/contact');
?>
</main>

<section class="hc-join-band">
  <div class="hc-wrap hc-join-in">
    <div>
      <small>NO EXCUSES · JUST RESULTS</small>
      <h2><?= e(hc_t('今天开始，', 'Start today.')) ?><br><?= e(hc_t('成为更强的自己。', 'Become stronger.')) ?></h2>
    </div>
    <div class="hc-join-actions">
      <a class="hc-btn hc-btn-solid" href="<?= e($contactUrl) ?>"><?= e(hc_t('预约免费体验', 'Book a free trial')) ?></a>
      <?php if ($phone): ?><a class="hc-join-phone" href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><span><?= e(hc_t('训练热线', 'Training hotline')) ?></span><b><?= e($phone) ?></b></a><?php endif; ?>
    </div>
  </div>
</section>

<footer class="hc-footer">
  <div class="hc-wrap hc-footer-grid">
    <div class="hc-foot-brand">
      <a class="hc-brand" href="<?= e(lang_path('/')) ?>">
        <span class="hc-brand-mark"><i></i></span><span class="hc-brand-txt">HERCULES<small>FITNESS CLUB</small></span>
      </a>
      <p><?= e(hc_t('力量不是天生的，是一次次训练之后留下的证据。我们提供器械、团课、私教与体能评估，让每一次流汗都有方向。', 'Strength is not born. It is built, session after session. We bring equipment, group classes, personal coaching and assessments together so every drop of sweat has a direction.')) ?></p>
      <form class="hc-letter" action="<?= e($contactUrl) ?>" method="get">
        <input type="email" name="email" placeholder="<?= e(hc_t('留下邮箱，获取训练计划', 'Your email for a training plan')) ?>" aria-label="Email">
        <button type="submit" aria-label="<?= e(hc_t('订阅', 'Subscribe')) ?>">→</button>
      </form>
    </div>

    <div class="hc-foot-col">
      <h4><?= e(hc_t('快速链接', 'Quick links')) ?></h4>
      <a href="<?= e(lang_path('/')) ?>"><?= e(hc_t('首页', 'Home')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#programs"><?= e(hc_t('训练项目', 'Programs')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#schedule"><?= e(hc_t('课程表', 'Schedule')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#membership"><?= e(hc_t('会员价格', 'Membership')) ?></a>
      <a href="<?= e(lang_path('/c/news')) ?>"><?= e(hc_t('健身日志', 'Journal')) ?></a>
    </div>

    <div class="hc-foot-col hc-foot-posts">
      <h4><?= e(hc_t('最近文章', 'Recent posts')) ?></h4>
      <?php foreach ([
          ['img' => '/theme/gym-blog1.png', 'title' => hc_t('训练前，先学会呼吸', 'Learn to breathe before you lift'), 'date' => '2026.11.28'],
          ['img' => '/theme/gym-blog2.png', 'title' => hc_t('力量训练的 5 个基础动作', 'Five foundations of strength training'), 'date' => '2026.11.22'],
          ['img' => '/theme/gym-blog3.png', 'title' => hc_t('恢复日，也是训练的一部分', 'Recovery is part of the program'), 'date' => '2026.11.16'],
      ] as $p): ?>
      <a href="<?= e(lang_path('/c/news')) ?>">
        <img src="<?= e($p['img']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
        <span><b><?= e($p['title']) ?></b><em><?= e($p['date']) ?></em></span>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="hc-foot-col hc-foot-gallery">
      <h4><?= e(hc_t('场馆实拍', 'Inside the gym')) ?></h4>
      <div class="hc-foot-gallery-grid">
        <?php for ($i = 1; $i <= 6; $i++): ?>
        <a href="<?= e(lang_path('/')) ?>#gallery"><img src="/theme/gym-gallery<?= $i ?>.jpg" alt="Gym <?= $i ?>" loading="lazy"></a>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <div class="hc-footer-bar">
    <div class="hc-wrap">
      <span><?= e($copyright) ?></span>
      <span>
        <?php if ($phone): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
        <?php if ($email): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
        <?php if ($icp): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($icp) ?></a><?php endif; ?>
      </span>
    </div>
  </div>
</footer>

<?= plugin_hook('front_footer') ?>

<style id="hcPluginSkin">
/* 前台插件统一配色：会员 / 客服 / AI 与健身房主题一致 */
.hc-header-in{padding-right:146px}
.mbf-dock{top:26px!important;right:22px!important}
.mbf-dock .mbf-nav-trigger{background:linear-gradient(135deg,#22303e,#18202b)!important;border-radius:2px!important;box-shadow:0 8px 22px rgba(10,16,24,.18)!important}
.mbf-guest .mbf-reg{background:var(--hc-orange)!important;border-radius:2px!important}
.mbf-guest .mbf-login{color:var(--hc-orange)!important;border-color:rgba(240,82,53,.4)!important;border-radius:2px!important}
.mbf-guest .mbf-login:hover{background:var(--hc-orange)!important;color:#fff!important}
.kefu-root{--kf-c:#22303e!important;--kf-c2:#18202b!important}
.kf-launcher{background:linear-gradient(135deg,#22303e,#18202b)!important;box-shadow:0 10px 24px rgba(10,16,24,.22)!important}
#modera-ai-fab{background:linear-gradient(135deg,#f05235,#d94026)!important;box-shadow:0 10px 26px rgba(240,82,53,.28)!important}
@media(max-width:860px){
  .hc-header-in{padding-right:0}
  .mbf-dock,.mbf-fab{display:none!important} body.hc-lock .hc-header{z-index:10060} body.hc-lock #modera-ai-fab,body.hc-lock .kf-launcher{display:none!important}
}
</style>

<script>

(function () {
  var header = document.getElementById('hcHeader');
  var nav = document.getElementById('hcNav');
  var mask = document.getElementById('hcMask');
  var btn = document.querySelector('.hc-menu-btn');
  var close = document.querySelector('.hc-nav-close');
  function setNav(open) {
    if (!nav) return;
    nav.classList.toggle('open', open);
    if (mask) mask.classList.toggle('open', open);
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('hc-lock', open);
  }
  if (btn) btn.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
  if (close) close.addEventListener('click', function () { setNav(false); });
  if (mask) mask.addEventListener('click', function () { setNav(false); });
  nav && nav.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });

  function onScroll() {
    if (!header) return;
    header.classList.toggle('is-stuck', window.scrollY > 40);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  document.querySelectorAll('.hc-sched-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      var day = tab.getAttribute('data-day');
      document.querySelectorAll('.hc-sched-tab').forEach(function (t) { t.classList.toggle('on', t === tab); });
      document.querySelectorAll('.hc-sched-pane').forEach(function (p) { p.classList.toggle('on', p.getAttribute('data-day') === day); });
    });
  });

  document.querySelectorAll('.hc-trainer').forEach(function (card) {
    card.addEventListener('mouseenter', function () { card.classList.add('is-hover'); });
    card.addEventListener('mouseleave', function () { card.classList.remove('is-hover'); });
  });

  var form = document.querySelector('.hc-contact-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var email = form.getAttribute('data-email') || '';
      var name = (form.querySelector('[name=name]') || {}).value || '';
      var phone = (form.querySelector('[name=phone]') || {}).value || '';
      var goal = (form.querySelector('[name=goal]') || {}).value || '';
      var message = (form.querySelector('[name=message]') || {}).value || '';
      var body = 'Name: ' + name + '\nPhone: ' + phone + '\nGoal: ' + goal + '\n\n' + message;
      window.location.href = 'mailto:' + email + '?subject=' + encodeURIComponent('Gym trial booking - ' + name) + '&body=' + encodeURIComponent(body);
    });
  }
})();
</script>

<?php if (!empty(multilang_config()['langs'])): ?>
<style>
#cmsMobileLang{display:none;position:fixed;left:50%;bottom:calc(14px + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:9996}
#cmsMobileLang .cms-ml-pill{display:flex;align-items:center;gap:2px;padding:3px;border-radius:99px;background:rgba(255,255,255,.96);border:1px solid rgba(15,40,80,.16);box-shadow:0 8px 26px rgba(10,30,60,.18);backdrop-filter:blur(8px)}
#cmsMobileLang a{display:block;padding:7px 12px;border-radius:99px;font-size:12px;line-height:1;color:#53627a;text-decoration:none!important;white-space:nowrap}
#cmsMobileLang a.active{background:#f04b2f;color:#fff;font-weight:700}
@media(min-width:861px){#cmsMobileLang{display:none!important}}
</style>
<div id="cmsMobileLang"><div class="cms-ml-pill"><?= lang_switcher('cms-ml-links') ?></div></div>
<script>
(function(){
  var box=document.getElementById('cmsMobileLang');
  if(!box) return;
  function visible(el){var s=getComputedStyle(el);var r=el.getBoundingClientRect();return s.display!=='none'&&s.visibility!=='hidden'&&r.width>0&&r.height>0;}
  function sync(){
    if(window.innerWidth>860){box.style.display='none';return;}
    var others=document.querySelectorAll('a[hreflang]');
    for(var i=0;i<others.length;i++){
      if(box.contains(others[i])) continue;
      if(visible(others[i])){box.style.display='none';return;}
    }
    box.style.display='flex';
  }
  sync(); window.addEventListener('resize',sync); setTimeout(sync,800);
})();
</script>
<?php endif; ?>
</body>
</html>





