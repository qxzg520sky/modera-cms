<?php
/** 桃花苑 · 东方度假主题辅助函数 */

if (!function_exists('thy_conf')) {
    /** 读取站点配置；演示站默认的工业文案不覆盖主题品牌 */
    function thy_conf(string $key, string $fallback, array $demoValues = []): string
    {
        $v = trim((string) setting($key, ''));
        if ($v === '' || in_array($v, $demoValues, true)) {
            return $fallback;
        }
        return $v;
    }
}

if (!function_exists('thy_site_name')) {
    function thy_site_name(): string
    {
        return thy_conf('site_name', '桃花苑', ['某某实业有限公司', '企业网站']);
    }
}

if (!function_exists('thy_site_slogan')) {
    function thy_site_slogan(): string
    {
        return thy_conf('site_slogan', '山有桃花，院藏四季', ['以匠心制造 · 为工业赋能']);
    }
}

if (!function_exists('thy_site_phone')) {
    function thy_site_phone(): string
    {
        return thy_conf('site_phone', '021-31265245', ['18888888888']);
    }
}

if (!function_exists('thy_site_address')) {
    function thy_site_address(): string
    {
        return thy_conf('site_address', '上海市虹口区水电路682号', ['某某市某某区工业园区某某路8号']);
    }
}

if (!function_exists('thy_site_email')) {
    function thy_site_email(): string
    {
        return thy_conf('site_email', '', ['example@163.com']);
    }
}

if (!function_exists('thy_site_icp')) {
    function thy_site_icp(): string
    {
        return thy_conf('site_icp', '', ['京ICP备2026001234号-1']);
    }
}

if (!function_exists('thy_seo_title')) {
    /** 去掉演示站旧的站点名后缀，统一为「页面 · 桃花苑」 */
    function thy_seo_title(string $raw = ''): string
    {
        $t = trim($raw);
        $t = preg_replace('/\s*[-–—]\s*某某实业有限公司\s*$/u', '', $t);
        $t = preg_replace('/\s*[-–—]\s*企业网站\s*$/u', '', $t);
        $brand = thy_site_name();
        if ($t === '') {
            return $brand . ' · 东方山居度假';
        }
        if (mb_strpos($t, $brand) === false) {
            $t .= ' · ' . $brand;
        }
        return $t;
    }
}

if (!function_exists('thy_site_copyright')) {
    function thy_site_copyright(): string
    {
        return thy_conf('site_copyright', '© ' . date('Y') . ' 桃花苑 · 东方山居 版权所有', ['© 2026 某某实业有限公司 版权所有']);
    }
}
if (!function_exists('thy_title')) {
    function thy_title(array $a): string
    {
        return trim((string) ml($a, 'title'));
    }
}

if (!function_exists('thy_summary')) {
    function thy_summary(array $a, int $len = 90): string
    {
        $s = trim((string) ml($a, 'summary'));
        if ($s === '') {
            $s = trim(strip_tags((string) ml($a, 'content')));
        }
        return mb_strlen($s, 'UTF-8') > $len ? mb_substr($s, 0, $len, 'UTF-8') . '…' : $s;
    }
}

if (!function_exists('thy_date')) {
    function thy_date(array $a, string $fmt = 'Y.m.d'): string
    {
        $t = strtotime((string) ($a['create_time'] ?? ''));
        return $t ? date($fmt, $t) : '';
    }
}

if (!function_exists('thy_cover')) {
    function thy_cover(array $a, string $fallback = '/theme/bamboo.jpg'): string
    {
        $c = trim((string) ml($a, 'cover'));
        return $c !== '' ? $c : $fallback;
    }
}

if (!function_exists('thy_article_url')) {
    function thy_article_url(array $a): string
    {
        return lang_path('/a/' . (int) ($a['id'] ?? 0));
    }
}

if (!function_exists('thy_cat_url')) {
    function thy_cat_url(string $slug): string
    {
        return lang_path('/c/' . $slug);
    }
}

