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

    /** 附件默认允许类型（后台可配；md/markdown 供文档库使用，始终保留） */
    public static function fileExts(): array
    {
        $raw = (string) setting('upload_attachment_ext', 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,7z,txt,md,markdown,csv,mp3,mp4,webm,ogg');
        $exts = self::splitExts($raw, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', '7z', 'txt', 'md', 'markdown', 'csv']);
        return array_values(array_unique(array_merge($exts, ['md', 'markdown'])));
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

    /** 图片最长边（px）；0 表示不限制尺寸，只按体积压缩 */
    public static function imageMaxEdge(): int
    {
        return max(0, (int) setting('upload_image_max_edge', '1920'));
    }

    /** 图片压缩质量 50-95 */
    public static function imageQuality(): int
    {
        return min(95, max(50, (int) setting('upload_image_quality', '82')));
    }

    /** 单张图片绝对上限，防止解压超大图把 PHP 内存打爆 */
    private const IMAGE_HARD_BYTES = 67108864; // 64MB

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
        $originalSize = $size;
        if ($isImage) {
            if ($size > self::IMAGE_HARD_BYTES) {
                throw new \RuntimeException('图片超过 ' . round(self::IMAGE_HARD_BYTES / 1024 / 1024) . 'MB，无法安全压缩，请先缩小原图');
            }
        } elseif ($size > $max) {
            throw new \RuntimeException('附件太大，最大 ' . self::mbText($max));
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

        $compressed = false;
        $width = 0;
        $height = 0;
        if ($isImage) {
            try {
                $meta = self::compressImage($target, $ext, $max, self::imageMaxEdge(), self::imageQuality());
                if ($meta !== null) {
                    $compressed = (bool) $meta['compressed'];
                    $width      = (int) $meta['width'];
                    $height     = (int) $meta['height'];
                }
                clearstatcache(true, $target);
                $size = (int) filesize($target);
                if ($size > $max) {
                    @unlink($target);
                    throw new \RuntimeException('图片压缩后仍超过 ' . self::mbText($max) . '，请换一张图或调大上限');
                }
            } catch (\Throwable $e) {
                if (is_file($target)) {
                    @unlink($target);
                }
                throw $e;
            }
        }

        $mime = $mime !== '' ? $mime : 'application/octet-stream';
        if ($mime === 'application/octet-stream') {
            $detected = function_exists('mime_content_type') ? (string) @mime_content_type($target) : '';
            $mime = $detected ?: $mime;
        }

        return [
            'name'          => $name,
            'url'           => '/' . $dirRel . '/' . $new,
            'path'          => $dirRel . '/' . $new,
            'ext'           => $ext,
            'mime'          => $mime,
            'size'          => $size,
            'original_size' => $originalSize,
            'compressed'    => $compressed,
            'width'         => $width,
            'height'        => $height,
            'is_image'      => $isImage,
        ];
    }

    /**
     * 图片超过体积或最长边时自动压缩。
     * GIF / SVG 不重采样（会丢动画或破坏矢量），超限时直接报错。
     * @return array{compressed:bool,width:int,height:int}|null
     */
    private static function compressImage(string $path, string $ext, int $maxBytes, int $maxEdge, int $quality): ?array
    {
        clearstatcache(true, $path);
        $fileSize = (int) filesize($path);

        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            if ($fileSize > $maxBytes) {
                throw new \RuntimeException('该格式不支持自动压缩，请把图片压到 ' . self::mbText($maxBytes) . ' 以内再上传');
            }
            return null;
        }
        if (!function_exists('imagecreatetruecolor')) {
            if ($fileSize > $maxBytes) {
                throw new \RuntimeException('服务器未安装 GD，图片无法自动压缩，请先压缩图片');
            }
            return null;
        }

        $info = @getimagesize($path);
        if (!$info || empty($info[0]) || empty($info[1])) {
            if ($fileSize > $maxBytes) {
                throw new \RuntimeException('无法读取图片尺寸，请换一张图或先压缩');
            }
            return null;
        }

        $width  = (int) $info[0];
        $height = (int) $info[1];
        if ($width * $height > 30000000) {
            throw new \RuntimeException('图片像素太大（' . $width . '×' . $height . '），请先缩小到 3000 万像素以内');
        }

        $longEdge = max($width, $height);
        $needs    = $fileSize > $maxBytes || ($maxEdge > 0 && $longEdge > $maxEdge);
        if (!$needs) {
            return ['compressed' => false, 'width' => $width, 'height' => $height];
        }

        $src = self::openImage($path, $ext);
        if (!$src) {
            if ($fileSize > $maxBytes) {
                throw new \RuntimeException('图片解码失败，请换一张图或先压缩');
            }
            return null;
        }

        $scale = $maxEdge > 0 ? min(1.0, $maxEdge / $longEdge) : 1.0;
        $q     = $quality;
        $nw    = $width;
        $nh    = $height;
        $newSize = $fileSize;

        for ($i = 0; $i < 5; $i++) {
            $nw = max(1, (int) round($width * $scale));
            $nh = max(1, (int) round($height * $scale));

            $dst = self::resizeImage($src, $nw, $nh, $ext);
            if (!$dst) {
                break;
            }
            $ok = self::saveImage($dst, $path, $ext, $q);
            imagedestroy($dst);
            if (!$ok) {
                break;
            }

            clearstatcache(true, $path);
            $newSize = (int) filesize($path);
            if ($newSize <= $maxBytes) {
                break;
            }

            if ($i < 2) {
                $q = max(55, $q - 10);
            } else {
                if (max($nw, $nh) <= 640) {
                    break;
                }
                $scale *= 0.8;
            }
        }
        imagedestroy($src);

        return [
            'compressed' => true,
            'width'      => $nw,
            'height'     => $nh,
        ];
    }

    private static function openImage(string $path, string $ext)
    {
        return match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png'         => @imagecreatefrompng($path),
            'webp'        => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default       => false,
        };
    }

    private static function resizeImage($src, int $width, int $height, string $ext)
    {
        $dst = imagecreatetruecolor($width, $height);
        if (!$dst) {
            return false;
        }

        if (in_array($ext, ['png', 'webp'], true)) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $width, $height, $transparent);
        }

        if (!imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $height, imagesx($src), imagesy($src))) {
            imagedestroy($dst);
            return false;
        }
        return $dst;
    }

    private static function saveImage($dst, string $path, string $ext, int $quality): bool
    {
        return match ($ext) {
            'jpg', 'jpeg' => imagejpeg($dst, $path, $quality),
            'png'         => imagepng($dst, $path, 9),
            'webp'        => function_exists('imagewebp') ? imagewebp($dst, $path, $quality) : false,
            default       => false,
        };
    }

    private static function mbText(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return rtrim(rtrim(number_format($bytes / 1048576, 1), '0'), '.') . ' MB';
        }
        return round($bytes / 1024) . ' KB';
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
