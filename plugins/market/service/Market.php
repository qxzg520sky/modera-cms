<?php
declare(strict_types=1);

namespace plugins\market\service;

use app\service\ModuleMarket;

/**
 * 应用市场：读取远程 catalog.json，按需下载 zip 并交给 ModuleMarket 安装。
 * 主程序不再随仓库附带全部模块包，模块包放在独立的 market 分支。
 */
class Market
{
    public const DEFAULT_CATALOG = 'https://gitee.com/51iqx/modera-cms/raw/market/catalog.json';
    public const DEFAULT_FALLBACK = 'https://raw.githubusercontent.com/qxzg520sky/modera-cms/market/catalog.json';

    /**
     * 读取远程目录
     * @return array{items:array,error:string,source:string,updated_at:string}
     */
    public static function catalog(array $config = []): array
    {
        $urls = [];
        foreach ([
            (string) ($config['catalog_url'] ?? ''),
            (string) ($config['fallback_url'] ?? ''),
        ] as $url) {
            $url = trim($url);
            if ($url !== '' && filter_var($url, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $url)) {
                $urls[] = $url;
            }
        }
        if (!$urls) {
            $urls[] = self::DEFAULT_CATALOG;
        }

        // 目录本地缓存：避免每次打开应用市场都请求远程 catalog.json（约 2~3 秒）
        $cacheDir  = root_path() . 'runtime' . DIRECTORY_SEPARATOR . 'market';
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . 'catalog-cache.json';
        $refresh   = !empty($config['refresh']) || (string) ($_GET['refresh'] ?? '') === '1';
        if (!$refresh && is_file($cacheFile) && time() - (int) filemtime($cacheFile) < 1800) {
            $cached = json_decode((string) @file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached['items'])) {
                $cached['error'] = '';
                return $cached;
            }
        }

        $lastError = '';
        foreach ($urls as $url) {
            [$ok, $body] = self::httpGet($url);
            if (!$ok || $body === '') {
                $lastError = '无法连接：' . $url;
                continue;
            }
            $data = json_decode($body, true);
            if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) {
                $lastError = '目录格式不正确：' . $url;
                continue;
            }

            $base = (string) ($data['base'] ?? '');
            if ($base === '' || !preg_match('#^https?://#i', $base)) {
                $base = rtrim(dirname($url), '/') . '/';
            }

            $items = [];
            foreach ($data['items'] as $raw) {
                $item = self::normalizeItem((array) $raw, $base);
                if ($item) {
                    $items[] = $item;
                }
            }
            if (!$items) {
                $lastError = '目录里没有可用的模块：' . $url;
                continue;
            }

            $result = [
                'items'      => $items,
                'error'      => '',
                'source'     => $url,
                'updated_at' => (string) ($data['updated_at'] ?? ''),
            ];
            if (is_dir($cacheDir) || @mkdir($cacheDir, 0755, true)) {
                @file_put_contents($cacheFile . '.tmp', json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                @rename($cacheFile . '.tmp', $cacheFile);
            }
            return $result;
        }

