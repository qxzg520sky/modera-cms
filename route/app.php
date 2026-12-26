<?php
// 前台路由
use think\facade\Route;

require __DIR__ . '/admin.php';

Route::get('install', 'Install/index');
Route::post('install', 'Install/doInstall');
Route::get('install/done', 'Install/done');

Route::get('/', 'Index/index');

// RSS 2.0：多个常见地址都指向同一份订阅源
Route::get('feed', 'Index/feed');
Route::get('feed.xml', 'Index/feed');
Route::get('rss', 'Index/feed');
Route::get('rss.xml', 'Index/feed');

// 专题页同源接口：直播 / 壁纸 / 影视。
// 旧主题写的是 /webnotes/api，新版统一走 /api/webnotes，这里两个地址都保留。
if (is_file(root_path() . 'app/controller/Api.php')) {
    Route::get('api/webnotes', 'Api/webnotes');
    Route::get('webnotes/api', 'Api/webnotes');
}

// 永久链接前缀可在「系统设置 → 永久链接」里改（默认 a / c / p）
$plPost = permalink_prefix('post');
$plCat  = permalink_prefix('cat');
$plPage = permalink_prefix('page');

Route::get($plCat . '/:slug', 'Index/lists')->pattern(['slug' => '[\w\-]+']);
Route::get($plPost . '/:key', 'Index/show')->pattern(['key' => '[\w\.\-]+']);
Route::get($plPage . '/:slug', 'Index/page')->pattern(['slug' => '[\w\-]+']);

// 选了自定义模板的单页，额外给一个 /movie.html 这样的独立地址（和 /p/movie 同一篇内容）
try {
    $pageSlugs = \think\facade\Db::name('page')->where('status', 1)
        ->whereNotIn('template', ['', 'page'])->column('slug');
    $reserved  = ['admin', 'theme', 'static', 'search', 'install', 'upload', 'uploads', 'api',
                  'sitemap', 'robots', 'feed', 'rss', 'runtime', 'plugins', 'mobile', 'index', 'docs'];
    foreach ((array) $pageSlugs as $pageSlug) {
        $pageSlug = trim((string) $pageSlug);
        if ($pageSlug === '' || in_array(strtolower($pageSlug), $reserved, true)
            || !preg_match('/^[a-z0-9][a-z0-9\-_]*$/i', $pageSlug)) {
            continue;
        }
        // 同时注册 /movie 与 /movie.html：TP 路由会先去掉 .html 后缀再匹配
        Route::get($pageSlug, 'Index/pageAlias');
        Route::get($pageSlug . '.html', 'Index/pageAlias');
    }
} catch (\Throwable $e) {
    // 还没装库 / 查询失败时不注册，不影响其它路由
}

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

// 文档库：列表 / 详情 / 下载 / 文件内嵌 / 定时索引入口
// 兼容单数 /doc，统一 301 到 /docs，避免旧链接或手输地址 404
Route::get('doc/:slug', function ($slug) {
    return redirect('/docs/' . rawurlencode((string) $slug), 301);
})->pattern(['slug' => '[A-Za-z0-9\-_]+']);
Route::get('doc', function () {
    return redirect('/docs', 301);
});
// 具体路由必须排在 /docs 前面，否则 /docs 会先吃掉 /docs/xxx 这种两段地址
Route::get('docs/refresh', 'Docs/refresh');
Route::get('docs/download/:id', 'Docs/download')->pattern(['id' => '\d+']);
Route::get('docs/file/:id', 'Docs/file')->pattern(['id' => '\d+']);
Route::get('docs/:slug', 'Docs/show')->pattern(['slug' => '[A-Za-z0-9\-_]+']);
Route::get('docs', 'Docs/index');

Route::post('comment/post', 'Comment/post');
Route::get('theme/:file', 'Index/asset')->pattern(['file' => '[\w\.\-\/]+']);
// 上传文件兜底：站点根不在 public 时 /uploads 走 PHP
Route::get('uploads/:file', 'Index/uploadsAsset')->pattern(['file' => '[\w\.\-\/]+']);
Route::get('static/admin/:file', 'Index/adminAsset')->pattern(['file' => '[A-Za-z0-9_\-\.]+']);
// 站点根目录不在 public 时的兜底：编辑器静态资源由 PHP 输出（public/static 下真实存在）
Route::get('static/editor/:dir/:file', 'Index/editorAsset')
    ->pattern(['dir' => 'wangeditor|vendor', 'file' => '[A-Za-z0-9_\-\.]+']);

// 已启用插件的路由（启用即生效）
foreach (\app\service\PluginManager::enabled() as $plugin) {
    $file = root_path() . 'plugins/' . $plugin . '/route.php';
    if (is_file($file)) {
        require $file;
    }
}
