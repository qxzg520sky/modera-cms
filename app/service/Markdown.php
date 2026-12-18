<?php
declare(strict_types=1);

namespace app\service;

/**
 * 极简 Markdown 渲染：够文档库用，不引第三方依赖。
 * 先整段转义，再按行生成标签；链接只允许 http(s) / 站内 / 锚点。
 * 支持：标题、段落、粗斜体、行内代码、代码块、无序/有序列表、引用、分割线、链接、图片、简单表格。
 */
class Markdown
{
    public static function toHtml(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim($text));
        if ($text === '') {
            return '';
        }

        $lines = explode("\n", $text);
        $html = [];
        $para = [];
        $listType = '';
        $inCode = false;
        $code = [];
        $inTable = false;
        $tableRows = [];

        $flushPara = static function () use (&$para, &$html): void {
            if ($para) {
                $html[] = '<p>' . self::inline(implode(' ', $para)) . '</p>';
                $para = [];
            }
        };
        $closeList = static function () use (&$listType, &$html): void {
            if ($listType !== '') {
                $html[] = '</' . $listType . '>';
                $listType = '';
            }
        };
        $flushTable = static function () use (&$inTable, &$tableRows, &$html): void {
            if (!$inTable) {
                return;
            }
            $inTable = false;
            $rows = $tableRows;
            $tableRows = [];
            if (!$rows) {
                return;
            }
            // 第二行是 |---|---| 分隔行，去掉
            if (isset($rows[1]) && preg_match('/^\s*\|?[\s:\-\|]+\|?\s*$/', $rows[1])) {
                unset($rows[1]);
            }
            $out = ['<div class="md-table-wrap"><table>'];
            foreach (array_values($rows) as $i => $row) {
                $cells = array_map('trim', explode('|', trim(trim($row), '|')));
                $tag = $i === 0 ? 'th' : 'td';
                $out[] = '<tr>';
                foreach ($cells as $cell) {
                    $out[] = '<' . $tag . '>' . self::inline($cell) . '</' . $tag . '>';
                }
                $out[] = '</tr>';
            }
            $out[] = '</table></div>';
            $html[] = implode('', $out);
        };

        foreach ($lines as $line) {
            // 代码块
            if (preg_match('/^```([A-Za-z0-9_+\-]*)\s*$/', $line, $m)) {
                if ($inCode) {
                    $html[] = '<pre class="md-code"><code>' . htmlspecialchars(implode("\n", $code), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</code></pre>';
                    $code = [];
                    $inCode = false;
                } else {
                    $flushPara();
                    $closeList();
                    $flushTable();
                    $inCode = true;
                }
                continue;
            }
            if ($inCode) {
                $code[] = $line;
                continue;
            }

            $trim = trim($line);

            // 表格
            if (str_contains($trim, '|') && preg_match('/^\|?.+\|.+\|?$/', $trim)) {
                if (!$inTable) {
                    $flushPara();
                    $closeList();
                    $inTable = true;
                }
                $tableRows[] = $trim;
                continue;
            }
            $flushTable();

            if ($trim === '') {
                $flushPara();
                // 空行不立刻结束列表：Markdown 允许列表项之间隔空行，
                // 这里提前 closeList() 会把一个有序列表拆成多个 <ol>，编号全部从 1 重来。
                continue;
            }

            // 分割线
            if (preg_match('/^(\-{3,}|\*{3,}|_{3,})$/', $trim)) {
                $flushPara();
                $closeList();
                $html[] = '<hr>';
                continue;
            }

            // 标题
            if (preg_match('/^(#{1,6})\s+(.+)$/u', $trim, $m)) {
                $flushPara();
                $closeList();
                $level = min(6, max(2, strlen($m[1])));
                $html[] = '<h' . $level . ' id="' . self::anchor($m[2]) . '">' . self::inline(trim($m[2])) . '</h' . $level . '>';
                continue;
            }

            // 引用
            if (preg_match('/^>\s?(.*)$/u', $trim, $m)) {
                $flushPara();
                $closeList();
                $html[] = '<blockquote><p>' . self::inline($m[1]) . '</p></blockquote>';
                continue;
            }

            // 列表
            if (preg_match('/^[-*+]\s+(.+)$/u', $trim, $m)) {
                $flushPara();
                if ($listType !== 'ul') {
                    $closeList();
                    $html[] = '<ul>';
                    $listType = 'ul';
                }
                $html[] = '<li>' . self::inline($m[1]) . '</li>';
                continue;
            }
            if (preg_match('/^\d+[.、]\s*(.+)$/u', $trim, $m)) {
                $flushPara();
                if ($listType !== 'ol') {
                    $closeList();
                    $html[] = '<ol>';
                    $listType = 'ol';
                }
                $html[] = '<li>' . self::inline($m[1]) . '</li>';
                continue;
            }

            $closeList();
            $para[] = $trim;
        }

        if ($inCode) {
            $html[] = '<pre class="md-code"><code>' . htmlspecialchars(implode("\n", $code), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</code></pre>';
        }
        $flushPara();
        $closeList();
        $flushTable();

        return implode("\n", $html);
    }

    private static function inline(string $text): string
    {
        $text = htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // 图片
        $text = preg_replace_callback('/!\[([^\]]*)\]\(([^)\s]+)(?:\s+"[^"]*")?\)/u', static function ($m) {
            $url = self::safeUrl(html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($url === '') {
                return e($m[1]);
            }
            return '<img src="' . e($url) . '" alt="' . e($m[1]) . '" loading="lazy">';
        }, $text) ?? $text;

        // 链接
        $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)(?:\s+"[^"]*")?\)/u', static function ($m) {
            $url = self::safeUrl(html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($url === '') {
                return $m[1];
            }
            $external = preg_match('#^https?://#i', $url) ? ' target="_blank" rel="noopener nofollow"' : '';
            return '<a href="' . e($url) . '"' . $external . '>' . $m[1] . '</a>';
        }, $text) ?? $text;

        $text = preg_replace('/`([^`]+)`/u', '<code>$1</code>', $text) ?? $text;
        $text = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $text) ?? $text;
        $text = preg_replace('/(?<!\*)\*(?!\*)(.+?)(?<!\*)\*(?!\*)/u', '<em>$1</em>', $text) ?? $text;
        $text = preg_replace('/~~(.+?)~~/u', '<del>$1</del>', $text) ?? $text;
        return $text;
    }

    private static function safeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        if ($url[0] === '#' || str_starts_with($url, '/')) {
            return $url;
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        if (preg_match('#^mailto:#i', $url)) {
            return $url;
        }
        return '';
    }

    private static function anchor(string $text): string
    {
        $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text) ?? '';
        return trim(mb_strtolower($slug), '-') ?: 'section';
    }
}
