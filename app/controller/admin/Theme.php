<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\service\ThemeFiles;
use app\service\ThemeManager;

class Theme extends Base
{
    public function index()
    {
        $list = ThemeManager::scan();
        // 缩略图改为按需生成：列表首屏只输出地址，由浏览器 lazy 加载时逐个请求并缓存，
        // 避免一次打开后台就要同步生成 50 张 WebP 导致首屏 4~5 秒。
        // URL 必须带截图版本（mtime），否则主题换了 screenshot.png 后浏览器会继续用旧缓存图。
        foreach ($list as &$item) {
            $name = (string) $item['name'];
            $ver = ThemeManager::shotStamp($name);
            if ($ver === '' && !empty($item['version'])) {
                $ver = rawurlencode((string) $item['version']);
            }
            $item['thumb'] = '/admin/theme/thumb?name=' . rawurlencode($name) . ($ver !== '' ? '&v=' . $ver : '');
        }
        unset($item);
        return $this->view('theme/index', [
            'active'    => 'theme',
            'pageTitle' => '模板主题',
            'list'      => $list,
            'current'   => ThemeManager::current(),
        ]);
    }

    /** 按需生成并输出单个主题的 WebP 缩略图 */
    public function thumb()
    {
        $name = trim((string) $this->request->get('name', ''));
        $url  = ThemeManager::thumbnail($name);
        if ($url === '') {
            return response('', 404);
        }
        $file = root_path() . 'public/uploads/theme-thumbs/' . basename($url);
        if (!is_file($file)) {
            return response('', 404);
        }
        return response((string) file_get_contents($file), 200, [
            'Content-Type'  => 'image/webp',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /** 模板自定义设置：字段来自 theme.json 的 config 数组 */
    public function settings()
    {
        $name = trim((string) $this->request->get('name', ''));
        if ($name === '') {
            $name = ThemeManager::current();
        }
        $meta = ThemeManager::meta($name);
        if (!$meta) {
            return $this->back('/admin/theme', '模板不存在');
        }
        return $this->view('theme/settings', [
            'active'    => 'theme-settings',
            'pageTitle' => '模板设置 · ' . ($meta['title'] ?? $name),
            'name'      => $name,
            'meta'      => $meta,
            'fields'    => ThemeManager::configFields($name),
            'config'    => ThemeManager::config($name),
        ]);
    }

    public function saveSettings()
    {
        $name = trim((string) $this->request->post('name', ''));
        $input = (array) $this->request->post('config', []);
        [$ok, $msg] = ThemeManager::saveConfig($name, $input);
        return $this->back('/admin/theme/settings?name=' . rawurlencode($name), $ok ? $msg : '保存失败：' . $msg);
    }

    /** 模板文件列表 */
    public function files()
    {
        $name = trim((string) $this->request->get('name', ''));
        if ($name === '') {
            $name = ThemeManager::current();
        }
        $meta = ThemeManager::meta($name);
        if (!$meta) {
            return $this->back('/admin/theme', '模板不存在');
        }
        $entries = [];
        $error = '';
        try {
            $entries = ThemeFiles::listFlat($name);
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }
        return $this->view('theme/files', [
            'active'    => 'theme-files',
            'pageTitle' => '模板文件 · ' . ($meta['title'] ?? $name),
            'name'      => $name,
            'meta'      => $meta,
            'entries'   => $entries,
            'error'     => $error,
        ]);
    }

    /** 在线编辑单个文件 */
    public function file()
    {
        $name = trim((string) $this->request->get('name', ''));
        $path = (string) $this->request->get('path', '');
        if ($name === '' || $path === '') {
            return $this->back('/admin/theme/files?name=' . rawurlencode($name), '缺少模板名或文件路径');
        }
        $meta = ThemeManager::meta($name);
        if (!$meta) {
            return $this->back('/admin/theme', '模板不存在');
        }
        try {
            $file = ThemeFiles::read($name, $path);
        } catch (\Throwable $e) {
            return $this->back('/admin/theme/files?name=' . rawurlencode($name), $e->getMessage());
        }
        return $this->view('theme/file', [
            'active'    => 'theme-files',
            'pageTitle' => '编辑 · ' . $file['path'],
            'name'      => $name,
            'meta'      => $meta,
            'editFile'  => $file,
        ]);
    }

    public function saveFile()
    {
        $name = trim((string) $this->request->post('name', ''));
        $path = (string) $this->request->post('path', '');
        $content = (string) $this->request->post('content', '');
        try {
            ThemeFiles::save($name, $path, $content);
        } catch (\Throwable $e) {
            return $this->back('/admin/theme/file?name=' . rawurlencode($name) . '&path=' . rawurlencode($path), '保存失败：' . $e->getMessage());
        }
        return $this->back('/admin/theme/file?name=' . rawurlencode($name) . '&path=' . rawurlencode($path), '已保存：' . $path);
    }

    public function createFile()
    {
        $name = trim((string) $this->request->post('name', ''));
        $path = (string) $this->request->post('path', '');
        try {
            ThemeFiles::create($name, $path, '');
        } catch (\Throwable $e) {
            return $this->back('/admin/theme/files?name=' . rawurlencode($name), '新建失败：' . $e->getMessage());
        }
        return $this->back('/admin/theme/file?name=' . rawurlencode($name) . '&path=' . rawurlencode($path), '已新建：' . $path);
    }

    public function deleteFile()
    {
        $name = trim((string) $this->request->post('name', ''));
        $path = (string) $this->request->post('path', '');
        try {
            ThemeFiles::delete($name, $path);
        } catch (\Throwable $e) {
            return $this->back('/admin/theme/files?name=' . rawurlencode($name), '删除失败：' . $e->getMessage());
        }
        return $this->back('/admin/theme/files?name=' . rawurlencode($name), '已删除：' . $path);
    }

    public function enable()
    {
        $name = trim((string) $this->request->post('name', ''));
        if ($name === '' || !ThemeManager::enable($name)) {
            return $this->back('/admin/theme', '模板不存在或启用失败');
        }
        return $this->back('/admin/theme', '已切换到模板：' . $name);
    }

    public function uninstall()
    {
        $name = trim((string) $this->request->post('name', ''));
        [$ok, $msg] = ThemeManager::uninstall($name);
        return $this->back('/admin/theme', $ok ? $msg : '卸载失败：' . $msg);
    }
}

