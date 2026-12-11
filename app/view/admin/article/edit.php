<?php
$pageTitle = $pageTitle ?? '文章';
include __DIR__ . '/../_header.php';
$r = $row ?? [];
$isNew = (int) ($r['id'] ?? 0) === 0;
$postPrefix = permalink_prefix('post');
$attachExts = \app\service\UploadService::fileExts();
$imageExts  = \app\service\UploadService::imageExts();
$attachAccept = '.' . implode(',.', array_unique(array_merge($attachExts, $imageExts)));
$attachMax = \app\service\UploadService::fileMaxBytes() / 1024 / 1024;
$imageMax  = \app\service\UploadService::imageMaxBytes() / 1024 / 1024;
$publishVal = !empty($r['create_time']) ? date('Y-m-d\TH:i', strtotime((string) $r['create_time'])) : date('Y-m-d\TH:i');
?>

<style>
.at-edit{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:22px;align-items:start}
.at-main{min-width:0}
.at-panel{background:#fff;border:1px solid #e8ebf0;border-radius:12px;margin-bottom:18px}
.at-panel-h{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #eef1f5;font-size:13px;font-weight:600;color:#475569}
.at-panel-b{padding:18px}
.at-title-input{width:100%;height:54px;border:1px solid #dfe4ec;border-radius:10px;padding:0 16px;font-size:22px;font-weight:600;color:#111;outline:none;background:#fff}
.at-title-input:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
.at-permalink{margin:10px 2px 16px;font-size:12px;color:#98a2b3}
.at-permalink b{color:#2563eb;font-weight:500}
.at-permalink a{color:#2563eb;text-decoration:none}
.at-side{position:sticky;top:18px}
.at-tabs{display:flex;background:#fff;border:1px solid #e8ebf0;border-radius:12px;overflow:hidden;margin-bottom:14px}
.at-tab{flex:1;height:42px;border:0;background:#f8fafc;color:#64748b;font-size:13px;font-weight:600;cursor:pointer}
.at-tab.on{background:#111827;color:#fff}
.at-pane{display:none}.at-pane.on{display:block}
.at-box{background:#fff;border:1px solid #e8ebf0;border-radius:12px;padding:16px;margin-bottom:14px}
.at-box h4{margin:0 0 12px;font-size:13px;color:#111;font-weight:700}
.at-field{margin-bottom:13px}
.at-field label{display:block;font-size:12px;color:#64748b;margin-bottom:5px}
.at-field input,.at-field select,.at-field textarea{width:100%;border:1px solid #dfe4ec;border-radius:8px;background:#fff;padding:8px 10px;font:inherit;font-size:13px;color:#111;outline:none}
.at-field input:focus,.at-field select:focus,.at-field textarea:focus{border-color:#2563eb}
.at-field .hint{font-size:11px;color:#98a2b3;margin-top:4px;line-height:1.5}
.at-cats{display:flex;flex-wrap:wrap;gap:8px;max-height:190px;overflow:auto;border:1px solid #dfe4ec;border-radius:8px;padding:9px;background:#fff}
.at-cats label{display:inline-flex;align-items:center;gap:6px;margin:0;padding:5px 9px;border:1px solid #e5e7eb;border-radius:6px;font-size:12px;color:#475569;cursor:pointer;background:#f8fafc}
.at-cats label:has(input:checked){border-color:#2563eb;background:#eff6ff;color:#1d4ed8}
.at-cats input{width:14px;height:14px;margin:0;accent-color:#2563eb}
.at-check{display:flex;align-items:center;gap:8px;font-size:13px;color:#374151;margin:8px 0}
.at-check input{width:16px;height:16px;margin:0}
.at-side-actions{display:flex;gap:8px;flex-wrap:wrap}
.at-side-actions .btn{flex:1;justify-content:center}
.at-attach-drop{border:1.5px dashed #cfd6e0;border-radius:12px;padding:22px 12px;text-align:center;background:#fbfcfe;cursor:pointer;transition:.2s}
.at-attach-drop:hover,.at-attach-drop.over{border-color:#2563eb;background:#f5f9ff}
.at-attach-drop b{display:block;font-size:14px;color:#111;margin-bottom:4px}
.at-attach-drop span{font-size:12px;color:#98a2b3}
.at-attach-list{margin-top:12px}
.at-attach-item{display:flex;gap:10px;align-items:center;padding:10px 0;border-top:1px solid #eef1f5}
.at-attach-item:first-child{border-top:0}
.at-attach-ico{flex:0 0 36px;width:36px;height:36px;border-radius:8px;background:#eef4ff;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;text-transform:uppercase;overflow:hidden}
.at-attach-ico img{width:100%;height:100%;object-fit:cover}
.at-attach-meta{flex:1;min-width:0}
.at-attach-meta b{display:block;font-size:12px;color:#111;word-break:break-all;line-height:1.35}
.at-attach-meta small{display:block;color:#98a2b3;font-size:11px;margin-top:2px}
.at-attach-ops{display:flex;gap:4px;flex-wrap:wrap;justify-content:flex-end}
.at-attach-ops button{border:1px solid #e5e7eb;background:#fff;border-radius:6px;height:26px;padding:0 7px;font-size:11px;color:#475569;cursor:pointer}
.at-attach-ops button:hover{border-color:#94a3b8;color:#111}
.at-attach-ops .del{color:#dc2626}
.at-attach-empty{color:#98a2b3;font-size:12px;text-align:center;padding:14px 0}
.at-attach-status{font-size:12px;color:#2563eb;margin-top:8px;min-height:16px}
.at-seo-toggle{cursor:pointer;color:#64748b;font-size:12px;user-select:none}
@media (max-width:1080px){.at-edit{grid-template-columns:1fr}.at-side{position:static}}
</style>

<form method="post" action="/admin/article/save" id="at-form">
<input type="hidden" name="id" value="<?= (int) ($r['id'] ?? 0) ?>">
<input type="hidden" name="attachment_ids" id="at-attach-ids" value="<?= e(implode(',', array_map(static fn($a) => (int) $a['id'], $attachments ?? []))) ?>">

<div class="at-edit">
  <div class="at-main">
    <div class="at-panel">
      <div class="at-panel-b">
        <input class="at-title-input" type="text" name="title" value="<?= e($r['title'] ?? '') ?>" required placeholder="输入文章标题">
        <div class="at-permalink">
          <?= e(setting('site_name', '')) ?> / <b><?= e($postPrefix) ?></b> /
          <?php if ($isNew): ?>
            <span>保存后生成地址</span>
          <?php else: ?>
            <a href="/<?= e($postPrefix) ?>/<?= (int) $r['id'] ?>" target="_blank"><?= (int) $r['id'] ?> ↗</a>
          <?php endif; ?>
          <span style="margin-left:10px">slug：<?= e($r['slug'] ?? '自动生成') ?></span>
        </div>
        <?= rich_editor('content', (string) ($r['content'] ?? ''), '560px') ?>
      </div>
    </div>

    <div class="at-panel">
      <div class="at-panel-h"><span>摘要与封面</span><span style="font-weight:400;color:#98a2b3;font-size:12px">列表页/分享卡片用</span></div>
      <div class="at-panel-b">
        <div class="at-field">
          <label>摘要</label>
          <textarea name="summary" style="min-height:84px" placeholder="留空自动截取正文前 160 字"><?= e($r['summary'] ?? '') ?></textarea>
        </div>
        <div class="at-field">
          <label>封面图片地址</label>
          <input type="text" name="cover" value="<?= e($r['cover'] ?? '') ?>" placeholder="/uploads/xxx.jpg 或外链">
          <div class="hint">可以直接从右侧「附件」里上传图片，再把地址粘到这里。</div>
        </div>
      </div>
    </div>
  </div>

  <aside class="at-side">
    <div class="at-tabs">
      <button type="button" class="at-tab on" data-pane="opt">选项</button>
      <button type="button" class="at-tab" data-pane="att">附件</button>
    </div>

    <div class="at-pane on" id="at-pane-opt">
      <div class="at-box">
        <h4>发布</h4>
        <div class="at-field">
          <label>状态</label>
          <select name="status">
            <option value="1" <?= (int) ($r['status'] ?? 1) === 1 ? 'selected' : '' ?>>已发布</option>
            <option value="0" <?= (int) ($r['status'] ?? 1) === 0 ? 'selected' : '' ?>>草稿</option>
          </select>
        </div>
        <div class="at-field">
          <label>发布时间</label>
          <input type="datetime-local" name="publish_time" value="<?= e($publishVal) ?>">
        </div>
        <div class="at-field">
          <label>排序值</label>
          <input type="number" name="sort" value="<?= (int) ($r['sort'] ?? 0) ?>">
          <div class="hint">越小越靠前；置顶另算。</div>
        </div>
        <div class="at-check"><input type="checkbox" name="is_top" value="1" id="at-top" <?= (int) ($r['is_top'] ?? 0) === 1 ? 'checked' : '' ?>><label for="at-top" style="margin:0">置顶文章</label></div>
        <div class="at-check"><input type="checkbox" name="allow_comment" value="1" id="at-comment" <?= (int) ($r['allow_comment'] ?? 1) === 1 ? 'checked' : '' ?>><label for="at-comment" style="margin:0">允许评论</label></div>
      </div>

      <div class="at-box">
        <h4>归属</h4>
        <div class="at-field">
          <label>所属栏目（可多选）</label>
          <div class="at-cats">
            <?php $selectedCats = array_map('intval', $articleCategoryIds ?? []); ?>
            <?php foreach ($cats as $c): ?>
              <label><input type="checkbox" name="category_ids[]" value="<?= (int) $c['id'] ?>" <?= in_array((int) $c['id'], $selectedCats, true) ? 'checked' : '' ?>><span><?= e($c['name']) ?></span></label>
            <?php endforeach; ?>
          </div>
          <div class="hint">不勾选即未分类；勾多个时第一个作为主栏目，旧链接和导航优先用它。</div>
        </div>
        <div class="at-field">
          <label>作者</label>
          <input type="text" name="author" value="<?= e($r['author'] ?? ($admin['username'] ?? '')) ?>">
        </div>
        <div class="at-field">
          <label>别名 slug</label>
          <input type="text" name="slug" value="<?= e($r['slug'] ?? '') ?>" placeholder="可选，用于旧链接/搜索">
        </div>
      </div>

      <div class="at-box">
        <h4>SEO</h4>
        <div class="at-field"><label>SEO 标题</label><input type="text" name="seo_title" value="<?= e($r['seo_title'] ?? '') ?>"></div>
        <div class="at-field"><label>关键词</label><input type="text" name="seo_keywords" value="<?= e($r['seo_keywords'] ?? '') ?>" placeholder="逗号分隔"></div>
        <div class="at-field"><label>描述</label><textarea name="seo_description" style="min-height:66px"><?= e($r['seo_description'] ?? '') ?></textarea></div>
      </div>
    </div>

    <div class="at-pane" id="at-pane-att">
      <div class="at-box">
        <h4>文章附件</h4>
        <div class="at-attach-drop" id="at-drop">
          <b>拖放文件到这里</b>
          <span>或者点击选择文件上传</span>
          <div style="margin-top:6px;font-size:11px;color:#98a2b3">允许 <?= e(implode(' / ', array_slice($attachExts, 0, 8))) ?><?= count($attachExts) > 8 ? ' 等' : '' ?>，附件最大 <?= e((string) round($attachMax)) ?>MB；图片目标 <?= e((string) round($imageMax)) ?>MB，超过自动压缩</div>
        </div>
        <input type="file" id="at-file" multiple accept="<?= e($attachAccept) ?>" style="display:none">
        <div class="at-attach-status" id="at-status"></div>
        <div class="at-attach-list" id="at-list">
          <?php foreach (($attachments ?? []) as $a): ?>
            <div class="at-attach-item" data-id="<?= (int) $a['id'] ?>" data-url="<?= e((string) $a['url']) ?>" data-name="<?= e((string) $a['name']) ?>" data-ext="<?= e((string) $a['ext']) ?>" data-image="<?= (int) $a['is_image'] ?>">
              <div class="at-attach-ico"><?php if ((int) $a['is_image']): ?><img src="<?= e((string) $a['url']) ?>" alt=""><?php else: ?><?= e(strtoupper((string) $a['ext'])) ?><?php endif; ?></div>
              <div class="at-attach-meta"><b><?= e((string) $a['name']) ?></b><small><?= e((string) ($a['size_text'] ?? '')) ?> · <?= e((string) $a['ext']) ?></small></div>
              <div class="at-attach-ops">
                <button type="button" class="at-insert">插入正文</button>
                <button type="button" class="at-copy">复制链接</button>
                <button type="button" class="at-del del">删除</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="at-attach-empty" id="at-empty" <?= !empty($attachments) ? 'style="display:none"' : '' ?>>还没有附件。附件独立于编辑器，上传后可随时插入正文。</div>
        <div class="hint" style="font-size:11px;color:#98a2b3;margin-top:10px;line-height:1.6">
          编辑器只负责排版，文件由系统统一上传。图片插入为 &lt;img&gt;，音视频插入对应播放器，其他文件插入下载链接。
        </div>
      </div>
    </div>

    <div class="at-side-actions">
      <button type="submit" class="btn btn-primary">保存文章</button>
      <a class="btn" href="/admin/article">返回列表</a>
    </div>
  </aside>
</div>
</form>

<script>
(function () {
  var form = document.getElementById('at-form');
  var tabs = document.querySelectorAll('.at-tab');
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      tabs.forEach(function (x) { x.classList.remove('on'); });
      document.querySelectorAll('.at-pane').forEach(function (p) { p.classList.remove('on'); });
      t.classList.add('on');
      document.getElementById('at-pane-' + t.dataset.pane).classList.add('on');
    });
  });

  var drop = document.getElementById('at-drop');
  var input = document.getElementById('at-file');
  var list = document.getElementById('at-list');
  var empty = document.getElementById('at-empty');
  var statusEl = document.getElementById('at-status');
  var idsEl = document.getElementById('at-attach-ids');
  var articleId = <?= (int) ($r['id'] ?? 0) ?>;
  var uploading = 0;

  function ids() {
    return idsEl.value.split(',').filter(function (x) { return x; });
  }
  function addId(id) {
    var a = ids(); if (a.indexOf(String(id)) === -1) a.push(String(id));
    idsEl.value = a.join(',');
  }
  function delId(id) {
    idsEl.value = ids().filter(function (x) { return x !== String(id); }).join(',');
  }
  function sizeText(n) {
    if (n >= 1048576) return (n / 1048576).toFixed(1) + ' MB';
    if (n >= 1024) return Math.round(n / 1024) + ' KB';
    return n + ' B';
  }
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
    });
  }
  function insertHtml(item) {
    var url = item.url, name = item.name || '';
    if (item.is_image) {
      return '<p><img src="' + url + '" alt="' + esc(name) + '"></p>';
    }
    var ext = (item.ext || '').toLowerCase();
    if (['mp4','webm','ogg','mov'].indexOf(ext) !== -1) {
      return '<p><video controls src="' + url + '" style="max-width:100%"></video></p>';
    }
    if (['mp3','wav','m4a','ogg'].indexOf(ext) !== -1) {
      return '<p><audio controls src="' + url + '"></audio></p>';
    }
    return '<p><a href="' + url + '" target="_blank" rel="noopener">[附件] ' + esc(name) + '</a></p>';
  }
  function bindItem(el, item) {
    el.dataset.id = item.id; el.dataset.url = item.url; el.dataset.name = item.name;
    el.dataset.ext = item.ext; el.dataset.image = item.is_image ? 1 : 0;
    el.querySelector('.at-insert').addEventListener('click', function () {
      var ed = window.ModeraEditor && window.ModeraEditor.instances && window.ModeraEditor.instances.content;
      var html = insertHtml({url: el.dataset.url, name: el.dataset.name, ext: el.dataset.ext, is_image: Number(el.dataset.image)});
      if (ed && ed.insert) { ed.insert(html); statusEl.textContent = '已插入正文：' + el.dataset.name; }
      else { statusEl.textContent = '编辑器还没加载好，刷新后再试'; }
    });
    el.querySelector('.at-copy').addEventListener('click', function () {
      navigator.clipboard && navigator.clipboard.writeText(el.dataset.url);
      statusEl.textContent = '链接已复制：' + el.dataset.url;
    });
    el.querySelector('.at-del').addEventListener('click', function () {
      if (!confirm('删除这个附件？已插入正文的链接不会自动删除。')) return;
      fetch('/admin/attachment/delete', {
        method: 'POST', credentials: 'same-origin',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + encodeURIComponent(el.dataset.id)
      }).then(function (r) { return r.json(); }).then(function (j) {
        if (j.errno === 0) { delId(el.dataset.id); el.remove(); if (!list.querySelector('.at-attach-item')) empty.style.display = ''; statusEl.textContent = '附件已删除'; }
        else alert(j.message || '删除失败');
      });
    });
  }

  list.querySelectorAll('.at-attach-item').forEach(function (el) { bindItem(el, {}); });

  function uploadFiles(files) {
    Array.prototype.forEach.call(files, function (file) {
      var fd = new FormData(); fd.append('file', file); fd.append('article_id', articleId);
      uploading++; statusEl.textContent = '正在上传：' + file.name;
      fetch('/admin/attachment/upload', {method: 'POST', body: fd, credentials: 'same-origin'})
        .then(function (r) { return r.json(); })
        .then(function (j) {
          uploading--;
          if (j.errno !== 0) { statusEl.textContent = j.message || '上传失败'; return; }
          var d = j.data;
          var el = document.createElement('div');
          el.className = 'at-attach-item';
          el.innerHTML = '<div class="at-attach-ico">' + (d.is_image ? '<img src="' + esc(d.url) + '" alt="">' : esc((d.ext || '').toUpperCase())) + '</div>' +
            '<div class="at-attach-meta"><b>' + esc(d.name) + '</b><small>' + sizeText(d.size) + ' · ' + esc(d.ext) + '</small></div>' +
            '<div class="at-attach-ops"><button type="button" class="at-insert">插入正文</button><button type="button" class="at-copy">复制链接</button><button type="button" class="at-del del">删除</button></div>';
          list.appendChild(el);
          empty.style.display = 'none';
          bindItem(el, d);
          addId(d.id);
          statusEl.textContent = '已上传：' + d.name + (d.compressed ? '（图片已自动压缩）' : '');
        })
        .catch(function () { uploading--; statusEl.textContent = '上传失败，检查网络或文件大小'; });
    });
  }

  drop.addEventListener('click', function () { input.click(); });
  input.addEventListener('change', function () { uploadFiles(input.files); input.value = ''; });
  ['dragenter','dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('over'); }); });
  ['dragleave','drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('over'); }); });
  drop.addEventListener('drop', function (e) { if (e.dataTransfer.files.length) uploadFiles(e.dataTransfer.files); });

  form.addEventListener('submit', function (e) {
    if (uploading > 0) { e.preventDefault(); alert('附件还在上传，稍等一下再保存'); }
  });
})();
</script>

<?php include __DIR__ . '/../_footer.php'; ?>
