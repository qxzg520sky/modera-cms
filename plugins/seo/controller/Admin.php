<?php
declare(strict_types=1);

namespace plugins\seo\controller;

use plugins\seo\service\Seo;
use think\facade\Db;

/**
 * SEO 后台：概览 / 设置 / 关键词内链 / 推送与日志 / 体检
 */
class Admin extends \app\controller\admin\Base
{
    protected function render(string $tpl, array $data = []): string
    {
        $flash = session('flash_msg');
        if ($flash !== null && $flash !== '') {
            session('flash_msg', null);
        }
        $data['admin']  = $this->admin;
        $data['flash']  = (string) $flash;
        $data['active'] = $data['active'] ?? '';
        $data['cfg']    = $data['cfg'] ?? Seo::cfg();
        return \app\service\View::fetch(__DIR__ . '/../view/' . $tpl . '.php', $data);
    }

    private function active(): string
    {
        return 'plugin-' . md5('/admin/plugin/seo');
    }

    /* ---------------- 概览 ---------------- */

    public function index()
    {
        $cfg  = Seo::cfg();
        $chk  = Seo::check();
        $logs = Seo::logs(6);

        return $this->render('admin', [
            'active'    => $this->active(),
            'pageTitle' => 'SEO 概览',
            'stats'     => [
                'articles' => Seo::articleCount(),
                'cats'     => count(Seo::cats()),
                'pages'    => count(Seo::pages()),
                'kw'       => count(Seo::keywords(false)),
                'today'    => Seo::todayCount('baidu'),
                'pending'  => count(Seo::pending(200)),
            ],
            'check'     => $chk,
            'logs'      => $logs,
            'base'      => Seo::base(),
            'sitemap'   => Seo::sitemapChunks(),
            'hookReady' => Seo::hookReady(),
        ]);
    }

    /* ---------------- 设置 ---------------- */

    public function setting()
    {
        return $this->render('setting', [
            'active'    => $this->active(),
            'pageTitle' => 'SEO 设置',
            'cfg'       => Seo::cfg(),
            'base'      => Seo::base(),
        ]);
    }

    public function settingSave()
    {
        $in  = $this->request->post();
        $old = Seo::cfg();

        $text = ['site_url', 'title_sep', 'home_title', 'home_desc', 'home_kw', 'alt_prefix',
            'robots_text', 'baidu_token', 'baidu_site', 'indexnow_key', 'cron_key',
            'verify_baidu', 'verify_google', 'verify_bing'];
        $num  = ['related_num', 'kw_max', 'sitemap_size', 'baidu_daily'];
        $bool = ['enabled', 'canonical', 'robots_meta', 'noindex_search', 'noindex_paged', 'og', 'jsonld',
            'breadcrumb', 'alt_fill', 'lazy', 'related', 'kw_link', 'sitemap', 'sitemap_images',
            'sitemap_html', 'sitemap_page', 'robots'];

        $save = [];
        foreach ($text as $k) {
            $save[$k] = isset($in[$k]) ? trim((string) $in[$k]) : '';
        }
        foreach ($num as $k) {
            $save[$k] = (string) max(1, (int) ($in[$k] ?? 1));
        }
        // 复选框没提交就是 0
        foreach ($bool as $k) {
            $save[$k] = isset($in[$k]) ? '1' : '0';
        }
        $save['sitemap_size'] = (string) max(200, min(10000, (int) $save['sitemap_size']));

        // 清空了就沿用旧值，避免把 key 抹掉
        if ($save['cron_key'] === '') {
            $save['cron_key'] = (string) $old['cron_key'];
        }
        if ($save['indexnow_key'] === '') {
            $save['indexnow_key'] = (string) $old['indexnow_key'];
        }
        if ($save['title_sep'] === '') {
            $save['title_sep'] = ' - ';
        }
        // 百度 site 去掉协议
        $save['baidu_site'] = (string) preg_replace('#^https?://#i', '', rtrim($save['baidu_site'], '/'));

        Seo::saveCfg($save);
        Seo::clearCache();
        return $this->back('/admin/plugin/seo/setting', '已保存，前台缓存已刷新');
    }

    /* ---------------- 关键词内链 ---------------- */

    public function keyword()
    {
        return $this->render('keyword', [
            'active'    => $this->active(),
            'pageTitle' => '关键词内链',
            'rows'      => Seo::keywords(false),
        ]);
    }

