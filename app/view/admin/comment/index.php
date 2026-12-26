<?php $pageTitle = '评论管理'; include __DIR__ . '/../_header.php'; ?>
<style>
.cm-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
.cm-tabs a{display:inline-flex;align-items:center;gap:6px;height:34px;padding:0 14px;border:1px solid #e5e7eb;border-radius:8px;background:#fff;color:#475569;text-decoration:none;font-size:13px}
.cm-tabs a.on{background:#111827;border-color:#111827;color:#fff}
.cm-tabs span{font-size:11px;opacity:.75}
.cm-row{display:grid;grid-template-columns:180px 1fr 150px 90px;gap:14px;padding:14px 16px;border-bottom:1px solid #eef1f5;align-items:start}
.cm-row:last-child{border-bottom:0}
.cm-who b{display:block;font-size:13px;color:#111}
.cm-who small{display:block;color:#98a2b3;font-size:12px;margin-top:2px;word-break:break-all}
.cm-body p{margin:0;font-size:14px;line-height:1.6;color:#374151;white-space:pre-wrap;word-break:break-word}
.cm-body .meta{margin-top:6px;font-size:12px;color:#98a2b3}
.cm-body .parent{display:inline-block;margin-bottom:6px;padding:3px 8px;background:#f1f5f9;border-radius:6px;color:#64748b;font-size:12px}
.cm-status span{display:inline-flex;align-items:center;height:24px;padding:0 8px;border-radius:99px;font-size:12px;font-weight:600}
.cm-status .s0{background:#fff7ed;color:#c2410c}
.cm-status .s1{background:#ecfdf5;color:#047857}
.cm-status .s2{background:#fef2f2;color:#b91c1c}
.cm-act{display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end}
.cm-act button{border:1px solid #e5e7eb;background:#fff;border-radius:7px;height:28px;padding:0 9px;font-size:12px;cursor:pointer;color:#475569}
.cm-act button:hover{border-color:#94a3b8;color:#111}
.cm-act .ok{color:#047857}.cm-act .del{color:#dc2626}
.cm-reply{display:none;grid-column:1/-1;padding:10px 0 0}
.cm-reply.on{display:block}
.cm-reply textarea{width:100%;min-height:72px;border:1px solid #d8dee7;border-radius:8px;padding:8px 10px;font:inherit;outline:none}
.cm-reply .bar{display:flex;gap:8px;justify-content:flex-end;margin-top:8px}
.cm-empty{padding:40px;text-align:center;color:#98a2b3}
@media(max-width:900px){.cm-row{grid-template-columns:1fr}.cm-act{justify-content:flex-start}}
</style>

<div class="card">
  <div class="card-head"><span>评论管理</span><span class="muted" style="font-weight:400;font-size:12px">共 <?= (int) $counts['all'] ?> 条</span></div>
  <div class="card-body">
    <div class="cm-tabs">
      <a class="<?= $status === 'all' ? 'on' : '' ?>" href="/admin/comment">全部 <span><?= (int) $counts['all'] ?></span></a>
      <a class="<?= $status === '0' ? 'on' : '' ?>" href="/admin/comment?status=0">待审核 <span><?= (int) $counts['pending'] ?></span></a>
      <a class="<?= $status === '1' ? 'on' : '' ?>" href="/admin/comment?status=1">已通过 <span><?= (int) $counts['approved'] ?></span></a>
      <a class="<?= $status === '2' ? 'on' : '' ?>" href="/admin/comment?status=2">垃圾 <span><?= (int) $counts['spam'] ?></span></a>
    </div>
    <form method="get" action="/admin/comment" style="display:flex;gap:8px;margin-bottom:14px;max-width:460px">
      <input type="hidden" name="status" value="<?= e($status) ?>">
      <input type="text" name="kw" value="<?= e($kw) ?>" placeholder="搜索昵称或内容" style="flex:1">
      <button class="btn" type="submit">搜索</button>
      <?php if ($kw !== ''): ?><a class="btn" href="/admin/comment">清空</a><?php endif; ?>
    </form>

    <?php if (!$rows): ?>
      <div class="cm-empty">暂无评论</div>
    <?php else: ?>
      <?php foreach ($rows as $c): ?>
        <div class="cm-row">
          <div class="cm-who">
            <b><?= e((string) $c['author']) ?></b><?php if (!empty($c['member_id'])): ?><span style="display:inline-flex;align-items:center;height:19px;padding:0 7px;margin-left:6px;border-radius:5px;background:#e8f1ff;color:#1558b0;font-size:10.5px;font-weight:800">会员</span><?php endif; ?>
            <small><?= e((string) ($c['email'] ?: '未填邮箱')) ?></small>
            <?php if (!empty($c['url'])): ?><small><a href="<?= e((string) $c['url']) ?>" target="_blank" rel="noopener nofollow"><?= e((string) $c['url']) ?></a></small><?php endif; ?>
            <small>IP <?= e((string) $c['ip']) ?></small>
          </div>
          <div class="cm-body">
            <?php if (!empty($c['parent_author'])): ?><span class="parent">回复 @<?= e((string) $c['parent_author']) ?></span><?php endif; ?>
            <p><?= e((string) $c['content']) ?></p>
            <div class="meta">
              <?= e((string) $c['create_time']) ?>
              · 文章：<a href="/<?= e(permalink_prefix('post')) ?>/<?= (int) $c['article_id'] ?>" target="_blank"><?= e((string) $c['article_title']) ?></a>
            </div>
          </div>
          <div class="cm-status">
            <?php if ((int) $c['status'] === 1): ?><span class="s1">已通过</span>
            <?php elseif ((int) $c['status'] === 2): ?><span class="s2">垃圾</span>
            <?php else: ?><span class="s0">待审核</span><?php endif; ?>
          </div>
          <div class="cm-act">
            <?php if ((int) $c['status'] !== 1): ?>
              <form class="inline-form" method="post" action="/admin/comment/action"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="op" value="approve"><button class="ok" type="submit">通过</button></form>
            <?php endif; ?>
            <?php if ((int) $c['status'] !== 0): ?>
              <form class="inline-form" method="post" action="/admin/comment/action"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="op" value="pending"><button type="submit">待审</button></form>
            <?php endif; ?>
            <?php if ((int) $c['status'] !== 2): ?>
              <form class="inline-form" method="post" action="/admin/comment/action"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="op" value="spam"><button type="submit">垃圾</button></form>
            <?php endif; ?>
            <button type="button" class="cm-reply-toggle" data-target="cr-<?= (int) $c['id'] ?>">回复</button>
            <form class="inline-form" method="post" action="/admin/comment/action" onsubmit="return confirm('删除这条评论及其回复？')"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="op" value="delete"><button class="del" type="submit">删除</button></form>
          </div>
          <div class="cm-reply" id="cr-<?= (int) $c['id'] ?>">
            <form method="post" action="/admin/comment/reply">
              <input type="hidden" name="article_id" value="<?= (int) $c['article_id'] ?>">
              <input type="hidden" name="parent_id" value="<?= (int) ($c['parent_id'] ?: $c['id']) ?>">
              <textarea name="content" placeholder="以管理员身份回复 @<?= e((string) $c['author']) ?>"></textarea>
              <div class="bar"><button class="btn btn-primary" type="submit">发布回复</button></div>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
      <div style="padding:14px 16px"><?= $pager ?></div>
    <?php endif; ?>
  </div>
</div>

<script>
document.querySelectorAll('.cm-reply-toggle').forEach(function (b) {
  b.addEventListener('click', function () {
    var el = document.getElementById(b.dataset.target);
    if (el) el.classList.toggle('on');
  });
});
</script>

<?php include __DIR__ . '/../_footer.php'; ?>
