<?php $pageTitle = $pageTitle ?? '编辑模板文件'; include __DIR__ . '/../_header.php'; ?>
<style>
.tf-editor{width:100%;box-sizing:border-box;height:72vh;min-height:460px;font:13px/1.65 Consolas,Monaco,"Courier New",monospace;padding:14px 16px;border:1px solid #cbd5e1;border-radius:6px;background:#0f172a;color:#e2e8f0;resize:vertical;white-space:pre;tab-size:4}
.tf-meta{font:12px/1.8 Consolas,Monaco,monospace;color:#64748b}
</style>

<div class="card">
  <div class="card-head">
    <span>编辑 · <?= e($editFile['path']) ?></span>
    <span class="muted" style="font-weight:400;font-size:12px">themes/<?= e($name) ?></span>
  </div>
  <div class="card-body">
    <div class="tf-meta">大小 <?= e(\app\service\ThemeFiles::sizeText((int) $editFile['size'])) ?> · <?= $editFile['writable'] ? '可写' : '只读（保存会失败）' ?> · 保存时自动做 PHP 语法检查</div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px">
      <a class="btn btn-sm" href="/admin/theme/files?name=<?= e($name) ?>">返回文件列表</a>
      <a class="btn btn-sm" href="/admin/theme/settings?name=<?= e($name) ?>">模板设置</a>
      <button class="btn btn-sm" type="button" onclick="tfInsertSnippet()">插入 PHP 片段</button>
      <span class="muted" style="font-size:12px">Ctrl+S 保存</span>
    </div>
  </div>
</div>

<form method="post" action="/admin/theme/file/save" id="tfForm" style="margin-top:16px">
  <input type="hidden" name="name" value="<?= e($name) ?>">
  <input type="hidden" name="path" value="<?= e($editFile['path']) ?>">
  <textarea class="tf-editor" name="content" id="tfContent" spellcheck="false" wrap="off"><?= e($editFile['content']) ?></textarea>
  <div style="display:flex;gap:10px;align-items:center;margin-top:12px;flex-wrap:wrap">
    <button class="btn btn-primary" type="submit">保存文件</button>
    <span class="muted" id="tfStat" style="font-size:12px"></span>
  </div>
</form>

<div class="card" style="margin-top:18px;border-color:#fecaca">
  <div class="card-head"><span style="color:#b42318">删除文件</span></div>
  <div class="card-body">
    <form method="post" action="/admin/theme/file/delete" onsubmit="return confirm('确定删除 themes/<?= e($name) ?>/<?= e($editFile['path']) ?>？删除后无法恢复。');">
      <input type="hidden" name="name" value="<?= e($name) ?>">
      <input type="hidden" name="path" value="<?= e($editFile['path']) ?>">
      <button class="btn btn-sm" type="submit" style="color:#b42318;border-color:#f0c9c4">删除这个文件</button>
    </form>
  </div>
</div>

<script>
var ta = document.getElementById('tfContent');
function tfStat() {
  var lines = ta.value.split('\n').length;
  document.getElementById('tfStat').textContent = lines + ' 行 · ' + ta.value.length + ' 字符';
}
ta.addEventListener('input', tfStat);
tfStat();
document.addEventListener('keydown', function (ev) {
  if ((ev.ctrlKey || ev.metaKey) && ev.key === 's') {
    ev.preventDefault();
    document.getElementById('tfForm').submit();
  }
});
function tfInsertSnippet() {
  var snippet = "\n<" + "?php echo theme_setting('ad_header', ''); ?" + ">\n";
  var start = ta.selectionStart;
  ta.value = ta.value.slice(0, start) + snippet + ta.value.slice(ta.selectionEnd);
  ta.selectionStart = ta.selectionEnd = start + snippet.length;
  ta.focus();
  tfStat();
}
</script>

<?php include __DIR__ . '/../_footer.php'; ?>

