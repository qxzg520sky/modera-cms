<?php
declare(strict_types=1);

namespace app\middleware;

use Closure;
use think\Request;

/**
 * 后台地址尾斜杠兼容：
 * /admin/ -> 301 /admin，/admin/login/ -> 301 /admin/login。
 * 只处理 GET/HEAD，避免 POST 被重定向后丢表单；且只作用于 admin/ 前缀，
 * 不影响 /en/ 等本来就需要尾斜杠的前台路由。
 */
class AdminSlash
{
    public function handle(Request $request, Closure $next)
    {
        $method = strtoupper($request->method());
        if (!in_array($method, ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $path = (string) $request->pathinfo();
        if ($path !== '' && str_starts_with($path, 'admin/') && str_ends_with($path, '/')) {
            $target = '/' . rtrim($path, '/');
            $query = (string) $request->server('QUERY_STRING', '');
            if ($query !== '') {
                // Nginx 兼容模式会把原始路径塞进 s 参数，必须剔除，否则会重定向回带斜杠地址
                parse_str($query, $params);
                unset($params['s']);
                $clean = http_build_query($params);
                if ($clean !== '') {
                    $target .= '?' . $clean;
                }
            }
            return redirect($target, 301);
        }

        return $next($request);
    }
}
