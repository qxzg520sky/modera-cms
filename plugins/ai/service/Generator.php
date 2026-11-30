<?php
declare(strict_types=1);

namespace plugins\ai\service;

use app\service\ArticleService;
use think\facade\Db;

/** 写作动作：生成文章 / 产品介绍 / 润色摘要 */
class Generator
{
    public const ACTIONS = [
        'article' => '生成文章',
        'product' => '生成产品介绍',
        'polish'  => '润色 / 摘要',
    ];

    /**
     * @return array{ok:bool,error:string,draft:array,model:string,latency:float,context_count:int,raw:string}
     */
    public static function generate(string $action, array $input, string $ip = '', int $adminId = 0): array
    {
        if (!isset(self::ACTIONS[$action])) {
            return self::fail('未知的 AI 动作');
        }

        $cfg = Config::all();
        $categoryId = (int) ($input['category_id'] ?? 0);
        $categoryName = '';
        if ($categoryId > 0) {
            $categoryName = (string) (Db::name('category')->where('id', $categoryId)->value('name') ?: '');
        }

        $articleId = (int) ($input['article_id'] ?? 0);
        $existing = [];
        if ($action === 'polish' && $articleId > 0) {
            $existing = Db::name('article')->where('id', $articleId)->find() ?: [];
            if (!$existing) {
                return self::fail('要润色的文章不存在');
            }
        }

        $topic = trim((string) ($input['topic'] ?? ''));
        $productName = trim((string) ($input['product_name'] ?? ''));
        $productInfo = trim((string) ($input['product_info'] ?? ''));
        $sourceText = (string) ($input['source_text'] ?? '');
        $sourceFileText = trim((string) ($input['source_file_text'] ?? ''));
        $sourceFileName = trim((string) ($input['source_file_name'] ?? ''));

        // 上传资料后，主题/产品名可以留空：优先用文件名，其次用资料首行。
        if ($action === 'article' && $topic === '' && $sourceFileText !== '') {
            $fallback = $sourceFileName !== '' ? (string) pathinfo($sourceFileName, PATHINFO_FILENAME) : '根据上传资料撰写';
            $topic = Text::guessTitle(Text::plain($sourceFileText), $fallback);
            $topic = mb_substr(trim($topic), 0, 80);
        }
        if ($action === 'product' && $productName === '' && $sourceFileText !== '') {
            $productName = $sourceFileName !== ''
                ? (string) pathinfo($sourceFileName, PATHINFO_FILENAME)
                : '上传资料中的产品';
            $productName = mb_substr(trim($productName), 0, 80);
        }

        if ($action === 'article' && $topic === '') {
            return self::fail('请填写文章主题，或上传一份资料让 AI 按资料写作');
        }
        if ($action === 'product' && $productName === '') {
            return self::fail('请填写产品名称，或上传一份产品资料');
        }
        if ($action === 'product' && $productInfo === '' && $sourceFileText === '') {
            return self::fail('请上传产品资料（txt/Word/Excel/PPT），或在“产品资料 / 卖点”里填写参数');
        }
        if ($action === 'polish') {
            if ($articleId <= 0 && trim($sourceText) === '' && $sourceFileText === '') {
                return self::fail('请选择要润色的文章，或上传/粘贴需要处理的文本');
            }
            if ($articleId > 0) {
                $sourceText = (string) ($existing['content'] ?? '');
                $topic = (string) ($existing['title'] ?? '');
            } elseif (trim($sourceText) === '') {
                $sourceText = $sourceFileText;
            }
        }

        $keywords = trim((string) ($input['keywords'] ?? ''));
        $tone = trim((string) ($input['tone'] ?? '专业可信'));
        $length = trim((string) ($input['length'] ?? 'medium'));
        $mode = (string) ($input['mode'] ?? 'polish');
        $instruction = trim((string) ($input['instruction'] ?? ''));
        $batchIndex = (int) ($input['batch_index'] ?? 0);
        $batchTotal = (int) ($input['batch_total'] ?? 0);
        $batchAngles = is_array($input['batch_angles'] ?? null) ? $input['batch_angles'] : [];
        $batchSource = trim((string) ($input['batch_source'] ?? ''));

        $kbChunks = [];
        if (Config::bool('kb_enabled') && Config::bool('kb_write', false) && in_array($action, ['article', 'product'], true)) {
            $query = $action === 'product' ? ($productName . ' ' . $productInfo) : ($topic . ' ' . $keywords);
            $kbChunks = Knowledge::search($query, (int) $cfg['kb_limit']);
        }

        $system = trim((string) $cfg['system_prompt']);
        if ($system === '') {
            $system = '你是企业网站内容助手。内容必须准确、具体，不编造本站没有的事实。';
        }
        $system .= "\n你必须只输出一个合法的 JSON 对象，不要输出 Markdown 代码块，不要输出解释文字。";
        $system .= "\n写作时只围绕用户给出的主题和上传资料；资料之外的其他主题、产品和案例不要移植进正文。";
        $system .= "\n严禁编造具体数字、精度、节拍、价格、寿命、客户名称；资料没有给出的数字一律不写。";
        if ($sourceFileText !== '') {
            $system .= "\n用户上传了写作资料，必须主要依据这份资料的事实和结构写作；不要引入资料之外的产品、案例和数字。资料不足时宁可写得简洁，也不要补编。";
        }

        $user = self::buildPrompt($action, [
            'topic'        => $topic,
            'category'     => $categoryName,
            'keywords'     => $keywords,
            'tone'         => $tone,
            'length'       => $length,
            'mode'         => $mode,
            'instruction'  => $instruction,
            'product_name' => $productName,
            'product_info' => $productInfo,
            'source_text'  => $sourceText,
            'source_file_text' => $sourceFileText,
            'source_file_name' => $sourceFileName,
            'context'      => $kbChunks ? Knowledge::context($kbChunks) : '',
            'site'         => (string) setting('site_name', '本站'),
            'batch_index'  => $batchIndex,
            'batch_total'  => $batchTotal,
            'batch_angles' => $batchAngles,
            'batch_source' => $batchSource,
        ]);

        $messages = [
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $user],
        ];

