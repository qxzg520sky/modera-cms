<?php $pageTitle = '文章管理'; include __DIR__ . '/../_header.php'; ?>
<?php
$stats = $stats ?? ['all' => (int) ($total ?? 0), 'published' => 0, 'draft' => 0, 'top' => 0];
$hasFilter = ($kw !== '' || $catId > 0);
?>
<div class="article-page">

  <div class="at-page-head">
    <div>
      <p class="at-eyebrow">CONTENT / ARTICLES</p>
      <h1>文章列表</h1>
      <p class="at-desc">内容、栏目与发布状态，一屏看清。点标题直接改，不用先找 ID。</p>
    </div>
    <a class="at-publish" href="/admin/article/edit">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      发布文章
    </a>
  </div>

  <div class="at-stats">
    <div class="at-stat">
      <span class="at-stat-ico is-blue"><svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M9 11h7M9 15h7M9 7h4" stroke="currentColor" stroke-width="1.6"/></svg></span>
      <div><b><?= number_format($stats['all']) ?></b><span>全部文章</span></div>
      <i class="at-stat-bar"></i>
    </div>
    <div class="at-stat">
      <span class="at-stat-ico is-green"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M8 12.2l2.6 2.6L16.4 9" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></span>
      <div><b><?= number_format($stats['published']) ?></b><span>已发布</span></div>
      <i class="at-stat-bar is-green"></i>
    </div>
    <div class="at-stat">
      <span class="at-stat-ico is-amber"><svg viewBox="0 0 24 24"><path d="M4 20l4.2-1L19 8.2 15.8 5 5 15.8z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M13.8 7l3.2 3.2" stroke="currentColor" stroke-width="1.6"/></svg></span>
      <div><b><?= number_format($stats['draft']) ?></b><span>草稿</span></div>
      <i class="at-stat-bar is-amber"></i>
    </div>
    <div class="at-stat">
      <span class="at-stat-ico is-violet"><svg viewBox="0 0 24 24"><path d="M12 3l2.4 6.2L21 12l-6.6 2.8L12 21l-2.4-6.2L3 12l6.6-2.8z" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span>
      <div><b><?= number_format($stats['top']) ?></b><span>置顶</span></div>
      <i class="at-stat-bar is-violet"></i>
    </div>
  </div>

  <div class="at-card">
    <div class="at-toolbar">
      <form class="at-filter" method="get" action="/admin/article">
        <label class="at-search">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M15.5 15.5L21 21" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
          <input type="text" name="kw" value="<?= e($kw) ?>" placeholder="搜索标题 / 关键词">
        </label>
        <label class="at-select">
          <select name="cat">
            <option value="0">全部栏目</option>
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int) $c['id'] ?>" <?= $catId === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <button class="at-btn at-btn-filter" type="submit">筛选</button>
        <?php if ($hasFilter): ?><a class="at-reset" href="/admin/article">重置</a><?php endif; ?>
      </form>
      <p class="at-count">共 <b><?= number_format($total) ?></b> 篇<?= $hasFilter ? '（当前筛选）' : '' ?></p>
    </div>

    <form id="atBatchForm" method="post" action="/admin/article/batch">
      <input type="hidden" name="ids" id="atBatchIds" value="">
      <input type="hidden" name="action" id="atBatchAction" value="">
    </form>
    <div class="at-batchbar" id="atBatchBar" hidden>
      <p>已选 <b id="atBatchCount">0</b> 篇</p>
      <div class="at-batch-actions">
        <button type="button" class="at-batch-btn is-pub" data-batch="publish">发布</button>
        <button type="button" class="at-batch-btn is-draft" data-batch="draft">转草稿</button>
        <button type="button" class="at-batch-btn is-top" data-batch="top">置顶</button>
        <button type="button" class="at-batch-btn" data-batch="untop">取消置顶</button>
        <button type="button" class="at-batch-btn is-del" data-batch="delete">删除</button>
      </div>
    </div>

    <?php if (empty($rows)): ?>
      <div class="at-empty">
        <span>∅</span>
        <b>没有找到文章</b>
        <p><?= $hasFilter ? '换个关键词或栏目试试。' : '从第一篇开始，把想说的话写下来。' ?></p>
        <a class="at-btn at-btn-edit" href="/admin/article/edit">写第一篇</a>
      </div>
    <?php else: ?>
    <div class="at-table-wrap">
      <table class="table at-table">
        <thead>
          <tr>
            <th class="at-c-check"><input type="checkbox" class="at-check" id="atCheckAll" aria-label="全选当前页"></th>
            <th class="at-c-cover">封面</th>
            <th>文章</th>
            <th class="at-c-cat">栏目</th>
            <th class="at-c-status">状态</th>
            <th class="at-c-views">浏览</th>
            <th class="at-c-time">更新时间</th>
            <th class="at-c-act">操作</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row):
          $cover = trim((string) ($row['cover'] ?? ''));
          if ($cover !== '' && !preg_match('#^(https?:)?//#i', $cover)) { $cover = '/' . ltrim($cover, '/'); }
          $summary = trim(strip_tags((string) ($row['summary'] ?? '')));
          $ts = strtotime((string) ($row['update_time'] ?? $row['create_time'] ?? 'now'));
          $isPub = (int) $row['status'] === 1;
        ?>
          <tr>
            <td class="at-c-check"><input type="checkbox" class="at-check at-row-check" value="<?= (int) $row['id'] ?>" aria-label="选择《<?= e($row['title']) ?>》"></td>
            <td class="at-c-cover">
              <a class="at-thumb" href="/admin/article/edit/<?= (int) $row['id'] ?>" aria-label="编辑 <?= e($row['title']) ?>">
                <?php if ($cover !== ''): ?>
                  <img src="<?= e($cover) ?>" alt="" loading="lazy" onerror="this.parentNode.classList.add('is-ph');this.remove()">
                <?php endif; ?>
                <span class="at-thumb-ph"><?= e(mb_substr((string) $row['title'], 0, 1)) ?></span>
              </a>
            </td>
            <td class="at-main">
              <div class="at-title">
                <?php if ((int) $row['is_top'] === 1): ?><span class="at-top-flag">置顶</span><?php endif; ?>
                <a href="/admin/article/edit/<?= (int) $row['id'] ?>"><?= e($row['title']) ?></a>
              </div>
              <p class="at-sub">
                <span class="at-id">#<?= (int) $row['id'] ?></span>
                <?php if (!empty($row['slug'])): ?><span class="at-slug">/<?= e($row['slug']) ?></span><?php endif; ?>
                <?php if ($summary !== ''): ?><span class="at-summary"><?= e(mb_substr($summary, 0, 46)) ?></span><?php endif; ?>
              </p>
            </td>
            <td class="at-c-cat"><span class="at-cat"><?= e($row['category_name']) ?></span></td>
            <td class="at-c-status">
              <span class="at-status <?= $isPub ? 'is-pub' : 'is-draft' ?>"><i></i><?= $isPub ? '已发布' : '草稿' ?></span>
            </td>
            <td class="at-c-views"><b><?= number_format((int) ($row['views'] ?? 0)) ?></b></td>
            <td class="at-c-time">
              <b><?= $ts ? date('m-d', $ts) : '—' ?></b>
              <span><?= $ts ? date('Y H:i', $ts) : '' ?></span>
            </td>
            <td class="at-c-act">
              <div class="at-actions">
                <a class="at-act at-act-edit" href="/admin/article/edit/<?= (int) $row['id'] ?>">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l4.2-1L19 8.2 15.8 5 5 15.8z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M13.8 7l3.2 3.2" stroke="currentColor" stroke-width="1.7"/></svg>
                  <span class="at-act-lbl">编辑</span>
                </a>
                <form method="post" action="/admin/article/delete" data-confirm="确定删除《<?= e($row['title']) ?>》？" style="display:inline">
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button type="submit" class="at-act at-act-del">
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
    </div>
    <?= $pager ?>
    <?php endif; ?>
  </div>
