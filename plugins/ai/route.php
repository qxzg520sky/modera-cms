<?php
// AI 写作与知识库插件路由。启用插件后自动加载。
use think\facade\Route;

// 后台：工作台、保存配置、测试连接、生成、入库、重建知识库
Route::get('admin/plugin/ai', 'plugins\ai\controller\Admin@index')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/config', 'plugins\ai\controller\Admin@config')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/test', 'plugins\ai\controller\Admin@test')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/generate', 'plugins\ai\controller\Admin@generate')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/save', 'plugins\ai\controller\Admin@save')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/batch-create', 'plugins\ai\controller\Admin@batchCreate')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/batch-next', 'plugins\ai\controller\Admin@batchNext')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/batch-detail', 'plugins\ai\controller\Admin@batchDetail')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/schedule-create', 'plugins\ai\controller\Admin@scheduleCreate')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/schedule-toggle', 'plugins\ai\controller\Admin@scheduleToggle')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/schedule-run', 'plugins\ai\controller\Admin@scheduleRun')
    ->middleware(\app\middleware\AdminAuth::class);
Route::post('admin/plugin/ai/kb-rebuild', 'plugins\ai\controller\Admin@rebuild')
    ->middleware(\app\middleware\AdminAuth::class);

// 前台：问答页、问答接口（不开放前台写稿）
Route::get('ai', 'plugins\ai\controller\Front@index')->completeMatch();
Route::post('ai/ask', 'plugins\ai\controller\Front@ask');
Route::get('ai/schedule/run', 'plugins\ai\controller\Front@cron');
