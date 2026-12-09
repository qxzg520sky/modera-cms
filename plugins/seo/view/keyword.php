<?php $pageTitle = $pageTitle ?? '关键词内链'; include __DIR__ . '/../../../app/view/admin/_header.php'; ?>
<?php include __DIR__ . '/_style.php'; ?>

<div class="card">
  <div class="card-head"><span>添加 / 修改关键词</span><span class="muted" style="font-weight:400;font-size:12px">文章正文里出现关键词时，插件自动给第一次出现套上链接</span></div>
  <div class="card-body">
    <div class="seo-links" style="margin-bottom:12px">
      <span class="seo-chip">共 <b><?= count($rows) ?></b> 个</span>
      <span class="seo-chip">启用 <b><?= count(array_filter($rows, fn ($r) => (int) $r['status'] === 1)) ?></b> 个</span>
      <span class="seo-chip">累计点击 <b><?= array_sum(array_map(fn ($r) => (int) $r['hits'], $rows)) ?></b></span>
    </div>
    <form method="post" action="/admin/plugin/seo/keyword/save" class="form-row" style="align-items:flex-end">
      <input type="hidden" name="id" value="0">
      <div class="form-item" style="flex:1 1 180px">
        <label>关键词</label>
        <input type="text" name="keyword" placeholder="比如「婚纱定制」" required maxlength="40">
      </div>
      <div class="form-item" style="flex:2 1 320px">
        <label>跳转地址</label>
        <input type="text" name="url" placeholder="/c/婚纱定制 或 https://…" required>
      </div>
      <div class="form-item" style="flex:0 0 110px">
        <label>状态</label>
        <select name="status"><option value="1">启用</option><option value="0">停用</option></select>
      </div>
      <div class="form-item" style="flex:0 0 auto;margin-bottom:16px">
        <button class="btn btn-primary" type="submit">保存</button>
      </div>
    </form>
    <div class="seo-hint">建议只放精准业务词，泛词（如「我们」「产品」）会到处加链，反而扣分；每篇文章最多加 N 处，可在设置里调。</div>
  </div>
</div>

<div class="card" style="margin-top:18px">
  <div class="card-head"><span>词库</span></div>
  <div class="card-body" style="padding:0">
    <?php if (!$rows): ?>
      <div style="padding:18px;color:#6b7280;font-size:13px">还没有关键词。加几个核心业务词试试，比如「婚纱定制」「苏州婚纱」。</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>关键词</th><th>跳转地址</th><th>状态</th><th>命中</th><th>添加时间</th><th>操作</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td style="font-weight:600"><?= e((string) $r['keyword']) ?></td>
            <td style="max-width:420px;word-break:break-all"><a href="<?= e((string) $r['url']) ?>" target="_blank" style="color:#2563eb"><?= e((string) $r['url']) ?></a></td>
            <td>
              <?php if ((int) $r['status'] === 1): ?><span class="seo-badge ok">启用</span>
              <?php else: ?><span class="seo-badge warn">停用</span><?php endif; ?>
            </td>
            <td><?= (int) $r['hits'] ?></td>
            <td class="muted"><?= e((string) $r['created_at']) ?></td>
            <td class="actions" style="display:flex;gap:6px">
              <button type="button" class="btn btn-sm seo-edit"
                data-id="<?= (int) $r['id'] ?>"
                data-k="<?= e((string) $r['keyword']) ?>"
                data-u="<?= e((string) $r['url']) ?>"
                data-s="<?= (int) $r['status'] ?>">编辑</button>
              <form method="post" action="/admin/plugin/seo/keyword/toggle"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-sm" type="submit"><?= (int) $r['status'] === 1 ? '停用' : '启用' ?></button></form>
              <form method="post" action="/admin/plugin/seo/keyword/delete" onsubmit="return confirm('删除这个关键词？')"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">删除</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<script>
(function () {
  var form = document.querySelector('form[action="/admin/plugin/seo/keyword/save"]');
  document.querySelectorAll('.seo-edit').forEach(function (b) {
    b.addEventListener('click', function () {
      form.id.value = b.dataset.id;
      form.keyword.value = b.dataset.k;
      form.url.value = b.dataset.u;
      form.status.value = b.dataset.s;
      form.scrollIntoView({behavior: 'smooth', block: 'center'});
      form.keyword.focus();
    });
  });
})();
</script>

<?php include __DIR__ . '/../../../app/view/admin/_footer.php'; ?>
