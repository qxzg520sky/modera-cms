<?php
declare(strict_types=1);

namespace app\service;

use DOMDocument;
use DOMElement;
use DOMXPath;
use RuntimeException;
use ZipArchive;

/**
 * 文档富预览：把 docx / xlsx / pptx（以及 LibreOffice 能转的 doc/xls/ppt）
 * 解析成带标题、段落、表格、图片的 HTML，图片抽到 public 下按内容哈希缓存。
 *
 * 与 DocExtractor 的分工：DocExtractor 只抽纯文字给检索用；
 * 这一层负责"看起来像文档"，前台详情页直接套纸张版式输出。
 */
class DocRender
{
    public const MAX_BLOCKS = 4000;
    public const MAX_ROWS = 3000;
    public const MAX_IMAGES = 120;

    /** 前台可富渲染的扩展名 */
    public static function supports(string $ext): bool
    {
        return in_array(strtolower($ext), ['docx', 'xlsx', 'pptx', 'doc', 'xls', 'ppt'], true);
    }

    /**
     * @return array{ok:bool,html:string,toc:array,intro:string,error:string,stats:array}
     */
    public static function render(array $doc): array
    {
        $id  = (int) ($doc['id'] ?? 0);
        $ext = strtolower((string) ($doc['ext'] ?? ''));
        $empty = ['ok' => false, 'html' => '', 'toc' => [], 'intro' => '', 'error' => '', 'stats' => []];

        if ($id <= 0 || !self::supports($ext)) {
            return $empty + ['error' => '这种格式不做富预览'];
        }
        try {
            $abs = DocLibrary::absolutePath($doc);
        } catch (\Throwable $e) {
            return $empty + ['error' => $e->getMessage()];
        }

        $hash = substr(sha1($abs . '|' . filesize($abs) . '|' . filemtime($abs)), 0, 12);
        $relDir  = 'uploads/docs-render/' . $id . '-' . $hash;
        $absDir  = rtrim(root_path(), '/\\') . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relDir);
        $urlDir  = '/' . $relDir;
        $cacheHtml = $absDir . DIRECTORY_SEPARATOR . 'index.html';
        $cacheToc  = $absDir . DIRECTORY_SEPARATOR . 'toc.json';

        if (is_file($cacheHtml)) {
            $html = (string) file_get_contents($cacheHtml);
            $toc  = json_decode((string) @file_get_contents($cacheToc), true);
            if ($html !== '') {
                return [
                    'ok'    => true,
                    'html'  => $html,
                    'toc'   => is_array($toc) ? $toc : [],
                    'intro' => '',
                    'error' => '',
                    'stats' => ['cached' => true],
                ];
            }
        }

