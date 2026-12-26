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
                // 记录实际命中的模板所属主题：资源路由在回退模板时同步回退样式来源
                $rel = str_replace('\\', '/', $file);
                $usedTheme = $theme;
                if (preg_match('#/themes/([A-Za-z0-9_\-]+)/#', $rel, $m)) {
                    $usedTheme = $m[1];
                }
                self::$context = ['tpl' => $tpl, 'data' => $data, 'theme' => $usedTheme];
                $html = self::fetch($file, $data);
                // 首页 HTML 输出钩子：插件可在不修改主题模板的前提下增强首屏
                if ($tpl === 'index' && function_exists('plugin_filter')) {
                    $html = plugin_filter('theme_home_output', $html);
                }
                // 整页输出钩子：SEO / 统计等插件改 head、正文与页脚（所有模板都过一遍）
                if (function_exists('plugin_filter')) {
                    $html = plugin_filter('theme_output', $html);
                }
                // 首页后台数据兜底：硬编码行业模板也能显示后台栏目与最新文章
                $html = ContentFallback::inject($html, $data);
                // 多语言：统一 <html lang> 与 hreflang，让所有主题（含市场模板）一致
                $html = self::normalizeLang($html);
                // 全站 RSS：head 补发现链接；模板未写 helper 时兜底补页脚入口
                $html = RssService::inject($html);
                // 右下角悬浮挂件统一队列，避免多插件互相压盖
                $html = FloatWidget::inject($html);
                return $html;
            }
        }
        throw new \RuntimeException('模板文件不存在：' . $tpl);
    }

    /** 统一 html lang 与 hreflang 备选链接 */
    private static function normalizeLang(string $html): string
    {
        $lang = str_replace('_', '-', current_lang());
        $esc  = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        if (preg_match('#<html\b[^>]*\blang\s*=#i', $html)) {
            $html = preg_replace('#(<html\b[^>]*\blang\s*=\s*)["\'][^"\']*["\']#i', '${1}"' . $esc($lang) . '"', $html, 1) ?? $html;
        } elseif (stripos($html, '<html') !== false) {
            $html = preg_replace('#<html\b#i', '<html lang="' . $esc($lang) . '"', $html, 1) ?? $html;
        }
        $cfg = multilang_config();
        if ($cfg['enabled'] && $cfg['langs'] && stripos($html, 'hreflang=') === false) {
            $links = '';
            foreach (array_merge([$cfg['default']], $cfg['langs']) as $code) {
                $links .= '<link rel="alternate" hreflang="' . $esc($code) . '" href="' . $esc(lang_url($code)) . '">' . "\n";
            }
            $html = preg_replace('#</head>#i', $links . '</head>', $html, 1) ?? $html;
        }
        return $html;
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
