<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;
use think\facade\Request;

/**
 * 文章列表排序：按兴趣 / 最新 / 热门 / 关注。
 *
 * 主题统一从这里取排序条和排序结果，不用各自实现一套：
 *   echo feed_sort_tabs();                    // 输出排序条
 *   $rows = feed_sort_apply($rows, 'home');   // 按当前档位排好
 *
 * 默认口径：
 *   - 装了「千人千面」插件 → 出现「按兴趣」并默认选中；
 *   - 没装 / 停用 / 关掉首页场景 → 不出现「按兴趣」，默认「最新」；
 *   - 「关注」只在会员插件与其关注表可用时出现。
 * 所以模板不用判断插件，少一层分支，也少一份重复算法。
 */
class FeedSort
{
    /** 「按兴趣」这一档现在可不可用（交给千人千面插件判断） */
    public static function interestAvailable(): bool
    {
        try {
            if (!class_exists('\plugins\personalize\service\ListOrder')) {
                return false;
            }
            return (bool) \plugins\personalize\service\ListOrder::available();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** 「关注」这一档现在可不可用（会员插件 + 关注表） */
    public static function followAvailable(): bool
    {
        try {
            if (!in_array('member', PluginManager::enabled(), true)) {
                return false;
            }
            if (!class_exists('\plugins\member\service\Member')) {
                return false;
            }
            Db::name('member_follow')->limit(1)->select();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * 当前该用哪一档：pz（按兴趣）/ new（最新）/ hot（热门）/ follow（关注）。
     * 访客点了哪一档就尊重哪一档，不可用的档自动回落。
     */
    public static function current(): string
    {
        $raw = '';
        try {
            $raw = strtolower(trim((string) Request::param('sort', '')));
            if ($raw === '') {
                $raw = strtolower(trim((string) Request::param('feed', '')));
            }
        } catch (\Throwable $e) {
        }

        $map = [
            'hot' => 'hot', 'views' => 'hot',
            'follow' => 'follow', 'following' => 'follow',
            'pz' => 'pz', 'interest' => 'pz',
            'new' => 'new', 'latest' => 'new', 'time' => 'new',
        ];
        $pick = $map[$raw] ?? '';

        if ($pick === 'hot') {
            return 'hot';
        }
        if ($pick === 'follow') {
            return self::followAvailable() ? 'follow' : (self::interestAvailable() ? 'pz' : 'new');
        }
        if ($pick === 'pz') {
            return self::interestAvailable() ? 'pz' : 'new';
        }
        if ($pick === 'new') {
            return 'new';
        }
        return self::interestAvailable() ? 'pz' : 'new';
    }

    /** 排序切换条：按兴趣 / 最新 / 热门 / 关注 */
    public static function tabs(): string
    {
        $on = self::current();
        $q  = [];
        try {
            $q = (array) Request::get();
        } catch (\Throwable $e) {
        }
        // 换排序要回到第一页，也不要把旧的排序参数带过去
        foreach (['sort', 'feed', 'pz', 'page'] as $k) {
            unset($q[$k]);
        }
        $path = '/';
        try {
            $path = '/' . ltrim((string) Request::pathinfo(), '/');
        } catch (\Throwable $e) {
        }
        $link = static function (array $extra) use ($path, $q): string {
            $qq = array_merge($q, $extra);
            return $qq ? $path . '?' . http_build_query($qq) : $path;
        };

        $items = [];
        if (self::interestAvailable()) {
            $items['pz'] = ['label' => '按兴趣', 'url' => $link([])];
        }
        $items['new'] = ['label' => '最新', 'url' => $link(['feed' => 'new'])];
        $items['hot'] = ['label' => '热门', 'url' => $link(['sort' => 'hot'])];
        if (self::followAvailable()) {
            $items['follow'] = ['label' => '关注', 'url' => $link(['sort' => 'follow'])];
        }

        $html = '<nav class="pz-tabs" data-pz-sort="' . e($on) . '" aria-label="文章排序" style="display:inline-flex;align-items:center;gap:4px;'
            . 'padding:3px;border-radius:999px;background:rgba(15,23,42,.06);font-size:13px;line-height:1;vertical-align:middle;flex-wrap:wrap">';
        foreach ($items as $key => $it) {
            $style = 'display:inline-block;padding:6px 14px;border-radius:999px;text-decoration:none;white-space:nowrap;';
            $style .= $key === $on ? 'background:#111827;color:#fff;font-weight:600' : 'color:#475569';
            $html .= '<a class="pz-tab pz-tab--' . $key . ($key === $on ? ' is-on' : '') . '" href="' . e($it['url']) . '"'
                . ' data-sort="' . $key . '"' . ($key === $on ? ' aria-current="true"' : '') . ' rel="nofollow" style="' . $style . '">'
                . e($it['label']) . '</a>';
        }
        $html .= '</nav>';

        return $html;
    }

    /**
     * 需要让数据库先按档位排序时用这个（主题自己分页的模板最合适）：
     *   $order = feed_sort_order('create_time desc, id desc');
     *   $rows  = Db::name('article')->order($order)->page($p, 10)->select();
     *   $rows  = feed_sort_apply($rows, 'home');
     * 只有「热门」能落到 SQL 上；关注和兴趣要拿到行之后才能算，交给 apply()。
     */
    public static function orderSql(string $default = 'create_time desc, id desc'): string
    {
        try {
            return self::current() === 'hot' ? 'views desc, id desc' : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * 主题取完列表后调这个，四种档位一次处理完。
     * pz 走画像重排，hot 按阅读量，follow 关注作者优先，new 原样。
     */
    public static function apply(array $rows, string $scene = 'home'): array
    {
        $rows = array_values($rows);
        if (count($rows) < 2) {
            return $rows;
        }
        $feed = self::current();
        if ($feed === 'hot') {
            $idx = [];
            foreach ($rows as $i => $r) {
                $idx[] = ['i' => $i, 'v' => (int) ($r['views'] ?? 0), 'id' => (int) ($r['id'] ?? 0)];
            }
            usort($idx, static function ($a, $b) {
                return $a['v'] === $b['v'] ? ($b['id'] <=> $a['id']) : ($b['v'] <=> $a['v']);
            });
            $out = [];
            foreach ($idx as $x) {
                $out[] = $rows[$x['i']];
            }
            return $out;
        }
        if ($feed === 'follow') {
            return self::followRank($rows);
        }
        if ($feed === 'pz') {
            try {
                if (class_exists('\plugins\personalize\service\ListOrder')) {
                    return (array) \plugins\personalize\service\ListOrder::maybe($rows, $scene);
                }
            } catch (\Throwable $e) {
            }
        }
        return $rows;
    }

    /**
     * 关注排序：我关注的会员作者写的文章排前面，其余保持原来的顺序。
     * 没登录、没关注、作者对不上会员账号时原样返回，不打扰读者。
     */
    public static function followRank(array $rows): array
    {
        try {
            if (count($rows) < 2 || !self::followAvailable()) {
                return $rows;
            }
            $me  = \plugins\member\service\Member::currentMember();
            $mid = (int) (is_array($me) ? ($me['id'] ?? 0) : 0);
            if ($mid <= 0) {
                return $rows;
            }
            $ids = Db::name('member_follow')->where('member_id', $mid)->column('follow_id');
            if (!$ids) {
                return $rows;
            }
            $names = Db::name('member')->whereIn('id', array_map('intval', $ids))->column('username');
            $names = array_filter(array_map(static fn($v) => mb_strtolower(trim((string) $v), 'UTF-8'), $names));
            if (!$names) {
                return $rows;
            }

            $mine = [];
            $rest = [];
            foreach ($rows as $r) {
                $author = mb_strtolower(trim((string) ($r['author'] ?? '')), 'UTF-8');
                if ($author !== '' && in_array($author, $names, true)) {
                    $mine[] = $r;
                } else {
                    $rest[] = $r;
                }
            }
            return $mine ? array_merge($mine, $rest) : $rows;
        } catch (\Throwable $e) {
            return $rows;
        }
    }
}
