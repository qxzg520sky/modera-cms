  </div>
</div>
<script>
// CSRF Token：后台所有 POST 表单与 fetch 自动携带，中间件统一校验
(function () {
  var meta = document.querySelector('meta[name="csrf-token"]');
  var token = meta ? meta.getAttribute('content') : '';
  window.__MODERA_CSRF__ = token;
  if (!token) return;
  // 直接往表单里补 hidden，保证 form.submit()/Ctrl+S 这类不触发 submit 事件的提交也带 token
  function ensureToken(f) {
    if (!f || String(f.method || 'get').toLowerCase() !== 'post') return;
    if (f.querySelector('input[name="_csrf_token"]')) return;
    var h = document.createElement('input');
    h.type = 'hidden';
    h.name = '_csrf_token';
    h.value = token;
    f.appendChild(h);
  }
  function scan(root) {
    if (!root || !root.querySelectorAll) return;
    Array.prototype.forEach.call(root.querySelectorAll('form'), ensureToken);
  }
  scan(document);
  // 动态插入的表单也要补
  if (window.MutationObserver) {
    new MutationObserver(function (list) {
      list.forEach(function (m) {
        Array.prototype.forEach.call(m.addedNodes || [], function (n) {
          if (!n || n.nodeType !== 1) return;
          if (n.tagName === 'FORM') ensureToken(n);
          else scan(n);
        });
      });
    }).observe(document.body, { childList: true, subtree: true });
  }
  // 兜底：任何 submit 都再确认一次
  document.addEventListener('submit', function (e) { ensureToken(e.target); }, true);
})();

// 侧栏菜单：分组折叠（记住状态）+ 即时搜索
(function () {
  var nav = document.querySelector('.nav');
  if (!nav) return;
  var sections = Array.prototype.slice.call(nav.querySelectorAll('.nav-section'));
  var input = document.getElementById('navSearch');
  var KEY = 'modera_admin_nav_collapsed';
  var collapsed = {};
  try { collapsed = JSON.parse(localStorage.getItem(KEY) || '{}') || {}; } catch (e) { collapsed = {}; }

  sections.forEach(function (sec) {
    var name = sec.getAttribute('data-nav-section') || '';
    var btn = sec.querySelector('[data-nav-toggle]');
    if (collapsed[name] && !sec.querySelector('.nav-item.active')) {
      sec.classList.add('is-collapsed');
    }
    if (btn) {
      btn.setAttribute('aria-expanded', sec.classList.contains('is-collapsed') ? 'false' : 'true');
      btn.addEventListener('click', function () {
        var now = sec.classList.toggle('is-collapsed');
        collapsed[name] = now;
        btn.setAttribute('aria-expanded', now ? 'false' : 'true');
        try { localStorage.setItem(KEY, JSON.stringify(collapsed)); } catch (e) {}
      });
    }
  });

  if (input) {
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      sections.forEach(function (sec) {
        var groupName = (sec.getAttribute('data-nav-section') || '').toLowerCase();
        var items = Array.prototype.slice.call(sec.querySelectorAll('.nav-item'));
        var any = false;
        items.forEach(function (item) {
          var text = (item.textContent || '').toLowerCase();
          var show = q === '' || text.indexOf(q) >= 0 || groupName.indexOf(q) >= 0;
          item.style.display = show ? '' : 'none';
          if (show) any = true;
        });
        sec.classList.toggle('is-hidden', !any);
        if (q !== '') sec.classList.remove('is-collapsed');
      });
    });
    // 按 / 聚焦菜单搜索，Esc 清空并失焦
    document.addEventListener('keydown', function (e) {
      var tag = (document.activeElement && document.activeElement.tagName) || '';
      var typing = /^(INPUT|TEXTAREA|SELECT)$/.test(tag) || (document.activeElement && document.activeElement.isContentEditable);
      if (e.key === '/' && !typing) {
        e.preventDefault();
        input.focus();
        input.select();
      } else if (e.key === 'Escape' && document.activeElement === input) {
        input.value = '';
        input.dispatchEvent(new Event('input'));
        input.blur();
      }
    });
  }
})();

document.addEventListener('submit', function (e) {
  var f = e.target;
  if (f.dataset.confirm && !confirm(f.dataset.confirm)) { e.preventDefault(); }
});

// 后台所有 fetch 统一带上 AJAX 标记与 CSRF Token；会话过期时直接回登录页，避免把一行 JSON 显示在页面上。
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
      if (window.__MODERA_CSRF__ && !headers.has('X-CSRF-Token')) {
        headers.set('X-CSRF-Token', window.__MODERA_CSRF__);
      }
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
