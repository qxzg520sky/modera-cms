/* 媒体库独立页面逻辑 */
(function () {
  'use strict';
  var API = '/admin/media';
  var state = { type: 'all', q: '', page: 1, pages: 1, total: 0, stats: {}, items: [], docCats: [], docCatsLoaded: false, busy: false };
  var initialType = new URLSearchParams(location.search).get('type');
  if (['all', 'image', 'video', 'audio', 'file', 'doc'].indexOf(initialType) !== -1) state.type = initialType;

  var grid = document.getElementById('mpGrid');
  var pager = document.getElementById('mpPager');
  var tabs = document.getElementById('mpTabs');
  var search = document.getElementById('mpSearch');
  var fileInput = document.getElementById('mpFile');
  var toastEl = document.getElementById('mpToast');
  var extModal = document.getElementById('mpExternalModal');
  var previewModal = document.getElementById('mpPreviewModal');
  var docModal = document.getElementById('mpDocModal');
  var dragHint = document.getElementById('mpDropHint');
  var searchTimer = null;
  var toastTimer = null;
  var dragDepth = 0;

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function absolute(url) {
    url = String(url || '');
    if (/^https?:\/\//i.test(url) || url.indexOf('//') === 0) return url.indexOf('//') === 0 ? 'https:' + url : url;
    return location.origin + (url.charAt(0) === '/' ? url : '/' + url);
  }

  function mediaUrl(item) {
    return item && item.full_url ? item.full_url : absolute(item.url);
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
    return m ? m[1] + '-' + m[2] + ' ' + m[3] : '';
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

  function kindLabel(kind) {
    return { image: '图片', video: '视频', audio: '音频', doc: '文档', file: '文件' }[kind] || '文件';
  }

  function iconOf(kind, ext) {
    if (kind === 'video') return '🎬';
    if (kind === 'audio') return '🎧';
    if (kind === 'image') return '🖼';
    return '<span class="mp-ext">' + esc(String(ext || 'FILE').toUpperCase().slice(0, 5)) + '</span>';
  }

  function toast(msg) {
    toastEl.textContent = msg;
    toastEl.classList.add('on');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.classList.remove('on'); }, 2400);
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

  function setActiveTab() {
    tabs.querySelectorAll('.mp-tab').forEach(function (b) {
      b.classList.toggle('on', b.getAttribute('data-type') === state.type);
    });
  }

  function statMap() {
    var s = state.stats || {};
    return {
      all: s.all || 0,
      image: s.images || 0,
      video: s.videos || 0,
      audio: s.audios || 0,
      file: s.files || 0,
      doc: s.docs || 0
    };
  }

  function renderStats() {
    var s = state.stats || {};
    var videoAudio = Number(s.videos || 0) + Number(s.audios || 0);
    document.querySelectorAll('[data-stat]').forEach(function (el) {
      var k = el.getAttribute('data-stat');
      if (k === 'bytes') el.textContent = sizeText(s.bytes);
      else if (k === 'videoAudio') el.textContent = videoAudio;
      else el.textContent = (s[k] || 0);
    });
    var map = statMap();
    tabs.querySelectorAll('.mp-tab').forEach(function (b) {
      var em = b.querySelector('em');
      if (em) em.textContent = map[b.getAttribute('data-type')] || 0;
    });
  }

  function card(item, i) {
    var kind = kindOf(item);
    var isDoc = kind === 'doc';
    var thumb;
    if (kind === 'image') {
      thumb = '<div class="mp-thumb" data-act="preview" data-i="' + i + '"><img src="' + esc(mediaUrl(item)) + '" alt="" loading="lazy"></div>';
    } else {
      thumb = '<div class="mp-thumb" data-act="preview" data-i="' + i + '"><span class="mp-kind">' + iconOf(kind, item.ext) + '</span></div>';
    }
    var meta = kindLabel(kind) + ' · ' + (item.is_external ? '外链' : sizeText(item.size)) + (isDoc ? ' · ' + docState(item).text : ' · ' + dateText(item.create_time));
    var actions = isDoc
      ? '<button type="button" data-act="preview" data-i="' + i + '">预览</button>' +
        '<button type="button" data-act="docManage" data-i="' + i + '">管理</button>' +
        (Number(item.doc_public) === 1 && item.doc_url ? '<a href="' + esc(item.doc_url) + '" target="_blank" rel="noopener">前台</a>' : '') +
        '<button type="button" class="del" data-act="delete" data-i="' + i + '">删除</button>'
      : '<button type="button" data-act="preview" data-i="' + i + '">预览</button>' +
        '<button type="button" data-act="copy" data-i="' + i + '">复制链接</button>' +
        '<button type="button" class="del" data-act="delete" data-i="' + i + '">删除</button>';
    return '<div class="mp-card">' +
      (item.is_external ? '<span class="mp-badge">外链</span>' : '') +
      thumb +
      '<div class="mp-card-body"><div class="mp-name" title="' + esc(item.name) + '">' + esc(item.name || '未命名') + '</div><div class="mp-meta">' + esc(meta) + '</div></div>' +
      '<div class="mp-card-actions">' + actions + '</div></div>';
  }

  function docState(item) {
    var s = String(item.doc_index_state || 'private');
    if (s === 'indexed') return { text: '已索引', cls: 'good', tip: (item.doc_index_chars || 0) + ' 字' };
    if (s === 'error') return { text: '索引失败', cls: 'bad', tip: item.doc_index_error || '抽取正文失败' };
    if (s === 'pending') return { text: '待索引', cls: 'warn', tip: '等待生成正文索引' };
    return { text: '未公开', cls: 'muted', tip: '只在媒体库可见' };
  }

  function docTitle(item) {
    return item.doc_title || String(item.name || '').replace(/\.[^.]+$/, '') || '未命名文档';
  }

  function renderDocs() {
    if (!state.items.length) {
      grid.innerHTML = '<div class="mp-empty"><b>📚</b>还没有文档<br><small>点右上角上传文档，上传后在这里设置分类和公开状态</small></div>';
      return;
    }
    grid.innerHTML = '<div class="mp-doc-table"><div class="mp-doc-head"><span>文档</span><span>分类</span><span>索引</span><span>操作</span></div>' +
      state.items.map(function (item, i) {
        var st = docState(item);
        var cat = item.doc_category_name || '未分类';
        var meta = (item.name || '') + ' · ' + (item.is_external ? '外链' : sizeText(item.size)) + ' · ' + Number(item.doc_views || 0) + ' 阅读';
        return '<div class="mp-doc-row">' +
          '<div class="mp-doc-main"><span class="mp-doc-ico">' + iconOf('file', item.ext) + '</span><div class="mp-doc-txt"><b title="' + esc(docTitle(item)) + '">' + esc(docTitle(item)) + '</b><small title="' + esc(meta) + '">' + esc(meta) + '</small></div></div>' +
          '<div class="mp-doc-cat"><span>' + esc(cat) + '</span></div>' +
          '<div class="mp-doc-state"><span class="mp-doc-flag ' + st.cls + '" title="' + esc(st.tip) + '">' + st.text + '</span></div>' +
          '<div class="mp-doc-actions">' +
            '<button type="button" data-act="docManage" data-i="' + i + '">管理</button>' +
            (item.doc_url ? '<a href="' + esc(item.doc_url) + '" target="_blank" rel="noopener">前台</a>' : '<span class="is-off">未公开</span>') +
            (Number(item.doc_public) === 1 ? '<button type="button" class="danger" data-act="docUnpublish" data-i="' + i + '">取消公开</button>' : '') +
            '<button type="button" class="danger" data-act="delete" data-i="' + i + '">删除</button>' +
          '</div>' +
        '</div>';
      }).join('') + '</div>';
  }

  function ensureDocCats(cb) {
    if (state.docCatsLoaded) { if (cb) cb(); return; }
    fetch(API + '/doc-categories', { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        state.docCats = (j && j.data) || [];
        state.docCatsLoaded = true;
        if (cb) cb();
      })
      .catch(function () { if (cb) cb(); });
  }

  function openDoc(item) {
    ensureDocCats(function () {
      var sel = document.getElementById('mpDocCat');
      sel.innerHTML = '<option value="0">未分类</option>' + state.docCats.map(function (c) {
        return '<option value="' + Number(c.id) + '">' + esc(c.name) + '</option>';
      }).join('');
      document.getElementById('mpDocId').value = item.id;
      document.getElementById('mpDocTitle').value = docTitle(item);
      document.getElementById('mpDocCat').value = String(item.doc_category_id || 0);
      document.getElementById('mpDocSort').value = Number(item.doc_sort || 0);
      document.getElementById('mpDocSummary').value = item.doc_summary || '';
      document.getElementById('mpDocSlug').value = item.doc_slug || '';
      document.getElementById('mpDocPublic').checked = Number(item.doc_public) === 1;
      document.getElementById('mpDocError').textContent = '';
      document.getElementById('mpDocModalSub').textContent = (item.name || '') + ' · ' + (item.is_external ? '外链' : sizeText(item.size));
      docModal.hidden = false;
      setTimeout(function () { document.getElementById('mpDocTitle').focus(); }, 60);
    });
  }

  function postDoc(url, item, done) {
    var body = new URLSearchParams();
    body.set('id', item.id);
    fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: body.toString() })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '操作失败');
        toast(j.message || '完成');
        load();
        if (done) done(j);
      })
      .catch(function (e) { toast(e.message || '操作失败'); });
  }

  function reindexDoc(item) {
    if (Number(item.doc_public) !== 1) { toast('先公开文档，再建索引'); return; }
    toast('正在重建索引…');
    postDoc(API + '/doc-reindex', item);
  }

  function unpublishDoc(item) {
    if (!confirm('取消公开「' + docTitle(item) + '」？\n\n前台资料库会立即隐藏，AI 索引也会清空；文件本身还在媒体库。')) return;
    postDoc(API + '/doc-unpublish', item);
  }


  function render() {
    if (state.type === 'doc') {
      grid.classList.add('is-doc');
      renderDocs();
      return;
    }
    grid.classList.remove('is-doc');
    if (!state.items.length) {
      grid.innerHTML = '<div class="mp-empty"><b>🗂</b>还没有媒体<br><small>点右上角上传，或添加公开图床外链</small></div>';
      return;
    }
    grid.innerHTML = state.items.map(card).join('');
  }

  function renderPager() {
    var unit = state.type === 'doc' ? '篇文档' : '个媒体';
    if (state.pages <= 1) {
      pager.innerHTML = '<span>共 ' + state.total + ' ' + unit + '</span>';
      return;
    }
    pager.innerHTML = '<button type="button" data-page="' + (state.page - 1) + '"' + (state.page <= 1 ? ' disabled' : '') + '>上一页</button>' +
      '<span>' + state.page + ' / ' + state.pages + ' · 共 ' + state.total + ' ' + unit + '</span>' +
      '<button type="button" data-page="' + (state.page + 1) + '"' + (state.page >= state.pages ? ' disabled' : '') + '>下一页</button>';
  }

  function load() {
    if (state.busy) return;
    state.busy = true;
    grid.innerHTML = '<div class="mp-loading">正在加载媒体…</div>';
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
        grid.innerHTML = '<div class="mp-empty"><b>⚠</b>' + esc(err.message || '加载失败') + '<br><small>检查登录状态后刷新重试</small></div>';
      })
      .finally(function () { state.busy = false; });
  }

  function preview(item) {
    var kind = kindOf(item);
    var body = document.getElementById('mpPreviewBody');
    var url = mediaUrl(item);
    if (kind === 'image') {
      body.innerHTML = '<img src="' + esc(url) + '" alt="' + esc(item.name) + '">';
    } else if (kind === 'video') {
      body.innerHTML = '<video controls autoplay src="' + esc(url) + '"></video>';
    } else if (kind === 'audio') {
      body.innerHTML = '<audio controls autoplay src="' + esc(url) + '"></audio>';
    } else if (kind === 'doc') {
      body.innerHTML = '<div class="mp-file-preview"><div style="font-size:44px;margin-bottom:10px">📄</div><div>' + esc(docTitle(item)) + '</div><div style="font-size:12px;opacity:.7;margin-top:6px">' + (item.doc_url ? '文档已公开，点下面按钮到前台阅读' : '未公开文档，到「管理」里设置公开和分类') + '</div></div>';
    } else {
      body.innerHTML = '<div class="mp-file-preview"><div style="font-size:44px;margin-bottom:10px">📎</div><div>' + esc(item.name) + '</div><div style="font-size:12px;opacity:.7;margin-top:6px">该文件无法直接预览，可在新窗口打开或下载</div></div>';
    }
    document.getElementById('mpPreviewName').textContent = item.name || '媒体预览';
    document.getElementById('mpPreviewMeta').textContent = kindLabel(kind) + ' · ' + (item.is_external ? '外链' : sizeText(item.size)) + ' · ' + (item.ext || '').toUpperCase();
    document.getElementById('mpPreviewUrl').textContent = absolute(item.url);
    var open = document.getElementById('mpPreviewOpen');
    open.href = (kind === 'doc' && item.doc_url) ? absolute(item.doc_url) : absolute(item.url);
    open.textContent = (kind === 'doc' && item.doc_url) ? '打开文档页 ↗' : '新窗口打开';
    document.getElementById('mpPreviewCopy').onclick = function () { copy(item); };
    previewModal.hidden = false;
  }

  function remove(item) {
    if (!confirm('删除「' + (item.name || '这个媒体') + '」？\n\n本地文件会从磁盘删除，外链只会删记录。被正文引用的媒体会拒绝删除。')) return;
    fetch(API + '/delete', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id=' + encodeURIComponent(item.id)
    })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '删除失败');
        toast('已删除');
        load();
      })
      .catch(function (err) { toast(err.message || '删除失败'); });
  }

  grid.addEventListener('click', function (e) {
    var b = e.target.closest('[data-act]');
    if (!b) return;
    var item = state.items[Number(b.getAttribute('data-i'))];
    if (!item) return;
    var act = b.getAttribute('data-act');
    if (act === 'preview') preview(item);
    if (act === 'copy') copy(item);
    if (act === 'delete') remove(item);
    if (act === 'docManage') openDoc(item);
    if (act === 'docReindex') reindexDoc(item);
    if (act === 'docUnpublish') unpublishDoc(item);
  });

  pager.addEventListener('click', function (e) {
    var b = e.target.closest('[data-page]');
    if (!b || b.disabled) return;
    state.page = Number(b.getAttribute('data-page'));
    load();
  });

  function syncUploadForTab() {
    var isDoc = state.type === 'doc';
    fileInput.accept = isDoc ? '.md,.markdown,.txt,.csv,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.pdf' : '';
    document.getElementById('mpUploadBtn').title = isDoc ? '上传文档到媒体库' : '上传媒体';
    document.getElementById('mpExternalBtn').style.display = isDoc ? 'none' : '';
  }

  tabs.addEventListener('click', function (e) {
    var b = e.target.closest('[data-type]');
    if (!b) return;
    state.type = b.getAttribute('data-type');
    state.page = 1;
    setActiveTab();
    syncUploadForTab();
    load();
  });

  search.addEventListener('input', function () {
    var v = this.value;
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
      state.q = v.trim();
      state.page = 1;
      load();
    }, 260);
  });

  // 上传
  document.getElementById('mpUploadBtn').addEventListener('click', function () { fileInput.click(); });
  fileInput.addEventListener('change', function () {
    upload(this.files);
    this.value = '';
  });

  function upload(files) {
    if (!files || !files.length) return;
    var fd = new FormData();
    for (var i = 0; i < files.length; i++) fd.append('file[]', files[i]);
    toast('正在上传 ' + files.length + ' 个文件…');
    fetch(API + '/upload', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '上传失败');
        toast(j.message || '上传完成');
        state.page = 1;
        load();
        var firstDoc = (j.data || []).filter(function (x) { return Number(x.is_doc) === 1; })[0];
        if (state.type === 'doc' && firstDoc) setTimeout(function () { openDoc(firstDoc); }, 260);
      })
      .catch(function (err) { toast('上传失败：' + (err.message || '检查文件大小或格式')); });
  }

  // 拖拽上传
  window.addEventListener('dragenter', function (e) {
    if (!e.dataTransfer || !e.dataTransfer.files || !e.dataTransfer.files.length) return;
    dragDepth++;
    dragHint.hidden = false;
  });
  window.addEventListener('dragleave', function (e) {
    dragDepth--;
    if (dragDepth <= 0) { dragDepth = 0; dragHint.hidden = true; }
  });
  window.addEventListener('dragover', function (e) { e.preventDefault(); });
  window.addEventListener('drop', function (e) {
    e.preventDefault();
    dragDepth = 0;
    dragHint.hidden = true;
    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) upload(e.dataTransfer.files);
  });

  // 外链弹窗
  document.getElementById('mpExternalBtn').addEventListener('click', function () {
    document.getElementById('mpExtError').textContent = '';
    extModal.hidden = false;
    setTimeout(function () { document.getElementById('mpExtUrl').focus(); }, 50);
  });

  function closeModal(which) {
    if (which === 'external') extModal.hidden = true;
    if (which === 'preview') previewModal.hidden = true;
    if (which === 'doc') docModal.hidden = true;
  }

  document.querySelectorAll('[data-close]').forEach(function (b) {
    b.addEventListener('click', function () { closeModal(b.getAttribute('data-close')); });
  });
  [extModal, previewModal, docModal].forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m) m.hidden = true; });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { extModal.hidden = true; previewModal.hidden = true; docModal.hidden = true; }
  });

  document.getElementById('mpDocSave').addEventListener('click', function () {
    var id = Number(document.getElementById('mpDocId').value || 0);
    var err = document.getElementById('mpDocError');
    if (!id) { err.textContent = '文档不存在，请刷新后重试'; return; }
    var body = new URLSearchParams();
    body.set('id', id);
    body.set('doc_title', document.getElementById('mpDocTitle').value.trim());
    body.set('doc_category_id', document.getElementById('mpDocCat').value || '0');
    body.set('doc_sort', document.getElementById('mpDocSort').value || '0');
    body.set('doc_summary', document.getElementById('mpDocSummary').value.trim());
    body.set('doc_slug', document.getElementById('mpDocSlug').value.trim());
    body.set('doc_public', document.getElementById('mpDocPublic').checked ? '1' : '0');
    err.textContent = '正在保存并建索引…';
    fetch(API + '/doc-save', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString()
    })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '保存失败');
        docModal.hidden = true;
        toast(j.message || '文档已保存');
        load();
      })
      .catch(function (e) { err.textContent = e.message || '保存失败'; });
  });

  document.getElementById('mpExtSave').addEventListener('click', function () {
    var url = document.getElementById('mpExtUrl').value.trim();
    var name = document.getElementById('mpExtName').value.trim();
    var type = document.getElementById('mpExtType').value;
    var err = document.getElementById('mpExtError');
    if (!url) { err.textContent = '请先粘贴外链地址'; return; }
    err.textContent = '正在保存…';
    var body = new URLSearchParams();
    body.set('url', url);
    body.set('name', name);
    body.set('type', type);
    fetch(API + '/external', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString()
    })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (!j || j.errno !== 0) throw new Error((j && j.message) || '保存失败');
        extModal.hidden = true;
        document.getElementById('mpExtUrl').value = '';
        document.getElementById('mpExtName').value = '';
        toast('外链已保存到媒体库');
        state.page = 1;
        load();
      })
      .catch(function (e) { err.textContent = e.message || '保存失败'; });
  });

  setActiveTab();
  syncUploadForTab();
  load();
})();
