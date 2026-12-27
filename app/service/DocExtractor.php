<?php
declare(strict_types=1);

namespace app\service;

use RuntimeException;
use ZipArchive;

/**
 * 文档正文提取：系统级能力，不依赖 AI 插件。
 *
 * 直接支持：txt / md / markdown / csv / docx / xlsx / pptx / pdf（有 pdftotext 时）。
 * 老格式 doc / xls / ppt：优先调用 antiword / catdoc / libreoffice 转换；
 * 服务器没装这些命令时给出明确提示，不影响文档下载和前台展示。
 */
class DocExtractor
{
    public const MAX_BYTES = 50 * 1024 * 1024;
    public const MAX_CHARS = 200000;

    public static function plainExts(): array
    {
        return ['txt', 'md', 'markdown', 'csv'];
    }

    public static function officeExts(): array
    {
        return ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
    }

    public static function allExts(): array
    {
        return array_merge(self::plainExts(), self::officeExts(), ['pdf']);
    }

    /**
     * @return array{ext:string,text:string,chars:int,truncated:bool,warning:string}
     */
    public static function extractPath(string $path, string $ext, string $name = '', int $maxChars = self::MAX_CHARS): array
    {
        if (!is_file($path)) {
            throw new RuntimeException('文件不存在或已被移动');
        }
        $size = (int) filesize($path);
        if ($size <= 0) {
            throw new RuntimeException('文件是空的');
        }
        if ($size > self::MAX_BYTES) {
            throw new RuntimeException('文件超过 ' . (int) (self::MAX_BYTES / 1024 / 1024) . 'MB，无法建立检索索引');
        }

        $ext = strtolower($ext);
        if (!in_array($ext, self::allExts(), true)) {
            throw new RuntimeException('暂不支持解析 .' . $ext . ' 文档');
        }

        $warning = '';
        switch ($ext) {
            case 'txt':
            case 'md':
            case 'markdown':
            case 'csv':
                $text = self::readPlain($path);
                break;
            case 'docx':
                $text = self::readDocx($path);
                break;
            case 'xlsx':
                $text = self::readXlsx($path);
                break;
            case 'pptx':
                $text = self::readPptx($path);
                break;
            case 'pdf':
                $text = self::readPdf($path);
                break;
            default:
                $text = self::readLegacyOffice($path, $ext, $warning);
                break;
        }

        $text = self::clean($text);
        if ($text === '') {
            throw new RuntimeException('没有从文件里提取到文字，可能是扫描件或纯图片文档');
        }

        // Markdown 要保留原始标记和链接，前台直接渲染；CSV/XLSX 保留制表结构，也不做压缩。
        if (!in_array($ext, ['csv', 'xlsx', 'md', 'markdown'], true)) {
            $text = self::condense($text, (string) pathinfo($name !== '' ? $name : $path, PATHINFO_FILENAME));
        }

        $chars = mb_strlen($text);
        $truncated = $chars > $maxChars;
        if ($truncated) {
            $cut = mb_substr($text, 0, $maxChars);
            $pos = mb_strrpos($cut, "\n");
            if ($pos !== false && $pos > (int) ($maxChars * 0.7)) {
                $cut = mb_substr($cut, 0, $pos);
            }
            $text = rtrim($cut);
        }

        return [
            'ext'       => $ext,
            'text'      => $text,
            'chars'     => $chars,
            'truncated' => $truncated,
            'warning'   => $warning,
        ];
    }

    private static function readPlain(string $path): string
    {
        $raw = @file_get_contents($path);
        if ($raw === false) {
            throw new RuntimeException('读取文本文件失败');
        }
        return self::toUtf8($raw);
    }

