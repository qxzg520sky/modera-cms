<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\service\SchemaService;
use app\service\UploadService;
use think\facade\Db;

/**
 * 文章附件：独立于编辑器，上传后由系统统一存文件，前端只负责插入正文。
 */
class Attachment extends Base
{
    protected function initialize()
    {
        parent::initialize();
        SchemaService::ensure();
    }

    public function upload()
    {
        $articleId = (int) $this->request->post('article_id', 0);
        $file = $this->request->file('file');
        if (!$file) {
            return json(['errno' => 1, 'message' => '没有收到文件']);
        }

        $ext = strtolower(pathinfo((string) $file->getOriginalName(), PATHINFO_EXTENSION));
        $isImage = in_array($ext, UploadService::imageExts(), true);

        try {
            $info = UploadService::store($file, $isImage ? 'image' : 'file');
        } catch (\Throwable $e) {
            return json(['errno' => 1, 'message' => $e->getMessage()]);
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
        $row['size_text'] = self::sizeText((int) $info['size']);
        $row['compressed'] = (bool) ($info['compressed'] ?? false);
        $row['original_size'] = (int) ($info['original_size'] ?? $info['size']);
        $row['width'] = (int) ($info['width'] ?? 0);
        $row['height'] = (int) ($info['height'] ?? 0);

        return json(['errno' => 0, 'data' => $row, 'message' => $row['compressed'] ? '上传成功，图片已自动压缩' : '上传成功']);
    }

    public function delete()
    {
        $id = (int) $this->request->post('id', 0);
        $row = $id ? Db::name('attachment')->where('id', $id)->find() : null;
        if (!$row) {
            return json(['errno' => 1, 'message' => '附件不存在']);
        }
        Db::name('attachment')->where('id', $id)->delete();

        // 只删 uploads 下的文件，避免误删站外资源
        $rel = ltrim((string) $row['path'], '/');
        if ($rel !== '' && str_starts_with($rel, 'uploads/')) {
            $abs = root_path() . 'public/' . $rel;
            if (is_file($abs)) {
                @unlink($abs);
            }
        }
        return json(['errno' => 0, 'message' => '已删除']);
    }

    public function list()
    {
        $articleId = (int) $this->request->get('article_id', 0);
        $rows = Db::name('attachment')->where('article_id', $articleId)->order('id asc')->select()->toArray();
        foreach ($rows as &$r) {
            $r['size_text'] = self::sizeText((int) $r['size']);
        }
        unset($r);
        return json(['errno' => 0, 'data' => $rows]);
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
