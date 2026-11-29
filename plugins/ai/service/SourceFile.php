<?php
declare(strict_types=1);

namespace plugins\ai\service;

use RuntimeException;
use ZipArchive;

/**
 * 读取用户上传的写作参考资料。
 *
 * 支持 txt / md / csv / docx / xlsx / pptx。
 * docx、xlsx、pptx 本质是 zip + XML，直接用 ZipArchive 解析，不依赖 Composer 扩展。
 * 旧版 doc / xls / ppt 是二进制格式，建议用户在 Office 里另存为新格式后再上传。
 */
class SourceFile
{
    public const MAX_BYTES = 20 * 1024 * 1024;
    public const MAX_CHARS = 12000;

    /**
     * @param object $file ThinkPHP UploadedFile
     * @return array{name:string,ext:string,chars:int,used_chars:int,truncated:bool,text:string}
     */
    public static function extract(object $file, int $maxChars = self::MAX_CHARS): array
    {
        if (!method_exists($file, 'isValid') || !$file->isValid()) {
            throw new RuntimeException('文件上传失败，请重新选择');
        }

        $name = basename((string) $file->getOriginalName());
        $ext  = strtolower((string) $file->getOriginalExtension());
        if ($ext === '') {
            $ext = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
        }
        $allow = ['txt', 'md', 'csv', 'docx', 'xlsx', 'pptx'];
        if (!in_array($ext, $allow, true)) {
            throw new RuntimeException('不支持 .' . $ext . ' 文件。请上传 txt、md、csv、docx、xlsx、pptx；旧版 doc/xls/ppt 请先另存为新格式。');
        }

        $size = (int) $file->getSize();
        if ($size <= 0) {
            throw new RuntimeException('文件是空的，请重新选择');
        }
        if ($size > self::MAX_BYTES) {
            throw new RuntimeException('文件超过 20MB，请压缩或拆分后再上传');
        }

        $path = (string) $file->getPathname();
        if (!is_file($path)) {
            throw new RuntimeException('临时文件不存在，请重新上传');
        }

        $text = match ($ext) {
            'txt', 'md', 'csv' => self::readPlain($path),
            'docx'             => self::readDocx($path),
            'xlsx'             => self::readXlsx($path),
            'pptx'             => self::readPptx($path),
        };
        $text = self::clean($text);
        if ($text === '') {
            throw new RuntimeException('没有从文件里提取到文字。如果是扫描件或图片型文档，请先转成可复制的文字。');
        }

        $chars = mb_strlen($text);
        $truncated = $chars > $maxChars;
        if ($truncated) {
            $text = mb_substr($text, 0, $maxChars);
        }

        return [
            'name'       => $name,
            'ext'        => $ext,
            'chars'      => $chars,
            'used_chars' => mb_strlen($text),
            'truncated'  => $truncated,
            'text'       => $text,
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

        // 保留段落、表格和换行，避免提取后变成一整段。
        $xml = preg_replace('/<w:tab[^>]*\/>/i', "\t", $xml) ?? $xml;
        $xml = preg_replace('/<w:br[^>]*\/>/i', "\n", $xml) ?? $xml;
        $xml = preg_replace('/<\/w:tc>/i', "\t", $xml) ?? $xml;
        $xml = preg_replace('/<\/w:tr>/i', "\n", $xml) ?? $xml;
        $xml = preg_replace('/<\/w:p>/i', "\n", $xml) ?? $xml;
        $text = strip_tags($xml);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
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
        for ($i = 1; $i <= 200; $i++) {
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
