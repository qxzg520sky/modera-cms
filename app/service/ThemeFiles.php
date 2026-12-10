<?php
declare(strict_types=1);

namespace app\service;

/**
 * 模板文件管理：只允许操作 themes/{主题}/ 下的文本文件。
 * 不做递归删除，不允许 ../ 穿越，不允许改主题目录外的任何东西。
 */
class ThemeFiles
{
    private const TEXT_EXT = [
        'php', 'phtml', 'html', 'htm', 'css', 'scss', 'less', 'js', 'mjs', 'json',
        'txt', 'md', 'xml', 'svg', 'yml', 'yaml', 'ini', 'conf', 'htaccess', 'env',
    ];

    public static function root(string $theme): string
    {
        if (!preg_match('/^[A-Za-z0-9_\-]{2,40}$/', $theme)) {
            throw new \RuntimeException('模板名不合法');
        }
        $root = root_path() . 'themes/' . $theme;
        if (!is_dir($root)) {
            throw new \RuntimeException('模板目录不存在');
        }
        return rtrim(str_replace('\\', '/', $root), '/');
    }

    public static function normalize(string $path): string
    {
        $path = str_replace('\\', '/', trim($path));
        $path = ltrim($path, '/');
        if ($path === '' || strpos($path, "\0") !== false) {
            throw new \RuntimeException('文件路径为空');
        }
        if (preg_match('~(^|/)\.\.(/|$)~', $path)) {
            throw new \RuntimeException('不允许使用 ../ 跳出模板目录');
        }
        return $path;
    }

    public static function abs(string $theme, string $path): string
    {
        $root = self::root($theme);
        $rel  = self::normalize($path);
        $abs  = $root . '/' . $rel;
        if (is_file($abs)) {
            $real = realpath($abs);
            if ($real === false || strpos(str_replace('\\', '/', $real), $root . '/') !== 0) {
                throw new \RuntimeException('文件路径越界');
            }
            return $real;
        }
        // 新文件：父目录必须已存在，且仍在模板目录内
        $dir = dirname($abs);
        $realDir = str_replace('\\', '/', (string) realpath($dir));
        if ($realDir === '' || ($realDir !== $root && strpos($realDir, $root . '/') !== 0)) {
            throw new \RuntimeException('目标目录不存在或越界');
        }
        return $abs;
    }

    public static function isText(string $path): bool
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (strpos(basename($path), '.') === 0 && $ext === '') {
            $ext = strtolower(ltrim(basename($path), '.'));
        }
        return in_array($ext, self::TEXT_EXT, true);
    }

    public static function listFlat(string $theme): array
    {
        $root = self::root($theme);
        $out  = [];
        $walk = function (string $dir, string $prefix, int $depth) use (&$walk, &$out, $root) {
            if ($depth > 4) {
                return;
            }
            $items = scandir($dir) ?: [];
            sort($items, SORT_NATURAL | SORT_FLAG_CASE);
            foreach ($items as $item) {
                if ($item === '.' || $item === '..' || $item === '.git') {
                    continue;
                }
                $abs = $dir . '/' . $item;
                $rel = $prefix === '' ? $item : $prefix . '/' . $item;
                if (is_dir($abs)) {
                    $out[] = [
                        'path' => $rel, 'name' => $item, 'dir' => true, 'depth' => $depth,
                        'size' => 0, 'editable' => false,
                    ];
                    $walk($abs, $rel, $depth + 1);
                } elseif (is_file($abs)) {
                    $out[] = [
                        'path' => $rel, 'name' => $item, 'dir' => false, 'depth' => $depth,
                        'size' => (int) filesize($abs), 'editable' => self::isText($abs) && filesize($abs) <= 4 * 1024 * 1024,
                    ];
                }
            }
        };
        $walk($root, '', 0);
        return $out;
    }

    public static function read(string $theme, string $path): array
    {
        $abs = self::abs($theme, $path);
        if (!is_file($abs)) {
            throw new \RuntimeException('文件不存在');
        }
        if (!self::isText($abs)) {
            throw new \RuntimeException('这个文件不是文本文件，不能在线编辑');
        }
        if (filesize($abs) > 4 * 1024 * 1024) {
            throw new \RuntimeException('文件超过 4MB，建议用 FTP / SSH 编辑');
        }
        return [
            'path'    => self::normalize($path),
            'content' => (string) file_get_contents($abs),
            'size'    => (int) filesize($abs),
            'writable'=> is_writable($abs),
        ];
    }

    public static function save(string $theme, string $path, string $content): void
    {
        $abs = self::abs($theme, $path);
        if (is_dir($abs)) {
            throw new \RuntimeException('目标是目录，不能保存为文件');
        }
        if (!self::isText($abs)) {
            throw new \RuntimeException('只允许保存文本/PHP/CSS/JS 文件');
        }
        if (is_file($abs) && !is_writable($abs)) {
            throw new \RuntimeException('文件不可写，请检查 themes 目录权限');
        }
        $old = is_file($abs) ? (string) file_get_contents($abs) : null;
        if (file_put_contents($abs, $content, LOCK_EX) === false) {
            throw new \RuntimeException('写入失败');
        }
        // PHP 文件保存后做一次语法检查；不通过就还原原内容，避免一手抖把整站打白
        if (strtolower(pathinfo($abs, PATHINFO_EXTENSION)) === 'php' && function_exists('exec')) {
            $php = self::phpCli();
            if ($php !== '') {
                $cmd = escapeshellarg($php) . ' -l ' . escapeshellarg($abs) . ' 2>&1';
                @exec($cmd, $lines, $code);
                if ($code !== 0) {
                    if ($old !== null) {
                        file_put_contents($abs, $old, LOCK_EX);
                    } else {
                        @unlink($abs);
                    }
                    throw new \RuntimeException('PHP 语法检查未通过，已撤销保存：' . implode(' ', array_slice($lines, 0, 3)));
                }
            }
        }
    }

    /** 找一个能跑 -l 的 PHP CLI，找不到就跳过语法检查 */
    private static function phpCli(): string
    {
        $candidates = [];
        if (defined('PHP_BINDIR')) {
            $candidates[] = PHP_BINDIR . DIRECTORY_SEPARATOR . (DIRECTORY_SEPARATOR === '\\' ? 'php.exe' : 'php');
        }
        if (defined('PHP_BINARY') && PHP_BINARY !== '') {
            $candidates[] = PHP_BINARY;
        }
        foreach ($candidates as $bin) {
            if ($bin !== '' && is_file($bin) && strpos(basename($bin), 'fpm') === false && is_executable($bin)) {
                return $bin;
            }
        }
        return '';
    }

    public static function create(string $theme, string $path, string $content = ''): void
    {
        $abs = self::abs($theme, $path);
        if (file_exists($abs)) {
            throw new \RuntimeException('文件已存在，请换一个文件名');
        }
        if (!self::isText($abs)) {
            throw new \RuntimeException('只允许新建文本/PHP/CSS/JS 文件');
        }
        if (file_put_contents($abs, $content, LOCK_EX) === false) {
            throw new \RuntimeException('新建失败，请检查目录权限');
        }
    }

    public static function delete(string $theme, string $path): void
    {
        $abs = self::abs($theme, $path);
        if (!is_file($abs)) {
            throw new \RuntimeException('只能删除文件，不能删除目录');
        }
        if (self::normalize($path) === 'theme.json') {
            throw new \RuntimeException('theme.json 是模板入口，不能删除；可以直接编辑');
        }
        if (!@unlink($abs)) {
            throw new \RuntimeException('删除失败，请检查文件权限');
        }
    }

    public static function sizeText(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
