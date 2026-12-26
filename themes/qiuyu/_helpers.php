<?php
declare(strict_types=1);

use think\facade\Db;

if (!function_exists('qy_setting')) {
    function qy_setting(string $key, string $default = ''): string
    {
        $value = theme_setting($key, $default);
        return is_string($value) ? $value : (string) $value;
    }
}

if (!function_exists('qy_brand')) {
    function qy_brand(): string
    {
        $name = trim(qy_setting('brand_name', ''));
        return $name !== '' ? $name : (string) setting('site_name', '秋屿手记');
    }
}

if (!function_exists('qy_cover')) {
    function qy_cover($cover, int $seed = 0): string
    {
        $cover = trim((string) $cover);
        $fallbacks = [
            '/theme/assets/img/autumn-field.webp',
            '/theme/assets/img/autumn-desk.webp',
            '/theme/assets/img/autumn-street.webp',
            '/theme/assets/img/autumn-window.webp',
        ];
        if ($cover !== '') {
            if (str_starts_with($cover, 'http://') || str_starts_with($cover, 'https://')) {
                return $cover;
            }
            if (str_starts_with($cover, '/theme/')) {
                $rel = substr($cover, 7);
                if (is_file(__DIR__ . '/' . $rel)) {
                    return $cover;
                }
                return $fallbacks[abs($seed) % count($fallbacks)];
            }
            return '/' . ltrim($cover, '/');
        }
        return $fallbacks[abs($seed) % count($fallbacks)];
    }
}

