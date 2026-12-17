<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\service\DocLibrary;
use app\service\SchemaService;
use app\service\UploadService;
use think\facade\Db;

/**
 * 媒体库：集中展示本地附件与登记的外链媒体，统一供文章、单页等编辑器插入。
 */
class Media extends Base
{
    public const VIDEO_EXTS = ['mp4', 'webm', 'mov', 'm4v', 'mkv', 'avi', 'ogv'];
    public const AUDIO_EXTS = ['mp3', 'wav', 'm4a', 'aac', 'flac', 'oga'];

    protected function initialize()
    {
        parent::initialize();
        SchemaService::ensure();
    }

    public function index()
    {
        return $this->view('media/index', [
            'pageTitle' => '媒体库',
            'active'    => 'media',
        ]);
    }

    public function settings()
    {
        $cats = Db::name('doc_category')->order('sort desc,id asc')->select()->toArray();
        $token = DocLibrary::token();

        return $this->view('docs/index', [
            'pageTitle' => '文档库设置',
            'active'    => 'media',
            'cats'      => $cats,
            'stats'     => DocLibrary::stats(),
            'token'     => $token,
            'cronUrl'   => rtrim((string) $this->request->domain(), '/') . '/docs/refresh?token=' . $token . '&force=1&limit=500',
            'lastRun'   => (string) setting('docs_index_last_run', ''),
            'docExts'   => DocLibrary::docExts(),
            'settings'  => [
                'enabled'   => setting('docs_enabled', '1'),
                'title'     => setting('docs_title', '资料库'),
                'intro'     => setting('docs_intro', ''),
                'per_page'  => setting('docs_per_page', '12'),
                'home_size' => setting('docs_home_size', '6'),
                'ai'        => setting('docs_ai_enabled', '1'),
                'nav'       => setting('docs_nav_show', '1'),
            ],
        ]);
    }

    public function items()
    {
        $type = (string) $this->request->get('type', 'all');
        $q    = trim((string) $this->request->get('q', ''));
        $page = max(1, (int) $this->request->get('page', 1));
        $size = 24;

        $base = $this->mediaQuery($type, $q);
        $total = (int) (clone $base)->count();
        $rows = $this->mediaQuery($type, $q)
            ->order('id', 'desc')
            ->page($page, $size)
            ->select()
            ->toArray();

        $items = array_map([$this, 'normalize'], $rows);
        $catMap = Db::name('doc_category')->column('name', 'id');
        foreach ($items as &$item) {
            if (!empty($item['is_doc'])) {
                $item['doc_category_name'] = $catMap[(int) ($item['doc_category_id'] ?? 0)] ?? '未分类';
            }
        }
        unset($item);
        $pages = max(1, (int) ceil($total / $size));
        if ($page > $pages) {
            $page = $pages;
        }

        return json([
            'errno'   => 0,
            'data'    => [
                'items' => $items,
                'total' => $total,
                'page'  => $page,
                'pages' => $pages,
                'stats' => $this->stats(),
            ],
            'message' => 'ok',
        ]);
    }

    public function upload()
    {
        $articleId = (int) $this->request->post('article_id', 0);
        $files = $this->request->file('file');
        if (!$files) {
            return json(['errno' => 1, 'message' => '没有收到文件']);
        }
        if (!is_array($files)) {
            $files = [$files];
        }

        $data = [];
        $errors = [];
        foreach ($files as $file) {
            if (!$file || !$file->isValid()) {
                $errors[] = '文件无效或超过服务器限制';
                continue;
            }
            $ext = strtolower(pathinfo((string) $file->getOriginalName(), PATHINFO_EXTENSION));
            $isImage = in_array($ext, UploadService::imageExts(), true);
            try {
                $info = UploadService::store($file, $isImage ? 'image' : 'file');
            } catch (\Throwable $e) {
                $errors[] = $file->getOriginalName() . '：' . $e->getMessage();
                continue;
            }

            $row = [
                'article_id'  => $articleId,
                'name'        => $info['name'],
                'url'         => $info['url'],
                'path'        => $info['path'],
                'ext'         => $info['ext'],
                'mime'        => $info['mime'],
                'size'        => $info['size'],
                'is_image'    => $isImage ? 1 : 0,
                'create_time' => date('Y-m-d H:i:s'),
            ];
            $id = (int) Db::name('attachment')->insertGetId($row);
            $row['id'] = $id;
            $row['compressed'] = (bool) ($info['compressed'] ?? false);
            $data[] = $this->normalize($row);
        }

        if (!$data) {
            return json(['errno' => 1, 'message' => $errors ? implode('；', $errors) : '上传失败']);
        }

        return json([
            'errno'   => 0,
            'data'    => $data,
            'message' => '成功上传 ' . count($data) . ' 个文件' . ($errors ? '，' . count($errors) . ' 个失败' : ''),
        ]);
    }