        $options = [
            'kind'       => 'generate_' . $action,
            'model'      => trim((string) ($input['model'] ?? '')),
            'temperature'=> isset($input['temperature']) && $input['temperature'] !== ''
                ? (float) $input['temperature']
                : (float) $cfg['temperature'],
            'max_tokens' => (int) $cfg['max_tokens'],
            'ip'         => $ip,
            'admin_id'   => $adminId,
        ];

        $ret = Llm::chat($messages, $options);
        if (!$ret['ok']) {
            $fail = self::fail($ret['error']);
            $fail['model'] = $ret['model'];
            $fail['latency'] = $ret['latency'];
            return $fail;
        }

        $draft = self::parse($ret['content'], $action, [
            'topic'        => $topic,
            'product_name' => $productName,
            'source_text'  => $sourceText,
            'existing'     => $existing,
            'keywords'     => $keywords,
            'mode'         => $mode,
        ]);

        // 润色已有文章时，分类/标题/正文回落到原文章，避免模型漏字段
        if ($action === 'polish' && $existing) {
            $draft['title'] = $draft['title'] !== '' ? $draft['title'] : (string) $existing['title'];
            if (($draft['content_html'] ?? '') === '') {
                $draft['content_html'] = (string) ($existing['content'] ?? '');
            }
            if (($draft['summary'] ?? '') === '') {
                $draft['summary'] = (string) ($existing['summary'] ?? '');
            }
            if ($mode === 'summary') {
                $draft['content_html'] = (string) ($existing['content'] ?? '');
            }
            $draft['article_id'] = $articleId;
            $draft['category_id'] = (int) ($existing['category_id'] ?? $categoryId);
        } else {
            $draft['article_id'] = 0;
            $draft['category_id'] = $categoryId;
        }

        $draft['title'] = mb_substr(trim((string) $draft['title']), 0, 200);
        if ($draft['title'] === '') {
            $draft['title'] = $action === 'product'
                ? ($productName . ' - 产品介绍')
                : Text::guessTitle((string) $draft['content_html'], 'AI 生成文章');
        }
        $draft['summary'] = mb_substr(trim((string) $draft['summary']), 0, 500);
        if ($draft['summary'] === '') {
            $draft['summary'] = Text::excerpt((string) $draft['content_html'], 160);
        }
        if (($draft['seo_title'] ?? '') === '') {
            $draft['seo_title'] = $draft['title'];
        }
        if (($draft['seo_description'] ?? '') === '') {
            $draft['seo_description'] = mb_substr($draft['summary'], 0, 255);
        }
        if (($draft['seo_keywords'] ?? '') === '' && $keywords !== '') {
            $draft['seo_keywords'] = $keywords;
        }

