<?php
$siteName = wj_site_name();
$phone    = wj_site_phone();
$email    = wj_site_email();
$address  = wj_site_address();
$icp      = wj_site_icp();
$copyright = wj_site_copyright();
$navItems = wj_nav();
?>
</main>

<section class="wj-cta">
  <div class="wj-cta-bg" style="background-image:url('/theme/deck.jpg')"></div>
  <div class="wj-wrap wj-cta-inner">
    <div data-reveal>
      <span class="wj-kicker light">A RIVER JOURNEY</span>
      <h2>把下一次旅行，<br><em>交给一条河。</em></h2>
      <p>不赶路，不换酒店。让河流带你去欧洲的下一座小城。</p>
    </div>
    <a class="wj-btn wj-btn-gold" href="<?= e(lang_path('/p/contact')) ?>">查询航次 <span>→</span></a>
  </div>
</section>

<footer class="wj-footer">
  <div class="wj-wrap">
    <div class="wj-footer-top">
      <div class="wj-footer-brand">
        <div class="wj-foot-mark"><span class="wj-brand-mark">V</span><strong>VIKING</strong></div>
        <p class="wj-foot-slogan">沿着河流，遇见欧洲。</p>
        <p class="wj-foot-copy">欧洲内河游轮旅行。白天靠岸，夜晚航行，把酒店、餐厅与风景放在同一条船上。</p>
        <div class="wj-foot-contact">
          <?php if ($phone !== ''): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
          <?php if ($email !== ''): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
          <?php if ($address !== ''): ?><span><?= e($address) ?></span><?php endif; ?>
        </div>
      </div>

      <div class="wj-foot-col">
        <h4>航线</h4>
        <a href="<?= e(lang_path('/')) ?>#itineraries">莱茵河</a>
        <a href="<?= e(lang_path('/')) ?>#itineraries">多瑙河</a>
        <a href="<?= e(lang_path('/')) ?>#itineraries">塞纳河</a>
        <a href="<?= e(lang_path('/')) ?>#itineraries">杜罗河</a>
      </div>

      <div class="wj-foot-col">
        <h4>了解维京</h4>
        <a href="<?= e(lang_path('/p/about')) ?>">河轮体验</a>
        <a href="<?= e(lang_path('/p/culture')) ?>">品牌理念</a>
        <a href="<?= e(lang_path('/c/voyage')) ?>">旅行手记</a>
        <a href="<?= e(lang_path('/search')) ?>">站内搜索</a>
      </div>

      <div class="wj-foot-letter">
        <h4>航线来信</h4>
        <p>新的航线、早鸟价格与欧洲当季目的地，每月一封。</p>
        <form action="<?= e(lang_path('/p/contact')) ?>" method="get">
          <input type="email" name="email" placeholder="留下你的邮箱" aria-label="邮箱">
          <button type="submit" aria-label="订阅">→</button>
        </form>
        <span class="wj-foot-note">不频繁打扰，只发值得出发的消息。</span>
      </div>
    </div>

    <div class="wj-footer-bottom">
      <span><?= e($copyright) ?></span>
      <span><?php if ($icp): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($icp) ?></a><?php endif; ?><a href="<?= e(lang_path('/p/contact')) ?>">预订条款</a><a href="<?= e(lang_path('/p/contact')) ?>">隐私政策</a></span>
    </div>
  </div>
</footer>

<?= plugin_hook('front_footer') ?>
<script src="/theme/theme.js?v=1.0.0"></script>
<?php if (!empty($GLOBALS['__themeOb']) && ob_get_level() >= $GLOBALS['__themeOb']) { ob_end_flush(); $GLOBALS['__themeOb'] = null; } ?>
</body>
</html>
