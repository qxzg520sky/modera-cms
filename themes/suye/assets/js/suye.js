(function () {
  function $(id) { return document.getElementById(id); }

  var head = $('pcHead');
  if (head) {
    window.addEventListener('scroll', function () {
      head.classList.toggle('is-stuck', window.scrollY > 10);
    }, { passive: true });
  }

  var btnSearch = $('btnSearch');
  var searchBar = $('searchBar');
  if (btnSearch && searchBar) {
    btnSearch.addEventListener('click', function () {
      searchBar.classList.toggle('is-open');
      if (searchBar.classList.contains('is-open')) {
        var input = searchBar.querySelector('input');
        if (input) input.focus();
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') searchBar.classList.remove('is-open');
    });
  }

  var marquee = $('marquee');
  if (marquee) {
    var words = ['SMALL BATCH 小批量', 'NATURAL MATERIAL 天然材料', 'HANDMADE 手工制作', 'SINCE 2019 至于日常', 'FREE SHIPPING 满额包邮', '30 DAYS RETURN 无理由退换'];
    var one = words.map(function (w) { return '<span>' + w + '<i></i></span>'; }).join('');
    marquee.innerHTML = '<div class="marquee__in">' + one + one + '</div>';
  }

  var mDrawer = $('mDrawer');
  var mMenu = $('mMenu');
  var mClose = $('mDrawerClose');
  if (mDrawer && mMenu) {
    mMenu.addEventListener('click', function () {
      mDrawer.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    });
  }
  if (mDrawer && mClose) {
    mClose.addEventListener('click', function () {
      mDrawer.classList.remove('is-open');
      document.body.style.overflow = '';
    });
  }

  var btnNews = $('btnNews');
  if (btnNews) {
    btnNews.addEventListener('click', function () {
      var wrap = btnNews.parentNode;
      var input = wrap ? wrap.querySelector('input') : null;
      if (input && !input.value) { input.focus(); return; }
      btnNews.textContent = '已订阅 ✓';
    });
  }
  var mNews = $('mNewsBtn');
  if (mNews) {
    mNews.addEventListener('click', function () {
      var wrap = mNews.parentNode;
      var input = wrap ? wrap.querySelector('input') : null;
      if (input && !input.value) { input.focus(); return; }
      mNews.textContent = '已订阅 ✓';
    });
  }
})();
