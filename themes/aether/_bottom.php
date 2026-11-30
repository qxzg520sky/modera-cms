<?php
$siteName = ae_t('埃瑟云智', 'AETHER CLOUD');
$logo = setting('site_logo', '');
$phone = '400-880-2026';
$email = 'hello@aethercloud.cn';
$address = current_lang() === 'en' ? '2879 Longteng Avenue, Xuhui, Shanghai' : '上海市徐汇区龙腾大道 2879 号';
$copyright = setting('site_copyright', '© ' . date('Y') . ' ' . $siteName . ' 版权所有');
$copyright = str_replace(['某某实业有限公司','XX Industrial Co., Ltd.'], [$siteName, $siteName], $copyright);
$icp = setting('site_icp', '');
$contactUrl = lang_path('/p/contact');
?>
</main>

<footer class="ae-footer">
  <div class="ae-wrap ae-foot-top">
    <div class="ae-foot-brand">
      <a class="ae-brand ae-brand-light" href="<?= e(lang_path('/')) ?>">
        <span class="ae-brand-mark"><i></i><i></i><i></i><i></i></span>
        <span class="ae-brand-txt">AETHER<small>CLOUD INTELLIGENCE</small></span>
      </a>
      <p><?= e(ae_t('为下一代 AI 产品提供可观测、可治理、可扩展的云基础设施。把复杂的模型、数据和算力，收进一个清晰的控制面。', 'Observable, governable and elastic cloud infrastructure for the next generation of AI products. Models, data and compute behind one clear control plane.')) ?></p>
      <div class="ae-foot-status"><i></i><span><?= e(ae_t('所有系统运行正常', 'All systems operational')) ?></span><em>99.99%</em></div>
    </div>

    <div class="ae-foot-col">
      <h4><?= e(ae_t('平台', 'Platform')) ?></h4>
      <a href="<?= e(lang_path('/')) ?>#platform"><?= e(ae_t('模型路由', 'Model routing')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#platform"><?= e(ae_t('可观测性', 'Observability')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#platform"><?= e(ae_t('安全护栏', 'Guardrails')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#pricing"><?= e(ae_t('价格', 'Pricing')) ?></a>
    </div>

    <div class="ae-foot-col">
      <h4><?= e(ae_t('公司', 'Company')) ?></h4>
      <a href="<?= e(lang_path('/p/about')) ?>"><?= e(ae_t('关于我们', 'About')) ?></a>
      <a href="<?= e(lang_path('/p/culture')) ?>"><?= e(ae_t('公司文化', 'Culture')) ?></a>
      <a href="<?= e(lang_path('/c/news')) ?>"><?= e(ae_t('洞察', 'Insights')) ?></a>
      <a href="<?= e($contactUrl) ?>"><?= e(ae_t('联系我们', 'Contact')) ?></a>
    </div>

    <div class="ae-foot-col ae-foot-contact">
      <h4><?= e(ae_t('联系', 'Get in touch')) ?></h4>
      <?php if ($phone): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
      <?php if ($email): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
      <p><?= e($address) ?></p>
      <span class="ae-foot-coord">31.1847° N / 121.4543° E</span>
    </div>
  </div>

  <div class="ae-wordmark" aria-hidden="true">AETHER</div>

  <div class="ae-foot-bar">
    <div class="ae-wrap">
      <span><?= e($copyright) ?></span>
      <span>
        <?php if ($phone): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
        <?php if ($icp): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($icp) ?></a><?php endif; ?>
        <a href="<?= e(lang_path('/')) ?>#top"><?= e(ae_t('回到顶部', 'Back to top')) ?> ↑</a>
      </span>
    </div>
  </div>
</footer>

<?= plugin_hook('front_footer') ?>

<style id="aePluginSkin">
.ae-header-in{padding-right:152px}
.mbf-dock{top:20px!important;right:22px!important}
.mbf-dock .mbf-nav-trigger{background:rgba(9,14,24,.78)!important;border:1px solid rgba(255,255,255,.14)!important;border-radius:11px!important;box-shadow:0 10px 30px rgba(0,0,0,.28)!important;backdrop-filter:blur(16px)}
.mbf-guest .mbf-reg{background:#c9ff45!important;color:#07090d!important;border-radius:9px!important;font-weight:700!important}
.mbf-guest .mbf-login{color:#dff8ff!important;border-color:rgba(120,220,255,.35)!important;border-radius:9px!important}
.mbf-guest .mbf-login:hover{background:#79dfff!important;color:#07090d!important}
.kefu-root{--kf-c:#0b1220!important;--kf-c2:#101c2e!important}
.kf-launcher{background:#0c1424!important;border:1px solid rgba(255,255,255,.15)!important;box-shadow:0 12px 30px rgba(0,0,0,.3)!important}
#modera-ai-fab{background:linear-gradient(135deg,#8ee7ff,#3a8dff)!important;box-shadow:0 10px 30px rgba(70,170,255,.32)!important}
@media(max-width:980px){
  .ae-header-in{padding-right:0}
  .mbf-dock,.mbf-fab{display:none!important}
  body.ae-lock .ae-header{z-index:10060}
  body.ae-lock #modera-ai-fab,body.ae-lock .kf-launcher{display:none!important}
}
</style>

<script>
(function(){
  var header=document.getElementById('aeHeader');
  var nav=document.getElementById('aeNav');
  var mask=document.getElementById('aeMask');
  var btn=document.querySelector('.ae-menu-btn');
  var close=document.querySelector('.ae-nav-close');
  function setNav(open){
    if(!nav) return;
    nav.classList.toggle('open',open);
    if(mask) mask.classList.toggle('open',open);
    if(btn) btn.setAttribute('aria-expanded',open?'true':'false');
    document.body.classList.toggle('ae-lock',open);
  }
  if(btn) btn.addEventListener('click',function(){setNav(!nav.classList.contains('open'));});
  if(close) close.addEventListener('click',function(){setNav(false);});
  if(mask) mask.addEventListener('click',function(){setNav(false);});
  if(nav) nav.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){setNav(false);});});
  function onScroll(){if(header) header.classList.toggle('is-stuck',window.scrollY>24);}
  onScroll(); window.addEventListener('scroll',onScroll,{passive:true});
})();
</script>

<?php if (!empty(multilang_config()['langs'])): ?>
<style>
#cmsMobileLang{display:none;position:fixed;left:50%;bottom:calc(14px + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:9996}
#cmsMobileLang .cms-ml-pill{display:flex;align-items:center;gap:2px;padding:3px;border-radius:99px;background:rgba(7,10,16,.92);border:1px solid rgba(255,255,255,.16);box-shadow:0 8px 26px rgba(0,0,0,.28);backdrop-filter:blur(10px)}
#cmsMobileLang a{display:block;padding:7px 12px;border-radius:99px;font-size:12px;line-height:1;color:#aab7c8;text-decoration:none!important;white-space:nowrap}
#cmsMobileLang a.active{background:#c9ff45;color:#07090d;font-weight:700}
@media(min-width:981px){#cmsMobileLang{display:none!important}}
</style>
<div id="cmsMobileLang"><div class="cms-ml-pill"><?= lang_switcher('cms-ml-links') ?></div></div>
<script>
(function(){
  var box=document.getElementById('cmsMobileLang');
  if(!box) return;
  function visible(el){var s=getComputedStyle(el);var r=el.getBoundingClientRect();return s.display!=='none'&&s.visibility!=='hidden'&&r.width>0&&r.height>0;}
  function sync(){
    if(window.innerWidth>980){box.style.display='none';return;}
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
