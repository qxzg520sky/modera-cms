<?php $pageTitle = $pageTitle ?? '推送与日志'; include __DIR__ . '/../../../app/view/admin/_header.php'; ?>
<?php include __DIR__ . '/_style.php'; ?>
<?php $tokenOk = trim((string) $cfg['baidu_token']) !== ''; ?>
<?php $pushSite = \plugins\seo\service\Seo::host(); ?>
<?php $remain = $remain ?? null; ?>
<?php
$quotaOut = ($remain !== null && (int) $remain <= 0);
$quotaLog = false;
foreach ((array) $logs as $l) {
    if (($l['engine'] ?? '') === 'baidu' && (int) ($l['status'] ?? 1) === 0
        && substr((string) ($l['created_at'] ?? ''), 0, 10) === date('Y-m-d')
        && (stripos((string) $l['message'], 'over quota') !== false || strpos((string) $l['message'], '配额') !== false)) {
        $quotaLog = true;
    }
}
?>

<div class="seo-links">
  <span class="seo-chip">百度 token：<b><?= $tokenOk ? '已配置' : '未配置' ?></b></span>
  <span class="seo-chip">推送站点：<b><?= e($pushSite) ?></b></span>
  <span class="seo-chip">今日成功 <b><?= (int) $today ?></b> 条</span>
  <span class="seo-chip">百度剩余额度：<b><?= $remain === null ? '待查询' : (int) $remain ?></b><?= $remain === null ? '' : ' 条' ?></span>
  <span class="seo-chip">历史成功推送 <b><?= (int) $pushed ?></b> 条</span>
  <span class="seo-chip">待推送 <b><?= count(\plugins\seo\service\Seo::pending(200)) ?></b> 条</span>
</div>

<?php if ($quotaOut || $quotaLog): ?>
  <div class="alert alert-warn" style="margin-bottom:16px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:11px 14px;border-radius:6px;font-size:13px;line-height:1.8">
    <b>今天百度配额已经用完，不是你配错了。</b><br>
    日志里的 <code>over quota</code> 是百度返回的“今日推送额度已满”。token 和 site 都是对的，今天再点多少次都会返回同一句；明天 0 点后额度重置，再推就行。IndexNow 不受这个限制，可以继续推 Bing / Yandex。
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-head"><span>百度普通收录</span><span class="muted" style="font-weight:400;font-size:12px">主动推送，最快几分钟内被抓取</span></div>
  <div class="card-body">
    <div class="seo-code" style="margin-bottom:8px">http://data.zz.baidu.com/urls?site=<?= e($pushSite) ?>&amp;token=<?= e((string) $cfg['baidu_token']) ?></div>
    <div class="seo-hint" style="margin-bottom:14px">百度接口的 <b>site 只填域名</b>，不要带 <code>https://</code>；带协议会直接返回“推送失败”。插件已经自动去掉协议，后台只需要填域名或完整网址都行。<br>如果返回 <code>over quota</code>，是当天免费配额用完，不是配置错误，明天自动恢复。</div>
    <?php if (!$tokenOk): ?>
      <div class="alert alert-warn" style="margin-bottom:14px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:10px 12px;border-radius:6px;font-size:13px">
        还没填百度推送 token，先到「SEO 设置 → 主动推送」里填。
      </div>
    <?php endif; ?>
    <form method="post" action="/admin/plugin/seo/push/baidu" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <input type="hidden" name="mode" value="pending">
      <label style="font-size:12px;color:#4b5563">本次推送</label>
      <input type="number" name="n" min="1" max="200" value="<?= max(1, min(30, (int) $cfg['baidu_daily'])) ?>" style="width:88px">
      <span style="font-size:12px;color:#6b7280">条</span>
      <button class="btn btn-primary" type="submit">推送未推送的地址</button>
      <span class="muted" style="font-size:12px">插件会按 <?= max(1, min(10, (int) $cfg['baidu_daily'])) ?> 条一批提交，额度不够时自动停下，不会整批失败</span>
    </form>

    <form method="post" action="/admin/plugin/seo/push/baidu" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:12px">
      <input type="hidden" name="mode" value="one">
      <label style="font-size:12px;color:#4b5563">单条推送</label>
      <input type="text" name="url" placeholder="/a/45 或完整地址" style="flex:1;min-width:260px">
      <button class="btn" type="submit">推送这一条</button>
    </form>
  </div>
</div>

<div class="card" style="margin-top:18px">
  <div class="card-head"><span>IndexNow（Bing / Yandex）</span><span class="muted" style="font-weight:400;font-size:12px">免登录，key 文件自动对外提供</span></div>
  <div class="card-body">
    <div class="seo-code" style="margin-bottom:12px">key 文件：<?= e(\plugins\seo\service\Seo::base()) ?>/<?= e($cfg['indexnow_key']) ?>.txt</div>
    <form method="post" action="/admin/plugin/seo/push/indexnow" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <label style="font-size:12px;color:#4b5563">推送</label>
      <input type="number" name="n" min="1" max="200" value="30" style="width:88px">
      <span style="font-size:12px;color:#6b7280">条未推送地址</span>
      <button class="btn" type="submit">提交 IndexNow</button>
    </form>
  </div>
</div>

<div class="card" style="margin-top:18px">
  <div class="card-head">
    <span>推送日志（最近 40 条）</span>
    <form method="post" action="/admin/plugin/seo/push/clearlog" onsubmit="return confirm('清空全部推送日志？')" style="display:inline-flex">
      <button class="btn btn-sm btn-danger" type="submit">清空日志</button>
    </form>
  </div>
  <div class="card-body" style="padding:0">
    <?php if (!$logs): ?>
      <div style="padding:18px;color:#6b7280;font-size:13px">还没有记录。</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>时间</th><th>引擎</th><th>地址</th><th>HTTP</th><th>结果</th><th>说明</th></tr></thead>
        <tbody>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td class="muted" style="white-space:nowrap"><?= e((string) $l['created_at']) ?></td>
            <td><?= $l['engine'] === 'indexnow' ? 'IndexNow' : '百度' ?></td>
            <td style="max-width:360px;word-break:break-all"><?= e((string) $l['url']) ?></td>
            <td><?= (int) $l['http_code'] ?></td>
            <td><?php if ((int) $l['status'] === 1): ?><span class="seo-badge ok">成功</span><?php else: ?><span class="seo-badge bad">失败</span><?php endif; ?></td>
            <td class="muted" style="max-width:320px"><?= e((string) $l['message']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-top:18px">
  <div class="card-head"><span>宝塔计划任务（每天自动推）</span></div>
  <div class="card-body">
    <div style="font-size:13px;color:#4b5563;line-height:1.9">
      宝塔面板 → 计划任务 → 访问 URL，周期每天一次，URL 填：
    </div>
    <div class="seo-code" style="margin-top:8px"><?= e(\plugins\seo\service\Seo::base()) ?>/seo/push?key=<?= e($cfg['cron_key']) ?>&amp;n=50</div>
    <div class="seo-hint">engine=indexnow 可改成 IndexNow 推送；返回 OK 后面的数字就是本次推了多少条。</div>
  </div>
</div>

<?php include __DIR__ . '/../../../app/view/admin/_footer.php'; ?>
