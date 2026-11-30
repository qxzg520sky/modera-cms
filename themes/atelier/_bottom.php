<?php
$siteName = at_t('北岸数字创意', 'ATELIER NORTH');
$logo = setting('site_logo', '');
$phone = '021-5566 8899';
$email = 'studio@atelier-north.cn';
$address = current_lang() === 'en' ? '688 Shaanxi North Road, Jing’an, Shanghai' : '上海市静安区陕西北路 688 号';
$copyright = setting('site_copyright', '© ' . date('Y') . ' ' . $siteName . ' 版权所有');
$copyright = str_replace(['某某实业有限公司','XX Industrial Co., Ltd.'], [$siteName, $siteName], $copyright);
$icp = setting('site_icp', '');
$contactUrl = lang_path('/p/contact');
?>
</main>

<footer class="at-footer">
  <div class="at-wrap at-foot-top">
    <div class="at-foot-brand">
      <a class="at-brand at-brand-light" href="<?= e(lang_path('/')) ?>">
        <span class="at-brand-dot"></span>
        <span class="at-brand-txt">ATELIER<small>NORTH / SHANGHAI</small></span>
      </a>
      <p><?= e(at_t('我们做品牌、产品与体验。不是把页面做得更漂亮，而是把策略、叙事和交互收进一个清楚的方向。', 'We build brands, products and experiences. Not prettier pages, but strategy, narrative and interaction aligned behind one clear direction.')) ?></p>
      <a class="at-foot-mail" href="mailto:<?= e($email) ?>"><?= e($email) ?> ↗</a>
    </div>

    <div class="at-foot-col">
      <h4><?= e(at_t('索引', 'Index')) ?></h4>
      <a href="<?= e(lang_path('/')) ?>#work"><?= e(at_t('作品', 'Work')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#services"><?= e(at_t('服务', 'Services')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#method"><?= e(at_t('方法', 'Method')) ?></a>
      <a href="<?= e(lang_path('/')) ?>#journal"><?= e(at_t('日志', 'Journal')) ?></a>
    </div>

    <div class="at-foot-col">
      <h4><?= e(at_t('联系', 'Contact')) ?></h4>
      <?php if ($phone): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
      <?php if ($email): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
      <p><?= e($address) ?></p>
    </div>

    <div class="at-foot-col at-foot-social">
      <h4><?= e(at_t('关注', 'Follow')) ?></h4>
      <a href="#">Instagram ↗</a>
      <a href="#">Behance ↗</a>
      <a href="#">LinkedIn ↗</a>
      <span>31.2304° N / 121.4737° E</span>
    </div>
  </div>

  <div class="at-wordmark" aria-hidden="true">ATELIER</div>

  <div class="at-foot-bar">
    <div class="at-wrap">
      <span><?= e($copyright) ?></span>
      <span><?= e(at_t('沪 · 工作室', 'SHANGHAI · STUDIO')) ?></span>
      <span>
        <?php if ($icp): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($icp) ?></a><?php endif; ?>
        <a href="<?= e(lang_path('/')) ?>#top"><?= e(at_t('回到顶部', 'Top')) ?> ↑</a>
      </span>
    </div>
  </div>
</footer>

<?= plugin_hook('front_footer') ?>

<style id="atPluginSkin">
.at-header-in{padding-right:148px}
.mbf-dock{top:18px!important;right:22px!important}
.mbf-dock .mbf-nav-trigger{background:#161513!important;border:1px solid #161513!important;border-radius:8px!important;box-shadow:0 10px 28px rgba(22,21,19,.18)!important}
.mbf-guest .mbf-reg{background:#2445f5!important;color:#fff!important;border-radius:6px!important}
.mbf-guest .mbf-login{color:#161513!important;border-color:rgba(22,21,19,.35)!important;border-radius:6px!important}
.mbf-guest .mbf-login:hover{background:#161513!important;color:#f3efe6!important}
.kefu-root{--kf-c:#161513!important;--kf-c2:#26231f!important}
.kf-launcher{background:#161513!important;border:1px solid rgba(255,255,255,.12)!important;box-shadow:0 12px 30px rgba(22,21,19,.2)!important}
#modera-ai-fab{background:#ff5a3c!important;box-shadow:0 10px 26px rgba(255,90,60,.28)!important}
@media(max-width:980px){
  .at-header-in{padding-right:0}
  .mbf-dock,.mbf-fab{display:none!important}
  body.at-lock .at-header{z-index:10060}
  body.at-lock #modera-ai-fab,body.at-lock .kf-launcher{display:none!important}
}
</style>

<script>
(function(){
  var header=document.getElementById('atHeader');
  var nav=document.getElementById('atNav');
  var mask=document.getElementById('atMask');
  var btn=document.querySelector('.at-menu-btn');
  var close=document.querySelector('.at-nav-close');
  function setNav(open){
    if(!nav) return;
    nav.classList.toggle('open',open);
    if(mask) mask.classList.toggle('open',open);
    if(btn) btn.setAttribute('aria-expanded',open?'true':'false');
    document.body.classList.toggle('at-lock',open);
  }
  if(btn) btn.addEventListener('click',function(){setNav(!nav.classList.contains('open'));});
  if(close) close.addEventListener('click',function(){setNav(false);});
  if(mask) mask.addEventListener('click',function(){setNav(false);});
  if(nav) nav.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){setNav(false);});});
  function onScroll(){if(header) header.classList.toggle('is-stuck',window.scrollY>20);}
  onScroll(); window.addEventListener('scroll',onScroll,{passive:true});
})();
</script>

<?php if (!empty(multilang_config()['langs'])): ?>
<style>
#cmsMobileLang{display:none;position:fixed;left:50%;bottom:calc(14px + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:9996}
#cmsMobileLang .cms-ml-pill{display:flex;align-items:center;gap:2px;padding:3px;border-radius:99px;background:rgba(243,239,230,.96);border:1px solid rgba(22,21,19,.16);box-shadow:0 8px 24px rgba(22,21,19,.14);backdrop-filter:blur(10px)}
#cmsMobileLang a{display:block;padding:7px 12px;border-radius:99px;font-size:12px;line-height:1;color:#6e685f;text-decoration:none!important;white-space:nowrap}
#cmsMobileLang a.active{background:#2445f5;color:#fff;font-weight:700}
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