    public function external()
    {
        $url  = trim((string) $this->request->post('url', ''));
        $name = trim((string) $this->request->post('name', ''));
        $type = strtolower((string) $this->request->post('type', 'image'));
        if (!in_array($type, ['image', 'video', 'audio', 'file'], true)) {
            $type = 'file';
        }
        if ($url === '') {
            return json(['errno' => 1, 'message' => '请填写外链地址']);
        }
        if (str_starts_with($url, '//')) {
            $url = 'https:' . $url;
        }
        $isRemote = (bool) preg_match('#^https?://#i', $url);
        $isLocal  = str_starts_with($url, '/');
        if (!$isRemote && !$isLocal) {
            return json(['errno' => 1, 'message' => '只支持 http(s) 直链或站内 /uploads 路径']);
        }
        if (preg_match('/[\s"\'<>]/', $url)) {
            return json(['errno' => 1, 'message' => '链接里不能有空格、引号或尖括号']);
        }

        $path = (string) (parse_url($url, PHP_URL_PATH) ?: '');
        $ext  = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        $ext  = (string) preg_replace('/[^a-z0-9]/', '', $ext);
        if ($ext === '') {
            $ext = $type === 'image' ? 'img' : 'url';
        }
        if ($name === '') {
            $name = $path !== '' ? rawurldecode(basename($path)) : '外链媒体';
        }

        $row = [
            'article_id'  => 0,
            'name'        => mb_substr($name, 0, 120),
            'url'         => $url,
            'path'        => '',
            'ext'         => mb_substr($ext, 0, 12),
            'mime'        => 'external/' . $type,
            'size'        => 0,
            'is_image'    => $type === 'image' ? 1 : 0,
            'create_time' => date('Y-m-d H:i:s'),
        ];
        $id = (int) Db::name('attachment')->insertGetId($row);
        $row['id'] = $id;

        return json(['errno' => 0, 'data' => $this->normalize($row), 'message' => '外链已保存']);
    }

    public function delete()
    {
        $id  = (int) $this->request->post('id', 0);
        $row = $id ? Db::name('attachment')->where('id', $id)->find() : null;
        if (!$row) {
            return json(['errno' => 1, 'message' => '媒体不存在']);
        }

        // 被正文引用时先拦一下，避免文章里的图片变成裂图
        $url = (string) $row['url'];
        $needles = array_values(array_unique(array_filter([$url, $this->fullUrl($url)])));
        $used = 0;
        try {
            foreach ($needles as $needle) {
                $used += (int) Db::name('article')->where('content', 'like', '%' . $needle . '%')->count();
                $used += (int) Db::name('page')->where('content', 'like', '%' . $needle . '%')->count();
            }
        } catch (\Throwable $e) {
            $used = 0;
        }
        if ($used > 0) {
            return json(['errno' => 1, 'message' => '这个媒体还被 ' . $used . ' 处正文引用，先删掉正文里的引用再删除']);
        }

        Db::name('attachment')->where('id', $id)->delete();
        // 文档库索引跟着附件走，避免删了文件还留下可被 AI 召回的正文
        try {
            \app\service\DocLibrary::clearIndex($id);
        } catch (\Throwable $e) {
        }

        // 只删 uploads 下的本地文件；外链只删记录，不碰站外资源
        $rel = ltrim((string) $row['path'], '/');
        if ($rel !== '' && str_starts_with($rel, 'uploads/')) {
            $abs = root_path() . 'public/' . $rel;
            if (is_file($abs)) {
                @unlink($abs);
            }
        }

        return json(['errno' => 0, 'message' => '已删除']);
    }

