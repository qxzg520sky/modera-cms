<?php
declare(strict_types=1);

namespace app\service;

/**
 * 首页动态内容兜底：
 * 部分行业模板首页把品牌、导航、文案写死在模板里，切换后后台的栏目和文章全部消失，
 * 与「前台后台同一套数据」的承诺冲突。在首页渲染完成后检查后台栏目与文章是否
 * 已出现在 HTML 中；缺哪块补哪块，用中性样式附在页脚前，不破坏原模板视觉，
 * 也不需要用户手工导入任何 demo-content.sql。
 */
class ContentFallback
{
    public static function inject(string $html, array $data): string
    {
        if (($data['__tpl'] ?? '') !== 'index' || str_contains($html, 'data-modera-content-fallback')) {
            return $html;
        }
        $articles = array_merge(
            (array) ($data['articles'] ?? []),
            (array) ($data['homeArticles'] ?? []),
            (array) ($data['sticky'] ?? [])
        );
        $nav = (array) ($data['nav'] ?? []);
        if (!$articles && !$nav) {
            return $html;
        }

        // 命中 2 条以上才算真正接入了后台数据，避免恰好撞上一个同名栏目/标题造成误判
        $hasArticle = self::countTitles($html, $articles, ['title']) >= 2;
        $navNeed    = max(1, min(2, count($nav)));
        $hasNav     = self::countTitles($html, $nav, ['name']) >= $navNeed;
        if ($hasArticle && $hasNav) {
            return $html;
        }

        $esc = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        $parts = [];
        if (!$hasNav && $nav) {
            $links = [];
            foreach ($nav as $cat) {
                $slug = (string) ($cat['slug'] ?? '');
                if ($slug === '') {
                    continue;
                }
                $href = lang_path('/' . permalink_prefix('cat') . '/' . rawurlencode($slug));
                $links[] = '<a href="' . $esc($href) . '">' . $esc($cat['name'] ?? '') . '</a>';
                foreach ((array) ($cat['children'] ?? []) as $child) {
                    $cslug = (string) ($child['slug'] ?? '');
                    if ($cslug === '') {
                        continue;
                    }
                    $chref = lang_path('/' . permalink_prefix('cat') . '/' . rawurlencode($cslug));
                    $links[] = '<a href="' . $esc($chref) . '">' . $esc($child['name'] ?? '') . '</a>';
                }
            }
            if ($links) {
                $parts[] = '<div class="modera-fallback-nav" style="display:flex;flex-wrap:wrap;gap:10px 18px;align-items:center;padding:14px 20px;background:#f8fafc;border-top:1px solid #e5e7eb;font-size:13px">'
                    . '<strong style="font-weight:600;color:#0f172a">' . $esc(lang('栏目导航')) . '：</strong>'
                    . implode('', $links) . '</div>';
            }
        }
        if (!$hasArticle && $articles) {
            $items = [];
            $seen  = [];
            foreach ($articles as $row) {
                $id = (int) ($row['id'] ?? 0);
                if ($id <= 0 || isset($seen[$id])) {
                    continue;
                }
                $seen[$id] = true;
                $slug = (string) ($row['slug'] ?? '');
                $key  = $slug !== '' ? $slug : (string) $id;
                $href = lang_path('/' . permalink_prefix('post') . '/' . rawurlencode($key));
                $summary = trim((string) ($row['summary'] ?? ''));
                $summary = $summary !== '' ? mb_substr(strip_tags($summary), 0, 90) : '';
                $items[] = '<li style="padding:12px 0;border-bottom:1px solid #eef2f7;list-style:none">'
                    . '<a href="' . $esc($href) . '" style="color:#0f172a;font-weight:600;text-decoration:none;font-size:15px">' . $esc($row['title'] ?? '') . '</a>'
                    . ($summary !== '' ? '<p style="margin:6px 0 0;color:#64748b;font-size:12.5px;line-height:1.6">' . $esc($summary) . '</p>' : '')
                    . '</li>';
                if (count($items) >= 6) {
                    break;
                }
            }
            if ($items) {
                $parts[] = '<div class="modera-fallback-news" style="max-width:1120px;margin:0 auto;padding:28px 20px;color:#0f172a">'
                    . '<h2 style="margin:0 0 8px;font-size:20px;font-weight:700">' . $esc(lang('最新文章')) . '</h2>'
                    . '<p style="margin:0 0 12px;color:#64748b;font-size:12px">来自后台内容 · 换模板不换数据</p>'
                    . '<ul style="margin:0;padding:0">' . implode('', $items) . '</ul></div>';
            }
        }
        if (!$parts) {
            return $html;
        }

        $block = "\n<!--modera-content-fallback--><section data-modera-content-fallback style=\"background:#fff;color:#0f172a;font-family:system-ui,-apple-system,'PingFang SC','Microsoft YaHei',sans-serif\">"
            . implode('', $parts) . '</section>';

        $pos = stripos($html, '</footer');
        if ($pos === false) {
            $pos = stripos($html, '</body>');
        }
        return $pos !== false ? substr($html, 0, $pos) . $block . substr($html, $pos) : $html . $block;
    }

    /** 统计页面中已出现的后台标题/栏目名数量（忽略空白与 HTML 转义差异） */
    private static function countTitles(string $html, array $rows, array $fields): int
    {
        // 剔除脚本与样式内容：轮播等插件会在 <script> 里塞入后台文章 JSON，
        // strip_tags 不会去掉脚本正文，否则会把不可见数据误判成「页面已展示后台内容」。
        $visible = preg_replace('#<(script|style|noscript)\b[^>]*>.*?</\1>#is', '', $html) ?? $html;
        $plain = html_entity_decode(strip_tags($visible), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/\s+/u', '', $plain) ?? '';
        $hit   = 0;
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            foreach ($fields as $field) {
                $title = trim((string) ($row[$field] ?? ''));
                if ($title === '') {
                    continue;
                }
                $needle = preg_replace('/\s+/u', '', html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '';
                if ($needle !== '' && mb_strpos($plain, $needle) !== false) {
                    $hit++;
                    break;
                }
            }
        }
        return $hit;
    }
}
