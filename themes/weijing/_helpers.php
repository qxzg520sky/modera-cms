<?php
/** 维京游轮 · 欧洲河轮旅行主题辅助函数 */

if (!function_exists('wj_conf')) {
    /** 读取站点配置；演示站默认的工业文案不覆盖主题品牌 */
    function wj_conf(string $key, string $fallback, array $demoValues = []): string
    {
        $v = trim((string) setting($key, ''));
        if ($v === '' || in_array($v, $demoValues, true)) {
            return $fallback;
        }
        return $v;
    }
}

if (!function_exists('wj_site_name')) {
    function wj_site_name(): string
    {
        return wj_conf('site_name', '维京游轮', ['某某实业有限公司', '企业网站']);
    }
}

if (!function_exists('wj_site_slogan')) {
    function wj_site_slogan(): string
    {
        return wj_conf('site_slogan', '沿着河流，遇见欧洲', ['以匠心制造 · 为工业赋能']);
    }
}

if (!function_exists('wj_site_phone')) {
    function wj_site_phone(): string
    {
        return wj_conf('site_phone', '400-6666-927', ['18888888888']);
    }
}

if (!function_exists('wj_site_address')) {
    function wj_site_address(): string
    {
        return wj_conf('site_address', '上海市黄浦区中山东二路 600 号', ['某某市某某区工业园区某某路8号']);
    }
}

if (!function_exists('wj_site_email')) {
    function wj_site_email(): string
    {
        return wj_conf('site_email', '', ['example@163.com']);
    }
}

if (!function_exists('wj_site_icp')) {
    function wj_site_icp(): string
    {
        return wj_conf('site_icp', '', ['京ICP备2026001234号-1']);
    }
}

if (!function_exists('wj_seo_title')) {
    /** 去掉演示站旧的站点名后缀，统一为「页面 · 维京游轮」 */
    function wj_seo_title(string $raw = ''): string
    {
        $t = trim($raw);
        $t = preg_replace('/\s*[-–—]\s*某某实业有限公司\s*$/u', '', $t);
        $t = preg_replace('/\s*[-–—]\s*企业网站\s*$/u', '', $t);
        $brand = wj_site_name();
        if ($t === '') {
            return $brand . ' · 欧洲内河游轮';
        }
        if (mb_strpos($t, $brand) === false) {
            $t .= ' · ' . $brand;
        }
        return $t;
    }
}

if (!function_exists('wj_site_copyright')) {
    function wj_site_copyright(): string
    {
        return wj_conf('site_copyright', '© ' . date('Y') . ' 维京游轮 版权所有', ['© 2026 某某实业有限公司 版权所有']);
    }
}
if (!function_exists('wj_title')) {
    function wj_title(array $a): string
    {
        return trim((string) ml($a, 'title'));
    }
}

if (!function_exists('wj_summary')) {
    function wj_summary(array $a, int $len = 90): string
    {
        $s = trim((string) ml($a, 'summary'));
        if ($s === '') {
            $s = trim(strip_tags((string) ml($a, 'content')));
        }
        return mb_strlen($s, 'UTF-8') > $len ? mb_substr($s, 0, $len, 'UTF-8') . '…' : $s;
    }
}

if (!function_exists('wj_date')) {
    function wj_date(array $a, string $fmt = 'Y.m.d'): string
    {
        $t = strtotime((string) ($a['create_time'] ?? ''));
        return $t ? date($fmt, $t) : '';
    }
}

if (!function_exists('wj_cover')) {
    function wj_cover(array $a, string $fallback = '/theme/hero.jpg'): string
    {
        $c = trim((string) ml($a, 'cover'));
        return $c !== '' ? $c : $fallback;
    }
}

if (!function_exists('wj_article_url')) {
    function wj_article_url(array $a): string
    {
        return lang_path('/a/' . (int) ($a['id'] ?? 0));
    }
}

if (!function_exists('wj_cat_url')) {
    function wj_cat_url(string $slug): string
    {
        return lang_path('/c/' . $slug);
    }
}

if (!function_exists('wj_page_url')) {
    function wj_page_url(string $slug): string
    {
        return lang_path('/p/' . $slug);
    }
}

