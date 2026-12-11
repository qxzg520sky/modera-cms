<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\service\SchemaService;
use app\service\UploadService;

/**
 * 系统统一上传入口：
 * - /admin/upload        编辑器图片（兼容老路径）
 * - /admin/upload/image  编辑器图片
 * - /admin/upload/file   附件文件
 * 返回 wangEditor 约定的 {errno, data:{url,alt,href}}
 */
class Upload extends Base
{
    protected function initialize()
    {
        parent::initialize();
        SchemaService::ensure();
    }

    public function image()
    {
        return $this->doUpload('image');
    }

    public function file()
    {
        return $this->doUpload('file');
    }

    private function doUpload(string $kind)
    {
        try {
            $info = UploadService::store($this->request->file('file'), $kind);
        } catch (\Throwable $e) {
            return json(['errno' => 1, 'message' => $e->getMessage()]);
        }

        return json([
            'errno' => 0,
            'data'  => [
                'url'      => $info['url'],
                'alt'      => '',
                'href'     => '',
                'name'     => $info['name'],
                'size'     => $info['size'],
                'original_size' => $info['original_size'] ?? $info['size'],
                'compressed'    => (bool) ($info['compressed'] ?? false),
                'width'         => (int) ($info['width'] ?? 0),
                'height'        => (int) ($info['height'] ?? 0),
                'ext'      => $info['ext'],
                'mime'     => $info['mime'],
                'is_image' => $info['is_image'],
            ],
        ]);
    }
}
