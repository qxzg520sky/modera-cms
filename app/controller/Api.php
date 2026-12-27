<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;

/**
 * 专题页接口中继：影视 / 直播 / 壁纸。
 * 早期版本把请求转给 Typecho 的 /webnotes/api，站点换到 Modera 后上游变成自己，
 * 返回的是首页 HTML，前端 JSON 解析失败就显示“直播加载失败”。
 * 现在直接在 Modera 里请求真正的上游接口，不再依赖旧的 Typecho 地址。
 */
class Api extends BaseController
{
    /** 苹果 CMS 资源站接口，可按需替换 */
    private const MACCMS_API = 'https://api.apibdzy.com/api.php/provide/vod/';

    private const ALLOWED = [
        'wallpaper_type' => [],
        'wallpaper_list' => ['cid', 'start', 'count'],
        'huya_list'      => ['gameId', 'page'],
        'maccms_list'    => ['ac', 'ids', 't', 'pg', 'wd'],
        'img'            => ['u'],
    ];

    /** 允许代理的图片域名后缀（资源站封面、360 壁纸图床） */
    private const IMG_HOST_SUFFIX = ['bdzyimg.com', 'bdzyimg1.com', 'bdzyimg2.com', 'qhimg.com'];

    public function webnotes()
    {
        $type = (string) $this->request->get('routeType', '');
        if (!isset(self::ALLOWED[$type])) {
            return json(['code' => 0, 'data' => '未知请求'], 400);
        }

        try {
            switch ($type) {
                case 'huya_list':
                    $gameId = (int) $this->request->get('gameId', 0);
                    $page   = max(1, (int) $this->request->get('page', 1));
                    $url = 'https://www.huya.com/cache.php?m=LiveList&do=getLiveListByPage'
                        . '&gameId=' . $gameId . '&tagAll=0&page=' . $page;
                    $res = $this->getJson($url, 'https://www.huya.com/');
                    if (isset($res['status']) && (int) $res['status'] === 200) {
                        return json(['code' => 1, 'data' => $res['data'] ?? null]);
                    }
                    return json(['code' => 0, 'data' => '虎牙接口返回异常']);

                case 'wallpaper_type':
                    $res = $this->getJson('http://cdn.apc.360.cn/index.php?c=WallPaper&a=getAllCategoriesV2&from=360chrome');
                    if (isset($res['errno']) && (int) $res['errno'] === 0) {
                        return json(['code' => 1, 'data' => $res['data'] ?? null]);
                    }
                    return json(['code' => 0, 'data' => '壁纸分类获取失败']);

                case 'wallpaper_list':
                    $cid   = (int) $this->request->get('cid', 0);
                    if ($cid <= 0) {
                        $cid = 9;
                    }
                    $start = max(0, (int) $this->request->get('start', 0));
                    $count = max(1, (int) $this->request->get('count', 48));
                    $url = 'http://wallpaper.apc.360.cn/index.php?c=WallPaper&a=getAppsByCategory'
                        . '&cid=' . $cid . '&start=' . $start . '&count=' . $count . '&from=360chrome';
                    $res = $this->getJson($url);
                    if (isset($res['errno']) && (int) $res['errno'] === 0) {
                        return json(['code' => 1, 'data' => [
                            'data'  => $res['data'] ?? [],
                            'total' => $res['total'] ?? 0,
                        ]]);
                    }
                    return json(['code' => 0, 'data' => '壁纸列表获取失败']);

                case 'img':
                    return $this->proxyImage((string) $this->request->get('u', ''));

                case 'maccms_list':
                    $params = [];
                    foreach (self::ALLOWED['maccms_list'] as $k) {
                        $v = $this->request->get($k);
                        if ($v !== null && $v !== '') {
                            $params[$k] = $v;
                        }
                    }
                    $sep = strpos(self::MACCMS_API, '?') === false ? '?' : '&';
                    $res = $this->getJson(self::MACCMS_API . $sep . http_build_query($params));
                    if (isset($res['code']) && (int) $res['code'] === 1) {
                        return json(['code' => 1, 'data' => $res]);
                    }
                    return json(['code' => 0, 'data' => '资源站接口抓取失败']);
            }
        } catch (\Throwable $e) {
            return json(['code' => 0, 'data' => '接口异常：' . $e->getMessage()]);
        }

        return json(['code' => 0, 'data' => '未知请求'], 400);
    }

    /**
     * 图片中转：资源站图床（img.bdzyimg1.com）在部分网络下直连超时、也没有跨域与防盗链豁免，
     * 由站点服务器取图并按 URL 缓存到 runtime/imgcache，前端统一走 /api/webnotes?routeType=img&u=…
     * 只放行白名单域名 + 图片扩展名，避免被当成任意 URL 代理。
     */
    private function proxyImage(string $raw)
    {
        $url  = trim($raw);
        $host = $url !== '' ? strtolower((string) parse_url($url, PHP_URL_HOST)) : '';

        $allowed = false;
        foreach (self::IMG_HOST_SUFFIX as $suffix) {
            if ($host === $suffix || str_ends_with($host, '.' . $suffix)) {
                $allowed = true;
                break;
            }
        }
        $path = (string) parse_url($url, PHP_URL_PATH);
        if (!$allowed || !preg_match('#^https?://#i', $url) || !preg_match('/\.(jpe?g|png|webp|gif)$/i', $path)) {
            return $this->imgPlaceholder();
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $dir = runtime_path() . 'imgcache';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $file = $dir . DIRECTORY_SEPARATOR . md5($url) . '.' . $ext;

        if (!is_file($file) || filesize($file) < 512) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 10,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 2,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36',
                CURLOPT_REFERER        => 'https://www.webfixer.cn/',
            ]);
            $bin  = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if (!is_string($bin) || $code !== 200 || strlen($bin) < 512 || strlen($bin) > 6 * 1024 * 1024) {
                return $this->imgPlaceholder();
            }
            @file_put_contents($file, $bin);
        }

        $mimes = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
        $resp  = response((string) file_get_contents($file));
        $resp->header([
            'Content-Type'   => $mimes[$ext] ?? 'image/jpeg',
            'Cache-Control'  => 'public, max-age=604800',
            'Content-Length' => (string) filesize($file),
        ]);
        return $resp;
    }

    /** 取图失败时输出一枚浅灰占位图，避免出现裂图图标 */
    private function imgPlaceholder()
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="300" height="450" viewBox="0 0 300 450">'
            . '<rect width="300" height="450" fill="#dfe8ee"/>'
            . '<path d="M132 210l52 24-52 24z" fill="#a9c3cf"/></svg>';
        $resp = response($svg);
        $resp->header(['Content-Type' => 'image/svg+xml', 'Cache-Control' => 'public, max-age=600']);
        return $resp;
    }

    private function getJson(string $url, string $referer = ''): array
    {
        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36',
        ];
        if ($referer !== '') {
            $opts[CURLOPT_REFERER] = $referer;
        }
        curl_setopt_array($ch, $opts);
        $out = curl_exec($ch);
        curl_close($ch);
        if (!is_string($out) || $out === '') {
            return [];
        }
        $json = json_decode($out, true);
        return is_array($json) ? $json : [];
    }
}
