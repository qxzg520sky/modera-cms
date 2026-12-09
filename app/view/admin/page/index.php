<?php $pageTitle = '单页管理'; include __DIR__ . '/../_header.php'; ?>

<div class="toolbar">
  <span class="muted">单页适合“关于我们 / 联系我们 / 服务条款”等固定页面，前台地址 /<?= e(permalink_prefix('page')) ?>/{slug}</span>
  <a class="btn btn-primary" href="/admin/page/edit">＋ 新建单页</a>
</div>

<div class="card">
  <?php if (empty($rows)): ?>
    <div class="empty">还没有单页</div>
  <?php else: ?>
  <table class="table">
    <thead><tr><th style="width:60px">ID</th><th>标题</th><th style="width:160px">别名</th><th style="width:90px">状态</th><th style="width:150px">更新时间</th><th style="width:140px">操作</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
      <tr>
        <td class="muted"><?= (int) $row['id'] ?></td>
        <td><?= e($row['title']) ?></td>
        <td class="muted"><?= e($row['slug']) ?></td>
        <td><?= ((int) $row['status'] === 1) ? '<span class="badge badge-ok">显示</span>' : '<span class="badge badge-gray">隐藏</span>' ?></td>
        <td class="muted"><?= e($row['update_time'] ?? $row['create_time'] ?? '') ?></td>
        <td class="actions">
          <div class="at-actions">
            <a class="at-act" href="/<?= e(permalink_prefix('page')) ?>/<?= e($row['slug']) ?>" target="_blank" title="预览">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.6-6 9.5-6 9.5 6 9.5 6-3.6 6-9.5 6S2.5 12 2.5 12z" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="2.4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
              <span class="at-act-lbl">预览</span>
            </a>
            <a class="at-act at-act-edit" href="/admin/page/edit/<?= (int) $row['id'] ?>" title="编辑">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l4.2-1L19 8.2 15.8 5 5 15.8z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M13.8 7l3.2 3.2" stroke="currentColor" stroke-width="1.7"/></svg>
              <span class="at-act-lbl">编辑</span>
            </a>
            <form method="post" action="/admin/page/delete" data-confirm="确定删除这个单页？" style="display:inline">
              <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
              <button class="at-act at-act-del" type="submit" title="删除">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14M10 7V5h4v2M8 7l.8 12h6.4L16 7" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M10.5 10.5v5M13.5 10.5v5" stroke="currentColor" stroke-width="1.4"/></svg>
                <span class="at-act-lbl">删除</span>
              </button>
            </form>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../_footer.php'; ?>
