<?php
$pageTitle = '应用市场';
$flash = $msg ?? '';
$marketItems = $items;
include __DIR__ . '/../../../app/view/admin/_header.php';
$marketLabels = ['theme' => '模板主题', 'plugin' => '插件扩展'];
$marketGroups = ['theme' => [], 'plugin' => []];
$updateCount = 0;
foreach ($marketItems as $marketItem) {
    $marketGroups[$marketItem['type']][] = $marketItem;
    if (!empty($marketItem['has_update'])) {
        $updateCount++;
    }
}
?>

<div class="card">
  <div class="card-head">
    <span>Modera 应用市场</span>
    <span class="muted" style="font-weight:400;font-size:12px">按需安装 · 版本比对 · 在线升级</span>
  </div>
  <div class="card-body" style="font-size:13px;color:#374151;line-height:1.9">
    <div>主程序默认只带 <b>default</b> 模板和 <b>example</b> 插件。其余插件和模板都放在独立的下载分支里，需要哪个装哪个；已安装的模块会自动和云端版本比对。</div>
    <?php if ($updateCount > 0): ?>
      <div style="margin-top:10px;padding:10px 12px;border:1px solid #f5d7a8;background:#fffaf2;border-radius:8px;color:#92400e;font-size:13px">
        发现 <b><?= $updateCount ?></b> 个模块有新版本。点卡片里的“升级”即可在线覆盖更新，旧版会自动备份到 <code>runtime/backup/modules/</code>。
      </div>
    <?php endif; ?>
    <div class="muted" style="font-size:12px;margin-top:8px">
      目录：<?= e((string) ($catalog['source'] ?? '—')) ?>
      <?php if (!empty($catalog['updated_at'])): ?> · 更新：<?= e((string) $catalog['updated_at']) ?><?php endif; ?>
      · 共 <?= count($marketItems) ?> 个模块
    </div>
    <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap">
      <a class="btn btn-sm" href="/admin/module">返回模块中心</a>
      <a class="btn btn-sm" href="/admin/plugin/market/refresh">刷新目录</a>
      <a class="btn btn-sm" href="/admin/plugin/config/market">市场设置</a>
    </div>
  </div>
</div>

<?php if ($error): ?>
  <div class="alert alert-err"><?= e($error) ?></div>
<?php endif; ?>

