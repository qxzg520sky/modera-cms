<?php
$navPluginGroups = [];
$navPluginGroupNames = [];
$navSoloPluginItems = [];
try {
    foreach (\app\model\Plugin::where('enabled', 1)->select()->toArray() as $navPlugin) {
        $navJsonFile = root_path() . 'plugins/' . $navPlugin['name'] . '/plugin.json';
        if (!is_file($navJsonFile)) {
            continue;
        }
        $navMeta = json_decode((string) file_get_contents($navJsonFile), true) ?: [];
        $navMenuItems = [];
        foreach ((array) ($navMeta['admin_menu'] ?? []) as $navMenuItem) {
            if (!empty($navMenuItem['title']) && !empty($navMenuItem['url'])) {
                $navMenuItems[] = $navMenuItem;
            }
        }
        if (!$navMenuItems) {
            continue;
        }
        // 只有一项的插件不单独占一个分组，收进「插件工具」，避免侧栏被切得太碎
        if (count($navMenuItems) < 2) {
            foreach ($navMenuItems as $navMenuItem) {
                $navSoloPluginItems[] = $navMenuItem;
            }
            continue;
        }
        $navPluginTitle = trim((string) ($navMeta['title'] ?? ''));
        if ($navPluginTitle === '') {
            $navPluginTitle = (string) $navPlugin['name'];
        }
        // 同名插件不合并，避免两组菜单混在一起
        $navPluginGroupName = $navPluginTitle;
        if (isset($navPluginGroupNames[$navPluginGroupName])) {
            $navPluginGroupName .= ' · ' . $navPlugin['name'];
        }
        $navPluginGroupNames[$navPluginGroupName] = true;
        $navPluginGroups[$navPluginGroupName] = $navMenuItems;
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

$navBaseGroups = [
    '概览' => [
        ['key' => 'dashboard', 'title' => '仪表盘', 'url' => '/admin', 'ico' => '◎'],
    ],
    '内容' => [
        ['key' => 'article', 'title' => '文章管理', 'url' => '/admin/article', 'ico' => '📝'],
        ['key' => 'category', 'title' => '栏目管理', 'url' => '/admin/category', 'ico' => '🗂'],
        ['key' => 'page', 'title' => '单页管理', 'url' => '/admin/page', 'ico' => '📄'],
        ['key' => 'media', 'title' => '媒体库', 'url' => '/admin/media', 'ico' => '🖼'],
        ['key' => 'comment', 'title' => '评论管理', 'url' => '/admin/comment', 'ico' => '💬', 'badge' => (function () {
            try {
                \app\service\SchemaService::ensure();
                return (int) \think\facade\Db::name('comment')->where('status', 0)->count();
            } catch (\Throwable $e) {
                return 0;
            }
        })()],
    ],
    '外观' => [
        ['key' => 'theme', 'title' => '模板主题', 'url' => '/admin/theme', 'ico' => '🎨'],
        ['key' => 'theme-settings', 'title' => '模板设置', 'url' => '/admin/theme/settings', 'ico' => '⚙️'],
        ['key' => 'theme-files', 'title' => '模板文件', 'url' => '/admin/theme/files', 'ico' => '📝'],
    ],
    '扩展' => [
        ['key' => 'module', 'title' => '模块中心', 'url' => '/admin/module', 'ico' => '📦'],
        ['key' => 'plugin', 'title' => '插件扩展', 'url' => '/admin/plugin', 'ico' => '🧩'],
    ],
];
$navSystemGroups = [
    '系统' => [
        ['key' => 'setting', 'title' => '系统设置', 'url' => '/admin/setting', 'ico' => '⚙️'],
        ['key' => 'update', 'title' => '在线更新', 'url' => '/admin/update', 'ico' => '🔄'],
        ['key' => 'user', 'title' => '管理员', 'url' => '/admin/user', 'ico' => '👤'],
    ],
];
$navGroups = $navBaseGroups;
foreach ($navPluginGroups as $navPluginGroupName => $navMenuItems) {
    $navRows = [];
    foreach ($navMenuItems as $navMenuItem) {
        $navBadge = function_exists('plugin_badge') ? plugin_badge((string) $navMenuItem['url']) : 0;
        $navRows[] = [
            'key'   => 'plugin-' . md5($navMenuItem['url']),
            'title' => $navMenuItem['title'],
            'url'   => $navMenuItem['url'],
            'ico'   => $navMenuItem['ico'] ?? '›',
            'badge' => $navBadge,
        ];
    }
    $navGroups[$navPluginGroupName] = $navRows;
}
if ($navSoloPluginItems) {
    $navRows = [];
    foreach ($navSoloPluginItems as $navMenuItem) {
        $navBadge = function_exists('plugin_badge') ? plugin_badge((string) $navMenuItem['url']) : 0;
        $navRows[] = [
            'key'   => 'plugin-' . md5($navMenuItem['url']),
            'title' => $navMenuItem['title'],
            'url'   => $navMenuItem['url'],
            'ico'   => $navMenuItem['ico'] ?? '›',
            'badge' => $navBadge,
        ];
    }
    $navPluginGroupNames['插件工具'] = true;
    $navGroups['插件工具'] = $navRows;
}
$navGroups += $navSystemGroups;

// 按当前 URL 做最长前缀匹配，自动高亮对应的菜单项。
// 各控制器写死的 $active 只能保证 /admin/plugin 这种一级页；插件设置页、SEO 子页会高亮错。
$currentPath = '/' . ltrim((string) request()->pathinfo(), '/');
$currentPath = '/' . trim(preg_replace('#/#', '/', $currentPath) ?? $currentPath, '/');
$bestKey     = '';
$bestLen     = -1;
foreach ($navGroups as $navMenuItems) {
    foreach ($navMenuItems as $navMenuItem) {
        $urlPath = (string) parse_url((string) $navMenuItem['url'], PHP_URL_PATH);
        $urlPath = $urlPath === '' ? '/' : rtrim($urlPath, '/');
        if ($urlPath === '') {
            $urlPath = '/';
        }
        $hit = $urlPath === '/admin'
            ? ($currentPath === '/admin' || $currentPath === '/admin/index')
            : ($currentPath === $urlPath || strpos($currentPath, $urlPath . '/') === 0);
        if ($hit && strlen($urlPath) > $bestLen) {
            $bestLen = strlen($urlPath);
            $bestKey = (string) $navMenuItem['key'];
        }
    }
}
if ($bestKey !== '') {
    $active = $bestKey;
}

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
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
    <div class="nav-search-box">
      <div class="nav-search-field">
        <svg class="nav-search-ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.4"></circle><path d="m16 16 4 4"></path></svg>
        <input type="search" id="navSearch" class="nav-search" placeholder="搜索后台菜单" autocomplete="off" aria-label="搜索后台菜单">
        <kbd class="nav-search-kbd" aria-hidden="true">/</kbd>
      </div>
    </div>
    <?php foreach ($navGroups as $navGroupName => $navMenuItems): ?>
      <div class="nav-section" data-nav-section="<?= e($navGroupName) ?>">
        <button type="button" class="nav-group<?= isset($navPluginGroupNames[$navGroupName]) ? ' nav-group-plugin' : '' ?>" data-nav-toggle aria-expanded="true">
          <span><?= e($navGroupName) ?></span>
          <?php if (isset($navPluginGroupNames[$navGroupName])): ?><i class="nav-group-tag">插件</i><?php endif; ?>
          <i class="nav-caret" aria-hidden="true">▾</i>
        </button>
        <div class="nav-group-items">
          <?php foreach ($navMenuItems as $navMenuItem): ?>
            <a class="nav-item <?= $active === $navMenuItem['key'] ? 'active' : '' ?>" href="<?= e($navMenuItem['url']) ?>">
              <span class="ico"><?= $navMenuItem['ico'] ?></span><?= e($navMenuItem['title']) ?>
              <?php $navBadgeCount = (int) ($navMenuItem['badge'] ?? 0); ?>
              <span class="nav-badge" data-badge="<?= e($navMenuItem['url']) ?>" style="margin-left:auto;min-width:18px;height:18px;padding:0 5px;border-radius:99px;background:#ef4444;color:#fff;font-size:11px;line-height:18px;text-align:center;font-weight:600<?= $navBadgeCount > 0 ? '' : ';display:none' ?>"><?= $navBadgeCount > 99 ? '99+' : $navBadgeCount ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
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
