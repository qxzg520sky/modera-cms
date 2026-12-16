<?php
$qyFootBrand = qy_brand();
$qyFootNote = trim(qy_setting('footer_note', ''));
$qyFootQuote = qy_setting('footer_quote', '麦浪刺破晨光，农人弯腰拾起金黄。');
$qyCopyright = trim(setting('site_copyright', ''));
if ($qyCopyright === '') { $qyCopyright = '© ' . date('Y') . ' ' . $qyFootBrand; }
$qyIcp = trim((string) setting('site_icp', ''));
?>
</main>

<footer class="qy-footer">
  <div class="qy-wrap qy-footer-grid">
    <section class="qy-foot-col qy-foot-quote">
      <h4>每日一句</h4>
      <p><?= e($qyFootQuote) ?></p>
      <span>— 今日份的秋日摘录</span>
    </section>
    <section class="qy-foot-col qy-foot-copy">
      <h4>版权声明</h4>
      <p>本站原创内容欢迎转载，转载请注明作者与出处，并保留原文链接。</p>
      <p>站内引用的图片、代码与资料版权归原作者所有，如有异议请联系删除。</p>
      <a href="<?= qy_page_url('m-about') ?>">查看完整说明 →</a>
    </section>
    <section class="qy-foot-col qy-foot-about">
      <h4>我的介绍</h4>
      <p><b><?= e(qy_author()) ?></b> · 独立开发者 / 建站笔记作者</p>
      <p>在西北小城写代码，也拍照片。把建站、运维和 AI 的坑一条条记下来，留给下一次少走弯路。</p>
      <a href="<?= qy_page_url('m-about') ?>">关于本站与作者 →</a>
    </section>
  </div>
  <div class="qy-wrap qy-footer-bar">
    <span><?= $qyFootNote !== '' ? e($qyFootNote) : e($qyCopyright) ?></span>
    <div class="qy-footer-links">
      <?php if ($qyIcp !== ''): ?><a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?= e($qyIcp) ?></a><?php endif; ?>
      <?= rss_footer_link() ?>
      <a href="#qyTop">回到顶部 ↑</a>
    </div>
  </div>
  <div class="qy-powered">Powered by <a href="https://modera.webfixer.cn/" target="_blank" rel="noopener">Modera CMS</a></div>
</footer>

<button class="qy-to-top" id="qyToTop" type="button" aria-label="回到顶部">↑</button>

<?= plugin_hook('front_footer') ?>
<?= theme_setting('inject_footer', '') ?>
<script>
(function () {
  var drawer = document.getElementById('qyDrawer');
  var mask = document.getElementById('qyDrawerMask');
  var btn = document.querySelector('.qy-menu-btn');
  var close = document.querySelector('.qy-drawer-close');

  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle('is-open', open);
    if (mask) mask.classList.toggle('is-open', open);
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('qy-drawer-open', open);
  }

  if (btn) btn.addEventListener('click', function () { setDrawer(true); });
  if (close) close.addEventListener('click', function () { setDrawer(false); });
  if (mask) mask.addEventListener('click', function () { setDrawer(false); });
  document.addEventListener('keyup', function (e) { if (e.key === 'Escape') setDrawer(false); });

  var top = document.getElementById('qyToTop');
  if (top) {
    top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    window.addEventListener('scroll', function () {
      top.classList.toggle('is-show', window.scrollY > 520);
    }, { passive: true });
  }
})();
</script>
</body>
</html>
