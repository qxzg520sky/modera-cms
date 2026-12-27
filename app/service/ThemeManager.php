<?php
declare(strict_types=1);

namespace app\service;

use app\model\Theme;
use think\facade\Db;

/**
 * 模板（主题）管理：themes/{name}/theme.json
 */
class ThemeManager
{
    /** 当前启用主题 */
    public static function current(): string
    {
        static $theme = null;
        if ($theme !== null) {
            return $theme;
        }
        $theme = (string) \app\model\Setting::getValue('theme', 'default');
        if (!is_dir(root_path() . 'themes/' . $theme)) {
            $theme = 'default';
        }
        return $theme;
    }

    /** 扫描 themes 目录并同步到数据库（单个主题异常不影响其他主题） */
    public static function scan(): array
    {
        $dir  = root_path() . 'themes';
        $list = [];
        foreach (glob($dir . '/*', GLOB_ONLYDIR) as $path) {
            $name = basename($path);
            // 跳过手工备份目录（chaoxi.bak-20261227 之类），它们带着同一份 theme.json，
            // 不排除就会被当成第二个主题列出来，而且名字带点还删不掉
            if (PluginManager::isBackupDir($name)) {
                continue;
            }
            $json = $path . '/theme.json';
            try {
                $meta = is_file($json) ? (json_decode((string) file_get_contents($json), true) ?: []) : [];
                $shot = '';
                if (is_file($path . '/screenshot.png')) {
                    $shot = 'themes/' . $name . '/screenshot.png';
                } elseif (!empty($meta['screenshot']) && is_file($path . '/' . $meta['screenshot'])) {
                    $shot = 'themes/' . $name . '/' . ltrim((string) $meta['screenshot'], '/');
                }
                $row  = [
                    'name'        => $name,
                    'title'       => (string) ($meta['title'] ?? $name),
                    'version'     => (string) ($meta['version'] ?? '1.0'),
                    'author'      => (string) ($meta['author'] ?? ''),
                    'description' => (string) ($meta['description'] ?? ''),
                    'screenshot'  => $shot,
                ];
                $exists = Db::name('theme')->where('name', $name)->find();
                try {
                    if ($exists) {
                        Db::name('theme')->where('name', $name)->update($row);
                    } else {
                        Db::name('theme')->insert($row);
                    }
                } catch (\Throwable $e) {
                    $msg = $e->getMessage();
                    if (stripos($msg, '1406') === false && stripos($msg, 'too long') === false) {
                        throw $e;
                    }
                    $row['description'] = function_exists('mb_substr')
                        ? mb_substr($row['description'], 0, 480)
                        : substr($row['description'], 0, 1920);
                    if ($exists) {
                        Db::name('theme')->where('name', $name)->update($row);
                    } else {
                        Db::name('theme')->insert($row);
                    }
                }
                $row['enabled'] = ((string) \app\model\Setting::getValue('theme', 'default') === $name) ? 1 : 0;
                $list[] = $row;
            } catch (\Throwable $e) {
                continue;
            }
        }
        return $list;
    }

    /**
     * 生成后台列表用的轻量缩略图（480×300 WebP，顶部裁切）。
     * 返回 public 下的访问路径；无原图或 GD 不可用时返回空字符串。
     */
    /**
     * 主题截图版本号。用内容哈希而不是 filemtime，避免换图时保留了旧时间戳
     * （解压 / cp -p 都会带走 mtime）导致缩略图和浏览器缓存都不刷新。
     */
    public static function shotStamp(string $name): string
    {
        static $cache = [];
        if (isset($cache[$name])) {
            return $cache[$name];
        }
        if (!preg_match('/^[A-Za-z0-9_\-]{2,40}$/', $name)) {
            return '';
        }
        $file = root_path() . 'themes/' . $name . '/screenshot.png';
        if (!is_file($file)) {
            return '';
        }
        $hash = @md5_file($file);
        return $cache[$name] = ($hash !== false ? substr($hash, 0, 10) : (string) filemtime($file));
    }