if (!function_exists('wj_journal')) {
    function wj_journal(int $limit = 3): array
    {
        try {
            $rows = \think\facade\Db::name('article')
                ->alias('a')
                ->join('category c', 'a.category_id = c.id')
                ->where('a.status', 1)
                ->where('c.slug', 'voyage')
                ->order('a.is_top desc, a.id desc')
                ->limit($limit)
                ->field('a.*')
                ->select()->toArray();
            if ($rows) {
                return $rows;
            }
        } catch (\Throwable $e) {
        }
        return [
            ['id' => 0, 'title' => '莱茵河上的十一天', 'summary' => '从阿姆斯特丹到巴塞尔，经过风车、城堡与葡萄园。', 'cover' => '/theme/dest-rhine.jpg', 'create_time' => '2026-10-12'],
            ['id' => 0, 'title' => '在多瑙河，遇见帝国的黄昏', 'summary' => '布达佩斯、维也纳与瓦豪河谷，一条河串起中欧的旧梦。', 'cover' => '/theme/dest-danube.jpg', 'create_time' => '2026-09-08'],
            ['id' => 0, 'title' => '塞纳河上的巴黎', 'summary' => '另一种观看城市的方式：从水面，慢慢靠近。', 'cover' => '/theme/dest-seine.jpg', 'create_time' => '2026-08-02'],
        ];
    }
}

if (!function_exists('wj_itineraries')) {
    function wj_itineraries(): array
    {
        return [
            ['tag' => 'RHINE', 'nights' => '11 天 10 晚', 'title' => '莱茵河 · 从阿姆斯特丹到巴塞尔', 'route' => '阿姆斯特丹 → 科隆 → 吕德斯海姆 → 斯特拉斯堡 → 巴塞尔', 'price' => '¥28,800', 'img' => '/theme/dest-rhine.jpg', 'note' => '风车、城堡与葡萄园'],
            ['tag' => 'DANUBE', 'nights' => '8 天 7 晚', 'title' => '多瑙河 · 布达佩斯到维也纳', 'route' => '布达佩斯 → 布拉迪斯拉发 → 瓦豪河谷 → 维也纳', 'price' => '¥19,800', 'img' => '/theme/dest-danube.jpg', 'note' => '中欧旧梦与河谷酒香'],
            ['tag' => 'SEINE', 'nights' => '7 天 6 晚', 'title' => '塞纳河 · 巴黎往返', 'route' => '巴黎 → 吉维尼 → 鲁昂 → 翁弗勒尔 → 巴黎', 'price' => '¥22,600', 'img' => '/theme/dest-seine.jpg', 'note' => '艺术、花园与诺曼底海岸'],
            ['tag' => 'DOURO', 'nights' => '10 天 9 晚', 'title' => '杜罗河 · 波尔图往返', 'route' => '波尔图 → 杜罗河谷 → 里斯本 → 辛特拉', 'price' => '¥25,800', 'img' => '/theme/dest-douro.jpg', 'note' => '梯田、酒庄与慢船'],
        ];
    }
}

if (!function_exists('wj_features')) {
    function wj_features(): array
    {
        return [
            ['no' => '01', 'title' => '一价全含', 'en' => 'ALL-INCLUSIVE', 'desc' => '船票、岸上游览、餐饮与酒水，一次说清。没有隐藏消费，也没有匆忙购物。'],
            ['no' => '02', 'title' => '中文礼宾', 'en' => 'CHINESE CONCIERGE', 'desc' => '全程中文服务，从接机到登船，把语言与文化差异提前处理好。'],
            ['no' => '03', 'title' => '慢速航行', 'en' => 'SLOW SAILING', 'desc' => '白天靠岸，夜晚航行。醒来时，窗外已经是另一座欧洲小城。'],
        ];
    }
}

if (!function_exists('wj_destinations')) {
    function wj_destinations(): array
    {
        return [
            ['name' => '莱茵河', 'en' => 'RHINE', 'img' => '/theme/dest-rhine.jpg', 'desc' => '城堡、葡萄园与中世纪小镇'],
            ['name' => '多瑙河', 'en' => 'DANUBE', 'img' => '/theme/dest-danube.jpg', 'desc' => '帝国旧都、河谷与音乐'],
            ['name' => '塞纳河', 'en' => 'SEINE', 'img' => '/theme/dest-seine.jpg', 'desc' => '巴黎、花园与诺曼底'],
            ['name' => '杜罗河', 'en' => 'DOURO', 'img' => '/theme/dest-douro.jpg', 'desc' => '梯田、酒庄与葡萄牙'],
        ];
    }
}

if (!function_exists('wj_nav')) {
    function wj_nav(): array
    {
        return [
            ['name' => '首页', 'url' => lang_path('/')],
            ['name' => '精选航线', 'url' => lang_path('/') . '#itineraries'],
            ['name' => '目的地', 'url' => lang_path('/') . '#destinations'],
            ['name' => '河轮体验', 'url' => lang_path('/p/about')],
            ['name' => '旅行手记', 'url' => wj_cat_url('voyage')],
            ['name' => '联系我们', 'url' => lang_path('/p/contact')],
        ];
    }
}