    /** 媒体库文档标签用：文档分类列表 */
    public function docCategories()
    {
        $rows = Db::name('doc_category')->order('sort desc,id asc')->select()->toArray();
        return json(['errno' => 0, 'data' => $rows]);
    }

    /** 媒体库文档标签用：保存标题、分类、简介、地址和公开状态 */
    public function docSave()
    {
        $id = (int) $this->request->post('id', 0);
        $row = $id ? Db::name('attachment')->where('id', $id)->find() : null;
        if (!$row || !DocLibrary::isDocExt((string) ($row['ext'] ?? ''))) {
            return json(['errno' => 1, 'message' => '这个附件不是文档']);
        }
        try {
            DocLibrary::publish($id, [
                'doc_public'      => (string) $this->request->post('doc_public', '0') === '1' ? 1 : 0,
                'doc_category_id' => (int) $this->request->post('doc_category_id', 0),
                'doc_title'       => (string) $this->request->post('doc_title', ''),
                'doc_summary'     => (string) $this->request->post('doc_summary', ''),
                'doc_slug'        => (string) $this->request->post('doc_slug', ''),
                'doc_sort'        => (int) $this->request->post('doc_sort', 0),
            ]);
        } catch (\Throwable $e) {
            return json(['errno' => 1, 'message' => $e->getMessage()]);
        }
        return json(['errno' => 0, 'data' => $this->docItem($id), 'message' => '文档信息已保存']);
    }

    /** 媒体库文档标签用：取消公开并清空索引 */
    public function docUnpublish()
    {
        $id = (int) $this->request->post('id', 0);
        $row = $id ? Db::name('attachment')->where('id', $id)->find() : null;
        if (!$row || !DocLibrary::isDocExt((string) ($row['ext'] ?? ''))) {
            return json(['errno' => 1, 'message' => '这个附件不是文档']);
        }
        DocLibrary::unpublish($id);
        return json(['errno' => 0, 'data' => $this->docItem($id), 'message' => '已取消公开并清空索引']);
    }

    /** 媒体库文档标签用：单篇重新抽取正文并建索引 */
    public function docReindex()
    {
        $id = (int) $this->request->post('id', 0);
        $row = $id ? Db::name('attachment')->where('id', $id)->find() : null;
        if (!$row || !DocLibrary::isDocExt((string) ($row['ext'] ?? ''))) {
            return json(['errno' => 1, 'message' => '这个附件不是文档']);
        }
        if ((int) ($row['doc_public'] ?? 0) !== 1) {
            return json(['errno' => 1, 'message' => '先保存为公开文档，再建索引']);
        }
        $result = DocLibrary::indexOne($id, true);
        if (empty($result['ok'])) {
            return json(['errno' => 1, 'message' => '索引失败：' . ($result['message'] ?? '未知错误')]);
        }
        return json([
            'errno'   => 0,
            'data'    => $this->docItem($id),
            'message' => '索引完成，共 ' . (int) ($result['chunks'] ?? 0) . ' 个片段',
        ]);
    }

    private function docItem(int $id): array
    {
        $row = Db::name('attachment')->where('id', $id)->find() ?: [];
        if (!$row) {
            return [];
        }
        $item = $this->normalize($row);
        $catMap = Db::name('doc_category')->column('name', 'id');
        $item['doc_category_name'] = $catMap[(int) ($item['doc_category_id'] ?? 0)] ?? '未分类';
        return $item;
    }

