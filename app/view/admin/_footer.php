  </div>
</div>
<script>
document.addEventListener('submit', function (e) {
  var f = e.target;
  if (f.dataset.confirm && !confirm(f.dataset.confirm)) { e.preventDefault(); }
});

// 后台所有 fetch 统一带上 AJAX 标记；会话过期时直接回登录页，避免把一行 JSON 显示在页面上。
(function () {
  var rawFetch = window.fetch;
  if (!rawFetch) return;
  var redirecting = false;

  function sameOrigin(url) {
    if (!url) return true;
    try {
      var u = new URL(url, location.href);
      return u.origin === location.origin;
    } catch (e) {
      return true;
    }
  }

  window.fetch = function (input, init) {
    init = init || {};
    var url = typeof input === 'string' ? input : ((input && input.url) || '');
    if (sameOrigin(url)) {
      var headers = new Headers(init.headers || (input && input.headers) || {});
      if (!headers.has('X-Requested-With')) headers.set('X-Requested-With', 'XMLHttpRequest');
      init.headers = headers;
    }

    return rawFetch.call(this, input, init).then(function (res) {
      if (res.status === 401 && !redirecting) {
        redirecting = true;
        var back = location.pathname + location.search;
        location.href = '/admin/login?expired=1&redirect=' + encodeURIComponent(back);
      }
      return res;
    });
  };
})();
</script>
</body>
</html>
