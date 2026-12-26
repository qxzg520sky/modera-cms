<?php
// 后台路由：/admin
use think\facade\Route;
use app\middleware\AdminAuth;

Route::group('admin', function () {

    Route::get('', 'admin.Dashboard/index');

    // 安装 / 登录
    Route::get('install', 'admin.Install/index');
    Route::post('install', 'admin.Install/doInstall');
    Route::get('login', 'admin.Login/index');
    Route::post('login', 'admin.Login/doLogin');
    Route::get('logout', 'admin.Login/logout');

    // 仪表盘
    Route::get('dashboard', 'admin.Dashboard/index');

    // 文章
    Route::get('article', 'admin.Article/index');
    Route::get('article/edit', 'admin.Article/edit');
    Route::get('article/edit/:id', 'admin.Article/edit');
    Route::post('article/save', 'admin.Article/save');
    Route::post('article/delete', 'admin.Article/delete');
    Route::post('article/batch', 'admin.Article/batch');

    // 栏目
    Route::get('category', 'admin.Category/index');
    Route::get('category/edit', 'admin.Category/edit');
    Route::get('category/edit/:id', 'admin.Category/edit');
    Route::post('category/save', 'admin.Category/save');
    Route::post('category/delete', 'admin.Category/delete');

    // 单页
    Route::get('page', 'admin.Page/index');
    Route::get('page/edit', 'admin.Page/edit');
    Route::get('page/edit/:id', 'admin.Page/edit');
    Route::post('page/save', 'admin.Page/save');
    Route::post('page/delete', 'admin.Page/delete');

    // 模板
    Route::get('theme', 'admin.Theme/index');
    Route::get('theme/thumb', 'admin.Theme/thumb');
    Route::get('theme/settings', 'admin.Theme/settings');
    Route::post('theme/settings/save', 'admin.Theme/saveSettings');
    Route::get('theme/files', 'admin.Theme/files');
    Route::get('theme/file', 'admin.Theme/file');
    Route::post('theme/file/save', 'admin.Theme/saveFile');
    Route::post('theme/file/create', 'admin.Theme/createFile');
    Route::post('theme/file/delete', 'admin.Theme/deleteFile');
    Route::post('theme/enable', 'admin.Theme/enable');
    Route::post('theme/uninstall', 'admin.Theme/uninstall');

    // 模块中心（主题 / 插件按需安装）
    Route::get('module', 'admin.Module/index');
    Route::post('module/install', 'admin.Module/install');
    Route::post('module/upload', 'admin.Module/upload');
    Route::post('module/remove', 'admin.Module/remove');
    Route::post('module/uninstall', 'admin.Module/uninstall');

    // 插件
    Route::get('plugin', 'admin.Plugin/index');
    Route::post('plugin/toggle', 'admin.Plugin/toggle');
    Route::post('plugin/uninstall', 'admin.Plugin/uninstall');
    Route::get('plugin/config', 'admin.Plugin/config');
    Route::get('plugin/config/:name', 'admin.Plugin/config');
    Route::post('plugin/save', 'admin.Plugin/save');

    // 评论
    Route::get('comment', 'admin.Comment/index');
    Route::post('comment/action', 'admin.Comment/action');
    Route::post('comment/reply', 'admin.Comment/reply');

    // 媒体库（本地附件 + 外链媒体，供所有编辑器插入）
    Route::get('media', 'admin.Media/index');
    Route::get('media/items', 'admin.Media/items');
    Route::post('media/upload', 'admin.Media/upload');
    Route::post('media/external', 'admin.Media/external');
    Route::post('media/delete', 'admin.Media/delete');
    Route::get('media/doc-categories', 'admin.Media/docCategories');
    Route::post('media/doc-save', 'admin.Media/docSave');
    Route::post('media/doc-unpublish', 'admin.Media/docUnpublish');
    Route::post('media/doc-reindex', 'admin.Media/docReindex');
    Route::get('media/settings', 'admin.Media/settings');

    // 文档库（复用媒体库附件，公开后进入前台资料库并建立 AI 检索索引）
    Route::get('docs', 'admin.Docs/index');
    Route::post('docs/upload', 'admin.Docs/upload');
    Route::post('docs/settings', 'admin.Docs/saveSettings');
    Route::post('docs/publish', 'admin.Docs/publish');
    Route::post('docs/unpublish', 'admin.Docs/unpublish');
    Route::post('docs/reindex', 'admin.Docs/reindex');
    Route::post('docs/rebuild', 'admin.Docs/rebuild');
    Route::post('docs/clear', 'admin.Docs/clear');
    Route::post('docs/category/save', 'admin.Docs/categorySave');
    Route::post('docs/category/delete', 'admin.Docs/categoryDelete');

    // 文章附件（系统统一上传，前端只负责插入）
    Route::post('attachment/upload', 'admin.Attachment/upload');
    Route::post('attachment/delete', 'admin.Attachment/delete');
    Route::get('attachment/list', 'admin.Attachment/list');

    // 编辑器上传（系统统一入口）
    Route::post('upload/image', 'admin.Upload/image');
    Route::post('upload/file', 'admin.Upload/file');
    Route::post('upload', 'admin.Upload/image');

    // 系统设置
    Route::get('setting', 'admin.Setting/index');
    Route::post('setting/save', 'admin.Setting/save');

    // 在线更新（程序核心，支持 GitHub / Gitee 与回滚）
    Route::get('update', 'admin.Update/index');
    Route::post('update/check', 'admin.Update/check');
    Route::post('update/run', 'admin.Update/run');
    Route::post('update/rollback', 'admin.Update/rollback');

    // 管理员
    Route::get('user', 'admin.User/index');
    Route::get('user/edit', 'admin.User/edit');
    Route::get('user/edit/:id', 'admin.User/edit');
    Route::post('user/save', 'admin.User/save');
    Route::post('user/delete', 'admin.User/delete');
})
->middleware(AdminAuth::class)
->pattern(['id' => '\d+', 'name' => '[A-Za-z0-9_\-]+'])
->completeMatch();


