<?php
declare(strict_types=1);

namespace plugins\market\controller;

use app\service\ModuleMarket;
use app\service\PluginManager;
use app\service\View;
use plugins\market\service\Market;
use think\facade\Db;
use think\Response;

class Admin
{
    public function index()
    {
        $meta   = PluginManager::manifest('market');
        $row    = Db::name('plugin')->where('name', 'market')->find() ?: [];
        $config = $this->config($meta, $row);
        $catalog = Market::catalog($config);

        $items = [];
        foreach ($catalog['items'] as $item) {
            $installed = is_dir(ModuleMarket::targetDir((string) $item['type'], (string) $item['name']));
            $item['installed'] = $installed;
            $item['enabled']   = $installed ? ModuleMarket::isEnabled((string) $item['type'], (string) $item['name']) : false;
            $item['core']      = in_array((string) $item['name'], ModuleMarket::core()[$item['type']] ?? [], true);
            $item['installed_version'] = $installed ? Market::installedVersion((string) $item['type'], (string) $item['name']) : '';
            $remoteVersion = ltrim(trim((string) ($item['version'] ?? '')), 'vV');
            $localVersion  = ltrim(trim((string) $item['installed_version']), 'vV');
            $item['has_update'] = $installed && !$item['core'] && $remoteVersion !== '' && $localVersion !== ''
                && version_compare($remoteVersion, $localVersion, '>');
            $item['is_latest'] = $installed && !$item['core'] && $remoteVersion !== '' && $localVersion !== ''
                && version_compare($localVersion, $remoteVersion, '>=');
            $items[] = $item;
        }

        $msg   = (string) ($_GET['msg'] ?? '');
        $error = (string) ($_GET['error'] ?? '');
        if ($catalog['error'] !== '') {
            $error = $catalog['error'];
        }

        return View::fetch(__DIR__ . '/../view/admin.php', [
            'pageTitle' => '应用市场',
            'active'    => 'plugin-' . md5('/admin/plugin/market'),
            'meta'      => $meta,
            'row'       => $row,
            'config'    => $config,
            'catalog'   => $catalog,
            'items'     => $items,
            'msg'       => $msg,
            'error'     => $error,
        ]);
    }

    public function install()
    {
        $type   = (string) input('post.type', '');
        $name   = (string) input('post.name', '');
        $enable = (int) input('post.enable', 0) === 1;

        if (!in_array($type, ['theme', 'plugin'], true) || $name === '') {
            return $this->back('模块参数不完整', true);
        }

        $meta    = PluginManager::manifest('market');
        $row     = Db::name('plugin')->where('name', 'market')->find() ?: [];
        $config  = $this->config($meta, $row);
        $catalog = Market::catalog($config);

        $item = null;
        foreach ($catalog['items'] as $candidate) {
            if ($candidate['type'] === $type && $candidate['name'] === $name) {
                $item = $candidate;
                break;
            }
        }
        if (!$item) {
            return $this->back('应用市场目录里没有该模块：' . $name, true);
        }

        [$ok, $message] = Market::install($item, $enable);
        return $this->back($message, !$ok);
    }

    public function upgrade()
    {
        $type = (string) input('post.type', '');
        $name = (string) input('post.name', '');
        if (!in_array($type, ['theme', 'plugin'], true) || $name === '') {
            return $this->back('模块参数不完整', true);
        }

        $meta    = PluginManager::manifest('market');
        $row     = Db::name('plugin')->where('name', 'market')->find() ?: [];
        $config  = $this->config($meta, $row);
        $catalog = Market::catalog($config);

        $item = null;
        foreach ($catalog['items'] as $candidate) {
            if ($candidate['type'] === $type && $candidate['name'] === $name) {
                $item = $candidate;
                break;
            }
        }
        if (!$item) {
            return $this->back('应用市场目录里没有该模块：' . $name, true);
        }

        [$ok, $message] = Market::upgrade($item);
        return $this->back($message, !$ok);
    }

    public function refresh()
    {
        $cache = root_path() . 'runtime' . DIRECTORY_SEPARATOR . 'market' . DIRECTORY_SEPARATOR . 'catalog-cache.json';
        if (is_file($cache)) {
            @unlink($cache);
        }
        return $this->back('应用市场目录已刷新', false);
    }

    /** 输出随插件打包的模板缩略图，不依赖外部站点 */
    public function thumb()
    {
        $name = (string) input('name', '');
        if (!preg_match('/^[A-Za-z0-9_\-]{1,64}$/', $name)) {
            return Response::create('Not Found', 'html', 404);
        }
        $file = __DIR__ . '/../assets/thumbs/' . $name . '.jpg';
        if (!is_file($file)) {
            return Response::create('Not Found', 'html', 404);
        }
        $response = Response::create('', 'html', 200);
        $response->header([
            'Content-Type'   => 'image/jpeg',
            'Cache-Control'  => 'public, max-age=86400',
            'Content-Length' => (string) filesize($file),
        ]);
        $response->content((string) file_get_contents($file));
        return $response;
    }

    private function config(array $meta, array $row): array
    {
        $stored = [];
        if (!empty($row['config'])) {
            $stored = json_decode((string) $row['config'], true) ?: [];
        }
        $config = [];
        foreach ((array) ($meta['config'] ?? []) as $field) {
            $key = (string) ($field['name'] ?? '');
            if ($key === '') {
                continue;
            }
            $config[$key] = (string) ($stored[$key] ?? ($field['default'] ?? ''));
        }
        return $config;
    }

    private function back(string $message, bool $isError = false): void
    {
        $query = http_build_query($isError ? ['error' => $message] : ['msg' => $message]);
        header('Location: /admin/plugin/market?' . $query);
        exit;
    }
}
