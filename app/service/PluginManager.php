<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;

/**
 * 插件管理：plugins/{name}/plugin.json
 * 插件可自带 路由 / 控制器 / 模板 / 后台菜单，启用即生效，停用即摘除。
 */
class PluginManager
{
    /** 最近一次钩子执行的错误信息，供控制器提示用户 */
    public static $lastError = '';

    /** 兼容尚无 TEXT 字段的老库：单条描述最多保留 480 个字符 */
    private const DESC_SAFE_LENGTH = 480;

    /**
     * 判断一个目录名是不是「插件备份/临时目录」，扫描和启用都要跳过。
     * 插件目录里常见 xx.bak-20261225、xx.old、_backup 这种手工备份，
     * 它们同样带 plugin.json，不排除就会被当成第二个插件注册并一起执行钩子。
     */
    public static function isBackupDir(string $name): bool
    {
        if ($name === '' || $name === '.' || $name === '..') {
            return true;
        }
        // 隐藏目录、下划线开头（_market/_backup 之类）
        if (preg_match('/^[._]/', $name) === 1) {
            return true;
        }
        // xx.bak / xx.bak-20261225 / xx.old / xx.backup / xx.copy / xx.orig / xx.tmp
        if (preg_match('/\.(bak|old|backup|copy|orig|tmp|save|swp)(?:[-._]|$)/i', $name) === 1) {
            return true;
        }
        // xx-20261225 / xx_20261225 这类带日期后缀的目录
        if (preg_match('/[-_]20\d{6}(?:[-_].*)?$/', $name) === 1) {
            return true;
        }
        return false;
    }

    /** 扫描插件目录并同步到数据库（单个插件异常不影响其他插件） */
    public static function scan(): array
    {
        $dir  = root_path() . 'plugins';
        $list = [];
        foreach (glob($dir . '/*', GLOB_ONLYDIR) as $path) {
            $name = basename($path);
            if (self::isBackupDir($name)) {
                continue;
            }
            $json = $path . '/plugin.json';
            if (!is_file($json)) {
                continue;
            }
            try {
                $meta = json_decode((string) file_get_contents($json), true) ?: [];
                $desc = (string) ($meta['description'] ?? '');
                $row  = [
                    'name'        => $name,
                    'title'       => (string) ($meta['title'] ?? $name),
                    'version'     => (string) ($meta['version'] ?? '1.0'),
                    'author'      => (string) ($meta['author'] ?? ''),
                    'description' => $desc,
                ];
                $exists = Db::name('plugin')->where('name', $name)->find();
                try {
                    if ($exists) {
                        Db::name('plugin')->where('name', $name)->update($row);
                        $row['enabled'] = (int) $exists['enabled'];
                    } else {
                        Db::name('plugin')->insert($row + ['enabled' => 0, 'config' => '']);
                        $row['enabled'] = 0;
                    }
                } catch (\Throwable $e) {
                    // 未升级到 TEXT 的老库：长描述触发 1406 时截断重试，保证不丢插件
                    $msg = $e->getMessage();
                    if (stripos($msg, '1406') === false && stripos($msg, 'too long') === false) {
                        throw $e;
                    }
                    $row['description'] = self::safeDescription($desc);
                    if ($exists) {
                        Db::name('plugin')->where('name', $name)->update($row);
                        $row['enabled'] = (int) $exists['enabled'];
                    } else {
                        Db::name('plugin')->insert($row + ['enabled' => 0, 'config' => '']);
                        $row['enabled'] = 0;
                    }
                }
                $row['meta'] = $meta;
                $list[] = $row;
            } catch (\Throwable $e) {
                // 单个插件清单异常（如超长字段、JSON 损坏）不能中断整轮扫描
                self::$lastError = '插件「' . $name . '」注册失败：' . $e->getMessage();
                continue;
            }
        }
        return $list;
    }

    /** 描述截断保护：老库 varchar(500) 下避免 1406，完整描述仍可留在 plugin.json */
    private static function safeDescription(string $text): string
    {
        if (function_exists('mb_substr')) {
            return mb_substr($text, 0, self::DESC_SAFE_LENGTH);
        }
        return substr($text, 0, self::DESC_SAFE_LENGTH * 4);
    }