    public function keywordSave()
    {
        $id  = (int) $this->request->post('id', 0);
        $kw  = mb_substr(trim((string) $this->request->post('keyword', '')), 0, 40);
        $url = trim((string) $this->request->post('url', ''));
        $st  = (int) $this->request->post('status', 1) ? 1 : 0;

        if ($kw === '' || $url === '') {
            return $this->back('/admin/plugin/seo/keyword', '关键词和链接都要填');
        }
        if (!preg_match('#^(https?://|/)#i', $url)) {
            $url = '/' . $url;
        }

        try {
            if ($id) {
                Db::name(Seo::T_KW)->where('id', $id)->update(['keyword' => $kw, 'url' => $url, 'status' => $st]);
            } else {
                $exists = Db::name(Seo::T_KW)->where('keyword', $kw)->find();
                if ($exists) {
                    Db::name(Seo::T_KW)->where('id', (int) $exists['id'])->update(['url' => $url, 'status' => $st]);
                } else {
                    Db::name(Seo::T_KW)->insert([
                        'keyword' => $kw, 'url' => $url, 'status' => $st, 'hits' => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            return $this->back('/admin/plugin/seo/keyword', '保存失败：' . $e->getMessage());
        }
        Seo::clearCache();
        return $this->back('/admin/plugin/seo/keyword', '已保存「' . $kw . '」');
    }

    public function keywordDelete()
    {
        $id = (int) $this->request->post('id', 0);
        try {
            Db::name(Seo::T_KW)->where('id', $id)->delete();
        } catch (\Throwable $e) {
        }
        Seo::clearCache();
        return $this->back('/admin/plugin/seo/keyword', '已删除');
    }

    public function keywordToggle()
    {
        $id = (int) $this->request->post('id', 0);
        try {
            $row = Db::name(Seo::T_KW)->where('id', $id)->find();
            if ($row) {
                Db::name(Seo::T_KW)->where('id', $id)->update(['status' => (int) $row['status'] === 1 ? 0 : 1]);
            }
        } catch (\Throwable $e) {
        }
        Seo::clearCache();
        return $this->back('/admin/plugin/seo/keyword', '已切换');
    }

    /* ---------------- 推送 ---------------- */

    public function push()
    {
        return $this->render('push', [
            'active'   => $this->active(),
            'pageTitle' => '推送与日志',
            'logs'     => Seo::logs(40),
            'today'    => Seo::todayCount('baidu'),
            'pending'  => Seo::pending(20),
            'pushed'   => count(Seo::pushedUrls('baidu')),
            'remain'   => Seo::baiduRemain(),
        ]);
    }

    public function pushBaidu()
    {
        $mode = (string) $this->request->post('mode', 'pending');
        $n    = max(1, min(200, (int) $this->request->post('n', 20)));
        $one  = trim((string) $this->request->post('url', ''));

        if ($mode === 'one') {
            if ($one === '') {
                return $this->back('/admin/plugin/seo/push', '请填要推送的地址');
            }
            $urls = [preg_match('#^https?://#i', $one) ? $one : Seo::base() . '/' . ltrim($one, '/')];
        } else {
            $list = Seo::pending($n);
            $urls = array_column($list, 'url');
        }

        $res = Seo::pushBaidu($urls);
        return $this->back('/admin/plugin/seo/push', ($res['ok'] ? '推送完成：' : '推送失败：') . $res['msg']);
    }

    public function pushIndexNow()
    {
        $n = max(1, min(200, (int) $this->request->post('n', 20)));
        $urls = array_column(Seo::pending($n), 'url');
        $res  = Seo::pushIndexNow($urls);
        return $this->back('/admin/plugin/seo/push', ($res['ok'] ? 'IndexNow：' : 'IndexNow 失败：') . $res['msg']);
    }

    public function clearLog()
    {
        try {
            Db::name(Seo::T_PUSH)->where('id', '>', 0)->delete();
        } catch (\Throwable $e) {
        }
        return $this->back('/admin/plugin/seo/push', '推送日志已清空');
    }

    /* ---------------- 体检 ---------------- */

    public function check()
    {
        return $this->render('check', [
            'active'    => $this->active(),
            'pageTitle' => 'SEO 体检',
            'check'     => Seo::check(),
        ]);
    }

    public function fillDesc()
    {
        $n = Seo::fillDescriptions();
        Seo::clearCache();
        return $this->back('/admin/plugin/seo/check', '已为 ' . $n . ' 篇文章补上描述');
    }

    public function clearCache()
    {
        Seo::clearCache();
        return $this->back('/admin/plugin/seo', '前台页面缓存已清空');
    }
}
