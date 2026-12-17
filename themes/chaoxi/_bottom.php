<?php
$cxFootBrand = cx_brand();
$cxFootNote = trim(cx_setting('footer_note', ''));
$cxFootQuote = cx_setting('footer_quote', '潮水退去以后，沙滩上总会留下点什么。');
$cxCopyright = trim(setting('site_copyright', ''));
if ($cxCopyright === '') { $cxCopyright = '© ' . date('Y') . ' ' . $cxFootBrand; }
$cxIcp = trim((string) setting('site_icp', ''));
?>
      </div><!-- /.cx-layout -->

      <footer class="cx-footer">
        <div class="cx-footer-grid">
          <section class="cx-foot-brand">
            <a href="/"><?= e($cxFootBrand) ?></a>
            <em><?= e(cx_setting('brand_en', 'TIDE NOTES')) ?></em>
            <p><?= e($cxFootQuote) ?></p>
          </section>
          <section class="cx-foot-col">
            <h4>关于这个站</h4>
            <p><?= e(setting('site_description', '把复杂的建站问题，写成可复用的笔记。')) ?></p>
            <a href="<?= cx_page_url('m-about') ?>">关于作者 →</a>
          </section>
          <section class="cx-foot-col">
            <h4>继续翻阅</h4>
            <div class="cx-foot-links">
              <a href="<?= cx_page_url('m-archive') ?>">文章归档</a>
              <a href="<?= cx_page_url('m-categories') ?>">分类总览</a>
              <a href="/feed">RSS 订阅</a>
              <a href="https://www.webfixer.cn/webtools/" target="_blank" rel="noopener">站长工具箱</a>
            </div>
          </section>
        </div>
        <div class="cx-footer-bar">
          <span><?= $cxFootNote !== '' ? e($cxFootNote) : e($cxCopyright) ?></span>
          <div>
            <?php if ($cxIcp !== ''): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($cxIcp) ?></a><?php endif; ?>
            <?= rss_footer_link() ?>
            <a href="#cxMain">回到顶部 ↑</a>
          </div>
        </div>
        <div class="cx-powered">Powered by <a href="https://modera.webfixer.cn/" target="_blank" rel="noopener">Modera CMS</a></div>
      </footer>
    </div><!-- /.cx-stage -->
</div><!-- /.cx-app -->

<button class="cx-to-top" id="cxToTop" type="button" aria-label="回到顶部">↑</button>

<?= plugin_hook('front_footer') ?>
<?= theme_setting('inject_footer', '') ?>
<script>
(function () {
  var rail = document.getElementById('cxRail');
  var mask = document.getElementById('cxRailMask');
  var open = document.querySelector('.cx-menu-btn');
  var close = document.querySelector('.cx-rail-close');
  function setRail(state) {
    if (!rail) return;
    rail.classList.toggle('is-open', state);
    if (mask) mask.classList.toggle('is-open', state);
    if (open) open.setAttribute('aria-expanded', state ? 'true' : 'false');
    document.body.classList.toggle('cx-rail-open', state);
  }
  if (open) open.addEventListener('click', function () { setRail(true); });
  if (close) close.addEventListener('click', function () { setRail(false); });
  if (mask) mask.addEventListener('click', function () { setRail(false); });
  document.addEventListener('keyup', function (e) { if (e.key === 'Escape') setRail(false); });
  window.addEventListener('resize', function () { if (window.innerWidth > 980) setRail(false); });

  var top = document.getElementById('cxToTop');
  if (top) {
    top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    window.addEventListener('scroll', function () { top.classList.toggle('is-show', window.scrollY > 480); }, { passive: true });
  }
})();
</script>
</body>
</html>
