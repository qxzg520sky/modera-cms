/* 媒体库选择器：所有编辑器共用，选中的媒体交给编辑器 insertMedia 插入正文 */
(function () {
  'use strict';

  var API = '/admin/media';
  var state = {
    open: false,
    type: 'all',
    q: '',
    page: 1,
    pages: 1,
    total: 0,
    stats: {},
    items: [],
    onPick: null,
    busy: false
  };
  var root = null;
  var toastEl = null;
  var toastTimer = null;
  var searchTimer = null;
  var prevOverflow = '';

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function absolute(url) {
    url = String(url || '');
    if (/^https?:\/\//i.test(url) || url.indexOf('//') === 0) {
      return url.indexOf('//') === 0 ? 'https:' + url : url;
    }
    return location.origin + (url.charAt(0) === '/' ? url : '/' + url);
  }

  function mediaUrl(item) {
    if (!item) return '';
    return item.is_external ? absolute(item.url) : String(item.url || '');
  }

  function sizeText(n) {
    n = Number(n || 0);
    if (!n) return '外链';
    if (n >= 1048576) return (n / 1048576).toFixed(1) + ' MB';
    if (n >= 1024) return Math.round(n / 1024) + ' KB';
    return n + ' B';
  }

  function dateText(s) {
    s = String(s || '');
    var m = s.match(/^\d{4}-(\d{2})-(\d{2})[\sT](\d{2}:\d{2})/);
    return m ? m[1] + '-' + m[2] + ' ' + m[3] : s.slice(0, 10);
  }

  function kindOf(item) {
    var k = String((item && item.kind) || '').toLowerCase();
    if (k) return k;
    if (Number(item && item.is_image)) return 'image';
    var ext = String((item && item.ext) || '').toLowerCase();
    if (['mp4', 'webm', 'mov', 'm4v', 'mkv', 'avi', 'ogv'].indexOf(ext) !== -1) return 'video';
    if (['mp3', 'wav', 'm4a', 'aac', 'flac', 'oga'].indexOf(ext) !== -1) return 'audio';
    return 'file';
  }

  function iconOf(kind, ext) {
    if (kind === 'video') return '🎬';
    if (kind === 'audio') return '🎧';
    if (kind === 'image') return '🖼';
    return '<span class="mmp-ext">' + esc(String(ext || 'FILE').toUpperCase().slice(0, 5)) + '</span>';
  }

  function toast(msg) {
    if (!toastEl) {
      toastEl = document.createElement('div');
      toastEl.className = 'mmp-toast';
      document.body.appendChild(toastEl);
    }
    toastEl.textContent = msg;
    toastEl.classList.add('on');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.classList.remove('on'); }, 2200);
  }

  function html(item) {
    if (!item) return '';
    var url = esc(mediaUrl(item));
    var name = esc(item.name || '媒体文件');
    var kind = kindOf(item);
    if (kind === 'image') {
      return '<p class="md-media"><img src="' + url + '" alt="' + name + '" loading="lazy" style="max-width:100%;height:auto"></p>';
    }
    if (kind === 'video') {
      return '<p><video controls preload="metadata" src="' + url + '" style="max-width:100%;width:100%">您的浏览器不支持视频播放</video></p>';
    }
    if (kind === 'audio') {
      return '<p><audio controls preload="metadata" src="' + url + '" style="width:100%">您的浏览器不支持音频播放</audio></p>';
    }
    return '<p><a href="' + url + '" target="_blank" rel="noopener">📎 ' + name + '</a></p>';
  }

  function markdown(item) {
    if (!item) return '';
    var url = mediaUrl(item).replace(/\(/g, '%28').replace(/\)/g, '%29').replace(/ /g, '%20');
    var name = String(item.name || '媒体文件').replace(/[\[\]]/g, '');
    var kind = kindOf(item);
    if (kind === 'image') return '![' + name + '](' + url + ')';
    if (kind === 'video') {
      return '<video controls preload="metadata" src="' + esc(url) + '" style="max-width:100%;width:100%"></video>';
    }
    if (kind === 'audio') {
      return '<audio controls preload="metadata" src="' + esc(url) + '" style="width:100%"></audio>';
    }
    return '[' + name + '](' + url + ')';
  }

  function ensure() {
    if (root) return;
    root = document.createElement('div');
    root.className = 'mmp-mask';
    root.hidden = true;
    root.innerHTML =
      '<div class="mmp-panel" role="dialog" aria-modal="true" aria-label="媒体库">' +
        '<div class="mmp-head">' +
          '<div><h3>媒体库</h3><small>点击图片或文件即可插入正文，选好后自动关闭</small></div>' +
          '<button type="button" class="mmp-close" data-mmp="close" title="关闭">×</button>' +
        '</div>' +
        '<div class="mmp-tabs" data-mmp="tabs">' +
          '<button type="button" class="mmp-tab on" data-type="all">全部 <em>0</em></button>' +
          '<button type="button" class="mmp-tab" data-type="image">图片 <em>0</em></button>' +
          '<button type="button" class="mmp-tab" data-type="video">视频 <em>0</em></button>' +
          '<button type="button" class="mmp-tab" data-type="audio">音频 <em>0</em></button>' +
          '<button type="button" class="mmp-tab" data-type="file">文件 <em>0</em></button>' +
        '</div>' +
        '<div class="mmp-toolbar">' +
          '<div class="mmp-search"><input type="search" data-mmp="q" placeholder="搜索文件名或链接…" autocomplete="off"></div>' +
          '<button type="button" class="mmp-btn primary" data-mmp="upload">⬆ 上传媒体</button>' +
          '<button type="button" class="mmp-btn" data-mmp="external-toggle">🔗 外链图床</button>' +
          '<input type="file" data-mmp="file" multiple style="display:none">' +
        '</div>' +
        '<div class="mmp-external" data-mmp="external" hidden>' +
          '<div class="mmp-ext-box">' +
            '<div class="mmp-ext-grid">' +
              '<input type="url" data-mmp="ext-url" placeholder="粘贴公开直链，如 https://img.example.com/a.jpg">' +
              '<input type="text" data-mmp="ext-name" placeholder="名称（可留空）">' +
              '<select data-mmp="ext-type"><option value="image">图片</option><option value="video">视频</option><option value="audio">音频</option><option value="file">其他文件</option></select>' +
            '</div>' +
            '<div class="mmp-ext-foot">' +
              '<span class="mmp-ext-tip">只登记外链，不下载、不代理。图床需要允许外链访问，否则前台可能裂图。</span>' +
              '<button type="button" class="mmp-btn" data-mmp="ext-save">保存到媒体库</button>' +
              '<button type="button" class="mmp-btn primary" data-mmp="ext-insert">保存并插入</button>' +
            '</div>' +
          '</div>' +
        '</div>' +
        '<div class="mmp-status" data-mmp="status"></div>' +
        '<div class="mmp-body"><div class="mmp-grid" data-mmp="grid"></div></div>' +
        '<div class="mmp-foot"><span class="mmp-count" data-mmp="count">共 0 个媒体</span><div class="mmp-pager" data-mmp="pager"></div></div>' +
      '</div>';
    document.body.appendChild(root);

    root.addEventListener('click', function (e) {
      if (e.target === root) close();
      var t = e.target.closest('[data-mmp]');
      if (!t) return;
      var act = t.getAttribute('data-mmp');
      if (act === 'close') close();
      if (act === 'upload') root.querySelector('[data-mmp="file"]').click();
      if (act === 'external-toggle') {
        var box = root.querySelector('[data-mmp="external"]');
        box.hidden = !box.hidden;
        if (!box.hidden) setTimeout(function () { root.querySelector('[data-mmp="ext-url"]').focus(); }, 50);
      }
      if (act === 'ext-save') saveExternal(false);
      if (act === 'ext-insert') saveExternal(true);
    });

    root.querySelector('[data-mmp="tabs"]').addEventListener('click', function (e) {
      var b = e.target.closest('[data-type]');
      if (!b) return;
      state.type = b.getAttribute('data-type');
      state.page = 1;
      setActiveTab();
      load();
    });

    root.querySelector('[data-mmp="q"]').addEventListener('input', function () {
      var v = this.value;
      clearTimeout(searchTimer);
      searchTimer = setTimeout(function () {
        state.q = v.trim();
        state.page = 1;
        load();
      }, 260);
    });

    root.querySelector('[data-mmp="file"]').addEventListener('change', function () {
      upload(this.files);
      this.value = '';
    });

    var grid = root.querySelector('[data-mmp="grid"]');
    grid.addEventListener('click', function (e) {
      var card = e.target.closest('.mmp-card');
      if (!card) return;
      var item = state.items[Number(card.getAttribute('data-i'))];
      if (!item) return;
      var actBtn = e.target.closest('[data-act]');
      if (actBtn) {
        e.stopPropagation();
        var act = actBtn.getAttribute('data-act');
        if (act === 'copy') {
          copy(item);
          return;
        }
        if (act === 'preview') {
          window.open(mediaUrl(item), '_blank');
          return;
        }
      }
      pick(item);
    });

    root.querySelector('[data-mmp="pager"]').addEventListener('click', function (e) {
      var b = e.target.closest('[data-page]');
      if (!b || b.disabled) return;
      state.page = Number(b.getAttribute('data-page'));
      load();
    });

    // 拖拽上传
    var body = root.querySelector('.mmp-body');
    ['dragenter', 'dragover'].forEach(function (ev) {
      body.addEventListener(ev, function (e) { e.preventDefault(); });
    });
    body.addEventListener('drop', function (e) {
      e.preventDefault();
      if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) upload(e.dataTransfer.files);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && state.open) close();
    });
  }

  function setActiveTab() {
    root.querySelectorAll('.mmp-tab').forEach(function (b) {
      b.classList.toggle('on', b.getAttribute('data-type') === state.type);
    });
  }

  function renderStats() {
    var s = state.stats || {};
    var map = { all: s.all || 0, image: s.images || 0, video: s.videos || 0, audio: s.audios || 0, file: s.files || 0 };
    root.querySelectorAll('.mmp-tab').forEach(function (b) {
      var em = b.querySelector('em');
      if (em) em.textContent = map[b.getAttribute('data-type')] || 0;
    });
    var bytes = Number(s.bytes || 0);
    root.querySelector('[data-mmp="count"]').textContent = '共 ' + (s.all || 0) + ' 个媒体 · 本地占用 ' + sizeText(bytes);
  }

  function card(item, i) {
    var kind = kindOf(item);
    var thumb;
    if (kind === 'image') {
      thumb = '<div class="mmp-thumb"><img src="' + esc(mediaUrl(item)) + '" alt="" loading="lazy"></div>';
    } else {
      thumb = '<div class="mmp-thumb"><span class="mmp-kind">' + iconOf(kind, item.ext) + '</span></div>';
    }
    var badge = item.is_external ? '<span class="mmp-badge">外链</span>' : '';
    var meta = (kind === 'image' ? (item.size_text || sizeText(item.size)) : (String(item.ext || '').toUpperCase() + ' · ' + (item.size_text || sizeText(item.size)))) + ' · ' + dateText(item.create_time);
    return '<div class="mmp-card" data-i="' + i + '" title="点击插入：' + esc(item.name) + '">' +
      badge + thumb +
      '<div class="mmp-card-meta"><div class="mmp-name">' + esc(item.name || '未命名') + '</div><div class="mmp-sub">' + esc(meta) + '</div></div>' +
      '<div class="mmp-card-actions"><button type="button" data-act="pick">插入</button><button type="button" data-act="copy">复制链接</button></div>' +
      '</div>';
  }

  function render() {
    var grid = root.querySelector('[data-mmp="grid"]');
    if (!state.items.length) {
      grid.innerHTML = '<div class="mmp-empty"><b>🗂</b>没有找到媒体<br><small>可以上传文件，或把公开图床直链登记进来</small></div>';
      return;
    }
    grid.innerHTML = state.items.map(card).join('');
  }

  function renderPager() {
    var pager = root.querySelector('[data-mmp="pager"]');
    pager.innerHTML = '<button type="button" data-page="' + (state.page - 1) + '"' + (state.page <= 1 ? ' disabled' : '') + '>上一页</button>' +
      '<span>' + state.page + ' / ' + Math.max(1, state.pages) + '</span>' +
      '<button type="button" data-page="' + (state.page + 1) + '"' + (state.page >= state.pages ? ' disabled' : '') + '>下一页</button>';
  }

  function load() {
    if (!root || state.busy) return;
    state.busy = true;
    var grid = root.querySelector('[data-mmp="grid"]');
    grid.innerHTML = '<div class="mmp-loading">正在加载媒体…</div>';
    var url = API + '/items?page=' + state.page + '&type=' + encodeURIComponent(state.type) + '&q=' + encodeURIComponent(state.q);
    fetch(url, { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '加载失败');
        state.items = j.data.items || [];
        state.stats = j.data.stats || {};
        state.total = Number(j.data.total || 0);
        state.pages = Number(j.data.pages || 1);
        state.page = Number(j.data.page || 1);
        renderStats();
        render();
        renderPager();
      })
      .catch(function (err) {
        grid.innerHTML = '<div class="mmp-empty"><b>⚠</b>' + esc(err.message || '加载失败') + '<br><small>检查登录状态后重试</small></div>';
      })
      .finally(function () { state.busy = false; });
  }

  function pick(item) {
    if (!state.onPick) {
      toast('当前页面没有可插入的编辑器');
      return;
    }
    try {
      state.onPick(item);
      toast('已插入：' + (item.name || '媒体'));
      close();
    } catch (err) {
      toast('插入失败：' + (err && err.message ? err.message : '未知错误'));
    }
  }

  function copy(item) {
    var url = absolute(item.url);
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(function () { toast('链接已复制'); }).catch(function () { fallbackCopy(url); });
    } else {
      fallbackCopy(url);
    }
  }

  function fallbackCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); toast('链接已复制'); } catch (e) { toast('复制失败，请手动选中链接'); }
    ta.remove();
  }

  function upload(files) {
    if (!files || !files.length) return;
    var fd = new FormData();
    for (var i = 0; i < files.length; i++) fd.append('file[]', files[i]);
    var status = root.querySelector('[data-mmp="status"]');
    status.textContent = '正在上传 ' + files.length + ' 个文件…';
    fetch(API + '/upload', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '上传失败');
        status.textContent = '';
        toast(j.message || '上传完成');
        state.page = 1;
        load();
      })
      .catch(function (err) {
        status.textContent = '';
        toast('上传失败：' + (err.message || '检查文件大小或格式'));
      });
  }

  function saveExternal(insertAfter) {
    var urlEl = root.querySelector('[data-mmp="ext-url"]');
    var nameEl = root.querySelector('[data-mmp="ext-name"]');
    var typeEl = root.querySelector('[data-mmp="ext-type"]');
    var status = root.querySelector('[data-mmp="status"]');
    var url = urlEl.value.trim();
    if (!url) {
      status.textContent = '请先粘贴外链地址';
      urlEl.focus();
      return;
    }
    status.textContent = '正在登记外链…';
    var body = new URLSearchParams();
    body.set('url', url);
    body.set('name', nameEl.value.trim());
    body.set('type', typeEl.value);
    fetch(API + '/external', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString()
    })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '保存失败');
        status.textContent = '';
        urlEl.value = '';
        nameEl.value = '';
        root.querySelector('[data-mmp="external"]').hidden = true;
        toast('外链已保存');
        state.page = 1;
        if (insertAfter && j.data) {
          pick(j.data);
        } else {
          load();
        }
      })
      .catch(function (err) {
        status.textContent = '外链保存失败：' + (err.message || '地址不合法');
      });
  }

  function open(opts) {
    opts = opts || {};
    ensure();
    state.onPick = typeof opts.onPick === 'function' ? opts.onPick : null;
    state.type = opts.type || 'all';
    state.q = '';
    state.page = 1;
    root.querySelector('[data-mmp="q"]').value = '';
    root.querySelector('[data-mmp="status"]').textContent = '';
    root.querySelector('[data-mmp="external"]').hidden = true;
    setActiveTab();
    root.hidden = false;
    state.open = true;
    prevOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    load();
    setTimeout(function () { root.querySelector('[data-mmp="q"]').focus(); }, 60);
  }

  function close() {
    if (!root) return;
    root.hidden = true;
    state.open = false;
    state.onPick = null;
    document.body.style.overflow = prevOverflow || '';
  }

  window.ModeraMediaPicker = {
    open: open,
    close: close,
    html: html,
    markdown: markdown,
    toast: toast
  };

  // 所有带 data-media-editor 的按钮都可直接打开媒体库
  document.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('[data-media-editor]') : null;
    if (!btn) return;
    var name = btn.getAttribute('data-media-editor') || '';
    var ed = window.ModeraEditor && window.ModeraEditor.instances ? window.ModeraEditor.instances[name] : null;
    if (!ed) {
      toast('编辑器还没加载好，刷新页面后再试');
      return;
    }
    e.preventDefault();
    if (typeof ed.saveSelection === 'function') {
      try { ed.saveSelection(); } catch (err) {}
    }
    open({
      onPick: function (item) {
        if (typeof ed.insertMedia === 'function') {
          ed.insertMedia(item);
        } else if (typeof ed.insert === 'function') {
          ed.insert(html(item));
        } else {
          throw new Error('编辑器缺少插入接口');
        }
      }
    });
  });
})();