    private function mediaQuery(string $type, string $q)
    {
        $query = Db::name('attachment');
        if ($type === 'image') {
            $query->where('is_image', 1);
        } elseif ($type === 'video') {
            $query->whereIn('ext', self::VIDEO_EXTS);
        } elseif ($type === 'audio') {
            $query->whereIn('ext', self::AUDIO_EXTS);
        } elseif ($type === 'doc') {
            $query->whereIn('ext', DocLibrary::docExts());
        } elseif ($type === 'file') {
            $query->where('is_image', 0)
                ->whereNotIn('ext', array_merge(self::VIDEO_EXTS, self::AUDIO_EXTS))
                ->whereNotIn('ext', DocLibrary::docExts());
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%' . $q . '%')
                    ->whereOr('url', 'like', '%' . $q . '%');
            });
        }
        return $query;
    }

    private function stats(): array
    {
        $videoAudio = array_merge(self::VIDEO_EXTS, self::AUDIO_EXTS);
        return [
            'all'      => (int) Db::name('attachment')->count(),
            'images'   => (int) Db::name('attachment')->where('is_image', 1)->count(),
            'videos'   => (int) Db::name('attachment')->whereIn('ext', self::VIDEO_EXTS)->count(),
            'audios'   => (int) Db::name('attachment')->whereIn('ext', self::AUDIO_EXTS)->count(),
            'docs'     => (int) Db::name('attachment')->whereIn('ext', DocLibrary::docExts())->count(),
            'files'    => (int) Db::name('attachment')->where('is_image', 0)
                ->whereNotIn('ext', $videoAudio)
                ->whereNotIn('ext', DocLibrary::docExts())
                ->count(),
            'external' => (int) Db::name('attachment')->where('path', '')->count(),
            'bytes'    => (int) Db::name('attachment')->sum('size'),
        ];
    }

    private function normalize(array $row): array
    {
        $row['id']       = (int) ($row['id'] ?? 0);
        $row['size']     = (int) ($row['size'] ?? 0);
        $row['is_image'] = (int) ($row['is_image'] ?? 0);
        $row['is_external'] = (string) ($row['path'] ?? '') === '';
        $row['size_text'] = self::sizeText((int) $row['size']);
        $isDoc = DocLibrary::isDocExt((string) ($row['ext'] ?? ''));
        $row['kind']      = $isDoc ? 'doc' : $this->kindOf((int) $row['is_image'], (string) ($row['ext'] ?? ''));
        $row['full_url']  = $this->fullUrl((string) ($row['url'] ?? ''));
        $row['is_doc']    = $isDoc ? 1 : 0;
        if ($row['is_doc']) {
            unset($row['doc_text']); // 列表不传整篇正文，避免几十篇文档把接口撑大
            $row['doc_public']        = (int) ($row['doc_public'] ?? 0);
            $row['doc_category_id']   = (int) ($row['doc_category_id'] ?? 0);
            $row['doc_title']         = (string) ($row['doc_title'] ?? '');
            $row['doc_summary']       = (string) ($row['doc_summary'] ?? '');
            $row['doc_slug']          = (string) ($row['doc_slug'] ?? '');
            $row['doc_index_error']   = (string) ($row['doc_index_error'] ?? '');
            $row['doc_indexed_at']    = (string) ($row['doc_indexed_at'] ?? '');
            $row['doc_index_chars']   = (int) ($row['doc_index_chars'] ?? 0);
            $row['doc_views']         = (int) ($row['doc_views'] ?? 0);
            $row['doc_downloads']     = (int) ($row['doc_downloads'] ?? 0);
            $row['doc_url']           = $row['doc_public'] ? DocLibrary::url($row) : '';
            $row['doc_index_state']   = !$row['doc_public']
                ? 'private'
                : ($row['doc_index_error'] !== '' ? 'error' : ($row['doc_indexed_at'] !== '' ? 'indexed' : 'pending'));
        }
        return $row;
    }

    private function kindOf(int $isImage, string $ext): string
    {
        if ($isImage) {
            return 'image';
        }
        $ext = strtolower($ext);
        if (in_array($ext, self::VIDEO_EXTS, true)) {
            return 'video';
        }
        if (in_array($ext, self::AUDIO_EXTS, true)) {
            return 'audio';
        }
        return 'file';
    }

    private function fullUrl(string $url): string
    {
        if ($url === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        if (str_starts_with($url, '//')) {
            return 'https:' . $url;
        }
        return rtrim((string) $this->request->domain(), '/') . '/' . ltrim($url, '/');
    }

    public static function sizeText(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024) . ' KB';
        }
        return $bytes . ' B';
    }
}