</div>

<script>
(function () {
  var boxes = Array.prototype.slice.call(document.querySelectorAll('.at-row-check'));
  var all = document.getElementById('atCheckAll');
  var bar = document.getElementById('atBatchBar');
  var countEl = document.getElementById('atBatchCount');
  var idsInput = document.getElementById('atBatchIds');
  var actionInput = document.getElementById('atBatchAction');
  var form = document.getElementById('atBatchForm');
  if (!boxes.length || !all || !form) return;

  function selected() {
    return boxes.filter(function (b) { return b.checked; }).map(function (b) { return b.value; });
  }
  function sync() {
    var ids = selected();
    countEl.textContent = ids.length;
    bar.hidden = ids.length === 0;
    all.checked = ids.length === boxes.length;
    all.indeterminate = ids.length > 0 && ids.length < boxes.length;
  }

  all.addEventListener('change', function () {
    boxes.forEach(function (b) { b.checked = all.checked; });
    sync();
  });
  boxes.forEach(function (b) { b.addEventListener('change', sync); });

  Array.prototype.forEach.call(document.querySelectorAll('[data-batch]'), function (btn) {
    btn.addEventListener('click', function () {
      var ids = selected();
      if (!ids.length) return;
      var action = btn.getAttribute('data-batch');
      var labels = {publish: '发布', draft: '转为草稿', top: '置顶', untop: '取消置顶', delete: '删除'};
      if (action === 'delete' && !confirm('确定删除选中的 ' + ids.length + ' 篇文章？删除后不可恢复。')) return;
      if (action !== 'delete' && !confirm('确定将选中的 ' + ids.length + ' 篇文章' + labels[action] + '？')) return;
      idsInput.value = ids.join(',');
      actionInput.value = action;
      form.submit();
    });
  });
})();
</script>

<?php include __DIR__ . '/../_footer.php'; ?>
