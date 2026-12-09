<?php
declare(strict_types=1);

namespace app\service;

/**
 * 系统统一上传：编辑器、附件、后续插件都走这里，不允许各编辑器自己写上传逻辑。
 */
class UploadService
{
    /** 图片默认允许类型 */
    public static function imageExts(): array
    {
        $raw = (string) setting('upload_image_ext', 'jpg,jpeg,png,gif,webp,svg');
        return self::splitExts($raw, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
    }

    /** 附件默认允许类型（后台可配） */
    public static function fileExts(): array
    {
        $raw = (string) setting('upload_attachment_ext', 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,7z,txt,csv,mp3,mp4,webm,ogg');
        return self::splitExts($raw, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', '7z', 'txt', 'csv']);
    }

    public static function imageMaxBytes(): int
    {
        $mb = (float) setting('upload_image_max_size', '5');
        return (int) max(1, $mb) * 1024 * 1024;
    }

    public static function fileMaxBytes(): int
    {
        $mb = (float) setting('upload_attachment_max_size', '50');
        return (int) max(1, $mb) * 1024 * 1024;
    }

    /**
     * 保存上传文件。
     * @param \think\file\UploadedFile $file
     * @param string $kind image|file
     * @return array{name:string,url:string,path:string,ext:string,mime:string,size:int,is_image:bool}
     */
    public static function store($file, string $kind = 'image'): array
    {
        if (!$file) {
            throw new \RuntimeException('没有收到文件');
        }

        $name = (string) $file->getOriginalName();
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $isImage = $kind === 'image';

        $allow = $isImage ? self::imageExts() : self::fileExts();
        if ($ext === '' || !in_array($ext, $allow, true)) {
            throw new \RuntimeException('不允许的文件类型 .' . $ext . '，允许：' . implode(' / ', $allow));
        }

        $max = $isImage ? self::imageMaxBytes() : self::fileMaxBytes();
        $size = (int) $file->getSize();
        if ($size > $max) {
            throw new \RuntimeException('文件太大，最大 ' . round($max / 1024 / 1024) . 'MB');
        }

        // 不依赖 fileinfo 扩展：部分主机没装 finfo，直接按扩展名兜底
        $mime = self::detectMime((string) $file->getPathname(), $ext);

        // 图片和附件分目录，方便备份和 CDN 规则
        $sub = date('Ym');
        $dirRel = ($isImage ? 'uploads' : 'uploads/files') . '/' . $sub;
        $dirAbs = root_path() . 'public/' . $dirRel;
        if (!is_dir($dirAbs) && !mkdir($dirAbs, 0777, true)) {
            throw new \RuntimeException('上传目录创建失败');
        }

        $safeBase = preg_replace('/[^A-Za-z0-9_-]+/', '-', pathinfo($name, PATHINFO_FILENAME)) ?: 'file';
        $safeBase = trim($safeBase, '-');
        if ($safeBase === '') {
            $safeBase = 'file';
        }
        $safeBase = mb_substr($safeBase, 0, 60);
        $new = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '_' . $safeBase . '.' . $ext;

        $target = $dirAbs . DIRECTORY_SEPARATOR . $new;
        if (!move_uploaded_file($file->getPathname(), $target)) {
            throw new \RuntimeException('文件保存失败');
        }

        $mime = $mime !== '' ? $mime : 'application/octet-stream';
        if ($mime === 'application/octet-stream') {
            $detected = function_exists('mime_content_type') ? (string) @mime_content_type($target) : '';
            $mime = $detected ?: $mime;
        }

        return [
            'name'     => $name,
            'url'      => '/' . $dirRel . '/' . $new,
            'path'     => $dirRel . '/' . $new,
            'ext'      => $ext,
            'mime'     => $mime,
            'size'     => $size,
            'is_image' => $isImage,
        ];
    }

    /** 不依赖 fileinfo 的 MIME 探测，先文件头，再按扩展名兜底 */
    private static function detectMime(string $path, string $ext): string
    {
        if (function_exists('finfo_open')) {
            $fi = @finfo_open(FILEINFO_MIME_TYPE);
            if ($fi) {
                $mime = (string) @finfo_file($fi, $path);
                finfo_close($fi);
                if ($mime !== '') {
                    return $mime;
                }
            }
        }
        if (function_exists('mime_content_type')) {
            $mime = (string) @mime_content_type($path);
            if ($mime !== '') {
                return $mime;
            }
        }

        $map = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
            'gif' => 'image/gif', 'webp' => 'image/webp', 'svg' => 'image/svg+xml',
            'bmp' => 'image/bmp', 'ico' => 'image/x-icon', 'avif' => 'image/avif',
            'pdf' => 'application/pdf', 'txt' => 'text/plain', 'csv' => 'text/csv',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'zip' => 'application/zip', 'rar' => 'application/vnd.rar',
            '7z' => 'application/x-7z-compressed', 'gz' => 'application/gzip',
            'mp3' => 'audio/mpeg', 'wav' => 'audio/wav', 'ogg' => 'audio/ogg',
            'mp4' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime',
        ];
        return $map[$ext] ?? 'application/octet-stream';
    }

    private static function splitExts(string $raw, array $default): array
    {
        $exts = preg_split('/[\s,，;；]+/u', strtolower($raw)) ?: [];
        $exts = array_values(array_filter(array_map(static function ($e) {
            return ltrim(trim((string) $e), '.');
        }, $exts), static function ($e) {
            return $e !== '' && preg_match('/^[a-z0-9]{1,10}$/', $e);
        }));
        return $exts ?: $default;
    }
}
