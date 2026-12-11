<?php
namespace app;

use think\db\exception\DataNotFoundException;
use think\db\exception\ModelNotFoundException;
use think\exception\Handle;
use think\exception\HttpException;
use think\exception\HttpResponseException;
use think\exception\ValidateException;
use think\Response;
use Throwable;

/**
 * 应用异常处理类
 */
class ExceptionHandle extends Handle
{
    /**
     * 不需要记录信息（日志）的异常类列表
     * @var array
     */
    protected $ignoreReport = [
        HttpException::class,
        HttpResponseException::class,
        ModelNotFoundException::class,
        DataNotFoundException::class,
        ValidateException::class,
    ];

    /**
     * 记录异常信息（包括日志或者其它方式记录）
     *
     * @access public
     * @param  Throwable $exception
     * @return void
     */
    public function report(Throwable $exception): void
    {
        // 使用内置的方式记录异常日志
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @access public
     * @param \think\Request   $request
     * @param Throwable $e
     * @return Response
     */
    public function render($request, Throwable $e): Response
    {
        // 重定向、JSON 响应等已经是完整响应，不要再套错误页
        if ($e instanceof HttpResponseException) {
            return $e->getResponse();
        }

        $status = $e instanceof HttpException ? $e->getStatusCode() : 500;
        $path   = '/' . trim((string) $request->pathinfo(), '/');
        $isAdmin = (bool) preg_match('#^/admin(?:/|$)#', $path);
        $accept  = strtolower((string) $request->header('accept', ''));
        $wantsJson = $request->isAjax() || str_contains($accept, 'application/json');

        if ($isAdmin && !$wantsJson) {
            if ($e instanceof ValidateException) {
                $message = (string) $e->getError();
            } elseif ($status === 404) {
                $message = '这个后台页面不存在，可能地址输错了。';
            } elseif ($status === 403) {
                $message = '没有权限访问这个页面。';
            } else {
                $message = $this->app->isDebug() ? $e->getMessage() : '系统开小差了，请稍后再试。';
            }
            $detail = $this->app->isDebug()
                ? get_class($e) . ' @ ' . $e->getFile() . ':' . $e->getLine()
                : '';

            return response($this->adminErrorHtml($status, $message, $detail), $status);
        }

        if ($wantsJson) {
            $message = $e instanceof ValidateException
                ? (string) $e->getError()
                : ($this->app->isDebug() ? $e->getMessage() : '系统开小差了，请稍后再试');
            return json(['code' => $status, 'msg' => $message, 'data' => null], $status);
        }

        return parent::render($request, $e);
    }

    private function adminErrorHtml(int $status, string $message, string $detail = ''): string
    {
        ob_start();
        $status  = $status;
        $message = $message;
        $detail  = $detail;
        include root_path() . 'app/view/admin/error.php';
        return (string) ob_get_clean();
    }
}
