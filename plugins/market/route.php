<?php
// 应用市场插件路由：启用插件后自动加载
use think\facade\Route;

Route::get('admin/plugin/market', 'plugins\market\controller\Admin@index')
    ->middleware(\app\middleware\AdminAuth::class);

Route::post('admin/plugin/market/install', 'plugins\market\controller\Admin@install')
    ->middleware(\app\middleware\AdminAuth::class);

Route::post('admin/plugin/market/upgrade', 'plugins\market\controller\Admin@upgrade')
    ->middleware(\app\middleware\AdminAuth::class);

// 模板缩略图：无需登录，浏览器直接读本地打包图
Route::get('market/thumb/<name>', 'plugins\\market\\controller\\Admin@thumb');

Route::get('admin/plugin/market/refresh', 'plugins\market\controller\Admin@refresh')
    ->middleware(\app\middleware\AdminAuth::class);