if (!function_exists('thy_page_url')) {
    function thy_page_url(string $slug): string
    {
        return lang_path('/p/' . $slug);
    }
}

if (!function_exists('thy_first_image')) {
    function thy_first_image(string $html, string $fallback = '/theme/hero.jpg'): string
    {
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $m)) {
            return $m[1];
        }
        return $fallback;
    }
}

if (!function_exists('thy_journal')) {
    function thy_journal(int $limit = 3): array
    {
        try {
            $rows = \think\facade\Db::name('article')
                ->alias('a')
                ->join('category c', 'a.category_id = c.id')
                ->where('a.status', 1)
                ->where('c.slug', 'retreat')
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
            ['id' => 0, 'title' => '竹林深处，住进一场夏日', 'summary' => '沿溪入竹，听风穿过万亩竹海。山里的夏天，比城市慢半拍。', 'cover' => '/theme/bamboo.jpg', 'create_time' => '2026-07-21'],
            ['id' => 0, 'title' => '一盏茶，等水慢慢沸', 'summary' => '在庭院里摆一席茶，看竹影从桌面上慢慢移过去。', 'cover' => '/theme/tea.jpg', 'create_time' => '2026-06-18'],
            ['id' => 0, 'title' => '客房里的东方留白', 'summary' => '木格栅、亚麻与一扇借景的窗，把山色请进房间。', 'cover' => '/theme/room.jpg', 'create_time' => '2026-05-09'],
        ];
    }
}

if (!function_exists('thy_experiences')) {
    function thy_experiences(): array
    {
        return [
            ['no' => '01', 'title' => '万竹林海', 'en' => 'BAMBOO FOREST', 'desc' => '沿溪入竹，风从万亩竹梢穿过。夏日的光被筛成细碎的绿，脚步声是山里唯一的声音。', 'img' => '/theme/bamboo.jpg', 'meta' => '步行 12 分钟'],
            ['no' => '02', 'title' => '一盏茶席', 'en' => 'TEA CEREMONY', 'desc' => '在庭院里摆一席茶，等一壶水慢慢沸。青瓷、竹影与刚从树上落下的光，都在桌边。', 'img' => '/theme/tea.jpg', 'meta' => '每日 14:00'],
            ['no' => '03', 'title' => '园林漫步', 'en' => 'GARDEN WALK', 'desc' => '回廊、石阶、一角飞檐。沿着水声走，绕过假山，忽然遇见一树开得正好的桃花。', 'img' => '/theme/pavilion.jpg', 'meta' => '全程约 40 分钟'],
        ];
    }
}

if (!function_exists('thy_rooms')) {
    function thy_rooms(): array
    {
        return [
            ['name' => '听竹 · 中式庭院房', 'size' => '48㎡', 'guest' => '2 人', 'price' => '¥1,280', 'desc' => '木格栅围出一方安静，推窗是竹影与庭院。适合两个人，把周末过得很长。'],
            ['name' => '枕溪 · 现代景观房', 'size' => '42㎡', 'guest' => '2 人', 'price' => '¥1,080', 'desc' => '临溪而居，落地窗把水声与山色一起请进房间。清晨醒来，先看见雾。'],
            ['name' => '栖桃 · 家庭套房', 'size' => '68㎡', 'guest' => '3–4 人', 'price' => '¥1,680', 'desc' => '一室一厅，带独立茶席与观景露台。适合带着家人，在山里住上三五天。'],
        ];
    }
}

if (!function_exists('thy_nav')) {
    function thy_nav(): array
    {
        return [
            ['name' => '首页', 'url' => lang_path('/')],
            ['name' => '山居', 'url' => lang_path('/p/about')],
            ['name' => '山野体验', 'url' => lang_path('/') . '#experiences'],
            ['name' => '客房', 'url' => lang_path('/') . '#rooms'],
            ['name' => '山居手记', 'url' => thy_cat_url('retreat')],
            ['name' => '联系我们', 'url' => lang_path('/p/contact')],
        ];
    }
}

