<?php
declare(strict_types=1);

namespace app\middleware;

use Closure;
use think\Request;
use think\Response;

/**
 * 后台 POST 跨站请求伪造（CSRF）防护。
 * 每个后台会话持有一枚随机 token，表单以 _csrf_token 提交、fetch 以 X-CSRF-Token 提交。
 * 只作用于 /admin 下的写操作，前台与安装向导不受影响。
 */
class Csrf
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = trim(str_replace('/index.php', '', $request->pathinfo()), '/');
        if (str_starts_with($path, 'admin') && in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
            $token = (string) session('csrf_token');
            if ($token === '') {
                $token = bin2hex(random_bytes(16));
                session('csrf_token', $token);
            }
            $given = (string) $request->post('_csrf_token', '');
            if ($given === '') {
                $given = (string) $request->header('x-csrf-token', '');
            }
            if ($given === '' || !hash_equals($token, $given)) {
                if ($request->isAjax()) {
                    return json(['code' => 403, 'msg' => '表单安全校验失败，请刷新页面后重试'], 403);
                }
                return response('表单安全校验失败，请刷新页面后重试（CSRF Token 无效）', 403);
            }
        }
        return $next($request);
    }
}
