<?php
declare(strict_types=1);

namespace app\service;

/**
 * 极简模板渲染：原生 PHP 模板，零外部依赖，复制即用
 * 后台模板：app/view/admin/xxx.php
 * 前台模板：themes/{主题}/xxx.php（PC） / themes/{主题}/mobile/xxx.php（手机）
 */
class View
{
    /** 当前渲染上下文（模板名 + 模板变量），供插件读取：SEO 等整页钩子要用 */
    public static $context = [];

    public static function admin(string $tpl, array $data = []): string
    {
        return self::fetch(root_path() . 'app/view/admin/' . $tpl . '.php', $data);
    }

    /**
     * 前台主题渲染：自动按设备选模板
     * 手机端先找 themes/{主题}/mobile/{tpl}.php，没写就回落 PC 模板
     */
    public static function theme(string $tpl, array $data = []): string
    {
        $theme = (string) ThemeManager::current();
        $dev   = device_type();
        $data['__device'] = $dev;
        $data['__tpl']    = $tpl;

        // 主题数据钩子：在渲染前给插件一次只改正文数据的机会（SEO 关键词内链只改 $row['content']）
        if (function_exists('plugin_filter')) {
            $data = plugin_filter('theme_data', $data);
            if (!is_array($data)) {
                $data = [];
            }
            $data['__device'] = $dev;
            $data['__tpl']    = $tpl;
        }

        $files = [];
        if ($dev === 'mobile' && setting('mobile_enable', '1') === '1') {
            $files[] = root_path() . 'themes/' . $theme . '/mobile/' . $tpl . '.php';
        }
        $files[] = root_path() . 'themes/' . $theme . '/' . $tpl . '.php';
        $files[] = root_path() . 'themes/default/' . $tpl . '.php';

        foreach ($files as $file) {
            if (is_file($file)) {
                self::$context = ['tpl' => $tpl, 'data' => $data];
                $html = self::fetch($file, $data);
                // 首页 HTML 输出钩子：插件可在不修改主题模板的前提下增强首屏
                if ($tpl === 'index' && function_exists('plugin_filter')) {
                    $html = plugin_filter('theme_home_output', $html);
                }
                // 整页输出钩子：SEO / 统计等插件改 head、正文与页脚（所有模板都过一遍）
                if (function_exists('plugin_filter')) {
                    $html = plugin_filter('theme_output', $html);
                }
                // 全站 RSS：head 补发现链接，页尾右下角补固定订阅按钮（不改任何主题文件）
                $html = RssService::inject($html);
                return $html;
            }
        }
        throw new \RuntimeException('模板文件不存在：' . $tpl);
    }

    public static function fetch(string $file, array $data = []): string
    {
        if (!is_file($file)) {
            throw new \RuntimeException('模板文件不存在：' . $file);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $file;
        return (string) ob_get_clean();
    }
}