    /** 已启用的插件名列表 */
    public static function enabled(): array
    {
        static $cache = null;
        if ($cache === null) {
            try {
                $names = (array) Db::name('plugin')->where('enabled', 1)->column('name');
            } catch (\Throwable $e) {
                $names = [];
            }
            // 历史脏数据兜底：库里可能还留着 xx.bak-20261225 这种备份目录记录，
            // 它们会让钩子跑两遍（比如两个「千人千面」同时输出）。这里按目录名过滤掉。
            $cache = [];
            foreach ($names as $name) {
                $name = (string) $name;
                if ($name === '' || self::isBackupDir($name)) {
                    continue;
                }
                if (!is_dir(root_path() . 'plugins/' . $name)) {
                    continue;
                }
                $cache[] = $name;
            }
        }
        return $cache;
    }

    public static function toggle(string $name, int $enabled): bool
    {
        self::$lastError = '';
        if (!is_dir(root_path() . 'plugins/' . $name)) {
            self::$lastError = '插件目录不存在：' . $name;
            return false;
        }

        // 启用前先执行插件的 install.php（建表、建字段等）；失败则阻止启用
        if ($enabled) {
            self::install($name);
            if (self::$lastError !== '') {
                return false;
            }
        } else {
            // 停用前执行插件的 disable.php（清理运行痕迹、恢复站点原始行为）
            self::hook($name, 'disable.php');
        }

        Db::name('plugin')->where('name', $name)->update(['enabled' => $enabled ? 1 : 0]);
        return true;
    }

    /** 执行 plugins/{name}/install.php，返回日志 */
    public static function install(string $name): array
    {
        return self::hook($name, 'install.php');
    }

    /**
     * 执行 uninstall.php、删除插件目录并清理 tp_plugin 记录。
     * 卸载后要重新使用，可在应用市场重新下载安装。
     *
     * @return array{0:bool,1:array<int,string>}
     */
    public static function uninstall(string $name): array
    {
        if (!preg_match('/^[A-Za-z0-9_\-]{2,40}$/', $name)) {
            return [false, ['插件名不合法']];
        }
        $core = ModuleMarket::core()['plugin'];
        if (in_array($name, $core, true)) {
            return [false, ['内置插件「' . $name . '」不能卸载']];
        }
        $dir = root_path() . 'plugins' . DIRECTORY_SEPARATOR . $name;
        if (!is_dir($dir)) {
            return [false, ['插件目录不存在：plugins/' . $name]];
        }

        $logs = self::hook($name, 'uninstall.php');
        Db::name('plugin')->where('name', $name)->update(['enabled' => 0]);

        if (!self::removeDir($dir)) {
            return [false, array_merge($logs, ['插件目录删除失败，请检查文件权限或先停用插件'])];
        }
        Db::name('plugin')->where('name', $name)->delete();
        $logs[] = '插件文件已删除：plugins/' . $name;

        return [true, $logs];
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
            if (is_link($path) || is_file($path)) {
                if (!@unlink($path)) {
                    return false;
                }
            } elseif (!self::removeDir($path)) {
                return false;
            }
        }
        return @rmdir($dir);
    }

    /** 运行插件钩子文件：捕获裸输出与异常，避免 "1" 混进安装提示或静默启用失败 */
    private static function hook(string $name, string $file): array
    {
        self::$lastError = '';
        $path = root_path() . 'plugins/' . $name . '/' . $file;
        if (!is_file($path)) {
            return [];
        }

        ob_start();
        try {
            $ret = include $path;
            $echoed = trim((string) ob_get_clean());
        } catch (\Throwable $e) {
            ob_end_clean();
            self::$lastError = '执行 ' . $file . ' 出错：' . $e->getMessage();
            return [self::$lastError];
        }

        $logs = is_array($ret) ? array_values(array_map('strval', $ret)) : [];
        // 过滤无意义的裸输出（例如某些 install.php 直接 echo 1）
        if ($echoed !== '' && $echoed !== '1' && !in_array($echoed, $logs, true)) {
            $logs[] = $echoed;
        }
        return $logs;
    }

    /** 读取插件清单 */
    public static function manifest(string $name): array
    {
        $json = root_path() . 'plugins/' . $name . '/plugin.json';
        return is_file($json) ? (json_decode((string) file_get_contents($json), true) ?: []) : [];
    }
}
