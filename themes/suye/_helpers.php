<?php
declare(strict_types=1);

if (!function_exists('suye_cfg')) {
    function suye_cfg(): array
    {
        return [
            'brand' => (string) theme_setting('brand_name', '素野'),
            'brand_en' => (string) theme_setting('brand_en', 'SUYE'),
            'phone' => (string) theme_setting('phone', '400-826-0917'),
            'mail' => (string) theme_setting('mail', 'hello@suye.studio'),
            'addr' => (string) theme_setting('addr', '浙江 · 景德镇 / 杭州'),
            'free_ship' => (float) theme_setting('free_ship', 299),
        ];
    }
}

if (!function_exists('suye_money')) {
    function suye_money($n): string
    {
        $n = (float) $n;
        return $n == floor($n) ? (string) (int) $n : number_format($n, 2, '.', '');
    }
}

if (!function_exists('suye_img')) {
    function suye_img(string $path, string $fallback = 'scene-living.jpg'): string
    {
        $path = trim($path);
        if ($path === '') {
            return '/theme/assets/img/' . $fallback;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        return '/theme/assets/img/' . ltrim($path, '/');
    }
}

if (!function_exists('suye_categories')) {
    function suye_categories(): array
    {
        try {
            $slugs = ['suye-aroma', 'suye-vessel', 'suye-textile', 'suye-wood'];
            return \think\facade\Db::name('shop_category')
                ->where('status', 1)->whereIn('slug', $slugs)
                ->order('sort desc,id asc')->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('suye_cat_count')) {
    function suye_cat_count(int $catId): int
    {
        try {
            return (int) \think\facade\Db::name('shop_product')->where('status', 1)->where('category_id', $catId)->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('suye_products')) {
    function suye_products(int $limit = 8, int $catId = 0, bool $hotOnly = false): array
    {
        try {
            $cats = array_column(suye_categories(), 'id');
            if (!$cats) return [];
            $q = \think\facade\Db::name('shop_product')->where('status', 1)->whereIn('category_id', $cats);
            if ($catId > 0) $q->where('category_id', $catId);
            if ($hotOnly) $q->where('is_hot', 1);
            return $q->order('sort desc,id desc')->limit($limit)->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('suye_sku')) {
    function suye_sku(int $productId): array
    {
        try {
            $row = \think\facade\Db::name('shop_sku')->where('product_id', $productId)
                ->where('status', 1)->where('stock', '>', 0)->order('id asc')->find();
            return $row ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('suye_member')) {
    function suye_member(): array
    {
        try {
            $file = root_path() . 'plugins/member/service/Member.php';
            if (is_file($file)) require_once $file;
            if (class_exists('\\plugins\\member\\service\\Member')) {
                $m = \plugins\member\service\Member::currentMember();
                return $m ? \plugins\member\service\Member::publicMember($m) : [];
            }
        } catch (\Throwable $e) {
        }
        return [];
    }
}

if (!function_exists('suye_cart_count')) {
    function suye_cart_count(array $me): int
    {
        if (empty($me['id'])) return 0;
        try {
            return (int) \think\facade\Db::name('shop_cart')->where('member_id', (int) $me['id'])->sum('qty');
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('suye_cat_en')) {
    function suye_cat_en(string $slug): string
    {
        $map = ['suye-aroma' => 'AROMA', 'suye-vessel' => 'VESSEL', 'suye-textile' => 'TEXTILE', 'suye-wood' => 'WOOD & LIGHT'];
        return $map[$slug] ?? strtoupper(str_replace('suye-', '', $slug));
    }
}

if (!function_exists('suye_cat_name')) {
    function suye_cat_name(int $catId, array $cats): string
    {
        foreach ($cats as $c) {
            if ((int) $c['id'] === $catId) return (string) $c['name'];
        }
        return '素野选物';
    }
}

if (!function_exists('suye_product_url')) {
    function suye_product_url(int $id): string
    {
        return '/shop/product/' . $id;
    }
}

if (!function_exists('suye_buy_control')) {
    function suye_buy_control(array $p, array $me): string
    {
        $sku = suye_sku((int) ($p['id'] ?? 0));
        $id = (int) ($p['id'] ?? 0);
        if (!$sku) {
            return '<span class="card__quick" style="background:#f3f1ec;color:#8b857b;transform:none;cursor:default">暂时补货中</span>';
        }
        if ($me) {
            return '<form class="card-buy" method="post" action="/shop/cart/add">'
                . '<input type="hidden" name="sku_id" value="' . (int) $sku['id'] . '">'
                . '<input type="hidden" name="qty" value="1">'
                . '<button class="card__quick" type="submit">加入购物袋 +</button>'
                . '</form>';
        }
        return '<a class="card__quick" href="/member/login?redirect=' . urlencode('/shop/product/' . $id) . '">登录后购买 +</a>';
    }
}

if (!function_exists('suye_card')) {
    function suye_card(array $p, array $me, array $cats): string
    {
        $id = (int) $p['id'];
        $cover = suye_img((string) ($p['cover'] ?? ''));
        $tag = !empty($p['is_hot']) ? '热卖' : ((float) ($p['market_price'] ?? 0) > (float) ($p['price'] ?? 0) ? '限时价' : '');
        $tagCls = $tag === '热卖' ? 'chip chip--dark' : ($tag === '限时价' ? 'chip chip--gold' : 'chip');
        $old = (float) ($p['market_price'] ?? 0) > (float) ($p['price'] ?? 0)
            ? '<span class="price price--old">¥' . suye_money($p['market_price']) . '</span>' : '';
        return '<article class="card">'
            . '<div class="card__media">'
            . '<img src="' . e($cover) . '" alt="' . e((string) $p['title']) . '" loading="lazy">'
            . '<a class="card__link" href="' . e(suye_product_url($id)) . '" aria-label="' . e((string) $p['title']) . '"></a>'
            . '<div class="card__tags">' . ($tag ? '<span class="' . $tagCls . '">' . e($tag) . '</span>' : '') . '</div>'
            . suye_buy_control($p, $me)
            . '</div>'
            . '<div class="card__body">'
            . '<a class="card__name" href="' . e(suye_product_url($id)) . '">' . e((string) $p['title']) . '</a>'
            . '<div class="card__sub">' . e((string) ($p['subtitle'] ?: suye_cat_name((int) $p['category_id'], $cats))) . '</div>'
            . '<div class="card__foot"><span class="price"><i>¥</i>' . suye_money($p['price']) . $old . '</span>'
            . '<span class="card__dots"><i class="dot" style="background:#ddd8cd"></i><i class="dot" style="background:#8f918c"></i><i class="dot" style="background:#b7c0b0"></i></span></div>'
            . '</div></article>';
    }
}

if (!function_exists('suye_svg')) {
    function suye_svg(string $name): string
    {
        $icons = [
            'search' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="20" height="20"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4 4"/></svg>',
            'user' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="20" height="20"><circle cx="12" cy="8" r="3.6"/><path d="M4.8 20c1.2-3.6 3.9-5.4 7.2-5.4S18 16.4 19.2 20"/></svg>',
            'bag' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="20" height="20"><path d="M6 8h12l-1 12H7L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>',
            'arrow' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="16" height="16"><path d="M4 12h15"/><path d="M13 6l6 6-6 6"/></svg>',
            'menu' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><path d="M3 7h18M3 12h18M3 17h18"/></svg>',
            'close' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><path d="M6 6l12 12M18 6L6 18"/></svg>',
            'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><path d="M4 10.5L12 4l8 6.5V20H4z"/><path d="M9.5 20v-5h5v5"/></svg>',
            'grid' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><rect x="4" y="4" width="7" height="7"/><rect x="13" y="4" width="7" height="7"/><rect x="4" y="13" width="7" height="7"/><rect x="13" y="13" width="7" height="7"/></svg>',
        ];
        return $icons[$name] ?? '';
    }
}
