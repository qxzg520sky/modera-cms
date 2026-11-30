<?php
$copyright = setting('site_copyright', '© ' . date('Y') . ' ' . $siteName . ' 版权所有');
$copyright = str_replace(['某某实业有限公司', 'XX Industrial Co., Ltd.'], [$siteName, $siteName], $copyright);
$icp = setting('site_icp', '');
$contact = $contactUrl ?? lang_path('/p/contact');
$recent = [
    ['img' => '/theme/f-journal1.png', 'title' => fg_t('训练前，先学会呼吸', 'Learn to breathe before you lift'), 'date' => '2026.11.28'],
    ['img' => '/theme/f-journal2.png', 'title' => fg_t('五个基础动作，练对比练重更重要', 'Five foundations: form before load'), 'date' => '2026.11.22'],
    ['img' => '/theme/f-journal3.png', 'title' => fg_t('恢复日，也是训练的一部分', 'Recovery is part of the program'), 'date' => '2026.11.16'],
];
?>
<section class="fg-cta">
  <div class="fg-cta-line"><span>NO CONTRACT</span><span>NO PRESSURE</span><span>JUST REPS</span><span>NO CONTRACT</span></div>
  <div class="fg-wrap fg-cta-in">
    <div>
      <small><?= e(fg_t('首次到店', 'FIRST VISIT')) ?> / 001</small>
      <h2><?= e(fg_t('第一节课，', 'Your first session,')) ?><br><em><?= e(fg_t('我们请客。', 'is on us.')) ?></em></h2>
    </div>
    <div class="fg-cta-side">
      <p><?= e(fg_t('60 分钟一对一体验：动作评估、目标沟通、一节完整的训练。没有推销，没有体测恐吓。', 'A 60-minute one-to-one trial: movement screen, goal chat and a full session. No sales pitch, no scare-tactic assessment.')) ?></p>
      <a class="fg-btn fg-btn-black" href="<?= e($contact) ?>"><?= e(fg_t('预约第一节课', 'Book your first session')) ?> ↗</a>
      <span class="fg-phone"><?= e(fg_t('或直接致电', 'Or call')) ?> <b><?= e($phone) ?></b></span>
    </div>
  </div>
</section>

<footer class="fg-footer">
  <div class="fg-wrap">
    <div class="fg-foot-top">
      <a class="fg-brand fg-brand-light" href="<?= e(lang_path('/')) ?>">
        <span class="fg-brand-mark">F/</span>
        <span class="fg-brand-txt">FORGE<small>ATHLETIC CLUB</small></span>
      </a>
      <p><?= e(fg_t('力量不是天赋，是长期主义。FORGE 用系统训练把身体练成一件耐用、可靠的作品。', 'Strength is not talent. It is consistency. Forge uses systematic training to make the body a durable, reliable piece of work.')) ?></p>
      <div class="fg-foot-social">
        <a href="#" aria-label="Instagram">IG</a>
        <a href="#" aria-label="Xiaohongshu">RED</a>
        <a href="#" aria-label="Douyin">DY</a>
        <a href="#" aria-label="WeChat">WX</a>
      </div>
    </div>

    <div class="fg-foot-grid">
      <div class="fg-foot-col">
        <h4>EXPLORE / 探索</h4>
        <a href="<?= e(lang_path('/')) ?>#training"><?= e(fg_t('训练项目', 'Training')) ?></a>
        <a href="<?= e(lang_path('/')) ?>#coaches"><?= e(fg_t('教练团队', 'Coaches')) ?></a>
        <a href="<?= e(lang_path('/')) ?>#method"><?= e(fg_t('训练方法', 'Method')) ?></a>
        <a href="<?= e(lang_path('/')) ?>#membership"><?= e(fg_t('会员价格', 'Membership')) ?></a>
        <a href="<?= e(lang_path('/c/news')) ?>"><?= e(fg_t('训练日志', 'Journal')) ?></a>
      </div>

      <div class="fg-foot-col">
        <h4>VISIT / 到店</h4>
        <p><?= e($address) ?></p>
        <a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a>
        <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
        <span class="fg-foot-note"><?= e(fg_t('周一至周日 06:30 – 23:00', 'Mon–Sun 06:30 – 23:00')) ?></span>
      </div>

      <div class="fg-foot-col fg-foot-recent">
        <h4>RECENT / 最近</h4>
        <?php foreach ($recent as $p): ?>
        <a href="<?= e(lang_path('/c/news')) ?>">
          <img src="<?= e($p['img']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <span><b><?= e($p['title']) ?></b><em><?= e($p['date']) ?></em></span>
        </a>
        <?php endforeach; ?>
      </div>

      <div class="fg-foot-col fg-foot-letter">
        <h4>STAY SHARP / 订阅</h4>
        <p><?= e(fg_t('每周一封训练笔记，不灌鸡汤。', 'One training note a week. No motivational fluff.')) ?></p>
        <form action="<?= e($contact) ?>" method="get">
          <input type="email" name="email" placeholder="<?= e(fg_t('你的邮箱', 'Your email')) ?>" required>
          <button type="submit" aria-label="Subscribe">↗</button>
        </form>
      </div>
    </div>

    <div class="fg-wordmark" aria-hidden="true">FORGE</div>

    <div class="fg-foot-bar">
      <span><?= e($copyright) ?></span>
      <span>
        <a href="<?= e($contact) ?>"><?= e(fg_t('隐私与条款', 'Privacy & terms')) ?></a>
        <?php if ($icp): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($icp) ?></a><?php endif; ?>
      </span>
    </div>
  </div>