    private static function readDocx(string $path): string
    {
        $zip = self::openZip($path, 'Word');
        $xml = $zip->getFromName('word/document.xml');
        if ($xml === false || $xml === '') {
            $zip->close();
            throw new RuntimeException('这个 Word 文件里没有正文，或文件不是有效的 .docx');
        }

        // 表格单独处理：一行一条记录、单元格用制表符分隔，避免每个单元格被当成一个段落。
        $tables = [];
        $xml = preg_replace_callback('/<w:tbl\b[^>]*>.*?<\/w:tbl>/is', static function (array $m) use (&$tables): string {
            $t = $m[0];
            $t = preg_replace('/<w:tab[^>]*\/>/i', ' ', $t) ?? $t;
            $t = preg_replace('/<w:br[^>]*\/>/i', ' ', $t) ?? $t;
            $t = preg_replace('/<\/w:tc>/i', "\t", $t) ?? $t;
            $t = preg_replace('/<\/w:tr>/i', "\n", $t) ?? $t;
            $t = preg_replace('/<\/w:p>/i', ' ', $t) ?? $t;
            $t = html_entity_decode(strip_tags($t), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $t = preg_replace('/[ ]+/u', ' ', $t) ?? $t;
            $t = preg_replace('/ *\t */u', "\t", $t) ?? $t;
            $t = preg_replace('/\n{2,}/', "\n", $t) ?? $t;
            $key = "\n@@MODERATBL" . count($tables) . "@@\n";
            $tables[$key] = trim($t);
            return "\n" . $key . "\n";
        }, $xml) ?? $xml;

        // 保留段落、表格和换行，避免提取后变成一整段。
        $xml = preg_replace('/<w:tab[^>]*\/>/i', "\t", $xml) ?? $xml;
        $xml = preg_replace('/<w:br[^>]*\/>/i', "\n", $xml) ?? $xml;
        $xml = preg_replace('/<\/w:tc>/i', "\t", $xml) ?? $xml;
        $xml = preg_replace('/<\/w:tr>/i', "\n", $xml) ?? $xml;
        // 段落之间留一个空行，前台按纯文本展示时才有段落层次，不会糊成一整块。
        $xml = preg_replace('/<\/w:p>/i', "\n\n", $xml) ?? $xml;
        $text = strip_tags($xml);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($tables) {
            $text = strtr($text, $tables);
        }
        $zip->close();
        return $text;
    }

    private static function readXlsx(string $path): string
    {
        $zip = self::openZip($path, 'Excel');
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        $shared = [];
        if ($sharedXml !== false && $sharedXml !== '') {
            $dom = self::loadXml($sharedXml);
            $xpath = new \DOMXPath($dom);
            $xpath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            foreach ($xpath->query('//x:si') ?: [] as $si) {
                $shared[] = self::nodeText($si);
            }
        }

        $lines = [];
        $sheetIndex = 0;
        for ($i = 1; $i <= 100; $i++) {
            $sheetXml = $zip->getFromName('xl/worksheets/sheet' . $i . '.xml');
            if ($sheetXml === false || $sheetXml === '') {
                break;
            }
            $sheetIndex++;
            $lines[] = '【工作表 ' . $sheetIndex . '】';
            $dom = self::loadXml($sheetXml);
            $xpath = new \DOMXPath($dom);
            $xpath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

            foreach ($xpath->query('//x:row') ?: [] as $row) {
                $cells = [];
                foreach ($xpath->query('./x:c', $row) ?: [] as $cell) {
                    /** @var \DOMElement $cell */
                    $type = (string) $cell->getAttribute('t');
                    if ($type === 's') {
                        $v = $xpath->query('./x:v', $cell)->item(0);
                        $idx = $v ? (int) trim($v->textContent) : -1;
                        $cells[] = $shared[$idx] ?? '';
                        continue;
                    }
                    if ($type === 'inlineStr') {
                        $cells[] = self::nodeText($xpath->query('./x:is', $cell)->item(0));
                        continue;
                    }
                    $v = $xpath->query('./x:v', $cell)->item(0);
                    $cells[] = $v ? trim($v->textContent) : '';
                }
                $line = trim(implode("\t", $cells));
                if ($line !== '') {
                    $lines[] = $line;
                }
            }
        }
        $zip->close();

        if ($sheetIndex === 0) {
            throw new RuntimeException('这个 Excel 文件里没有可读取的工作表');
        }
        return implode("\n", $lines);
    }

    private static function readPptx(string $path): string
    {
        $zip = self::openZip($path, 'PPT');
        $lines = [];
        $slideIndex = 0;
        for ($i = 1; $i <= 300; $i++) {
            $slideXml = $zip->getFromName('ppt/slides/slide' . $i . '.xml');
            if ($slideXml === false || $slideXml === '') {
                break;
            }
            $slideIndex++;
            $texts = [];
            if (preg_match_all('/<a:t[^>]*>(.*?)<\/a:t>/s', $slideXml, $m)) {
                foreach ($m[1] as $value) {
                    $value = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $value = trim($value);
                    if ($value !== '') {
                        $texts[] = $value;
                    }
                }
            }
            if ($texts) {
                $lines[] = '【第 ' . $slideIndex . ' 页】';
                $lines[] = implode("\n", $texts);
            }
        }
        $zip->close();

        if ($slideIndex === 0) {
            throw new RuntimeException('这个 PPT 文件里没有可读取的幻灯片');
        }
        return implode("\n\n", $lines);
    }

    /** PDF：有 pdftotext 就用，没有则尝试从文件流里抠可读字符串 */
    private static function readPdf(string $path): string
    {
        $bin = self::which('pdftotext');
        if ($bin !== '') {
            $out = tempnam(sys_get_temp_dir(), 'doctxt_');
            if ($out !== false) {
                @exec(escapeshellarg($bin) . ' -enc UTF-8 -q ' . escapeshellarg($path) . ' ' . escapeshellarg($out) . ' 2>&1', $o, $code);
                if ($code === 0 && is_file($out)) {
                    $text = (string) file_get_contents($out);
                    @unlink($out);
                    if (trim($text) !== '') {
                        return $text;
                    }
                }
                @unlink($out);
            }
        }

        $raw = (string) @file_get_contents($path);
        if (preg_match_all('/\((?:\\.|[^\\()])+\)\s*Tj/s', $raw, $m)) {
            $text = '';
            foreach ($m[0] as $piece) {
                $text .= preg_replace('/^\(|\)\s*Tj$/s', '', $piece) . "\n";
            }
            $text = str_replace(['\\(', '\\)', '\\\\'], ['(', ')', '\\'], $text);
            if (trim($text) !== '') {
                return $text;
            }
        }
        throw new RuntimeException('PDF 里没有可提取的文字，可能是扫描版；服务器装 pdftotext 后可自动解析文字版 PDF');
    }

    /** 老式 doc/xls/ppt：靠 antiword / catdoc / libreoffice，命令行不存在时明确报错 */
    private static function readLegacyOffice(string $path, string $ext, string &$warning): string
    {
        if ($ext === 'doc') {
            $antiword = self::which('antiword');
            if ($antiword !== '') {
                $out = [];
                @exec(escapeshellarg($antiword) . ' ' . escapeshellarg($path) . ' 2>&1', $out, $code);
                $text = implode("\n", $out);
                if ($code === 0 && trim($text) !== '') {
                    return $text;
                }
            }
            $catdoc = self::which('catdoc');
            if ($catdoc !== '') {
                $out = [];
                @exec(escapeshellarg($catdoc) . ' ' . escapeshellarg($path) . ' 2>&1', $out, $code);
                $text = implode("\n", $out);
                if ($code === 0 && trim($text) !== '') {
                    return $text;
                }
            }
        }

        $soffice = self::which('soffice');
        if ($soffice === '') {
            $soffice = self::which('libreoffice');
        }
        if ($soffice !== '') {
            $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'docconv_' . bin2hex(random_bytes(4));
            @mkdir($dir, 0775, true);
            $target = $ext === 'doc' ? 'docx' : ($ext === 'xls' ? 'xlsx' : 'pptx');
            @exec(escapeshellarg($soffice) . ' --headless --convert-to ' . $target . ' --outdir ' . escapeshellarg($dir) . ' ' . escapeshellarg($path) . ' 2>&1', $o, $code);
            $converted = glob($dir . DIRECTORY_SEPARATOR . '*.' . $target) ?: [];
            if ($code === 0 && $converted) {
                $file = (string) $converted[0];
                $text = match ($target) {
                    'docx' => self::readDocx($file),
                    'xlsx' => self::readXlsx($file),
                    'pptx' => self::readPptx($file),
                };
                @unlink($file);
                @rmdir($dir);
                if (trim($text) !== '') {
                    return $text;
                }
            }
            @rmdir($dir);
        }

        $warning = '老式 .' . $ext . ' 需要服务器安装 antiword / catdoc / LibreOffice 才能提取正文；文件仍可下载和在线预览（浏览器支持时）。';
        throw new RuntimeException($warning);
    }

    /** 供文档富预览用的 LibreOffice 可执行文件；找不到返回空串 */
    public static function sofficePath(): string
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $bin = self::which('soffice');
        if ($bin === '') {
            $bin = self::which('libreoffice');
        }
        if ($bin === '' && DIRECTORY_SEPARATOR === '\\') {
            foreach ([
                'C:\\Program Files\\LibreOffice\\program\\soffice.exe',
                'C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe',
            ] as $guess) {
                if (is_file($guess)) {
                    $bin = $guess;
                    break;
                }
            }
        }
        return $cached = $bin;
    }

