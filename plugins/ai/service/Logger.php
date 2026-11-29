<?php
declare(strict_types=1);

namespace plugins\ai\service;

use think\facade\Db;

/** AI 调用日志：只记录必要信息，便于排查模型连通与提示词效果 */
class Logger
{
    public static function write(
        string $kind,
        string $model,
        string $prompt,
        string $response,
        string $status,
        string $error = '',
        string $ip = '',
        int $adminId = 0
    ): void {
        if (!Config::bool('log_enabled')) {
            return;
        }
        try {
            Db::name('ai_log')->insert([
                'kind'        => mb_substr($kind, 0, 30),
                'model'       => mb_substr($model, 0, 100),
                'prompt'      => mb_substr($prompt, 0, 5000),
                'response'    => mb_substr($response, 0, 20000),
                'status'      => $status === 'ok' ? 'ok' : 'fail',
                'error'       => mb_substr($error, 0, 1000),
                'ip'          => mb_substr($ip, 0, 45),
                'admin_id'    => $adminId,
                'create_time' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // 日志表未建好时不阻断主流程
        }
    }

    public static function recent(int $limit = 20): array
    {
        try {
            return Db::name('ai_log')->order('id desc')->limit(max(1, min(100, $limit)))->select()->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
