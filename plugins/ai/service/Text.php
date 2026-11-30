<?php
declare(strict_types=1);

namespace plugins\ai\service;

/** 文本清洗与轻量 Markdown 转换，避免引入额外 Composer 依赖 */
class Text
{
    public static function plain(string $html): string
    {
        $text = preg_replace('/<(script|style)[^>]*>.*?<\/\1>/is', ' ', $html) ?? $html;
        $text = preg_replace('/<(br|hr)\s*\/?>/i', "\n", $text) ?? $text;
        $text = preg_replace('/<\/(p|div|h[1-6]|li|tr)>/i', "\n", $text) ?? $text;
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[ \t]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text;
        return trim($text);
    }

    public static function excerpt(string $html, int $length = 160): string
    {
        $text = preg_replace('/\s+/u', ' ', self::plain($html)) ?? '';
        return mb_substr(trim($text), 0, max(1, $length));
    }

    /** 模型可能返回 Markdown、纯文本或 HTML，统一转成安全的文章 HTML */
    public static function toHtml(string $text): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }
        // 去掉模型偶尔包上的代码围栏
        $text = preg_replace('/^```[a-zA-Z]*\s*/', '', $text) ?? $text;
        $text = preg_replace('/\s*```$/', '', $text) ?? $text;

        // 模型有时会把 HTML 当成文本转义成 &lt;p&gt;，先还原一次再判断，避免二次转义。
        if (preg_match('/&lt;(p|h[1-6]|ul|ol|li|div|strong|em|br|table)\b/i', $text)) {
            $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('/<(p|h[1-6]|ul|ol|li|div|strong|em|br|table)\b/i', $decoded)) {
                $text = $decoded;
            }
        }

        // 已经像 HTML 的内容：只做安全清洗
        if (preg_match('/<(p|h[1-6]|ul|ol|li|div|strong|em|br|table)\b/i', $text)) {
            return self::sanitize($text);
        }

        $lines = preg_split('/\n/', str_replace(["\r\n", "\r"], "\n", $text)) ?: [];
        $html  = [];
        $list  = '';
        $para  = [];

        $flushPara = function () use (&$para, &$html) {
            if (!$para) {
                return;
            }
            $p = trim(implode(' ', $para));
            if ($p !== '') {
                $html[] = '<p>' . self::inline($p) . '</p>';
            }
            $para = [];
        };
        $flushList = function () use (&$list, &$html) {
            if ($list !== '') {
                $html[] = $list;
                $list = '';
            }
        };

        foreach ($lines as $line) {
            $trim = trim($line);
            if ($trim === '') {
                $flushPara();
                $flushList();
                continue;
            }
            if (preg_match('/^(#{1,6})\s+(.+)$/u', $trim, $m)) {
                $flushPara();
                $flushList();
                $level = min(4, max(2, strlen($m[1])));
                $html[] = '<h' . $level . '>' . self::inline(trim($m[2])) . '</h' . $level . '>';
                continue;
            }
            if (preg_match('/^[-*]\s+(.+)$/u', $trim, $m)) {
                $flushPara();
                if ($list === '' || !str_starts_with($list, '<ul>')) {
                    $flushList();
                    $list = '<ul>';
                }
                $list .= '<li>' . self::inline(trim($m[1])) . '</li>';
                continue;
            }
            if (preg_match('/^\d+[.、]\s*(.+)$/u', $trim, $m)) {
                $flushPara();
                if ($list === '' || !str_starts_with($list, '<ol>')) {
                    $flushList();
                    $list = '<ol>';
                }
                $list .= '<li>' . self::inline(trim($m[1])) . '</li>';
                continue;
            }
            if (preg_match('/^>\s*(.+)$/u', $trim, $m)) {
                $flushPara();
                $flushList();
                $html[] = '<blockquote><p>' . self::inline(trim($m[1])) . '</p></blockquote>';
                continue;
            }
            $flushList();
            $para[] = $trim;
        }
        $flushPara();
        $flushList();

        return self::sanitize(implode("\n", $html));
    }

    private static function inline(string $text): string
    {
        $text = htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $text) ?? $text;
        $text = preg_replace('/\*(.+?)\*/u', '<em>$1</em>', $text) ?? $text;
        $text = preg_replace('/`(.+?)`/u', '<code>$1</code>', $text) ?? $text;
        return $text;
    }

    /** 移除危险标签、事件属性与 javascript: 链接 */
    public static function sanitize(string $html): string
    {
        $html = preg_replace('/<(script|style|iframe|object|embed|form|input|textarea|select|button)\b[^>]*>.*?<\/\1>/is', '', $html) ?? $html;
        $html = preg_replace('/<(script|style|iframe|object|embed|form|input|textarea|select|button)\b[^>]*\/?>/is', '', $html) ?? $html;
        $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
        $html = preg_replace('/(href|src)\s*=\s*("|\')javascript:[^"\']*\2/i', '$1="#"', $html) ?? $html;
        return trim($html);
    }

    /** 从模型输出或不规范文本中猜一个标题 */
    public static function guessTitle(string $text, string $fallback = 'AI 生成文章'): string
    {
        $plain = self::plain($text);
        $lines = preg_split('/\n/', $plain) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '' && mb_strlen($line) <= 80) {
                return $line;
            }
            if ($line !== '') {
                break;
            }
        }
        return mb_substr($plain !== '' ? $plain : $fallback, 0, 60);
    }

    /** 按字符长度切块，保留少量重叠，提升检索召回 */
    public static function chunk(string $text, int $size = 700, int $overlap = 100): array
    {
        $text = trim($text);
        if ($text === '') {
            return [];
        }
        $len = mb_strlen($text);
        if ($len <= $size) {
            return [$text];
        }
        $chunks = [];
        $start  = 0;
        while ($start < $len) {
            $chunks[] = mb_substr($text, $start, $size);
            $start += max(1, $size - $overlap);
        }
        return $chunks;
    }
}