    public static function thumbnail(string $name, int $width = 480, int $height = 300): string
    {
        if (!preg_match('/^[A-Za-z0-9_\-]{2,40}$/', $name)) {
            return '';
        }
        $srcFile = root_path() . 'themes/' . $name . '/screenshot.png';
        if (!is_file($srcFile)) {
            return '';
        }
        $dir = root_path() . 'public/uploads/theme-thumbs';
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return '';
        }
        $stamp = self::shotStamp($name);
        if ($stamp === '') {
            $stamp = (string) filemtime($srcFile);
        }
        $file  = $dir . '/' . $name . '-' . $stamp . '-' . $width . 'x' . $height . '.webp';
        if (is_file($file) && filesize($file) > 0) {
            return '/uploads/theme-thumbs/' . basename($file);
        }
        if (!function_exists('imagecreatefromstring') || !function_exists('imagewebp')) {
            return '';
        }
        $raw = @file_get_contents($srcFile);
        if ($raw === false) {
            return '';
        }
        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return '';
        }
        $sw = imagesx($src);
        $sh = imagesy($src);
        // 顶部对齐裁切，优先保留页头与首屏
        $cropH = (int) min($sh, max(1, (int) round($sw * $height / $width)));
        $dst = imagecreatetruecolor($width, $height);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 248, 250, 252));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $height, $sw, $cropH);
        $ok = imagewebp($dst, $file, 82);
        imagedestroy($dst);
        imagedestroy($src);
        if (!$ok || !is_file($file)) {
            @unlink($file);
            return '';
        }
        // 清理同一主题的旧版本缩略图
        foreach (glob($dir . '/' . $name . '-*.webp') ?: [] as $old) {
            if ($old !== $file) {
                @unlink($old);
            }
        }
        return '/uploads/theme-thumbs/' . basename($file);
    }

    /** 启用主题 */
    public static function enable(string $name): bool
    {
        if (!is_dir(root_path() . 'themes/' . $name)) {
            return false;
        }
        \app\model\Setting::saveMany(['theme' => $name]);
        Db::name('theme')->where('enabled', 1)->update(['enabled' => 0]);
        Db::name('theme')->where('name', $name)->update(['enabled' => 1]);
        return true;
    }

    /** 读取主题元数据 */
    public static function meta(string $name): array
    {
        if (!preg_match('/^[A-Za-z0-9_\-]{2,40}$/', $name)) {
            return [];
        }
        $file = root_path() . 'themes/' . $name . '/theme.json';
        if (!is_file($file)) {
            return [];
        }
        return json_decode((string) file_get_contents($file), true) ?: [];
    }

    /** 主题声明了哪些自定义设置字段 */
    public static function configFields(string $name): array
    {
        $meta = self::meta($name);
        $fields = [];
        foreach ((array) ($meta['config'] ?? []) as $field) {
            if (!is_array($field)) {
                continue;
            }
            $key = (string) ($field['name'] ?? '');
            if ($key === '' || !preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $key)) {
                continue;
            }
            $field['type'] = (string) ($field['type'] ?? 'text');
            $field['label'] = (string) ($field['label'] ?? $key);
            $fields[$key] = $field;
        }
        return $fields;
    }

    /** 读取主题设置（带默认值） */
    public static function config(string $name): array
    {
        $fields = self::configFields($name);
        $raw = (string) \app\model\Setting::getValue('theme_config_' . $name, '');
        $saved = $raw !== '' ? (json_decode($raw, true) ?: []) : [];
        $values = [];
        foreach ($fields as $key => $field) {
            $values[$key] = array_key_exists($key, $saved) ? $saved[$key] : ($field['default'] ?? '');
        }
        return $values;
    }

    /** 保存主题设置：只接收 theme.json 里声明过的字段 */
    public static function saveConfig(string $name, array $input): array
    {
        $fields = self::configFields($name);
        if (!$fields) {
            return [false, '这个模板没有声明可配置字段'];
        }
        $values = [];
        foreach ($fields as $key => $field) {
            $type = (string) ($field['type'] ?? 'text');
            $value = $input[$key] ?? ($field['default'] ?? '');
            if (is_array($value)) {
                $value = '';
            }
            if ($type === 'switch') {
                $value = ($value === '1' || $value === 'on' || $value === true) ? '1' : '0';
            } elseif ($type === 'number') {
                $value = is_numeric($value) ? (string) $value : (string) ($field['default'] ?? '0');
            } elseif ($type === 'select') {
                $opts = (array) ($field['options'] ?? []);
                $value = array_key_exists((string) $value, $opts) ? (string) $value : (string) ($field['default'] ?? '');
            } else {
                $value = (string) $value;
                // 纯文本配置去掉首尾空白；代码/HTML 类保留原样，方便注入整段脚本
                if (in_array($type, ['text', 'url', 'image', 'color'], true)) {
                    $value = trim($value);
                }
            }
            $values[$key] = $value;
        }
        \app\model\Setting::saveMany([
            'theme_config_' . $name => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        return [true, '模板设置已保存'];
    }

    /**
     * 卸载主题：删除 themes/{name} 目录并清理 tp_theme 记录。
     * 内置主题与当前启用主题不允许卸载。
     */
    public static function uninstall(string $name): array
    {
        $name = trim($name);
        if (!preg_match('/^[A-Za-z0-9_\-]{2,40}$/', $name)) {
            return [false, '主题名不合法'];
        }
        if (in_array($name, ModuleMarket::core()['theme'], true)) {
            return [false, '内置主题「' . $name . '」不能卸载'];
        }
        if (self::current() === $name) {
            return [false, '当前正在使用的模板不能卸载，请先切换到其他模板'];
        }
        $dir = root_path() . 'themes/' . $name;
        if (!is_dir($dir)) {
            return [false, '模板目录不存在：themes/' . $name];
        }
        if (!self::removeDir($dir)) {
            return [false, '删除模板目录失败，请检查文件权限'];
        }
        Db::name('theme')->where('name', $name)->delete();
        return [true, '模板「' . $name . '」已卸载'];
    }

    private static function removeDir(string $dir): bool
    {
        if (!is_dir($dir)) {
            return true;
        }
        foreach (scandir($dir) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                if (!self::removeDir($path)) {
                    return false;
                }
            } elseif (!@unlink($path)) {
                return false;
            }
        }
        return @rmdir($dir);
    }
}
