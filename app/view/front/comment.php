<?php
/** 前台评论区（所有主题通用，样式隔离在 .md-comments 内） */
$commentDepth = 0;
$renderComment = function (array $c, int $depth) use (&$renderComment, $replies, $depthMax, $gravatar, $memberMap) {
    $children = $replies[(int) $c['id']] ?? [];
    $isMember = (int) ($c['member_id'] ?? 0) > 0;
    ?>
    <div class="mdc-item" id="comment-<?= (int) $c['id'] ?>" data-id="<?= (int) $c['id'] ?>">
      <div class="mdc-avatar">
        <?php if ($gravatar && !empty($c['email'])): ?>
          <img src="<?= e(\app\service\CommentService::gravatar((string) $c['email'])) ?>" alt="" loading="lazy" referrerpolicy="no-referrer">
        <?php else: ?>
          <span><?= e(mb_substr((string) $c['author'], 0, 1)) ?></span>
        <?php endif; ?>
      </div>
      <div class="mdc-main">
        <div class="mdc-head">
          <b<?= !empty($c['url']) ? ' data-url="' . e($c['url']) . '"' : '' ?>><?= e((string) $c['author']) ?></b>
          <?php if ($isMember): ?><span class="mdc-badge">会员</span><?php endif; ?>
          <time><?= e(date('Y-m-d H:i', strtotime((string) $c['create_time']))) ?></time>
          <?php if ($depth < $depthMax): ?>
            <button type="button" class="mdc-reply-btn" data-parent="<?= (int) $c['id'] ?>" data-name="<?= e((string) $c['author']) ?>">回复</button>
          <?php endif; ?>
        </div>
        <div class="mdc-text"><?= nl2br(e((string) $c['content'])) ?></div>
        <?php if ($children): ?>
          <div class="mdc-children">
            <?php foreach ($children as $child): ?>
              <?php $renderComment($child, $depth + 1); ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php
};
?>
<section class="md-comments" id="comments">
  <style>
    .md-comments{margin:56px auto 0;max-width:860px;padding:0 20px;color:#222;font:15px/1.7 -apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft YaHei",sans-serif}
    .md-comments *{box-sizing:border-box}
    .md-comments h3{margin:0 0 6px;font-size:22px;font-weight:700;color:inherit}
    .md-comments .mdc-sub{color:#8a8f98;font-size:13px;margin-bottom:22px}
    .md-comments .mdc-alert{padding:10px 14px;border-radius:8px;margin:0 0 16px;font-size:14px}
    .md-comments .mdc-alert.ok{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
    .md-comments .mdc-alert.err{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
    .md-comments .mdc-list{margin:0 0 30px}
    .md-comments .mdc-item{display:flex;gap:12px;padding:18px 0;border-top:1px solid #eceff3}
    .md-comments .mdc-item:first-child{border-top:0}
    .md-comments .mdc-avatar{flex:0 0 44px;width:44px;height:44px;border-radius:50%;overflow:hidden;background:#eef2f7}
    .md-comments .mdc-avatar img{width:100%;height:100%;object-fit:cover;display:block}
    .md-comments .mdc-avatar span{display:flex;align-items:center;justify-content:center;width:100%;height:100%;font-weight:700;color:#64748b;background:#e2e8f0}
    .md-comments .mdc-main{flex:1;min-width:0}
    .md-comments .mdc-head{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
    .md-comments .mdc-head b{font-size:14px;color:#111}
    .md-comments .mdc-head b[data-url]{color:#2563eb}
    .md-comments .mdc-head .mdc-badge{display:inline-flex;align-items:center;height:19px;padding:0 7px;border-radius:5px;background:#e8f1ff;color:#1558b0;font-size:10.5px;font-weight:800;letter-spacing:.02em}
    .md-comments .mdc-identity{display:flex;align-items:center;gap:10px;padding:12px 14px;margin:0 0 12px;border:1px solid #dbeafe;border-radius:10px;background:#f8fbff;color:#334155;font-size:13px}
    .md-comments .mdc-identity .ava{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#1558b0,#16a6c9);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:800;flex:none}
    .md-comments .mdc-identity b{color:#0f172a}
    .md-comments .mdc-identity .tag{display:inline-flex;align-items:center;height:19px;padding:0 7px;border-radius:5px;background:#e8f1ff;color:#1558b0;font-size:10.5px;font-weight:800;margin-left:2px}
    .md-comments .mdc-head time{font-size:12px;color:#98a2b3}
    .md-comments .mdc-reply-btn{border:0;background:none;color:#64748b;font-size:12px;cursor:pointer;padding:0}
    .md-comments .mdc-reply-btn:hover{color:#2563eb}
    .md-comments .mdc-text{margin-top:6px;white-space:normal;word-break:break-word;color:#374151;font-size:15px}
    .md-comments .mdc-children{margin-top:12px;padding:10px 14px;background:#f8fafc;border-radius:10px}
    .md-comments .mdc-children .mdc-item{padding:12px 0;border-top:1px dashed #e2e8f0}
    .md-comments .mdc-children .mdc-avatar{flex-basis:34px;width:34px;height:34px}
    .md-comments .mdc-children .mdc-text{font-size:14px}
    .md-comments .mdc-form{border:1px solid #e5e7eb;border-radius:14px;padding:20px;background:#fff}
    .md-comments .mdc-form h4{margin:0 0 14px;font-size:16px}
    .md-comments .mdc-reply-tip{display:none;margin:0 0 12px;padding:8px 12px;background:#eff6ff;color:#1d4ed8;border-radius:8px;font-size:13px}
    .md-comments .mdc-reply-tip.on{display:flex;justify-content:space-between;gap:10px;align-items:center}
    .md-comments .mdc-reply-tip button{border:0;background:none;color:#1d4ed8;cursor:pointer;font-size:12px;text-decoration:underline}
    .md-comments .mdc-row{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:12px}
    .md-comments .mdc-row input{flex:1;min-width:200px;height:40px;border:1px solid #d8dee7;border-radius:8px;padding:0 12px;font:inherit;outline:none;background:#fff}
    .md-comments textarea{width:100%;min-height:120px;border:1px solid #d8dee7;border-radius:8px;padding:10px 12px;font:inherit;outline:none;resize:vertical;background:#fff}
    .md-comments input:focus,.md-comments textarea:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
    .md-comments .mdc-actions{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:12px;flex-wrap:wrap}
    .md-comments .mdc-actions small{color:#98a2b3;font-size:12px}
    .md-comments .mdc-submit{height:40px;padding:0 22px;border:0;border-radius:8px;background:#111827;color:#fff;font-weight:600;cursor:pointer}
    .md-comments .mdc-submit:hover{background:#2563eb}
    .md-comments .mdc-hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
    .md-comments .mdc-empty{padding:20px 0;color:#98a2b3}
    .md-comments .mdc-pager{display:flex;gap:8px;margin-top:18px}
    .md-comments .mdc-pager a{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;border:1px solid #e5e7eb;border-radius:8px;color:#475569;text-decoration:none;font-size:13px}
    .md-comments .mdc-pager a.on{background:#111827;border-color:#111827;color:#fff}
    .md-comments .mdc-closed{padding:18px 20px;border:1px dashed #e5e7eb;border-radius:12px;color:#98a2b3}
    @media(max-width:640px){.md-comments{margin-top:36px;padding:0 14px}.md-comments .mdc-row input{min-width:100%}.md-comments .mdc-form{padding:14px}}
  </style>

  <h3>评论<?= $total > 0 ? '（' . (int) $total . '）' : '' ?></h3>
  <div class="mdc-sub">说点有用的，带广告和链接太多的会先进入审核。</div>

  <?php if ($msg !== ''): ?>
    <div class="mdc-alert <?= $ok === '1' ? 'ok' : 'err' ?>"><?= e($msg) ?></div>
  <?php endif; ?>

  <?php if ($closed): ?>
    <div class="mdc-closed">评论已关闭。</div>
  <?php else: ?>
    <form class="mdc-form" method="post" action="/comment/post">
      <input type="hidden" name="article_id" value="<?= (int) $articleId ?>">
      <input type="hidden" name="parent_id" id="mdc-parent" value="0">
      <div class="mdc-reply-tip" id="mdc-reply-tip">
        <span>正在回复 <b id="mdc-reply-name"></b></span>
        <button type="button" id="mdc-reply-cancel">取消回复</button>
      </div>
      <h4>留下评论</h4>
      <?php if (!empty($member)): $mName = trim((string) (($member['real_name'] ?? '') ?: ($member['username'] ?? '') ?: '会员')); ?>
        <div class="mdc-identity">
          <span class="ava"><?= e(mb_substr($mName, 0, 1)) ?></span>
          <span>以 <b><?= e($mName) ?></b> 的会员身份评论</span>
          <span class="tag">会员</span>
          <a href="/member/center" style="margin-left:auto;color:#1558b0;text-decoration:none;font-size:12px">会员中心</a>
        </div>
      <?php else: ?>
      <div class="mdc-row">
        <input type="text" name="author" maxlength="40" placeholder="昵称（必填）" required>
        <input type="email" name="email" maxlength="120" placeholder="邮箱<?= $needEmail ? '（必填，不公开）' : '（选填，不公开）' ?>" <?= $needEmail ? 'required' : '' ?>>
        <input type="url" name="url" maxlength="200" placeholder="网站<?= $needUrl ? '（必填）' : '（选填）' ?>" <?= $needUrl ? 'required' : '' ?>>
      </div>
      <?php endif; ?>
      <textarea name="content" maxlength="2000" placeholder="写点什么…支持换行，不支持 HTML。" required></textarea>
      <div class="mdc-hp"><label>Website<input type="text" name="website2" tabindex="-1" autocomplete="off"></label></div>
      <div class="mdc-actions">
        <small>提交后按设置可能先审核；同一 IP 有发评间隔。</small>
        <button type="submit" class="mdc-submit">发表评论</button>
      </div>
    </form>
  <?php endif; ?>

  <div class="mdc-list" style="margin-top:26px">
    <?php if (!$roots): ?>
      <div class="mdc-empty">还没有评论，来做第一个。</div>
    <?php else: ?>
      <?php foreach ($roots as $c): ?>
        <?php $renderComment($c, 1); ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <?php
    $pages = (int) ceil($total / max(1, $size));
    if ($pages > 1):
      $base = strtok((string) request()->url(), '?');
  ?>
    <div class="mdc-pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="<?= $i === (int) $page ? 'on' : '' ?>" href="<?= e($base . '?cpage=' . $i) ?>#comments"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>

  <script>
  (function(){
    var form=document.querySelector('.md-comments .mdc-form'); if(!form) return;
    var parent=document.getElementById('mdc-parent'), tip=document.getElementById('mdc-reply-tip'), nm=document.getElementById('mdc-reply-name');
    document.querySelectorAll('.md-comments .mdc-reply-btn').forEach(function(btn){
      btn.addEventListener('click',function(){
        parent.value=btn.dataset.parent; nm.textContent=btn.dataset.name||''; tip.classList.add('on');
        form.scrollIntoView({behavior:'smooth',block:'center'});
        form.querySelector('textarea').focus();
      });
    });
    var cancel=document.getElementById('mdc-reply-cancel');
    if(cancel) cancel.addEventListener('click',function(){parent.value='0';tip.classList.remove('on');});
    document.querySelectorAll('.md-comments .mdc-head b[data-url]').forEach(function(b){
      b.addEventListener('click',function(){window.open(b.dataset.url,'_blank','noopener');});
      b.style.cursor='pointer';
    });
  })();
  </script>
</section>
