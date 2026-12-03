<?php
$pluginGroups = [];
$pluginGroupNames = [];
$soloPluginItems = [];
try {
    foreach (\app\model\Plugin::where('enabled', 1)->select()->toArray() as $p) {
        $jf = root_path() . 'plugins/' . $p['name'] . '/plugin.json';
        if (!is_file($jf)) {
            continue;
        }
        $meta = json_decode((string) file_get_contents($jf), true) ?: [];
        $items = [];
        foreach ((array) ($meta['admin_menu'] ?? []) as $item) {
            if (!empty($item['title']) && !empty($item['url'])) {
                $items[] = $item;
            }
        }
        if (!$items) {
            continue;
        }
        // 只有一项的插件不单独占一个分组，收进「插件工具」，避免侧栏被切得太碎
        if (count($items) < 2) {
            foreach ($items as $item) {
                $soloPluginItems[] = $item;
            }
            continue;
        }
        $title = trim((string) ($meta['title'] ?? ''));
        if ($title === '') {
            $title = (string) $p['name'];
        }
        // 同名插件不合并，避免两组菜单混在一起
        $groupName = $title;
        if (isset($pluginGroupNames[$groupName])) {
            $groupName .= ' · ' . $p['name'];
        }
        $pluginGroupNames[$groupName] = true;
        $pluginGroups[$groupName] = $items;
    }
} catch (\Throwable $e) {
}

$siteName = setting('site_name', '企业管理系统');
$userName = $admin['nickname'] ?? '';
if ($userName === '') {
    $userName = $admin['username'] ?? '管理员';
}
$active = $active ?? '';
$adminCssFile = root_path() . 'public/static/admin/admin.css';
$adminCssVer  = is_file($adminCssFile) ? (string) filemtime($adminCssFile) : '1';
$adminCssUrl  = '/static/admin/admin.css';
$docRoot      = rtrim(str_replace('\\', '/', (string) ($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
if ($docRoot !== '' && is_file($docRoot . '/public/static/admin/admin.css')) {
    $adminCssUrl = '/public/static/admin/admin.css';
}

$baseGroups = [
    '概览' => [
        ['key' => 'dashboard', 'title' => '仪表盘', 'url' => '/admin', 'ico' => '◎'],
    ],
    '内容' => [
        ['key' => 'article', 'title' => '文章管理', 'url' => '/admin/article', 'ico' => '📝'],
        ['key' => 'category', 'title' => '栏目管理', 'url' => '/admin/category', 'ico' => '🗂'],
        ['key' => 'page', 'title' => '单页管理', 'url' => '/admin/page', 'ico' => '📄'],
    ],
    '外观' => [
        ['key' => 'theme', 'title' => '模板主题', 'url' => '/admin/theme', 'ico' => '🎨'],
    ],
    '扩展' => [
        ['key' => 'module', 'title' => '模块中心', 'url' => '/admin/module', 'ico' => '📦'],
        ['key' => 'plugin', 'title' => '插件扩展', 'url' => '/admin/plugin', 'ico' => '🧩'],
    ],
];
$systemGroups = [
    '系统' => [
        ['key' => 'setting', 'title' => '系统设置', 'url' => '/admin/setting', 'ico' => '⚙️'],
        ['key' => 'update', 'title' => '在线更新', 'url' => '/admin/update', 'ico' => '🔄'],
        ['key' => 'user', 'title' => '管理员', 'url' => '/admin/user', 'ico' => '👤'],
    ],
];
$groups = $baseGroups;
foreach ($pluginGroups as $groupName => $items) {
    $rows = [];
    foreach ($items as $item) {
        $badge = function_exists('plugin_badge') ? plugin_badge((string) $item['url']) : 0;
        $rows[] = [
            'key'   => 'plugin-' . md5($item['url']),
            'title' => $item['title'],
            'url'   => $item['url'],
            'ico'   => $item['ico'] ?? '›',
            'badge' => $badge,
        ];
    }
    $groups[$groupName] = $rows;
}
if ($soloPluginItems) {
    $rows = [];
    foreach ($soloPluginItems as $item) {
        $badge = function_exists('plugin_badge') ? plugin_badge((string) $item['url']) : 0;
        $rows[] = [
            'key'   => 'plugin-' . md5($item['url']),
            'title' => $item['title'],
            'url'   => $item['url'],
            'ico'   => $item['ico'] ?? '›',
            'badge' => $badge,
        ];
    }
    $pluginGroupNames['插件工具'] = true;
    $groups['插件工具'] = $rows;
}
$groups += $systemGroups;

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? '后台') ?> - <?= e($siteName) ?></title>
<link rel="icon" type="image/svg+xml" href="<?= e(function_exists('asset_public_url') ? asset_public_url('favicon.svg') : '/favicon.svg') ?>?v=20261130">
<link rel="alternate icon" href="<?= e(function_exists('asset_public_url') ? asset_public_url('favicon.ico') : '/favicon.ico') ?>?v=20261130">
<link rel="stylesheet" href="<?= e($adminCssUrl) ?>?v=<?= e($adminCssVer) ?>">
</head>
<body>
<aside class="sidebar">
  <div class="brand">
    <h1><?= e($siteName) ?></h1>
    <span>企业管理系统 · 后台</span>
  </div>
  <nav class="nav">
    <?php foreach ($groups as $gName => $items): ?>
      <div class="nav-group<?= isset($pluginGroupNames[$gName]) ? ' nav-group-plugin' : '' ?>">
        <span><?= e($gName) ?></span>
        <?php if (isset($pluginGroupNames[$gName])): ?><i class="nav-group-tag">插件</i><?php endif; ?>
      </div>
      <?php foreach ($items as $item): ?>
        <a class="nav-item <?= $active === $item['key'] ? 'active' : '' ?>" href="<?= e($item['url']) ?>">
          <span class="ico"><?= $item['ico'] ?></span><?= e($item['title']) ?>
          <?php $__b = (int) ($item['badge'] ?? 0); ?>
          <span class="nav-badge" data-badge="<?= e($item['url']) ?>" style="margin-left:auto;min-width:18px;height:18px;padding:0 5px;border-radius:99px;background:#ef4444;color:#fff;font-size:11px;line-height:18px;text-align:center;font-weight:600<?= $__b > 0 ? '' : ';display:none' ?>"><?= $__b > 99 ? '99+' : $__b ?></span>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-foot"><a href="https://modera.webfixer.cn/" target="_blank" rel="noopener">modera-cms</a></div>
</aside>

<div class="main">
  <div class="topbar">
    <h2><?= e($pageTitle ?? '后台') ?></h2>
    <div class="right">
      <a href="/" target="_blank">前台预览 ↗</a>
      <span><?= e($userName) ?></span>
      <a href="/admin/logout" onclick="return confirm('确定退出登录？')">退出</a>
    </div>
  </div>
  <div class="wrap">
    <?php if (!empty($flash)): ?>
      <div class="alert alert-ok"><?= e($flash) ?></div>
    <?php endif; ?>
