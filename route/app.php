<?php
// 前台路由
use think\facade\Route;

require __DIR__ . '/admin.php';

Route::get('install', 'Install/index');
Route::post('install', 'Install/doInstall');
Route::get('install/done', 'Install/done');

Route::get('/', 'Index/index');

// 永久链接前缀可在「系统设置 → 永久链接」里改（默认 a / c / p）
$plPost = permalink_prefix('post');
$plCat  = permalink_prefix('cat');
$plPage = permalink_prefix('page');

Route::get($plCat . '/:slug', 'Index/lists')->pattern(['slug' => '[\w\-]+']);
Route::get($plPost . '/:key', 'Index/show')->pattern(['key' => '[\w\.\-]+']);
Route::get($plPage . '/:slug', 'Index/page')->pattern(['slug' => '[\w\-]+']);

// 老前缀 301 到新地址：主题里写死的 /a/、/c/、/p/ 链接、站外旧链接都不会 404
if ($plPost !== 'a') {
    Route::get('a/:key', 'Index/legacyPost')->pattern(['key' => '[\w\.\-]+']);
}
if ($plCat !== 'c') {
    Route::get('c/:slug', 'Index/legacyCat')->pattern(['slug' => '[\w\-]+']);
}
if ($plPage !== 'p') {
    Route::get('p/:slug', 'Index/legacyPage')->pattern(['slug' => '[\w\-]+']);
}

Route::get('search', 'Index/search');
Route::get('theme/:file', 'Index/asset')->pattern(['file' => '[\w\.\-\/]+']);
Route::get('static/admin/:file', 'Index/adminAsset');

// 已启用插件的路由（启用即生效）
foreach (\app\service\PluginManager::enabled() as $plugin) {
    $file = root_path() . 'plugins/' . $plugin . '/route.php';
    if (is_file($file)) {
        require $file;
    }
}
