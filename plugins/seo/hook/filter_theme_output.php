<?php
/**
 * 主题整页输出钩子：SEO 插件接管 head 标签、图片 alt、面包屑、相关阅读与关键词内链。
 * 主题没装插件时此文件不会被加载；插件停用后前台与原生一致。
 */

// 只处理 HTML 页面，静态资源 / JSON 一律放过
$value = (string) $value;
if ($value === '' || stripos($value, '<head') === false) {
    return $value;
}

try {
    $ctx = [];
    if (class_exists('\app\service\View') && isset(\app\service\View::$context)) {
        $ctx = (array) \app\service\View::$context;
    }
    $out = \plugins\seo\service\Seo::apply($value, $ctx);
    return $out !== '' ? $out : $value;
} catch (\Throwable $e) {
    return $value;
}
