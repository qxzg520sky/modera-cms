<?php $pageTitle = $pageTitle ?? 'SEO 概览'; include __DIR__ . '/../../../app/view/admin/_header.php'; ?>
<?php include __DIR__ . '/_style.php'; ?>

<?php if (empty($hookReady)): ?>
<div class="card" style="border-left:4px solid #ef4444;margin-bottom:18px">
  <div class="card-head"><span>⚠️ 当前 CMS 还缺整页输出钩子，前台优化不会生效</span></div>
  <div class="card-body" style="font-size:13px;color:#4b5563;line-height:1.9">
    在 <b>app/service/View.php</b> 的 <code>theme()</code> 方法里，<code>return $html;</code> 之前加两行：<br>
    <div class="seo-code" style="margin-top:8px">self::$context = ['tpl' =&gt; $tpl, 'data' =&gt; $data];<br>$html = plugin_filter('theme_output', $html);</div>
    并在类里声明 <code>public static $context = [];</code>。改完保存，刷新本页即可。
  </div>
</div>
<?php endif; ?>

<div class="seo-score">
  <div class="seo-ring" style="--s:<?= (int) $check['score'] ?>"><i><?= (int) $check['score'] ?></i><span>SEO 评分</span></div>
  <div style="flex:1">
    <div style="font-size:15px;font-weight:600;color:#111827">站点搜索引擎优化状态</div>
    <div style="font-size:13px;color:#6b7280;margin-top:6px">
      站点地址：<span style="color:#111827"><?= e($base !== '' ? $base : '未设置（请在设置里填站点地址）') ?></span>
      · 文章 <?= (int) $stats['articles'] ?> 篇 · 栏目 <?= (int) $stats['cats'] ?> 个 · 单页 <?= (int) $stats['pages'] ?> 个
      · sitemap 分 <?= (int) $sitemap ?> 片
    </div>
  </div>
  <div style="display:flex;gap:8px">
    <form method="post" action="/admin/plugin/seo/cache/clear"><button class="btn btn-sm" type="submit">清前台缓存</button></form>
    <a class="btn btn-sm btn-primary" href="/admin/plugin/seo/check">去体检 →</a>
  </div>
</div>

<div class="seo-grid">
  <div class="seo-stat"><div class="n"><?= (int) $stats['articles'] ?></div><div class="l">已发布文章</div></div>
  <div class="seo-stat"><div class="n"><?= (int) $stats['kw'] ?></div><div class="l">内链关键词</div></div>
  <div class="seo-stat"><div class="n"><?= (int) $stats['today'] ?></div><div class="l">今日已推送（百度）</div></div>
  <div class="seo-stat"><div class="n" style="color:#b45309"><?= (int) $stats['pending'] ?></div><div class="l">待推送地址</div></div>
</div>

<div class="card">
  <div class="card-head"><span>对外入口</span><span class="muted" style="font-weight:400;font-size:12px">可直接拿着这些地址去百度 / 谷歌 / 必应提交</span></div>
  <div class="card-body">
    <div class="seo-links">
      <a class="seo-chip" href="/sitemap.xml" target="_blank">XML 站点地图 <b>/sitemap.xml</b></a>
      <a class="seo-chip" href="/sitemap" target="_blank">站点地图页 <b>/sitemap</b></a>
      <a class="seo-chip" href="/robots.txt" target="_blank">robots.txt</a>
      <?php if (($cfg['indexnow_key'] ?? '') !== ''): ?>
      <a class="seo-chip" href="/<?= e($cfg['indexnow_key']) ?>.txt" target="_blank">IndexNow key</a>
      <?php endif; ?>
    </div>
    <div class="seo-hint">sitemap 按 <?= (int) $cfg['sitemap_size'] ?> 条一片自动分片，文章一多也不会超过 50MB / 5 万条的单文件上限。</div>
  </div>
</div>

<div class="card" style="margin-top:18px">
  <div class="card-head"><span>常见问题（<?= count(array_filter($check['issues'], fn ($i) => $i['count'] > 0)) ?> 项待处理）</span><a href="/admin/plugin/seo/check">全部体检项 →</a></div>
  <div class="card-body">
    <?php foreach ($check['issues'] as $it): if ($it['count'] <= 0) continue; ?>
      <div class="seo-issue">
        <div style="flex:1">
          <div class="t"><?= e($it['label']) ?></div>
          <div class="d"><?= e($it['tip']) ?></div>
        </div>
        <div class="c"><?= (int) $it['count'] ?></div>
        <?php if (!empty($it['fix'])): ?>
        <form method="post" action="/admin/plugin/seo/check/fill">
          <button class="btn btn-sm" type="submit">一键补全</button>
        </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <?php if (!array_filter($check['issues'], fn ($i) => $i['count'] > 0)): ?>
      <div style="padding:10px 0;color:#15803d;font-size:13px">✔ 没发现明显问题，继续保持</div>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-top:18px">
  <div class="card-head"><span>最近推送</span><a href="/admin/plugin/seo/push">推送与日志 →</a></div>
  <div class="card-body" style="padding:0">
    <?php if (!$logs): ?>
      <div style="padding:18px;color:#6b7280;font-size:13px">还没有推送记录。填好百度 token 后去「推送与日志」推一次试试。</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>时间</th><th>引擎</th><th>地址</th><th>结果</th></tr></thead>
        <tbody>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td class="muted"><?= e((string) $l['created_at']) ?></td>
            <td><?= $l['engine'] === 'indexnow' ? 'IndexNow' : '百度' ?></td>
            <td style="max-width:520px;word-break:break-all"><?= e((string) $l['url']) ?></td>
            <td>
              <?php if ((int) $l['status'] === 1): ?>
                <span class="seo-badge ok">成功</span>
              <?php else: ?>
                <span class="seo-badge bad">失败 <?= (int) $l['http_code'] ?></span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
  <div class="card-body" style="border-top:1px solid #eef0f3">
    <form method="post" action="/admin/plugin/seo/push/baidu" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <input type="hidden" name="mode" value="pending">
      <input type="hidden" name="n" value="20">
      <button class="btn btn-sm btn-primary" type="submit">推送最新 20 条到百度</button>
      <span class="muted" style="font-size:12px">今日已推送 <?= (int) $stats['today'] ?> 条，百度单站每天上限一般 5000 条</span>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../../../app/view/admin/_footer.php'; ?>
