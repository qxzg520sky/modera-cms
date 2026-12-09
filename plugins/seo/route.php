<?php
// SEO 优化插件路由：启用后才加载，停用/卸载后这些地址一律 404
use think\facade\Route;

/* ---------- 前台：站点地图 / robots / 验证文件 / 定时推送 ---------- */
Route::get('sitemap.xml', 'plugins\seo\controller\Front@sitemap')->completeMatch();
Route::get('sitemap', 'plugins\seo\controller\Front@sitemapHtml')->completeMatch();
Route::get('robots.txt', 'plugins\seo\controller\Front@robots')->completeMatch();
Route::get('seo/push', 'plugins\seo\controller\Front@cronPush')->completeMatch();

// 百度 / 谷歌 / 必应 站长验证文件（后台填了验证码才生效）
Route::get('baidu_verify_:code.html', 'plugins\seo\controller\Front@verifyBaidu')
    ->pattern(['code' => '[A-Za-z0-9_\-]+'])->completeMatch();
Route::get('google:code.html', 'plugins\seo\controller\Front@verifyGoogle')
    ->pattern(['code' => '[A-Za-z0-9_\-]+'])->completeMatch();
Route::get('BingSiteAuth.xml', 'plugins\seo\controller\Front@verifyBing')->completeMatch();

// IndexNow 的 key 文件
Route::get(':key.txt', 'plugins\seo\controller\Front@indexNowKey')
    ->pattern(['key' => '[a-f0-9]{16,64}'])->completeMatch();

/* ---------- 后台 ---------- */
Route::group('admin/plugin/seo', function () {
    Route::get('', 'plugins\seo\controller\Admin@index');

    Route::get('setting', 'plugins\seo\controller\Admin@setting');
    Route::post('setting/save', 'plugins\seo\controller\Admin@settingSave');

    Route::get('keyword', 'plugins\seo\controller\Admin@keyword');
    Route::post('keyword/save', 'plugins\seo\controller\Admin@keywordSave');
    Route::post('keyword/delete', 'plugins\seo\controller\Admin@keywordDelete');
    Route::post('keyword/toggle', 'plugins\seo\controller\Admin@keywordToggle');

    Route::get('push', 'plugins\seo\controller\Admin@push');
    Route::post('push/baidu', 'plugins\seo\controller\Admin@pushBaidu');
    Route::post('push/indexnow', 'plugins\seo\controller\Admin@pushIndexNow');
    Route::post('push/clearlog', 'plugins\seo\controller\Admin@clearLog');

    Route::get('check', 'plugins\seo\controller\Admin@check');
    Route::post('check/fill', 'plugins\seo\controller\Admin@fillDesc');

    Route::post('cache/clear', 'plugins\seo\controller\Admin@clearCache');
})->middleware(\app\middleware\AdminAuth::class)->completeMatch();
