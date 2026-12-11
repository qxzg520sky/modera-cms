<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\BaseController;
use app\model\Admin;
use app\service\View;

class Login extends BaseController
{
    public function index()
    {
        $redirect = $this->safeRedirect((string) $this->request->get('redirect', ''));
        if ($this->request->session('admin_id')) {
            return redirect($redirect !== '' ? $redirect : '/admin');
        }
        return View::admin('login', [
            'siteName' => setting('site_name', '企业管理系统'),
            'error'    => '',
            'notice'   => $this->request->get('expired', '') === '1' ? '登录状态已过期，请重新登录后继续。' : '',
            'redirect' => $redirect,
        ]);
    }

    public function doLogin()
    {
        $username = trim((string) $this->request->post('username', ''));
        $password = (string) $this->request->post('password', '');
        $redirect = $this->safeRedirect((string) $this->request->post('redirect', ''));

        if ($username === '' || $password === '') {
            return View::admin('login', ['siteName' => setting('site_name', '企业管理系统'), 'error' => '请输入账号和密码', 'notice' => '', 'redirect' => $redirect]);
        }

        $admin = Admin::where('username', $username)->find();
        if (!$admin || !Admin::checkPassword($password, (string) $admin['password'])) {
            return View::admin('login', ['siteName' => setting('site_name', '企业管理系统'), 'error' => '账号或密码不正确', 'notice' => '', 'redirect' => $redirect]);
        }
        if ((int) $admin['status'] !== 1) {
            return View::admin('login', ['siteName' => setting('site_name', '企业管理系统'), 'error' => '该账号已被禁用', 'notice' => '', 'redirect' => $redirect]);
        }

        $admin->save([
            'last_login_time' => date('Y-m-d H:i:s'),
            'last_login_ip'   => $this->request->ip(),
        ]);

        session('admin_id', (int) $admin['id']);
        session('admin_name', (string) $admin['username']);

        return redirect($redirect !== '' ? $redirect : '/admin');
    }

    /** 只允许跳回后台内部页面，防止 open redirect */
    private function safeRedirect(string $url): string
    {
        $url = trim($url);
        if ($url === '' || preg_match('#^/admin(?:/|$)#', $url) !== 1) {
            return '';
        }
        // 不允许协议、域名和换行混进来
        if (preg_match('/[\r\n]/', $url) || str_contains($url, '//')) {
            return '';
        }
        return $url;
    }

    public function logout()
    {
        session('admin_id', null);
        session('admin_name', null);
        return redirect('/admin/login');
    }
}
