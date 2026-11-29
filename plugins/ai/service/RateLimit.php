<?php
declare(strict_types=1);

namespace plugins\ai\service;

/** 前台 AI 调用的简单文件限流，避免公开接口被刷爆本地模型 */
class RateLimit
{
    private static function file(): string
    {
        return root_path() . 'runtime/ai_rate.json';
    }

    /**
     * @return array{allowed:bool,remaining:int,reset:int}
     */
    public static function hit(string $key, int $limit, int $window = 3600): array
    {
        $now = time();
        if ($limit <= 0) {
            return ['allowed' => true, 'remaining' => 0, 'reset' => $now + $window];
        }
        $file = self::file();
        $dir  = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $fp = @fopen($file, 'c+');
        if (!$fp) {
            return ['allowed' => true, 'remaining' => $limit, 'reset' => $now + $window];
        }

        $result = ['allowed' => true, 'remaining' => $limit, 'reset' => $now + $window];
        try {
            if (flock($fp, LOCK_EX)) {
                $raw = stream_get_contents($fp);
                $data = $raw !== false && trim($raw) !== '' ? (json_decode($raw, true) ?: []) : [];
                $bucket = $data[$key] ?? null;
                if (!is_array($bucket) || (int) ($bucket['reset'] ?? 0) <= $now) {
                    $bucket = ['count' => 0, 'reset' => $now + $window];
                }
                $bucket['count'] = (int) $bucket['count'] + 1;
                $allowed = $bucket['count'] <= $limit;
                $result = [
                    'allowed'   => $allowed,
                    'remaining' => max(0, $limit - (int) $bucket['count']),
                    'reset'     => (int) $bucket['reset'],
                ];
                $data[$key] = $bucket;
                // 顺手清理过期桶
                foreach ($data as $k => $v) {
                    if (!is_array($v) || (int) ($v['reset'] ?? 0) <= $now) {
                        unset($data[$k]);
                    }
                }
                rewind($fp);
                ftruncate($fp, 0);
                fwrite($fp, json_encode($data, JSON_UNESCAPED_UNICODE));
                fflush($fp);
                flock($fp, LOCK_UN);
            }
        } finally {
            fclose($fp);
        }
        return $result;
    }
}
