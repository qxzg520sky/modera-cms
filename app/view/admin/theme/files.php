<?php $pageTitle = $pageTitle ?? '模板文件'; include __DIR__ . '/../_header.php'; ?>
<style>
.tf-path{font:12px/1.7 Consolas,Monaco,monospace;color:#475569}
.tf-row:hover{background:#f8fafc}
.tf-dir{color:#6b7280;font-weight:600}
.tf-badge{display:inline-block;font-size:11px;padding:1px 6px;border-radius:4px;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
</style>

<div class="card">
  <div class="card-head">
    <span><?= e($meta['title'] ?? $name) ?> · 模板文件</span>
    <span class="muted" style="font-weight:400;font-size:12px">themes/<?= e($name) ?> · 只能操作本模板目录</span>
  </div>
  <div class="card-body">
    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
      <a class="btn btn-sm" href="/admin/theme">返回模板列表</a>
      <a class="btn btn-sm" href="/admin/theme/settings?name=<?= e($name) ?>">模板设置</a>
      <span class="muted" style="font-size:12px">改完 PHP 会自动做 <code>php -l</code> 语法检查，不通过自动还原。</span>
    </div>
  </div>
</div>

<?php if ($error !== ''): ?>
  <div class="alert alert-warn" style="margin-top:14px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:10px 12px;border-radius:6px;font-size:13px"><?= e($error) ?></div>
<?php endif; ?>

<div class="card" style="margin-top:16px">
  <div class="card-head"><span>新建文件</span><span class="muted" style="font-weight:400;font-size:12px">路径相对 themes/<?= e($name) ?>/</span></div>
  <div class="card-body">
    <form method="post" action="/admin/theme/file/create" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
      <input type="hidden" name="name" value="<?= e($name) ?>">
      <input type="text" name="path" placeholder="例如 mobile/ad.php 或 assets/css/extra.css" style="flex:1;min-width:280px">
      <button class="btn btn-primary" type="submit">新建并编辑</button>
    </form>
  </div>
</div>

<div class="card" style="margin-top:16px">
  <div class="card-head"><span>文件列表</span><span class="muted" style="font-weight:400;font-size:12px">共 <?= count($entries) ?> 项</span></div>
  <div class="card-body" style="padding:0">
    <table class="table">
      <thead><tr><th style="width:70%">路径</th><th style="width:15%">大小</th><th>操作</th></tr></thead>
      <tbody>
      <?php foreach ($entries as $item): ?>
        <tr class="tf-row">
          <td>
            <span class="tf-path" style="padding-left:<?= (int) $item['depth'] * 18 ?>px">
              <?= $item['dir'] ? '📁' : (in_array(strtolower(pathinfo($item['name'], PATHINFO_EXTENSION)), ['php'], true) ? '🐘' : '📄') ?>
              <?php if ($item['dir']): ?>
                <span class="tf-dir"><?= e($item['name']) ?>/</span>
              <?php else: ?>
                <?= e($item['name']) ?>
              <?php endif; ?>
            </span>
          </td>
          <td class="muted" style="font-size:12px"><?= $item['dir'] ? '—' : e(\app\service\ThemeFiles::sizeText((int) $item['size'])) ?></td>
          <td>
            <?php if (!$item['dir'] && $item['editable']): ?>
              <a class="btn btn-sm" href="/admin/theme/file?name=<?= e($name) ?>&path=<?= e(rawurlencode($item['path'])) ?>">编辑</a>
            <?php elseif (!$item['dir']): ?>
              <span class="muted" style="font-size:12px">二进制 / 过大</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../_footer.php'; ?>
