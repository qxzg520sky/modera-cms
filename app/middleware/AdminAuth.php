<?php
declare(strict_types=1);

namespace app\middleware;

use app\service\Installer;
use Closure;
use think\Request;

/**
 * 后台登录校验 + 首次安装引导
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $path = trim(str_replace('/index.php', '', $request->pathinfo()), '/');

        // 安装向导（统一走前台 /install）
        if (!Installer::isInstalled()) {
            if (str_starts_with($path, 'admin/install')) {
                return $next($request);
            }
            return redirect('/install');
        }

        // 免登录白名单
        $allow = ['admin/login', 'admin/logout'];
        if (in_array($path, $allow, true)) {
            return $next($request);
        }

        if (!$request->session('admin_id')) {
            // 只有真正的 AJAX / fetch 才返回 JSON；普通表单提交如果也回 JSON，
            // 浏览器会把整页替换成一行 {"code":401...}，这是后台最常见的“报错一行 json”。
            if ($request->isAjax()) {
                return json(['code' => 401, 'msg' => '登录状态已失效，请重新登录'], 401);
            }

            $target = $this->safeAdminTarget($request, $path);
            $url    = '/admin/login?expired=1';
            if ($target !== '') {
                $url .= '&redirect=' . rawurlencode($target);
            }
            return redirect($url);
        }

        return $next($request);
    }

    /** 只接受后台内部地址，避免登录后被跳到站外 */
    private function safeAdminTarget(Request $request, string $path): string
    {
        $current = '/' . ltrim($path, '/');
        if ($request->isGet()) {
            $query = (string) $request->server('QUERY_STRING', '');
            return $query === '' ? $current : $current . '?' . $query;
        }

        $referer = (string) $request->header('referer', '');
        $refPath = (string) parse_url($referer, PHP_URL_PATH);
        $refQuery = (string) parse_url($referer, PHP_URL_QUERY);
        if ($refPath !== '' && preg_match('#^/admin(?:/|$)#', $refPath)) {
            return $refQuery === '' ? $refPath : $refPath . '?' . $refQuery;
        }
        return '';
    }
}