<?php foreach ($marketLabels as $type => $label): ?>
  <div class="card">
    <div class="card-head">
      <span><?= e($label) ?>（<?= count($marketGroups[$type]) ?>）</span>
      <span class="muted" style="font-weight:400;font-size:12px">下载后由应用市场自动解压安装</span>
    </div>
    <div class="card-body">
      <?php if (!$marketGroups[$type]): ?>
        <div class="empty">目录里暂时没有<?= e($label) ?></div>
      <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px">
          <?php foreach ($marketGroups[$type] as $offer): ?>
            <div style="border:1px solid #e5e7eb;border-radius:10px;padding:16px;background:#fff">
              <?php if (!empty($offer['screenshot'])): ?>
                <div style="margin:-16px -16px 14px;aspect-ratio:16/10;overflow:hidden;border-radius:10px 10px 0 0;background:#f3f4f6;border-bottom:1px solid #eef0f3">
                  <img src="<?= e((string) $offer['screenshot']) ?>" alt="<?= e((string) $offer['title']) ?> 预览" loading="lazy"
                    data-name="<?= e((string) $offer['name']) ?>"
                    style="display:block;width:100%;height:100%;object-fit:cover;object-position:top center;transition:transform .35s ease"
                    onerror="var s=this.dataset,d=s.fb||0;if(!s.name){this.parentNode.style.display='none';return}if(d==0){s.fb='1';this.src='https://demo1.modera.webfixer.cn/assets/screens/'+s.name+'/cover-desktop.jpg'}else if(d=='1'){s.fb='2';this.src='https://demo1.modera.webfixer.cn/assets/screens/'+s.name+'/home-desktop.jpg'}else{this.parentNode.style.display='none'}">
                </div>
              <?php endif; ?>
              <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                <strong><?= e((string) $offer['title']) ?></strong>
                <?php if (!empty($offer['core'])): ?>
                  <span class="badge badge-gray">内置</span>
                <?php elseif (!empty($offer['has_update'])): ?>
                  <span class="badge" style="background:#fff4e5;color:#b45309">可升级</span>
                <?php elseif (!empty($offer['enabled'])): ?>
                  <span class="badge badge-ok">已启用</span>
                <?php elseif (!empty($offer['installed'])): ?>
                  <span class="badge badge-ok">已安装</span>
                <?php else: ?>
                  <span class="badge badge-gray">未安装</span>
                <?php endif; ?>
              </div>
              <div class="muted" style="font-size:12px;margin:6px 0">
                <?= e((string) $offer['name']) ?>
                <?php if (!empty($offer['version'])): ?> · 云端 v<?= e((string) $offer['version']) ?><?php endif; ?>
                <?php if (!empty($offer['installed_version'])): ?>
                  · 已装 v<?= e((string) $offer['installed_version']) ?>
                  <?php if (!empty($offer['has_update'])): ?>
                    <span style="color:#b45309;font-weight:600">→ v<?= e((string) $offer['version']) ?></span>
                  <?php endif; ?>
                <?php endif; ?>
                <?php if (!empty($offer['author'])): ?> · <?= e((string) $offer['author']) ?><?php endif; ?>
                <?php if (!empty($offer['size'])): ?> · <?= number_format(((int) $offer['size']) / 1024, 1) ?> KB<?php endif; ?>
              </div>
              <div style="min-height:46px;color:#4b5563;font-size:13px;line-height:1.7">
                <?= e(mb_substr((string) $offer['description'], 0, 120)) ?><?= mb_strlen((string) $offer['description']) > 120 ? '…' : '' ?>
              </div>
              <?php if (!empty($offer['requires'])): ?>
                <div class="muted" style="font-size:12px;margin-top:8px">依赖：<?= e(implode('、', (array) $offer['requires'])) ?></div>
              <?php endif; ?>
              <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
                <?php if (empty($offer['core']) && empty($offer['installed'])): ?>
                  <form method="post" action="/admin/plugin/market/install" style="display:inline">
                    <input type="hidden" name="type" value="<?= e((string) $offer['type']) ?>">
                    <input type="hidden" name="name" value="<?= e((string) $offer['name']) ?>">
                    <input type="hidden" name="enable" value="0">
                    <button class="btn btn-sm btn-primary" type="submit">下载并安装</button>
                  </form>
                  <?php if ($offer['type'] === 'plugin'): ?>
                    <form method="post" action="/admin/plugin/market/install" style="display:inline">
                      <input type="hidden" name="type" value="<?= e((string) $offer['type']) ?>">
                      <input type="hidden" name="name" value="<?= e((string) $offer['name']) ?>">
                      <input type="hidden" name="enable" value="1">
                      <button class="btn btn-sm" type="submit">安装并启用</button>
                    </form>
                  <?php endif; ?>
                <?php elseif (!empty($offer['has_update'])): ?>
                  <form method="post" action="/admin/plugin/market/upgrade" style="display:inline"
                    onsubmit="return confirm('确定把「<?= e((string) $offer['title']) ?>」从 v<?= e((string) $offer['installed_version']) ?> 升级到 v<?= e((string) $offer['version']) ?>？\n\n会先备份旧版到 runtime/backup/modules/，再覆盖当前<?= $offer['type'] === 'theme' ? '模板' : '插件' ?>文件。<?= !empty($offer['enabled']) && $offer['type'] === 'theme' ? '\n\n注意：这是当前启用的模板，升级会立即替换线上文件。' : '' ?>');">
                    <input type="hidden" name="type" value="<?= e((string) $offer['type']) ?>">
                    <input type="hidden" name="name" value="<?= e((string) $offer['name']) ?>">
                    <button class="btn btn-sm btn-primary" type="submit">升级到 v<?= e((string) $offer['version']) ?></button>
                  </form>
                <?php elseif (!empty($offer['installed']) && empty($offer['enabled'])): ?>
                  <span class="muted" style="font-size:12px;line-height:28px">去<?= $offer['type'] === 'theme' ? '模板主题' : '插件扩展' ?>启用</span>
                  <a class="btn btn-sm" href="<?= $offer['type'] === 'theme' ? '/admin/theme' : '/admin/plugin' ?>">去启用</a>
                <?php elseif (!empty($offer['installed']) && !empty($offer['is_latest'])): ?>
                  <span class="muted" style="font-size:12px;line-height:28px">已是最新版本</span>
                <?php endif; ?>
                <a class="btn btn-sm" href="<?= e((string) $offer['url']) ?>" target="_blank" rel="noopener">单独下载</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

<div class="card">
  <div class="card-head"><span>使用说明</span></div>
  <div class="card-body" style="font-size:13px;color:#374151;line-height:1.9">
    <div>· 应用市场是独立插件。主程序默认不带它，需要先到模块中心上传 <code>plugin-market.zip</code> 安装。</div>
    <div>· 安装其他插件时，若有“依赖”，请先安装依赖插件再启用，例如商城依赖会员插件。</div>
    <div>· 模板安装后不会自动切换；确认要启用时，请到“模板主题”里操作。</div>
    <div>· 下载地址和目录地址可在“市场设置”里更换，方便部署自己的私有模块源。</div>
  </div>
</div>

<?php include __DIR__ . '/../../../app/view/admin/_footer.php'; ?>
