</main>

<footer class="sq-footer">
  <div class="sq-wrap sq-footer-main">
    <div class="sq-footer-brand">
      <a class="sq-brand sq-brand--foot" href="<?= sq_e(sq_url('/')) ?>">
        <span class="sq-brand-mark">17</span>
        <span class="sq-brand-text"><b><?= $sqLang ? 'SHIQI' : '十七设计' ?></b><i>SHIQI DESIGN · GUANGZHOU</i></span>
      </a>
      <p><?= $sqLang ? 'A brand design company for companies that want to be remembered — not just liked.' : '给想被记住、而不只是被夸“好看”的公司，做品牌设计。' ?></p>
      <div class="sq-footer-tags"><span>STRATEGY</span><span>IDENTITY</span><span>PACKAGE</span><span>SPACE</span></div>
    </div>
    <div class="sq-footer-col">
      <h3><?= sq_t('服务', 'Services') ?></h3>
      <?php foreach (sq_services() as $s): ?><a href="<?= sq_e(sq_url('/p/service')) ?>"><?= sq_e($sqLang ? $s['en'] : $s['zh']) ?></a><?php endforeach; ?>
    </div>
    <div class="sq-footer-col">
      <h3><?= sq_t('工作室', 'Studio') ?></h3>
      <a href="<?= sq_e(sq_url('/p/about')) ?>"><?= sq_t('关于十七', 'About') ?></a>
      <a href="<?= sq_e(sq_url('/c/shiqi-works')) ?>"><?= sq_t('精选案例', 'Selected work') ?></a>
      <a href="<?= sq_e(sq_url('/c/shiqi-news')) ?>"><?= sq_t('十七动态', 'Journal') ?></a>
      <a href="<?= sq_e(sq_url('/p/contact')) ?>"><?= sq_t('联系合作', 'Contact') ?></a>
    </div>
    <div class="sq-footer-col sq-footer-contact">
      <h3><?= sq_t('聊聊', 'Talk to us') ?></h3>
      <a class="sq-footer-tel" href="tel:<?= sq_e($sqTel) ?>"><?= sq_e($sqPhone) ?></a>
      <a href="mailto:<?= sq_e($sqEmail) ?>"><?= sq_e($sqEmail) ?></a>
      <p><?= sq_e($sqAddress) ?></p>
      <p><?= sq_e($sqHours) ?></p>
      <div class="sq-footer-social"><a href="<?= sq_e(sq_url('/p/contact')) ?>">微信咨询</a><a href="<?= sq_e(sq_url('/p/contact')) ?>">小红书</a><a href="<?= sq_e(sq_url('/p/contact')) ?>">Behance</a></div>
    </div>
  </div>
  <div class="sq-wrap sq-footer-bottom">
    <p>© <?= date('Y') ?> <?= $sqLang ? 'SHIQI DESIGN. All rights reserved.' : '十七设计 · 保留所有权利' ?></p>
    <p><a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow noopener">粤ICP备2024000017号</a><span>·</span><a href="<?= sq_e(sq_url('/p/about')) ?>"><?= sq_t('品牌方法论', 'Method') ?></a><span>·</span><a href="<?= sq_e(sq_url('/p/contact')) ?>"><?= sq_t('隐私说明', 'Privacy') ?></a></p>
  </div>
  <span class="sq-footer-mark" aria-hidden="true">SHIQI</span>
<?= rss_footer_link() ?>

<div class="modera-powered" style="display:block;width:100%;clear:both;padding:12px 16px 16px;text-align:center;font-size:12px;line-height:1.6;opacity:.75;">Powered by <a href="https://modera.webfixer.cn/" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">Modera CMS</a></div>
</footer>

<a class="sq-totop" href="#top" aria-label="<?= sq_t('回到顶部', 'Back to top') ?>">↑</a>

<script>
(function () {
  var body = document.body;
  var header = document.getElementById('sqHeader');
  var burger = document.querySelector('.sq-burger');
  var drawer = document.getElementById('sqDrawer');
  var mask = document.getElementById('sqMask');
  var close = document.querySelector('.sq-drawer-close');

  function setDrawer(open) {
    if (!drawer || !burger) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    body.classList.toggle('sq-lock', open);
    if (mask) mask.classList.toggle('is-open', open);
  }
  if (burger) burger.addEventListener('click', function () { setDrawer(!drawer.classList.contains('is-open')); });
  if (close) close.addEventListener('click', function () { setDrawer(false); });
  if (mask) mask.addEventListener('click', function () { setDrawer(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setDrawer(false); });
  Array.prototype.forEach.call(document.querySelectorAll('.sq-drawer-link, .sq-drawer-btn'), function (a) {
    a.addEventListener('click', function () { setDrawer(false); });
  });

  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-scrolled', y > 30);
    var top = document.querySelector('.sq-totop');
    if (top) top.classList.toggle('is-show', y > 700);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    Array.prototype.forEach.call(document.querySelectorAll('.sq-reveal'), function (el) { el.classList.add('sq-wait'); io.observe(el); });
  } else {
    Array.prototype.forEach.call(document.querySelectorAll('.sq-reveal'), function (el) { el.classList.add('is-in'); });
  }

  var tabs = document.querySelectorAll('.sq-client-tab');
  var wall = document.querySelector('.sq-client-wall');
  Array.prototype.forEach.call(tabs, function (tab) {
    tab.addEventListener('click', function () {
      Array.prototype.forEach.call(tabs, function (t) { t.classList.remove('is-active'); });
      tab.classList.add('is-active');
      var f = tab.getAttribute('data-filter');
      Array.prototype.forEach.call(wall.querySelectorAll('.sq-client'), function (cell) {
        cell.classList.toggle('is-hide', f !== 'all' && cell.getAttribute('data-cat') !== f);
      });
    });
  });

  Array.prototype.forEach.call(document.querySelectorAll('a[href*="#"]'), function (a) {
    var href = a.getAttribute('href') || '';
    var i = href.indexOf('#');
    if (i < 0 || i === href.length - 1 || href.indexOf('/p/') === 0) return;
    a.addEventListener('click', function (e) {
      var target = document.getElementById(href.slice(i + 1));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
})();
</script>
<?= function_exists('plugin_hook') ? plugin_hook('front_footer') : '' ?>
</body>
</html>
