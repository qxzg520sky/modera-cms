<?php
$siteName = thy_site_name();
$phone    = thy_site_phone();
$email    = thy_site_email();
$address  = thy_site_address();
$icp      = thy_site_icp();
$copyright = thy_site_copyright();
$navItems = thy_nav();
?>
</main>

<section class="thy-cta">
  <div class="thy-cta-bg" style="background-image:url('/theme/hero.jpg')"></div>
  <div class="thy-wrap thy-cta-inner">
    <div data-reveal>
      <span class="thy-kicker light">A PLACE TO PAUSE</span>
      <h2>给自己，<br><em>留一段山里的时间。</em></h2>
      <p>不必赶路。住下来，听风、看云、等一场雨。</p>
    </div>
    <a class="thy-btn thy-btn-paper" href="<?= e(lang_path('/p/contact')) ?>">预订山居 <span>→</span></a>
  </div>
</section>

<footer class="thy-footer">
  <div class="thy-wrap">
    <div class="thy-footer-top">
      <div class="thy-footer-brand">
        <div class="thy-foot-mark"><span class="thy-brand-seal">桃</span><strong><?= e($siteName) ?></strong></div>
        <p class="thy-foot-slogan">山有桃花，院藏四季。</p>
        <p class="thy-foot-copy">在竹海、园林与一池春水之间，留一处可以慢下来的东方院落。</p>
        <div class="thy-foot-contact">
          <?php if ($phone !== ''): ?><a href="tel:<?= e(preg_replace('/[^0-9\-+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
          <?php if ($email !== ''): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
          <?php if ($address !== ''): ?><span><?= e($address) ?></span><?php endif; ?>
        </div>
      </div>

      <div class="thy-foot-col">
        <h4>山居</h4>
        <?php foreach (array_slice($navItems, 1, 4) as $it): ?>
          <a href="<?= e($it['url']) ?>"><?= e($it['name']) ?></a>
        <?php endforeach; ?>
        <a href="<?= e(lang_path('/p/contact')) ?>">预订与抵达</a>
      </div>

      <div class="thy-foot-col">
        <h4>慢慢了解</h4>
        <a href="<?= e(lang_path('/p/about')) ?>">关于桃花苑</a>
        <a href="<?= e(lang_path('/p/culture')) ?>">山居理念</a>
        <a href="<?= e(lang_path('/c/retreat')) ?>">山居手记</a>
        <a href="<?= e(lang_path('/search')) ?>">站内搜索</a>
      </div>

      <div class="thy-foot-letter">
        <h4>山中来信</h4>
        <p>每月一封，写山里的花期、茶事与新的房间。</p>
        <form action="<?= e(lang_path('/p/contact')) ?>" method="get">
          <input type="email" name="email" placeholder="留下你的邮箱" aria-label="邮箱">
          <button type="submit" aria-label="订阅">→</button>
        </form>
        <span class="thy-foot-note">不打扰，只在合适的时候来信。</span>
      </div>
    </div>

    <div class="thy-footer-bottom">
      <span><?= e($copyright) ?></span>
      <span><?php if ($icp): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($icp) ?></a><?php endif; ?><a href="<?= e(lang_path('/p/contact')) ?>">隐私与预订须知</a></span>
    </div>
  </div>
</footer>

<?= plugin_hook('front_footer') ?>
<script src="/theme/theme.js?v=1.0.0"></script>
<?php if (!empty($GLOBALS['__themeOb']) && ob_get_level() >= $GLOBALS['__themeOb']) { ob_end_flush(); $GLOBALS['__themeOb'] = null; } ?>
</body>
</html>
