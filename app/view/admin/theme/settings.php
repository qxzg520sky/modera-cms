<?php $pageTitle = $pageTitle ?? '模板设置'; include __DIR__ . '/../_header.php'; ?>
<style>
.tf-code{width:100%;box-sizing:border-box;font:13px/1.6 Consolas,Monaco,monospace;padding:10px 12px;border:1px solid #d1d5db;border-radius:6px;background:#0f172a;color:#e2e8f0;resize:vertical}
.tf-note{background:#f8fafc;border:1px solid #e5e7eb;border-radius:6px;padding:12px 14px;font-size:13px;color:#4b5563;line-height:1.8}
.tf-img-prev{max-height:64px;max-width:220px;border:1px solid #e5e7eb;border-radius:4px;padding:2px;background:#fff;display:block;margin-top:8px}
</style>

<div class="card">
  <div class="card-head">
    <span><?= e($meta['title'] ?? $name) ?> · 模板设置</span>
    <span class="muted" style="font-weight:400;font-size:12px">themes/<?= e($name) ?> · v<?= e($meta['version'] ?? '') ?></span>
  </div>
  <div class="card-body">
    <div class="tf-note">
      这些字段由模板自己的 <code>theme.json</code> 声明，模板里用 <code>theme_setting('字段名')</code> 读取。
      换模板不会丢当前模板的配置，切回来还是原来的值。
    </div>
  </div>
</div>

<?php if (empty($fields)): ?>
  <div class="card" style="margin-top:16px">
    <div class="card-head"><span>这个模板还没有声明设置项</span></div>
    <div class="card-body">
      <div class="tf-note">
        让模板作者在 <code>theme.json</code> 里加一个 <code>config</code> 数组即可，例如：
      </div>
      <pre class="tf-code" style="margin-top:10px;white-space:pre-wrap">"config": [
  {"name":"logo","label":"站点 Logo","type":"image","default":""},
  {"name":"ad_header","label":"顶部广告代码","type":"code","hint":"支持整段 HTML / JS，原样输出"},
  {"name":"inject_head","label":"head 注入","type":"code"},
  {"name":"footer_text","label":"页脚说明","type":"text","default":""}
]</pre>
      <div class="tf-note" style="margin-top:10px">
        常用类型：<code>text</code>、<code>textarea</code>、<code>code</code>、<code>image</code>、<code>select</code>、<code>switch</code>、<code>number</code>、<code>color</code>。
        <code>image</code> 带后台上传按钮，上传后自动填地址。
      </div>
    </div>
  </div>
<?php else: ?>
<form method="post" action="/admin/theme/settings/save">
  <input type="hidden" name="name" value="<?= e($name) ?>">
  <div class="card" style="margin-top:16px">
    <div class="card-head"><span>可配置项</span><span class="muted" style="font-weight:400;font-size:12px">共 <?= count($fields) ?> 项</span></div>
    <div class="card-body">
      <?php foreach ($fields as $key => $f): ?>
        <?php
          $type = (string) ($f['type'] ?? 'text');
          $val  = (string) ($config[$key] ?? '');
          $hint = (string) ($f['hint'] ?? '');
        ?>
        <div class="form-row">
          <div class="form-item">
            <label><?= e($f['label'] ?? $key) ?> <span class="muted" style="font-weight:400;font-size:12px"><?= e($key) ?></span></label>

            <?php if ($type === 'code' || $type === 'textarea'): ?>
              <textarea class="<?= $type === 'code' ? 'tf-code' : '' ?>" name="config[<?= e($key) ?>]" rows="<?= $type === 'code' ? 6 : max(3, (int) ($f['rows'] ?? 3)) ?>" placeholder="<?= e($f['placeholder'] ?? '') ?>"><?= e($val) ?></textarea>

            <?php elseif ($type === 'image'): ?>
              <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                <input type="text" id="tf-img-<?= e($key) ?>" name="config[<?= e($key) ?>]" value="<?= e($val) ?>" placeholder="/uploads/xxx.png 或 https://..." style="flex:1;min-width:260px">
                <label class="btn btn-sm" style="cursor:pointer;margin:0">上传图片
                  <input type="file" accept="image/*" style="display:none" onchange="tfUpload(this,'<?= e($key) ?>')">
                </label>
              </div>
              <img id="tf-prev-<?= e($key) ?>" class="tf-img-prev" src="<?= e($val) ?>" alt="" style="<?= $val === '' ? 'display:none' : '' ?>">

            <?php elseif ($type === 'select'): ?>
              <select name="config[<?= e($key) ?>]">
                <?php foreach ((array) ($f['options'] ?? []) as $optVal => $optLabel): ?>
                  <option value="<?= e($optVal) ?>" <?= $val === (string) $optVal ? 'selected' : '' ?>><?= e($optLabel) ?></option>
                <?php endforeach; ?>
              </select>

            <?php elseif ($type === 'switch'): ?>
              <input type="hidden" name="config[<?= e($key) ?>]" value="0">
              <label style="display:inline-flex;gap:8px;align-items:center;font-weight:400">
                <input type="checkbox" name="config[<?= e($key) ?>]" value="1" <?= $val === '1' ? 'checked' : '' ?>>
                <span>开启</span>
              </label>

            <?php elseif ($type === 'number'): ?>
              <input type="number" name="config[<?= e($key) ?>]" value="<?= e($val) ?>" placeholder="<?= e($f['default'] ?? '') ?>">

            <?php elseif ($type === 'color'): ?>
              <div style="display:flex;gap:8px;align-items:center">
                <input type="color" name="config[<?= e($key) ?>]" value="<?= e($val !== '' ? $val : '#1f2937') ?>" style="width:52px;height:36px;padding:2px">
                <span class="muted" style="font-size:12px"><?= e($val) ?></span>
              </div>

            <?php else: ?>
              <input type="text" name="config[<?= e($key) ?>]" value="<?= e($val) ?>" placeholder="<?= e($f['default'] ?? '') ?>">
            <?php endif; ?>

            <?php if ($hint !== ''): ?><div class="hint"><?= e($hint) ?></div><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="display:flex;gap:10px;margin-top:14px">
    <button class="btn btn-primary" type="submit">保存模板设置</button>
    <a class="btn" href="/admin/theme">返回模板列表</a>
    <a class="btn" href="/admin/theme/files?name=<?= e($name) ?>">文件管理</a>
  </div>
</form>
<?php endif; ?>

<script>
function tfUpload(input, key) {
  var file = input.files && input.files[0];
  if (!file) return;
  var fd = new FormData();
  fd.append('file', file);
  input.disabled = true;
  fetch('/admin/upload/image', {method: 'POST', body: fd, credentials: 'same-origin'})
    .then(function (r) { return r.json(); })
    .then(function (res) {
      input.disabled = false;
      if (res && res.errno === 0 && res.data && res.data.url) {
        var field = document.getElementById('tf-img-' + key);
        var prev = document.getElementById('tf-prev-' + key);
        field.value = res.data.url;
        if (prev) { prev.src = res.data.url; prev.style.display = 'block'; }
      } else {
        alert('上传失败：' + ((res && res.message) || '未知错误'));
      }
    })
    .catch(function () { input.disabled = false; alert('上传请求失败'); });
}
</script>

<?php include __DIR__ . '/../_footer.php'; ?>
