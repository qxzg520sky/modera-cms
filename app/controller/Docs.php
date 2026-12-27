<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\service\DocLibrary;
use app\service\SchemaService;
use app\service\View;
use think\facade\Db;

class Docs extends BaseController
{
    protected function initialize()
    {
        SchemaService::ensure();
    }

    public function index()
    {
        if (!DocLibrary::enabled()) {
            return redirect(lang_path('/'));
        }

        $cat = trim((string) $this->request->get('cat', ''));
        $kw  = trim((string) $this->request->get('kw', ''));
        $page = max(1, (int) $this->request->get('page', 1));

        $result = DocLibrary::paginate($cat, $kw, $page);
        $cats = $this->categoriesWithCounts();
        $activeCat = null;
        foreach ($cats as $c) {
            if ((string) $c['slug'] === $cat) {
                $activeCat = $c;
                break;
            }
        }

        $query = [];
        if ($cat !== '') {
            $query['cat'] = $cat;
        }
        if ($kw !== '') {
            $query['kw'] = $kw;
        }

        return View::theme('docs', [
            'nav'         => $this->nav(),
            'pages'       => $this->pages(),
            'docs'        => $result['rows'],
            'total'       => $result['total'],
            'page'        => $result['page'],
            'pagesCount'  => $result['pages'],
            'size'        => $result['size'],
            'categories'  => $cats,
            'activeCat'   => $activeCat,
            'cat'         => $cat,
            'kw'          => $kw,
            'query'       => $query,
            'pagerBase'   => lang_path('/docs') . ($query ? '?' . http_build_query($query) : ''),
            'docsTitle'   => DocLibrary::title(),
            'docsIntro'   => DocLibrary::intro(),
            'seoTitle'    => DocLibrary::title() . ' - ' . setting('site_name', ''),
            'seoKeywords' => setting('site_keywords', ''),
            'seoDesc'     => DocLibrary::intro(),
        ]);
    }

    public function show(string $slug = '')
    {
        if (!DocLibrary::enabled()) {
            return redirect(lang_path('/'));
        }
        $doc = DocLibrary::findPublic($slug);
        if (!$doc) {
            return $this->missing();
        }

        Db::name('attachment')->where('id', (int) $doc['id'])->inc('doc_views')->update();
        $doc['doc_views'] = (int) ($doc['doc_views'] ?? 0) + 1;

        $text = DocLibrary::fullText($doc);
        $ext  = strtolower((string) $doc['ext']);
        $mode = DocLibrary::renderMode($ext);
        $html = '';
        $toc  = [];
        $richError = '';

        if ($mode === 'markdown') {
            $html = \app\service\Markdown::toHtml($text);
        } elseif ($mode === 'pdf') {
            // PDF 走 iframe，正文不动
        } elseif (\app\service\DocRender::supports($ext)) {
            // Word / Excel / PPT：解析成带标题、表格、图片的 HTML
            $render = \app\service\DocRender::render($doc);
            if (!empty($render['ok'])) {
                $mode = 'rich';
                $html = (string) $render['html'];
                $toc  = (array) $render['toc'];
            } else {
                $richError = (string) ($render['error'] ?? '');
                $html = DocRender::plainHtml($text, $ext);
                $mode = 'text';
            }
        } elseif ($ext === 'csv') {
            $html = \app\service\DocRender::plainHtml($text, 'csv');
            $mode = 'table';
        } else {
            $html = \app\service\DocRender::plainHtml($text, $ext);
            $mode = 'text';
        }

        $catName = (string) ($doc['category_name'] ?? '');
        $related = [];
        if ((int) ($doc['doc_category_id'] ?? 0) > 0) {
            $related = DocLibrary::publicQuery((string) ($doc['category_slug'] ?? ''))
                ->where('a.id', '<>', (int) $doc['id'])
                ->order('a.doc_sort desc,a.id desc')
                ->limit(6)
                ->select()
                ->toArray();
        }

        return View::theme('docs-show', [
            'nav'         => $this->nav(),
            'pages'       => $this->pages(),
            'doc'         => $doc,
            'docTitle'    => DocLibrary::titleOf($doc),
            'docText'     => $text,
            'docHtml'     => $html,
            'docToc'      => $toc,
            'richError'   => $richError,
            'renderMode'  => $mode,
            'related'     => $related,
            'categories'  => $this->categoriesWithCounts(),
            'seoTitle'    => DocLibrary::titleOf($doc) . ' - ' . DocLibrary::title() . ' - ' . setting('site_name', ''),
            'seoKeywords' => setting('site_keywords', ''),
            'seoDesc'     => DocLibrary::summaryOf($doc, 160),
        ]);
    }

    public function download(int $id = 0)
    {
        $doc = DocLibrary::findPublicById($id);
        if (!$doc) {
            return $this->missing();
        }
        if (class_exists('\plugins\member\service\Member') && \plugins\member\service\Member::contentLocked('doc', (int) $doc['id'])) {
            // 未登录或未购买：回到详情页，展示登录/购买入口，避免直接 403 让人无从下手
            return redirect(DocLibrary::url($doc));
        }
        try {
            $abs = DocLibrary::absolutePath($doc);
        } catch (\Throwable $e) {
            return $this->missing('文件不见了', '文档记录还在，但服务器上的原文件找不到了，可能已经被移动或删除。');
        }
        Db::name('attachment')->where('id', $id)->inc('doc_downloads')->update();
        $name = (string) ($doc['name'] ?? ('document-' . $id . '.' . $doc['ext']));
        $name = str_replace(['/', '\\', '"'], '_', $name);
        // 部分环境没装 fileinfo，ThinkPHP 的 download() 会因 finfo_open 未定义直接 500；
        // 文档下载统一按二进制流返回，绕开 MIME 探测。
        return download($abs, $name)->mimeType('application/octet-stream');
    }