        try {
            if (!is_dir($absDir . DIRECTORY_SEPARATOR . 'media')) {
                @mkdir($absDir . DIRECTORY_SEPARATOR . 'media', 0775, true);
            }
            $toc = [];
            $intro = '';
            $stats = ['images' => 0];
            $converted = self::prepare($abs, $ext);
            $file = $converted['file'];
            $srcExt = $converted['ext'];
            $mediaBase = $absDir . DIRECTORY_SEPARATOR . 'media';

            $html = match ($srcExt) {
                'docx' => self::renderDocx($file, $mediaBase, $urlDir . '/media', $toc, $stats),
                'xlsx' => self::renderXlsx($file, $toc, $stats),
                'pptx' => self::renderPptx($file, $mediaBase, $urlDir . '/media', $toc, $stats),
                default => throw new RuntimeException('无法渲染 .' . $srcExt),
            };
            if ($converted['tmp'] !== '') {
                @unlink($converted['tmp']);
            }
            $html = trim($html);
            if ($html === '') {
                throw new RuntimeException('文档里没有可展示的内容');
            }

            @file_put_contents($cacheHtml, $html);
            @file_put_contents($cacheToc, json_encode($toc, JSON_UNESCAPED_UNICODE));

            return ['ok' => true, 'html' => $html, 'toc' => $toc, 'intro' => $intro, 'error' => '', 'stats' => $stats];
        } catch (\Throwable $e) {
            return $empty + ['error' => $e->getMessage()];
        }
    }

    /** doc/xls/ppt 先用 LibreOffice 转成 OOXML；已是 OOXML 的直接用 */
    private static function prepare(string $abs, string $ext): array
    {
        if (in_array($ext, ['docx', 'xlsx', 'pptx'], true)) {
            return ['file' => $abs, 'ext' => $ext, 'tmp' => ''];
        }
        $soffice = DocExtractor::sofficePath();
        if ($soffice === '') {
            throw new RuntimeException('老式 .' . $ext . ' 的在线预览需要服务器装 LibreOffice；文件可以下载后用本地软件打开');
        }
        $target = $ext === 'doc' ? 'docx' : ($ext === 'xls' ? 'xlsx' : 'pptx');
        $outDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'docrender_' . bin2hex(random_bytes(4));
        @mkdir($outDir, 0775, true);
        $cmd = escapeshellarg($soffice) . ' --headless --norestore --convert-to ' . $target
            . ' --outdir ' . escapeshellarg($outDir) . ' ' . escapeshellarg($abs) . ' 2>&1';
        @exec($cmd, $o, $code);
        $files = glob($outDir . DIRECTORY_SEPARATOR . '*.' . $target) ?: [];
        if (!$files) {
            @rmdir($outDir);
            throw new RuntimeException('LibreOffice 没能转换这个文件，可能是加密或损坏');
        }
        return ['file' => (string) $files[0], 'ext' => $target, 'tmp' => (string) $files[0]];
    }

    /* ==================== DOCX ==================== */

    private static function renderDocx(string $path, string $mediaDir, string $mediaUrl, array &$toc, array &$stats): string
    {
        $zip = self::openZip($path);
        $xml = $zip->getFromName('word/document.xml');
        if ($xml === false || $xml === '') {
            $zip->close();
            throw new RuntimeException('这个 Word 文件里没有正文');
        }
        $rels = self::docxRels($zip);
        // 注意：这里不能关 zip，正文里的图片要从同一个压缩包里取

        $dom = self::loadXml($xml);
        $xp  = new DOMXPath($dom);
        $xp->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xp->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $xp->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $xp->registerNamespace('wp', 'http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing');
        $xp->registerNamespace('v', 'urn:schemas-microsoft-com:vml');

        $body = $xp->query('//w:body')->item(0);
        if (!$body) {
            throw new RuntimeException('Word 正文结构异常');
        }

        $out = [];
        $blocks = 0;
        $headingNo = 0;
        foreach ($body->childNodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }
            if (++$blocks > self::MAX_BLOCKS) {
                $out[] = '<p class="dr-trunc">内容较长，预览只显示前 ' . self::MAX_BLOCKS . ' 段，完整内容请下载原文件。</p>';
                break;
            }
            $name = $node->localName;
            if ($name === 'p') {
                $level = self::docxHeadingLevel($node, $xp);
                if ($level > 0) {
                    $text = trim(self::docxInline($node, $xp, $rels, $mediaDir, $mediaUrl, $stats, false));
                    if ($text === '') {
                        continue;
                    }
                    $headingNo++;
                    $id = 'sec-' . $headingNo;
                    $tag = 'h' . min(4, max(2, $level + 1));
                    $out[] = '<' . $tag . ' id="' . $id . '">' . $text . '</' . $tag . '>';
                    $toc[] = ['id' => $id, 'text' => trim(strip_tags($text)), 'level' => min(3, max(1, $level))];
                    continue;
                }
                $inner = self::docxInline($node, $xp, $rels, $mediaDir, $mediaUrl, $stats, true);
                if (trim(strip_tags($inner)) === '' && strpos($inner, '<img') === false) {
                    continue;
                }
                $cls = '';
                $pPr = $xp->query('./w:pPr', $node)->item(0);
                if ($pPr instanceof DOMElement) {
                    if ($xp->query('./w:numPr', $pPr)->length > 0) {
                        $cls = ' class="dr-li"';
                    }
                    $jc = $xp->query('./w:jc', $pPr)->item(0);
                    if ($jc instanceof DOMElement) {
                        $align = (string) $jc->getAttribute('w:val');
                        if (in_array($align, ['center', 'right'], true)) {
                            $cls = ' class="dr-' . $align . '"';
                        }
                    }
                }
                $out[] = '<p' . $cls . '>' . $inner . '</p>';
            } elseif ($name === 'tbl') {
                $out[] = self::docxTable($node, $xp, $rels, $mediaDir, $mediaUrl, $stats);
            }
        }

        return implode("\n", $out);
    }

    private static function docxHeadingLevel(DOMElement $p, DOMXPath $xp): int
    {
        $pPr = $xp->query('./w:pPr', $p)->item(0);
        if (!$pPr instanceof DOMElement) {
            return 0;
        }
        $st = $xp->query('./w:pStyle', $pPr)->item(0);
        if ($st instanceof DOMElement) {
            $val = (string) $st->getAttribute('w:val');
            if (preg_match('/^heading\s*([1-6])$/i', $val, $m)) {
                return (int) $m[1];
            }
            if (preg_match('/^([1-6])$/', $val, $m)) {
                return (int) $m[1];
            }
            if (stripos($val, 'Title') !== false) {
                return 1;
            }
        }
        $ol = $xp->query('./w:outlineLvl', $pPr)->item(0);
        if ($ol instanceof DOMElement) {
            $v = (int) $ol->getAttribute('w:val');
            return max(1, min(6, $v + 1));
        }
        return 0;
    }

    private static function docxInline(
        DOMElement $p,
        DOMXPath $xp,
        array $rels,
        string $mediaDir,
        string $mediaUrl,
        array &$stats,
        bool $rich = true
    ): string {
        $html = '';
        foreach ($xp->query('./w:r | ./w:hyperlink', $p) ?: [] as $run) {
            if (!$run instanceof DOMElement) {
                continue;
            }
            if ($run->localName === 'hyperlink') {
                $html .= self::docxInline($run, $xp, $rels, $mediaDir, $mediaUrl, $stats, $rich);
                continue;
            }
            $bold = $xp->query('./w:rPr/w:b', $run)->length > 0;
            $italic = $xp->query('./w:rPr/w:i', $run)->length > 0;
            $piece = '';
            foreach ($run->childNodes as $child) {
                if (!$child instanceof DOMElement) {
                    continue;
                }
                switch ($child->localName) {
                    case 't':
                        $piece .= htmlspecialchars((string) $child->textContent, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                        break;
                    case 'br':
                        $piece .= $rich ? '<br>' : "\n";
                        break;
                    case 'tab':
                        $piece .= ' ';
                        break;
                    case 'drawing':
                    case 'pict':
                        $img = self::docxImage($child, $xp, $rels, $mediaDir, $mediaUrl, $stats);
                        if ($img !== '') {
                            $piece .= $img;
                        }
                        break;
                }
            }
            if ($piece === '') {
                continue;
            }
            if ($rich && $bold) {
                $piece = '<strong>' . $piece . '</strong>';
            }
            if ($rich && $italic) {
                $piece = '<em>' . $piece . '</em>';
            }
            $html .= $piece;
        }
        return $html;
    }

    private static function docxImage(
        DOMElement $node,
        DOMXPath $xp,
        array $rels,
        string $mediaDir,
        string $mediaUrl,
        array &$stats
    ): string {
        $embed = '';
        foreach ($xp->query('.//a:blip', $node) ?: [] as $blip) {
            if ($blip instanceof DOMElement) {
                $embed = (string) $blip->getAttribute('r:embed');
                if ($embed === '') {
                    $embed = (string) $blip->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed');
                }
                if ($embed !== '') {
                    break;
                }
            }
        }
        if ($embed === '') {
            $v = $xp->query('.//v:imagedata', $node)->item(0);
            if ($v instanceof DOMElement) {
                $embed = (string) $v->getAttribute('r:id');
            }
        }
        if ($embed === '' || !isset($rels[$embed])) {
            return '';
        }
        return self::imageTag($rels[$embed], $mediaDir, $mediaUrl, $stats);
    }

    private static function docxTable(
        DOMElement $tbl,
        DOMXPath $xp,
        array $rels,
        string $mediaDir,
        string $mediaUrl,
        array &$stats
    ): string {
        $rows = [];
        $rowNo = 0;
        foreach ($xp->query('./w:tr', $tbl) ?: [] as $tr) {
            if (++$rowNo > self::MAX_ROWS) {
                break;
            }
            $cells = [];
            foreach ($xp->query('./w:tc', $tr) ?: [] as $tc) {
                $chunks = [];
                foreach ($xp->query('./w:p', $tc) ?: [] as $p) {
                    $t = trim(self::docxInline($p, $xp, $rels, $mediaDir, $mediaUrl, $stats, true));
                    if ($t !== '') {
                        $chunks[] = $t;
                    }
                }
                $cells[] = implode('<br>', $chunks);
            }
            $rows[] = $cells;
        }
        if (!$rows) {
            return '';
        }
        $html = ['<div class="dr-table-wrap"><table>'];
        foreach ($rows as $i => $cells) {
            $tag = $i === 0 ? 'th' : 'td';
            $html[] = '<tr>';
            foreach ($cells as $cell) {
                $html[] = '<' . $tag . '>' . ($cell === '' ? '&nbsp;' : $cell) . '</' . $tag . '>';
            }
            $html[] = '</tr>';
        }
        $html[] = '</table></div>';
        return implode('', $html);
    }

    private static function docxRels(ZipArchive $zip): array
    {
        $rels = [];
        $xml = $zip->getFromName('word/_rels/document.xml.rels');
        if ($xml === false || $xml === '') {
            return $rels;
        }
        $dom = self::loadXml($xml);
        foreach ($dom->getElementsByTagName('Relationship') as $rel) {
            $id = (string) $rel->getAttribute('Id');
            $target = (string) $rel->getAttribute('Target');
            if ($id === '' || $target === '') {
                continue;
            }
            if (str_starts_with($target, '../')) {
                $target = substr($target, 3);
            }
            $target = ltrim($target, '/');
            // 图片关系多是 media/image1.png，zip 里的真实路径在 word/ 下
            if (!str_starts_with($target, 'word/')) {
                $target = 'word/' . $target;
            }
            $rels[$id] = $target;
        }
        return $rels;
    }

    /* ==================== XLSX ==================== */

    private static function renderXlsx(string $path, array &$toc, array &$stats): string
    {
        $zip = self::openZip($path);
        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false && $sharedXml !== '') {
            $dom = self::loadXml($sharedXml);
            $xp = new DOMXPath($dom);
            $xp->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            foreach ($xp->query('//x:si') ?: [] as $si) {
                $shared[] = self::nodeText($si);
            }
        }

        // 工作表名与文件对应关系
        $sheets = [];
        $wbXml = $zip->getFromName('xl/workbook.xml');
        $relXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        $map = [];
        if ($relXml !== false && $relXml !== '') {
            $rdom = self::loadXml($relXml);
            foreach ($rdom->getElementsByTagName('Relationship') as $rel) {
                $map[(string) $rel->getAttribute('Id')] = ltrim((string) $rel->getAttribute('Target'), '/');
            }
        }
        if ($wbXml !== false && $wbXml !== '') {
            $wdom = self::loadXml($wbXml);
            $wx = new DOMXPath($wdom);
            $wx->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $wx->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
            $i = 0;
            foreach ($wx->query('//x:sheet') ?: [] as $sh) {
                $i++;
                $name = (string) $sh->getAttribute('name');
                $rid = (string) $sh->getAttribute('r:id');
                $target = $map[$rid] ?? ('worksheets/sheet' . $i . '.xml');
                if (!str_starts_with($target, 'xl/')) {
                    $target = 'xl/' . $target;
                }
                $sheets[] = ['name' => $name !== '' ? $name : ('工作表 ' . $i), 'path' => $target];
            }
        }
        if (!$sheets) {
            for ($i = 1; $i <= 50; $i++) {
                if ($zip->locateName('xl/worksheets/sheet' . $i . '.xml') === false) {
                    break;
                }
                $sheets[] = ['name' => '工作表 ' . $i, 'path' => 'xl/worksheets/sheet' . $i . '.xml'];
            }
        }

        $out = [];
        $sheetNo = 0;
        $totalRows = 0;
        foreach ($sheets as $sheet) {
            $xml = $zip->getFromName($sheet['path']);
            if ($xml === false || $xml === '') {
                continue;
            }
            $sheetNo++;
            $dom = self::loadXml($xml);
            $xp = new DOMXPath($dom);
            $xp->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

            $rowsHtml = [];
            $rowCount = 0;
            $merged = self::xlsxMerges($xp);
            foreach ($xp->query('//x:sheetData/x:row') ?: [] as $row) {
                if (++$rowCount > self::MAX_ROWS) {
                    $rowsHtml[] = '<tr><td colspan="8" class="dr-trunc">表格较长，只显示前 ' . self::MAX_ROWS . ' 行，完整数据请下载原文件。</td></tr>';
                    break;
                }
                $cells = [];
                foreach ($xp->query('./x:c', $row) ?: [] as $cell) {
                    /** @var DOMElement $cell */
                    $type = (string) $cell->getAttribute('t');
                    $ref = (string) $cell->getAttribute('r');
                    $spanAttr = '';
                    if ($ref !== '' && isset($merged[$ref])) {
                        if (!empty($merged[$ref]['skip'])) {
                            continue;
                        }
                        $spanAttr = ' rowspan="' . (int) $merged[$ref]['rows'] . '" colspan="' . (int) $merged[$ref]['cols'] . '"';
                    }
                    if ($type === 's') {
                        $v = $xp->query('./x:v', $cell)->item(0);
                        $idx = $v ? (int) trim($v->textContent) : -1;
                        $value = $shared[$idx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $value = self::nodeText($xp->query('./x:is', $cell)->item(0));
                    } else {
                        $v = $xp->query('./x:v', $cell)->item(0);
                        $value = $v ? trim($v->textContent) : '';
                        if ($value !== '' && is_numeric($value) && abs((float) $value) >= 20000 && abs((float) $value) < 80000
                            && floor((float) $value) == (float) $value) {
                            // Excel 日期序号（1900 起），转成人能看懂的日期
                            $value = gmdate('Y-m-d', (int) (((float) $value - 25569) * 86400));
                        }
                    }
                    $cells[] = '<td' . $spanAttr . '>' . ($value === '' ? '&nbsp;' : htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) . '</td>';
                }
                if (!$cells) {
                    continue;
                }
                $rowsHtml[] = '<tr>' . implode('', $cells) . '</tr>';
            }
            $totalRows += $rowCount;
            if (!$rowsHtml) {
                continue;
            }
            $id = 'sheet-' . $sheetNo;
            $toc[] = ['id' => $id, 'text' => $sheet['name'], 'level' => 2];
            $out[] = '<h2 id="' . $id . '" class="dr-sheet-title">' . htmlspecialchars($sheet['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h2>';
            $out[] = '<div class="dr-table-wrap dr-sheet"><table>' . implode('', $rowsHtml) . '</table></div>';
        }
        $zip->close();
        $stats['rows'] = $totalRows;
        if (!$out) {
            throw new RuntimeException('这个表格里没有可展示的数据');
        }
        return implode("\n", $out);
    }

    /** 合并单元格：起始格记录 rowspan/colspan，被覆盖的格子记到 $merged['B2'] 之类，循环里跳过 */
    private static function xlsxMerges(DOMXPath $xp): array
    {
        $result = [];
        $merges = $xp->query('//x:mergeCells/x:mergeCell') ?: [];
        foreach ($merges as $m) {
            if (!$m instanceof DOMElement) {
                continue;
            }
            $ref = (string) $m->getAttribute('ref');
            if (!preg_match('/^([A-Z]+)(\d+):([A-Z]+)(\d+)$/', $ref, $mm)) {
                continue;
            }
            [$all, $c1, $r1, $c2, $r2] = $mm;
            $rows = (int) $r2 - (int) $r1 + 1;
            $cols = self::colIndex($c2) - self::colIndex($c1) + 1;
            if ($rows <= 0 || $cols <= 0) {
                continue;
            }
            $result[$c1 . $r1] = ['rows' => $rows, 'cols' => $cols];
            for ($r = (int) $r1; $r <= (int) $r2; $r++) {
                for ($c = self::colIndex($c1); $c <= self::colIndex($c2); $c++) {
                    $key = self::colName($c) . $r;
                    if ($key !== $c1 . $r1) {
                        $result[$key] = ['skip' => true];
                    }
                }
            }
        }
        return $result;
    }

    private static function colIndex(string $letters): int
    {
        $n = 0;
        foreach (str_split(strtoupper($letters)) as $ch) {
            $n = $n * 26 + (ord($ch) - 64);
        }
        return $n;
    }

    private static function colName(int $index): string
    {
        $name = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $name = chr(65 + $mod) . $name;
            $index = (int) (($index - $mod) / 26);
        }
        return $name;
    }

    /* ==================== PPTX ==================== */

    private static function renderPptx(string $path, string $mediaDir, string $mediaUrl, array &$toc, array &$stats): string
    {
        $zip = self::openZip($path);
        $out = [];
        $page = 0;
        for ($i = 1; $i <= 400; $i++) {
            $xml = $zip->getFromName('ppt/slides/slide' . $i . '.xml');
            if ($xml === false || $xml === '') {
                break;
            }
            $page++;
            $rels = [];
            $relXml = $zip->getFromName('ppt/slides/_rels/slide' . $i . '.xml.rels');
            if ($relXml !== false && $relXml !== '') {
                $rdom = self::loadXml($relXml);
                foreach ($rdom->getElementsByTagName('Relationship') as $rel) {
                    $rid = (string) $rel->getAttribute('Id');
                    $target = (string) $rel->getAttribute('Target');
                    if ($rid === '' || $target === '') {
                        continue;
                    }
                    if (str_starts_with($target, '../')) {
                        $target = substr($target, 3);
                    }
                    $rels[$rid] = 'ppt/' . ltrim($target, '/');
                }
            }

            $dom = self::loadXml($xml);
            $xp = new DOMXPath($dom);
            $xp->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
            $xp->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
            $xp->registerNamespace('p', 'http://schemas.openxmlformats.org/presentationml/2006/main');

            $blocks = [];
            foreach ($xp->query('//p:sp') ?: [] as $sp) {
                $paras = [];
                foreach ($xp->query('.//a:p', $sp) ?: [] as $p) {
                    $line = '';
                    foreach ($xp->query('.//a:t', $p) ?: [] as $t) {
                        $line .= (string) $t->textContent;
                    }
                    $line = trim($line);
                    if ($line !== '') {
                        $paras[] = htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    }
                }
                if ($paras) {
                    $blocks[] = '<p>' . implode('<br>', $paras) . '</p>';
                }
            }
            $imgs = [];
            foreach ($xp->query('//a:blip') ?: [] as $blip) {
                if (!$blip instanceof DOMElement) {
                    continue;
                }
                $embed = (string) $blip->getAttribute('r:embed');
                if ($embed !== '' && isset($rels[$embed])) {
                    $tag = self::imageTag($rels[$embed], $mediaDir, $mediaUrl, $stats);
                    if ($tag !== '') {
                        $imgs[] = $tag;
                    }
                }
            }

            $id = 'slide-' . $page;
            $toc[] = ['id' => $id, 'text' => '第 ' . $page . ' 页', 'level' => 2];
            $out[] = '<section class="dr-slide" id="' . $id . '">'
                . '<div class="dr-slide-no">第 ' . $page . ' 页</div>'
                . ($blocks ? '<div class="dr-slide-text">' . implode('', $blocks) . '</div>' : '')
                . ($imgs ? '<div class="dr-slide-imgs">' . implode('', $imgs) . '</div>' : '')
                . '</section>';
        }
        $zip->close();
        if (!$out) {
            throw new RuntimeException('这个 PPT 里没有可展示的幻灯片');
        }
        return implode("\n", $out);
    }

    /* ==================== 工具 ==================== */

    /** 从 zip 里取图片写到 media 目录，返回 <figure><img></figure> */
    private static function imageTag(string $zipPath, string $mediaDir, string $mediaUrl, array &$stats): string
    {
        if ($zipPath === '') {
            return '';
        }
        if (($stats['images'] ?? 0) >= self::MAX_IMAGES) {
            return '';
        }
        $base = basename($zipPath);
        $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $base) ?? $base;
        $dest = $mediaDir . DIRECTORY_SEPARATOR . $safe;
        if (!is_file($dest) || filesize($dest) === 0) {
            $bin = self::readFromCurrentZip($zipPath);
            if ($bin === null || $bin === '') {
                return '';
            }
            @file_put_contents($dest, $bin);
        }
        $stats['images'] = ($stats['images'] ?? 0) + 1;
        return '<figure class="dr-fig"><img src="' . htmlspecialchars($mediaUrl . '/' . rawurlencode($safe), ENT_QUOTES, 'UTF-8') . '" alt="" loading="lazy"></figure>';
    }

    /** imageTag 需要能读当前处理的 zip 条目 */
    private static ?ZipArchive $zipHandle = null;

    public static function useZip(ZipArchive $zip): void
    {
        self::$zipHandle = $zip;
    }

    private static function readFromCurrentZip(string $entry): ?string
    {
        if (!self::$zipHandle) {
            return null;
        }
        $data = self::$zipHandle->getFromName($entry);
        return $data === false ? null : $data;
    }

    private static function openZip(string $path): ZipArchive
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('无法打开这个文件，可能已损坏或扩展名不匹配');
        }
        self::$zipHandle = $zip;
        return $zip;
    }

    private static function loadXml(string $xml): DOMDocument
    {
        $dom = new DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $ok = $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (!$ok) {
            throw new RuntimeException('文档内部结构异常，无法解析');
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
            } elseif ($child instanceof DOMElement) {
                $text .= self::nodeText($child);
            }
        }
        return trim($text);
    }

    /* ==================== 纯文本类渲染 ==================== */

    /** txt / csv / md 的统一纸张正文 */
    public static function plainHtml(string $text, string $ext = 'txt'): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }
        $ext = strtolower($ext);
        if ($ext === 'csv') {
            $rows = [];
            $lines = preg_split('/\R/u', $text) ?: [];
            foreach ($lines as $line) {
                if (trim($line) === '') {
                    continue;
                }
                $rows[] = str_getcsv($line);
                if (count($rows) >= self::MAX_ROWS) {
                    break;
                }
            }
            if (!$rows) {
                return '';
            }
            $html = ['<div class="dr-table-wrap"><table>'];
            foreach ($rows as $i => $cells) {
                $tag = $i === 0 ? 'th' : 'td';
                $html[] = '<tr>';
                foreach ($cells as $cell) {
                    $html[] = '<' . $tag . '>' . ($cell === '' ? '&nbsp;' : htmlspecialchars((string) $cell, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) . '</' . $tag . '>';
                }
                $html[] = '</tr>';
            }
            $html[] = '</table></div>';
            return implode('', $html);
        }

        $html = [];
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $line = rtrim($line);
            if (trim($line) === '') {
                continue;
            }
            $html[] = '<p>' . htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
        }
        return implode("\n", $html);
    }
}