        return [
            'ok'            => true,
            'error'         => '',
            'draft'         => $draft,
            'model'         => $ret['model'],
            'latency'       => $ret['latency'],
            'context_count' => count($kbChunks),
            'raw'           => $ret['content'],
        ];
    }

    /** 预览确认后入库：统一走 ArticleService */
    public static function save(array $draft, string $author = '管理员'): array
    {
        $id = (int) ($draft['article_id'] ?? 0);
        $data = [
            'id'              => $id,
            'category_id'     => (int) ($draft['category_id'] ?? 0),
            'title'           => trim((string) ($draft['title'] ?? '')),
            'slug'            => trim((string) ($draft['slug'] ?? '')),
            'summary'         => trim((string) ($draft['summary'] ?? '')),
            'content'         => (string) ($draft['content_html'] ?? ''),
            'author'          => $author,
            'status'          => (int) ($draft['status'] ?? 1),
            'is_top'          => (int) ($draft['is_top'] ?? 0),
            'seo_title'       => trim((string) ($draft['seo_title'] ?? '')),
            'seo_keywords'    => trim((string) ($draft['seo_keywords'] ?? '')),
            'seo_description' => trim((string) ($draft['seo_description'] ?? '')),
        ];
        return ArticleService::save($data, ['author' => $author]);
    }

    private static function buildPrompt(string $action, array $v): string
    {
        $lengthMap = ['short' => '约 500 字', 'medium' => '约 900 字', 'long' => '约 1500 字'];
        $lengthText = $lengthMap[$v['length']] ?? '约 900 字';
        $context = trim((string) $v['context']);
        $contextBlock = $context !== ''
            ? "\n以下是本站资料，只用于补充事实。资料里出现的其他产品、案例、数字，如果和本次主题无关，不要写进正文；没有提到的参数不要编造：\n" . $context . "\n"
            : '';
        $fileText = trim((string) ($v['source_file_text'] ?? ''));
        $fileName = trim((string) ($v['source_file_name'] ?? ''));
        $fileBlock = $fileText !== ''
            ? "\n【用户上传的写作资料" . ($fileName !== '' ? '：' . $fileName : '') . "】\n"
                . $fileText
                . "\n【资料结束】\n"
                . "请把这份资料作为主要事实来源：先理解资料的结构和要点，再改写成适合网站发布的内容；资料里没有的产品、参数、案例、数字不要补写。\n"
            : '';

        $jsonSpec = '只输出 JSON，字段：title（标题）、summary（摘要，120字内）、content（正文 HTML）、seo_title（SEO 标题）、seo_keywords（逗号分隔关键词）、seo_description（SEO 描述，150字内）。';

        if ($action === 'product') {
            return '请为本站生成一篇产品介绍。' . $jsonSpec . "\n"
                . '产品名称：' . $v['product_name'] . "\n"
                . '产品资料/卖点：' . ($v['product_info'] !== '' ? $v['product_info'] : '见下方上传资料') . "\n"
                . '所属栏目：' . ($v['category'] !== '' ? $v['category'] : '产品中心') . "\n"
                . '语气：' . $v['tone'] . '；篇幅：' . $lengthText . "\n"
                . '正文结构：一句产品定位 → 核心功能/参数 → 适用场景 → 服务与交付 → 轻量行动引导。使用 h2、p、ul 标签。' . "\n"
                . '硬性要求：只介绍“' . $v['product_name'] . '”，不要写资料里其他产品；没给出的参数不要编造，宁可只写功能，也不要做未经资料确认的参数表。' . "\n"
                . $fileBlock
                . $contextBlock;
        }
        if ($action === 'polish') {
            if ($v['mode'] === 'summary') {
                return '请为下面这篇文章重写摘要与 SEO 描述，正文保持不变。' . "\n"
                    . '只输出 JSON，字段：title（保留原标题）、summary（80-120字摘要）、content（原样返回正文）、seo_title、seo_keywords、seo_description。' . "\n"
                    . '标题：' . $v['topic'] . "\n"
                    . ($v['instruction'] !== '' ? '额外要求：' . $v['instruction'] . "\n" : '')
                    . "正文：\n" . Text::plain($v['source_text'])
                    . $fileBlock;
            }
            return '请润色下面这篇文章，保留原意与事实，去掉空话和重复表达，让结构更清楚。' . $jsonSpec . "\n"
                . '标题：' . $v['topic'] . "\n"
                . '语气：' . $v['tone'] . '；篇幅：保持与原文接近' . "\n"
                . ($v['instruction'] !== '' ? '额外要求：' . $v['instruction'] . "\n" : '')
                . "原文：\n" . Text::plain($v['source_text'])
                . $fileBlock;
        }

        $batchTotal = (int) ($v['batch_total'] ?? 0);
        $batchBlock = '';
        if ($batchTotal > 0) {
            $others = array_values(array_filter(array_map('strval', (array) ($v['batch_angles'] ?? [])), fn($x) => trim($x) !== ''));
            $batchBlock = "\n【同批次拆分写作规则】\n"
                . '同一份资料《' . (string) ($v['batch_source'] ?? '未命名资料') . '》正在拆分为 ' . $batchTotal . ' 篇文章，本篇是第 ' . (int) ($v['batch_index'] ?? 1) . ' 篇。' . "\n"
                . '本篇唯一角度：' . (string) ($v['topic'] ?? '') . '。只写这个角度，不要写成资料综述。' . "\n"
                . ($others ? '同批次其它文章角度：' . implode('、', $others) . '；不要重复这些角度，也不要复用它们的标题、开头和段落。' . "\n" : '')
                . "每篇必须独立成立、开头不同、结构不同；资料不足以支撑这个角度时宁可写短，也不要编造数字和案例。\n";
        }

        return '请为本站写一篇可直接发布的文章。' . $jsonSpec . "\n"
            . '主题：' . $v['topic'] . "\n"
            . '所属栏目：' . ($v['category'] !== '' ? $v['category'] : '未指定') . "\n"
            . '关键词：' . ($v['keywords'] !== '' ? $v['keywords'] : '无') . "\n"
            . '语气：' . $v['tone'] . '；篇幅：' . $lengthText . "\n"
            . '硬性要求：全文必须围绕“' . $v['topic'] . '”；资料只能补充事实，不得把资料里的其他产品/案例改写成文章主体；资料不足时不要编具体参数。' . "\n"
            . '结构：开头直接进入问题；正文使用 h2/p/ul 标签，2-4 个小节；结尾给出可执行建议，不要写“综上所述”。' . "\n"
            . $fileBlock
            . $contextBlock
            . $batchBlock;
    }

    /** 兼容严格 JSON、代码围栏 JSON、字段被换行破坏的 JSON */
    public static function parse(string $raw, string $action, array $ctx = []): array
    {
        $clean = trim($raw);
        $clean = preg_replace('/^```(?:json)?\s*/i', '', $clean) ?? $clean;
        $clean = preg_replace('/\s*```$/m', '', $clean) ?? $clean;

        $decoded = json_decode($clean, true);
        if (!is_array($decoded)) {
            $start = strpos($clean, '{');
            $end   = strrpos($clean, '}');
            if ($start !== false && $end !== false && $end > $start) {
                $decoded = json_decode(substr($clean, $start, $end - $start + 1), true);
            }
        }
        if (!is_array($decoded)) {
            $decoded = self::looseFields($clean);
        }

        $title   = trim((string) ($decoded['title'] ?? ''));
        $summary = trim((string) ($decoded['summary'] ?? ''));
        $contentRaw = $decoded['content'] ?? '';
        $content = is_array($contentRaw) ? implode("\n", array_map('strval', $contentRaw)) : (string) $contentRaw;
        $seoTitle = trim((string) ($decoded['seo_title'] ?? ''));
        $seoKeywords = trim((string) ($decoded['seo_keywords'] ?? ''));
        $seoDesc = trim((string) ($decoded['seo_description'] ?? ''));

        if ($content === '' && !$decoded) {
            // 完全不是 JSON：把模型输出当正文
            $content = $clean;
        }

        if ($action === 'product' && $title === '') {
            $title = trim((string) ($ctx['product_name'] ?? '')) . ' - 产品介绍';
        }
        if ($action === 'polish' && $title === '') {
            $title = (string) ($ctx['topic'] ?? '');
        }
        if ($title === '') {
            $title = Text::guessTitle($content, 'AI 生成文章');
        }

        $contentHtml = Text::toHtml($content);

        return [
            'title'           => $title,
            'summary'         => $summary !== '' ? $summary : Text::excerpt($contentHtml, 160),
            'content_html'    => $contentHtml,
            'seo_title'       => $seoTitle,
            'seo_keywords'    => $seoKeywords,
            'seo_description' => $seoDesc,
        ];
    }

    private static function looseFields(string $raw): array
    {
        $out = [];
        foreach (['title', 'summary', 'content', 'seo_title', 'seo_keywords', 'seo_description'] as $field) {
            if (preg_match('/"' . preg_quote($field, '/') . '"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"/s', $raw, $m)) {
                $value = $m[1];
                $decoded = json_decode('"' . $value . '"');
                $out[$field] = is_string($decoded) ? $decoded : stripcslashes($value);
            }
        }
        return $out;
    }

    private static function fail(string $error): array
    {
        return [
            'ok'            => false,
            'error'         => $error,
            'draft'         => [],
            'model'         => '',
            'latency'       => 0.0,
            'context_count' => 0,
            'raw'           => '',
        ];
    }
}