if (!function_exists('qy_excerpt')) {
    function qy_excerpt(array $row, int $length = 116): string
    {
        $text = trim((string) ($row['summary'] ?? ''));
        if ($text === '') {
            $text = html_entity_decode(strip_tags((string) ($row['content'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        $text = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text) ?? '');
        return mb_substr($text, 0, $length);
    }
}

if (!function_exists('qy_date')) {
    function qy_date($value, string $format = 'Y-m-d'): string
    {
        $time = strtotime((string) $value);
        return $time ? date($format, $time) : (string) $value;
    }
}

if (!function_exists('qy_reading_time')) {
    function qy_reading_time(array $row): int
    {
        $len = mb_strlen(strip_tags((string) ($row['content'] ?? '')));
        return max(1, (int) ceil($len / 420));
    }
}

if (!function_exists('qy_author')) {
    function qy_author(): string
    {
        $name = trim(qy_setting('author_name', ''));
        return $name !== '' ? $name : '转眼天涯';
    }
}

if (!function_exists('qy_cat_name')) {
    function qy_cat_name(int $id): string
    {
        static $map = null;
        if ($map === null) {
            $map = [];
            try {
                foreach (Db::name('category')->field('id,name')->select()->toArray() as $c) {
                    $map[(int) $c['id']] = (string) $c['name'];
                }
            } catch (\Throwable $e) {
                $map = [];
            }
        }
        return $map[$id] ?? '未分类';
    }
}

if (!function_exists('qy_categories')) {
    function qy_categories(): array
    {
        try {
            return Db::name('category')
                ->where('status', 1)
                ->where('pid', 0)
                ->order('sort asc,id asc')
                ->select()
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('qy_cat_counts')) {
    function qy_cat_counts(): array
    {
        $out = [];
        try {
            $rows = Db::name('article')->where('status', 1)->field('category_id')->select()->toArray();
            foreach ($rows as $r) {
                $id = (int) ($r['category_id'] ?? 0);
                $out[$id] = ($out[$id] ?? 0) + 1;
            }
        } catch (\Throwable $e) {
        }
        return $out;
    }
}

if (!function_exists('qy_latest')) {
    function qy_latest(int $limit = 8): array
    {
        try {
            return Db::name('article')
                ->where('status', 1)
                ->order('is_top desc,create_time desc,id desc')
                ->limit($limit)
                ->select()
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('qy_hot')) {
    function qy_hot(int $limit = 6): array
    {
        try {
            return Db::name('article')
                ->where('status', 1)
                ->order('views desc,id desc')
                ->limit($limit)
                ->select()
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('qy_tags')) {
    function qy_tags(int $limit = 22): array
    {
        $tags = [];
        try {
            $rows = Db::name('article')->where('status', 1)->order('id desc')->limit(40)->field('seo_keywords,category_id')->select()->toArray();
            foreach ($rows as $r) {
                $parts = preg_split('/[,，、\s]+/u', (string) ($r['seo_keywords'] ?? '')) ?: [];
                foreach ($parts as $tag) {
                    $tag = trim($tag);
                    if ($tag === '' || mb_strlen($tag) > 10) {
                        continue;
                    }
                    $tags[$tag] = ($tags[$tag] ?? 0) + 1;
                }
            }
        } catch (\Throwable $e) {
        }
        if (!$tags) {
            foreach (qy_categories() as $c) {
                $tags[(string) $c['name']] = 1;
            }
        }
        arsort($tags);
        return array_slice($tags, 0, $limit, true);
    }
}

if (!function_exists('qy_stats')) {
    function qy_stats(): array
    {
        $stats = ['articles' => 0, 'categories' => 0, 'views' => 0, 'comments' => 0, 'tags' => 0];
        try {
            $stats['articles'] = (int) Db::name('article')->where('status', 1)->count();
            $stats['categories'] = (int) Db::name('category')->where('status', 1)->count();
            $stats['views'] = (int) Db::name('article')->where('status', 1)->sum('views');
        } catch (\Throwable $e) {
        }
        try {
            $stats['comments'] = (int) Db::name('comment')->count();
        } catch (\Throwable $e) {
        }
        $stats['tags'] = count(qy_tags(99));
        return $stats;
    }
}

if (!function_exists('qy_archive')) {
    function qy_archive(): array
    {
        $out = [];
        try {
            $rows = Db::name('article')->where('status', 1)->field('id,title,create_time,category_id')->order('create_time desc,id desc')->select()->toArray();
            foreach ($rows as $r) {
                $year = qy_date($r['create_time'], 'Y');
                $out[$year][] = $r;
            }
        } catch (\Throwable $e) {
        }
        return $out;
    }
}

if (!function_exists('qy_nav_items')) {
    function qy_nav_items(): array
    {
        $raw = trim(qy_setting('custom_navs', ''));
        $items = [];
        if ($raw !== '') {
            foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
                $parts = array_map('trim', explode('|', $line));
                if (count($parts) < 2 || $parts[0] === '' || $parts[1] === '') {
                    continue;
                }
                $items[] = [
                    'name' => $parts[0],
                    'url' => $parts[1],
                    'target' => ($parts[2] ?? '_self') === '_blank' ? '_blank' : '_self',
                ];
            }
        }
        if (!$items) {
            $items = [
                ['name' => '首页', 'url' => '/', 'target' => '_self'],
                ['name' => '分类', 'url' => '/p/m-categories', 'target' => '_self'],
                ['name' => '归档', 'url' => '/p/m-archive', 'target' => '_self'],
                ['name' => '关于', 'url' => '/p/m-about', 'target' => '_self'],
            ];
        }
        return $items;
    }
}

if (!function_exists('qy_avatar')) {
    function qy_avatar(): string
    {
        $avatar = trim(qy_setting('author_avatar', ''));
        return $avatar !== '' ? $avatar : '/theme/assets/img/avatar.svg';
    }
}

if (!function_exists('qy_post_url')) {
    function qy_post_url(int $id): string
    {
        return '/' . permalink_prefix('post') . '/' . $id;
    }
}

if (!function_exists('qy_cat_url')) {
    function qy_cat_url(string $slug): string
    {
        return '/' . permalink_prefix('cat') . '/' . rawurlencode($slug);
    }
}

if (!function_exists('qy_page_url')) {
    function qy_page_url(string $slug): string
    {
        return '/' . permalink_prefix('page') . '/' . rawurlencode($slug);
    }
}

if (!function_exists('qy_active')) {
    function qy_active(string $key, string $current): string
    {
        return $key === $current ? ' is-active' : '';
    }
}