        return ['items' => [], 'error' => $lastError ?: '应用市场暂时不可用', 'source' => $urls[0], 'updated_at' => ''];
    }

    /** 下载并安装一个目录条目 */
    public static function install(array $item, bool $enable = false): array
    {
        [$ok, $tmp, $message] = self::download($item);
        if (!$ok) {
            return [false, $message];
        }

        $type = (string) $item['type'];
        $name = (string) $item['name'];
        $meta = ModuleMarket::read($tmp);
        if (!$meta || $meta['type'] !== $type || $meta['name'] !== $name) {
            @unlink($tmp);
            return [false, '模块包内容与目录信息不一致'];
        }

        [$installed, $message] = ModuleMarket::install($tmp, $enable);
        @unlink($tmp);
        return [$installed, $message];
    }

    /** 读取已安装模块的版本号（不依赖核心是否带 installedVersion 方法） */
    public static function installedVersion(string $type, string $name): string
    {
        $file = self::moduleDir($type, $name) . DIRECTORY_SEPARATOR . ($type === 'theme' ? 'theme.json' : 'plugin.json');
        if (!is_file($file)) {
            return '';
        }
        $meta = json_decode((string) @file_get_contents($file), true);
        return is_array($meta) ? (string) ($meta['version'] ?? '') : '';
    }

    /** 下载并在线升级一个目录条目；升级前备份旧目录，失败自动回滚 */
    public static function upgrade(array $item): array
    {
        [$ok, $tmp, $message] = self::download($item);
        if (!$ok) {
            return [false, $message];
        }

        $type = (string) $item['type'];
        $name = (string) $item['name'];
        $meta = ModuleMarket::read($tmp);
        if (!$meta || $meta['type'] !== $type || $meta['name'] !== $name) {
            @unlink($tmp);
            return [false, '模块包内容与目录信息不一致'];
        }

        $current = self::installedVersion($type, $name);
        $remote  = (string) ($meta['version'] ?? '');
        if ($current !== '' && $remote !== '' && version_compare($remote, $current, '<=')) {
            @unlink($tmp);
            return [false, '当前已是最新版本（v' . $current . '）'];
        }

        $target = self::moduleDir($type, $name);
        if (!is_dir($target)) {
            @unlink($tmp);
            return [false, '模块尚未安装，请先安装再升级'];
        }

        $backupRoot = root_path() . 'runtime' . DIRECTORY_SEPARATOR . 'backup' . DIRECTORY_SEPARATOR . 'modules';
        if (!is_dir($backupRoot) && !@mkdir($backupRoot, 0777, true)) {
            @unlink($tmp);
            return [false, '无法创建升级备份目录，请检查 runtime 写权限'];
        }
        $backup = $backupRoot . DIRECTORY_SEPARATOR . $type . '-' . $name . '-' . date('Ymd-His') . '-' . substr(md5(uniqid('', true)), 0, 6);
        if (!@rename($target, $backup)) {
            if (!self::copyDir($target, $backup) || !self::removeDir($target)) {
                if (!is_dir($target) && is_dir($backup)) {
                    @rename($backup, $target);
                }
                @unlink($tmp);
                return [false, '备份旧模块失败，请检查 modules 目录写权限'];
            }
        }

        [$installed, $installMessage] = ModuleMarket::install($tmp, false);
        @unlink($tmp);
        if (!$installed) {
            if (is_dir($target)) {
                self::removeDir($target);
            }
            if (is_dir($backup)) {
                if (!@rename($backup, $target)) {
                    self::copyDir($backup, $target);
                }
            }
            return [false, '升级失败，已回滚旧版本：' . $installMessage];
        }

        return [true, '模块「' . $meta['title'] . '」已从 v' . ($current !== '' ? $current : '?') . ' 升级到 v' . $remote . '；旧版备份在 runtime/backup/modules/' . basename($backup)];
    }

    private static function moduleDir(string $type, string $name): string
    {
        return root_path() . ($type === 'theme' ? 'themes' : 'plugins') . DIRECTORY_SEPARATOR . $name;
    }

    private static function copyDir(string $src, string $dst): bool
    {
        if (!is_dir($dst) && !@mkdir($dst, 0777, true)) {
            return false;
        }
        foreach (scandir($src) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $from = $src . DIRECTORY_SEPARATOR . $item;
            $to   = $dst . DIRECTORY_SEPARATOR . $item;
            if (is_dir($from)) {
                if (!self::copyDir($from, $to)) {
                    return false;
                }
            } elseif (!@copy($from, $to)) {
                return false;
            }
        }
        return true;
    }

    private static function removeDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        foreach (scandir($dir) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_link($path) || is_file($path)) {
                @unlink($path);
            } else {
                self::removeDir($path);
            }
        }
        @rmdir($dir);
    }

    /**
     * 下载目录条目对应的 zip 到 runtime/market，做基础校验。
     * @return array{0:bool,1:string,2:string} [成功, 临时文件路径, 失败原因]
     */
    private static function download(array $item): array
    {
        $type = (string) ($item['type'] ?? '');
        $name = (string) ($item['name'] ?? '');
        $url  = (string) ($item['url'] ?? '');
        if (!in_array($type, ['theme', 'plugin'], true) || $name === '' || $url === '') {
            return [false, '', '模块信息不完整'];
        }
        if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url)) {
            return [false, '', '模块下载地址不合法'];
        }

        $dir = root_path() . 'runtime' . DIRECTORY_SEPARATOR . 'market';
        if (!is_dir($dir) && !@mkdir($dir, 0777, true)) {
            return [false, '', '无法创建下载目录，请检查 runtime 写权限'];
        }
        $tmp = $dir . DIRECTORY_SEPARATOR . $type . '-' . $name . '-' . substr(md5($url . microtime(true)), 0, 8) . '.zip';

        [$ok, $body] = self::httpGet($url, 60);
        if (!$ok || $body === '') {
            return [false, '', '模块包下载失败，请检查服务器网络或下载地址'];
        }
        if (@file_put_contents($tmp, $body) === false) {
            return [false, '', '模块包保存失败，请检查 runtime 写权限'];
        }

        $expected = strtolower(trim((string) ($item['sha256'] ?? '')));
        if ($expected !== '' && !hash_equals($expected, hash_file('sha256', $tmp))) {
            @unlink($tmp);
            return [false, '', '模块包校验失败，可能下载不完整'];
        }

        return [true, $tmp, ''];
    }

    private static function normalizeItem(array $item, string $base): ?array
    {
        $type = (string) ($item['type'] ?? '');
        if (!in_array($type, ['theme', 'plugin'], true)) {
            return null;
        }
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '', (string) ($item['name'] ?? ''));
        if ($name === '') {
            return null;
        }
        $file = str_replace('\\', '/', (string) ($item['file'] ?? ''));
        $prefix = $type === 'theme' ? 'themes/' : 'plugins/';
        if ($file === '' || !preg_match('#^' . $prefix . '[A-Za-z0-9_\-]+\.zip$#', $file)) {
            return null;
        }
        $url = trim((string) ($item['url'] ?? ''));
        if ($url === '') {
            $url = rtrim($base, '/') . '/' . $file;
        }
        if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url)) {
            return null;
        }

        // 模板缩略图随插件打包，后台优先读本地图，不依赖外部演示站
        $screenshot = trim((string) ($item['screenshot'] ?? ''));
        if ($type === 'theme') {
            $thumb = __DIR__ . '/../assets/thumbs/' . $name . '.jpg';
            if (is_file($thumb)) {
                $screenshot = '/market/thumb/' . rawurlencode($name);
            } elseif ($screenshot === '') {
                $screenshot = 'https://demo1.modera.webfixer.cn/assets/screens/' . rawurlencode($name) . '/cover-desktop.jpg';
            }
        }
        if ($screenshot !== '' && !preg_match('#^(https?://|/)#', $screenshot)) {
            $screenshot = '';
        }

        return [
            'type'        => $type,
            'name'        => $name,
            'title'       => (string) ($item['title'] ?? $name),
            'version'     => (string) ($item['version'] ?? ''),
            'author'      => (string) ($item['author'] ?? ''),
            'description' => (string) ($item['description'] ?? ''),
            'file'        => $file,
            'url'         => $url,
            'screenshot'  => $screenshot,
            'sha256'      => (string) ($item['sha256'] ?? ''),
            'size'        => (int) ($item['size'] ?? 0),
            'requires'    => array_values((array) ($item['requires'] ?? [])),
        ];
    }

    /** @return array{0:bool,1:string} */
    private static function httpGet(string $url, int $timeout = 20): array
    {
        $caFile = self::caFile();
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            $options = [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 5,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_USERAGENT      => 'Modera-Market/1.0',
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ];
            if ($caFile !== null) {
                $options[CURLOPT_CAINFO] = $caFile;
            }
            curl_setopt_array($ch, $options);
            $body = curl_exec($ch);
            $ok   = $body !== false && (int) curl_getinfo($ch, CURLINFO_HTTP_CODE) >= 200 && (int) curl_getinfo($ch, CURLINFO_HTTP_CODE) < 300;
            curl_close($ch);
            return [$ok, $ok ? (string) $body : ''];
        }

        $context = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => $timeout,
                'user_agent'    => 'Modera-Market/1.0',
                'follow_location' => 1,
                'max_redirects' => 5,
            ],
            'ssl' => [
                'verify_peer'      => true,
                'verify_peer_name' => true,
                'cafile'           => $caFile,
            ],
        ]);
        $body = @file_get_contents($url, false, $context);
        return [$body !== false, $body !== false ? (string) $body : ''];
    }

    /** 优先使用插件自带的 CA 包，其次使用系统常见证书路径 */
    private static function caFile(): ?string
    {
        $candidates = [
            __DIR__ . '/../certs/ca-bundle.crt',
            (string) ini_get('curl.cainfo'),
            (string) ini_get('openssl.cafile'),
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/pki/tls/certs/ca-bundle.crt',
            (string) (openssl_get_cert_locations()['default_cert_file'] ?? ''),
        ];
        foreach ($candidates as $candidate) {
            if ($candidate !== '' && is_file($candidate)) {
                return $candidate;
            }
        }
        return null;
    }
}
