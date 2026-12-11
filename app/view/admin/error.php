<?php
$status  = (int) ($status ?? 500);
$message = (string) ($message ?? '系统开小差了，请稍后再试');
$detail  = (string) ($detail ?? '');
$isAuth  = $status === 401 || $status === 403;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>出错了 - 后台</title>
<style>
  body{margin:0;min-height:100vh;background:#f5f6f8;color:#1f2937;font:14px/1.6 -apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft YaHei",sans-serif;display:flex;align-items:center;justify-content:center;padding:24px}
  .box{width:100%;max-width:620px;background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:34px 36px;box-shadow:0 18px 48px rgba(15,23,42,.08)}
  .code{display:inline-flex;align-items:center;justify-content:center;min-width:54px;height:54px;border-radius:12px;background:#fff1f2;color:#be123c;font-size:24px;font-weight:700;margin-bottom:16px}
  h1{font-size:22px;margin:0 0 10px}
  p{color:#64748b;margin:0 0 20px}
  .detail{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;color:#475569;font-size:13px;word-break:break-all;margin-bottom:22px}
  .actions{display:flex;gap:10px;flex-wrap:wrap}
  .btn{display:inline-block;padding:9px 16px;border-radius:9px;background:#2563eb;color:#fff;text-decoration:none;font-size:13px}
  .btn.ghost{background:#fff;border:1px solid #d1d5db;color:#374151}
  .foot{margin-top:26px;color:#94a3b8;font-size:12px}
</style>
</head>
<body>
  <div class="box">
    <div class="code"><?= $status ?></div>
    <h1><?= $isAuth ? '需要重新登录' : '后台遇到一点问题' ?></h1>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php if ($detail !== ''): ?>
      <div class="detail"><?= htmlspecialchars($detail, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <div class="actions">
      <?php if ($isAuth): ?>
        <a class="btn" href="/admin/login">重新登录</a>
      <?php else: ?>
        <a class="btn" href="/admin">返回后台</a>
        <a class="btn ghost" href="javascript:location.reload()">刷新重试</a>
      <?php endif; ?>
    </div>
    <div class="foot">Modera CMS · 当前请求没有完成，可稍后再试或查看 runtime 日志。</div>
  </div>
</body>
</html>