    /** PDF 等浏览器可直接内嵌的文件，用于详情页 iframe */
    public function file(int $id = 0)
    {
        $doc = DocLibrary::findPublicById($id);
        if (!$doc) {
            return $this->missing();
        }
        if (class_exists('\plugins\member\service\Member') && \plugins\member\service\Member::contentLocked('doc', (int) $doc['id'])) {
            return redirect(DocLibrary::url($doc));
        }
        try {
            $abs = DocLibrary::absolutePath($doc);
        } catch (\Throwable $e) {
            return $this->missing('文件不见了', '文档记录还在，但服务器上的原文件找不到了，可能已经被移动或删除。');
        }
        $size = (int) @filesize($abs);
        if ($size > 30 * 1024 * 1024) {
            return response('文件过大，请下载后查看', 413);
        }
        $mime = (string) ($doc['mime'] ?? 'application/octet-stream');
        $name = rawurlencode((string) ($doc['name'] ?? 'document'));
        return response((string) file_get_contents($abs), 200, [
            'Content-Type'        => $mime !== '' ? $mime : 'application/octet-stream',
            'Content-Length'      => (string) $size,
            'Content-Disposition' => "inline; filename*=UTF-8''" . $name,
            'Cache-Control'       => 'private, max-age=600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** 定时任务入口：/docs/refresh?token=xxx&force=1&limit=500 */
    public function refresh()
    {
        $token = trim((string) $this->request->get('token', ''));
        if ($token === '' || !hash_equals(DocLibrary::token(), $token)) {
            return json(['ok' => false, 'message' => 'token 不正确'], 403);
        }
        $force = (string) $this->request->get('force', '0') === '1';
        $limit = max(1, min(2000, (int) $this->request->get('limit', '500')));
        $result = DocLibrary::rebuildAll($force, $limit);
        return json(['ok' => true, 'data' => $result]);
    }

    /**
     * 文档不存在 / 未公开 / 会员专享：统一走主题化提示页，不再返回裸文字。
     */
    private function missing(
        string $title = '',
        string $text = '',
        int $status = 404,
        string $buttonText = '',
        string $buttonUrl = ''
    ) {
        $title = $title !== '' ? $title : '这份资料暂时不在这儿';
        $text  = $text !== '' ? $text : '可能是还没公开、已经被删除，或者链接里的编号不对。回资料库重新找一下。';
        $html = View::theme('docs-missing', [
            'nav'         => $this->nav(),
            'pages'       => $this->pages(),
            'docsTitle'   => DocLibrary::title(),
            'docsIntro'   => DocLibrary::intro(),
            'seoTitle'    => $title . ' - ' . DocLibrary::title() . ' - ' . setting('site_name', ''),
            'seoKeywords' => setting('site_keywords', ''),
            'seoDesc'     => $text,
            'errorTitle'  => $title,
            'errorText'   => $text,
            'errorButtonText' => $buttonText !== '' ? $buttonText : '返回资料库',
            'errorButtonUrl'  => $buttonUrl !== '' ? $buttonUrl : lang_path('/docs'),
        ]);
        return response($html, $status);
    }

    private function categoriesWithCounts(): array
    {
        $cats = DocLibrary::categories()->select()->toArray();
        $counts = [];
        try {
            $rows = Db::name('attachment')
                ->where('doc_public', 1)
                ->whereIn('ext', DocLibrary::docExts())
                ->field('doc_category_id,count(*) as n')
                ->group('doc_category_id')
                ->select()
                ->toArray();
            foreach ($rows as $row) {
                $counts[(int) $row['doc_category_id']] = (int) $row['n'];
            }
        } catch (\Throwable $e) {
        }
        foreach ($cats as &$cat) {
            $cat['doc_count'] = $counts[(int) $cat['id']] ?? 0;
        }
        unset($cat);
        return $cats;
    }

    private function nav(): array
    {
        $cats = Db::name('category')
            ->where('status', 1)
            ->where('type', '<>', 'link')
            ->order('sort asc, id asc')
            ->select()
            ->toArray();
        foreach ($cats as &$c) {
            $c['name'] = ml($c, 'name');
            $c['children'] = [];
        }
        unset($c);

        $byId = [];
        foreach ($cats as $c) {
            $byId[(int) $c['id']] = $c;
        }
        foreach (array_keys($byId) as $id) {
            $pid = (int) $byId[$id]['pid'];
            if ($pid > 0 && isset($byId[$pid])) {
                $byId[$pid]['children'][] = $byId[$id];
            }
        }
        $tree = [];
        foreach ($byId as $c) {
            if ((int) $c['pid'] === 0) {
                $tree[] = $c;
            }
        }
        return $tree;
    }

    private function pages(): array
    {
        $rows = Db::name('page')->where('status', 1)->order('id asc')->select()->toArray();
        foreach ($rows as &$row) {
            $row['title'] = ml($row, 'title');
        }
        unset($row);
        return $rows;
    }
}