</footer>

<?= plugin_hook('front_footer') ?>

<style id="fgPluginSkin">
/* 前台插件配色：客服 / AI / 会员 */
.fg-header-in{padding-right:140px}
.mbf-dock{top:24px!important;right:20px!important}
.mbf-dock .mbf-nav-trigger{background:#0b0b0c!important;border-radius:0!important;box-shadow:0 8px 22px rgba(0,0,0,.22)!important}
.mbf-guest .mbf-reg{background:var(--fg-acid)!important;color:#0b0b0c!important;border-radius:0!important}
.mbf-guest .mbf-login{color:#fff!important;border-color:rgba(255,255,255,.45)!important;border-radius:0!important}
.mbf-guest .mbf-login:hover{background:#d8ff3e!important;border-color:#d8ff3e!important;color:#0b0b0c!important}
.kefu-root{--kf-c:#0b0b0c!important;--kf-c2:#242424!important}
.kf-launcher{background:#0b0b0c!important;color:#d8ff3e!important;box-shadow:0 10px 24px rgba(0,0,0,.26)!important;border-radius:2px!important}
#modera-ai-fab{background:#d8ff3e!important;color:#0b0b0c!important;box-shadow:0 10px 26px rgba(0,0,0,.22)!important;border-radius:2px!important}
#modera-ai-fab .dot{background:#0b0b0c!important;box-shadow:none!important}
@media(max-width:900px){
  .fg-header-in{padding-right:0}
  .mbf-dock{display:none!important}
}
</style>

<script>
(function () {
  var header = document.getElementById('fgHeader');
  var nav = document.getElementById('fgNav');
  var mask = document.getElementById('fgMask');
  var btn = document.querySelector('.fg-menu-btn');
  var close = document.querySelector('.fg-nav-close');
  function setNav(open) {
    if (!nav) return;
    nav.classList.toggle('open', open);
    if (mask) mask.classList.toggle('open', open);
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('fg-lock', open);
  }
  if (btn) btn.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
  if (close) close.addEventListener('click', function () { setNav(false); });
  if (mask) mask.addEventListener('click', function () { setNav(false); });
  nav && nav.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });

  function onScroll() {
    if (!header) return;
    header.classList.toggle('is-stuck', window.scrollY > 30);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  document.querySelectorAll('.fg-sched-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      var d = tab.getAttribute('data-day');
      document.querySelectorAll('.fg-sched-tab').forEach(function (t) { t.classList.toggle('on', t === tab); });
      document.querySelectorAll('.fg-sched-pane').forEach(function (p) { p.classList.toggle('on', p.getAttribute('data-day') === d); });
    });
  });

  document.querySelectorAll('.fg-hover').forEach(function (card) {
    card.addEventListener('mouseenter', function () { card.classList.add('is-hover'); });
    card.addEventListener('mouseleave', function () { card.classList.remove('is-hover'); });
  });
})();
</script>

<?php if (!empty(multilang_config()['langs'])): ?>
<style>
#cmsMobileLang{display:none;position:fixed;left:50%;bottom:calc(14px + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:9996}
#cmsMobileLang .cms-ml-pill{display:flex;align-items:center;gap:2px;padding:3px;border-radius:99px;background:rgba(255,255,255,.96);border:1px solid rgba(0,0,0,.18);box-shadow:0 8px 26px rgba(0,0,0,.18);backdrop-filter:blur(8px)}
#cmsMobileLang a{display:block;padding:7px 12px;border-radius:99px;font-size:12px;line-height:1;color:#5b5b5b;text-decoration:none!important;white-space:nowrap}
#cmsMobileLang a.active{background:#0b0b0c;color:#d8ff3e;font-weight:700}
@media(min-width:901px){#cmsMobileLang{display:none!important}}
</style>
<div id="cmsMobileLang"><div class="cms-ml-pill"><?= lang_switcher('cms-ml-links') ?></div></div>
<?php endif; ?>
</body>
</html>
