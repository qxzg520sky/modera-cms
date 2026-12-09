<?php
declare(strict_types=1);

namespace plugins\seo\controller;

use plugins\seo\service\Seo;

/**
 * SEO 前台输出：sitemap.xml / sitemap.html / robots.txt / 验证文件 / 定时推送
 */
class Front
{
    public function sitemap()
    {
        $cfg = Seo::cfg();
        if (($cfg['sitemap'] ?? '1') !== '1') {
            return response('Sitemap disabled', 404)->contentType('text/plain');
        }
        $t = (string) request()->get('t', '');
        $p = max(1, (int) request()->get('p', 1));
        $t = in_array($t, ['articles', 'categories', 'pages'], true) ? $t : '';

        $xml = $t === ''
            ? (Seo::sitemapChunks() <= 1 ? Seo::sitemapAll() : Seo::sitemapIndex())
            : Seo::sitemapPart($t, $p);
        return response($xml, 200, [
            'Content-Type'  => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemapHtml()
    {
        $cfg = Seo::cfg();
        if (($cfg['sitemap_html'] ?? '1') !== '1') {
            return response('Not Found', 404);
        }
        return response(Seo::sitemapHtml(), 200, [
            'Content-Type'  => 'text/html; charset=utf-8',
            'Cache-Control' => 'public, max-age=600',
        ]);
    }

    public function robots()
    {
        $cfg = Seo::cfg();
        if (($cfg['robots'] ?? '1') !== '1') {
            return response('User-agent: *' . "\n" . 'Disallow: /' . "\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
        }
        return response(Seo::robots(), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function verifyBaidu()
    {
        $code = (string) request()->route('code', '');
        $cfg  = Seo::cfg();
        $want = trim((string) $cfg['verify_baidu']);
        if ($want === '' || ($code !== $want && $code !== md5($want))) {
            return response('Not Found', 404);
        }
        return response($want, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function verifyGoogle()
    {
        $code = (string) request()->route('code', '');
        $cfg  = Seo::cfg();
        $want = trim((string) $cfg['verify_google']);
        if ($want === '' || $code !== $want) {
            return response('Not Found', 404);
        }
        return response('google-site-verification: google' . $want . '.html', 200, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    public function verifyBing()
    {
        $cfg  = Seo::cfg();
        $want = trim((string) $cfg['verify_bing']);
        if ($want === '') {
            return response('Not Found', 404);
        }
        $xml = '<?xml version="1.0"?><users><user>' . htmlspecialchars($want, ENT_XML1) . '</user></users>';
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function indexNowKey()
    {
        $key = (string) request()->route('key', '');
        $cfg = Seo::cfg();
        if ($key === '' || $key !== (string) $cfg['indexnow_key']) {
            return response('Not Found', 404);
        }
        return response($key, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    /** 宝塔计划任务定时调用：/seo/push?key=xxx&n=20&engine=baidu */
    public function cronPush()
    {
        $cfg  = Seo::cfg();
        $key  = (string) request()->get('key', '');
        $want = (string) ($cfg['cron_key'] ?? '');
        if ($want === '' || !hash_equals($want, $key)) {
            return response('forbidden', 403);
        }
        $n      = max(1, min(200, (int) request()->get('n', 20)));
        $engine = (string) request()->get('engine', 'baidu') === 'indexnow' ? 'indexnow' : 'baidu';
        $list   = Seo::pending($n);
        if (!$list) {
            return response('nothing to push', 200, ['Content-Type' => 'text/plain']);
        }
        $urls = array_column($list, 'url');
        $res  = $engine === 'indexnow' ? Seo::pushIndexNow($urls) : Seo::pushBaidu($urls);
        return response(($res['ok'] ? 'OK ' : 'FAIL ') . $res['msg'] . ' | ' . count($urls) . ' urls',
            200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