    private static function which(string $cmd): string
    {
        $path = @shell_exec('command -v ' . escapeshellarg($cmd) . ' 2>/dev/null');
        if (is_string($path)) {
            $path = trim($path);
            if ($path !== '' && is_executable($path)) {
                return $path;
            }
        }
        if (DIRECTORY_SEPARATOR === '\\') {
            $out = @shell_exec('where ' . escapeshellarg($cmd) . ' 2>NUL');
            if (is_string($out)) {
                $line = trim(strtok($out, "\r\n") ?: '');
                if ($line !== '' && is_file($line)) {
                    return $line;
                }
            }
        }
        return '';
    }

    private static function openZip(string $path, string $label): ZipArchive
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('无法打开这个 ' . $label . ' 文件，可能已损坏或扩展名不匹配');
        }
        return $zip;
    }

    private static function loadXml(string $xml): \DOMDocument
    {
        $dom = new \DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $ok = $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (!$ok) {
            throw new RuntimeException('文档内部 XML 解析失败，请另存一次后重试');
        }
        return $dom;
    }

    private static function nodeText(?\DOMNode $node): string
    {
        if (!$node) {
            return '';
        }
        $text = '';
        foreach ($node->childNodes as $child) {
            if ($child instanceof \DOMText) {
                $text .= $child->nodeValue;
            } elseif ($child instanceof \DOMElement) {
                $text .= self::nodeText($child);
            }
        }
        return trim(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    private static function toUtf8(string $raw): string
    {
        if (mb_check_encoding($raw, 'UTF-8')) {
            return $raw;
        }
        $enc = mb_detect_encoding($raw, ['GB18030', 'GBK', 'BIG5', 'UTF-16LE', 'UTF-16BE'], true);
        if ($enc !== false) {
            $raw = mb_convert_encoding($raw, 'UTF-8', $enc);
        }
        return $raw;
    }

    private static function condense(string $text, string $title = ''): string
    {
        $lines = preg_split('/\n/', $text) ?: [];
        $items = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                // 保留段落之间的空行，避免 Word/PDF 抽出来全挤在一起。
                if ($items && end($items) !== '') {
                    $items[] = '';
                }
                continue;
            }
            $line = preg_replace('/https?:\/\/\S+/iu', ' ', $line) ?? $line;
            $line = preg_replace('/\[\d+(?:\s*-\s*\d+)?\]/u', '', $line) ?? $line;
            $line = preg_replace('/[ ]+/u', ' ', $line) ?? $line;
            $line = trim($line);
            if ($line !== '') {
                $items[] = $line;
            }
        }
        while ($items && $items[0] === '') {
            array_shift($items);
        }
        while ($items && end($items) === '') {
            array_pop($items);
        }

        if ($title !== '' && mb_strlen($title) >= 4) {
            $total = count($items);
            foreach ($items as $i => $line) {
                if ($i > 0 && $i < (int) ($total * 0.4) && mb_strpos($line, $title) !== false && mb_strlen($line) >= mb_strlen($title) + 6) {
                    $items = array_slice($items, $i);
                    break;
                }
            }
        }

        $count = count($items);
        if ($count < 60) {
            return implode("\n", $items);
        }

        $total = 0;
        $short = 0;
        foreach ($items as $line) {
            $len = mb_strlen($line);
            $total += $len;
            if ($len < 20) {
                $short++;
            }
        }
        $avg = $total / max(1, $count);

        $navHits = preg_match_all('/(百度首页|首页|消息|商城|设置|播报|编辑|讨论|收藏|登录|注册|目录|参考资料)/u', $text);
        if ($avg >= 32 || $short / $count < 0.55 || $navHits < 6) {
            return implode("\n", $items);
        }

        $keep = [];
        foreach ($items as $i => $line) {
            $len = mb_strlen($line);
            if ($len >= 30) {
                $keep[] = $line;
                continue;
            }
            if ($len >= 16 && preg_match('/[。！？；：]$/u', $line)) {
                $keep[] = $line;
                continue;
            }
            if ($len <= 20) {
                if (preg_match('/^(?:\d{1,2}:\d{2}|\d{1,4})$/u', $line)) {
                    continue;
                }
                $next = $i + 1 < $count ? $items[$i + 1] : '';
                if (mb_strlen($next) >= 30 && !preg_match('/^(首页|消息|商城|设置|播报|编辑|讨论|收藏|赞|目录|参考资料|登录|注册|搜索|帮助|反馈|订阅)/u', $line)) {
                    $keep[] = $line;
                }
            }
        }

        $clean = implode("\n", $keep);
        return mb_strlen($clean) >= 300 ? $clean : implode("\n", $items);
    }

    private static function clean(string $text): string
    {
        $text = str_replace(["\r\n", "\r", "\xC2\xA0"], ["\n", "\n", ' '], $text);
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? $text;
        $text = preg_replace('/[ ]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\n[ ]+/u', "\n", $text) ?? $text;
        $text = preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text;
        return trim($text);
    }
}
