<?php
declare(strict_types=1);

namespace plugins\ai\service;

use app\service\ArticleService;
use think\facade\Db;

/**
 * 批量文章定时发布。
 *
 * 只发布已经生成并保存为草稿的文章；不会在定时任务里调用模型。
 * 既可由系统 cron 调用 /ai/schedule/run?token=...，
 * 也可以在打开后台时补跑到期计划。
 */
class Schedule
{
    public static function ensureTables(): void
    {
        Batch::ensureTables();
    }

    public static function token(): string
    {
        $cfg = Config::all();
        $token = trim((string) ($cfg['schedule_token'] ?? ''));
        if ($token !== '') {
            return $token;
        }

        $token = bin2hex(random_bytes(24));
        $cfg['schedule_token'] = $token;
        $row = Db::name('plugin')->where('name', Config::NAME)->find();
        if ($row) {
            Db::name('plugin')->where('name', Config::NAME)->update([
                'config' => json_encode($cfg, JSON_UNESCAPED_UNICODE),
            ]);
        }
        return $token;
    }

    public static function create(int $batchId, string $startAt, int $intervalMinutes, int $perRun): array
    {
        self::ensureTables();
        $batch = Db::name('ai_batch')->where('id', $batchId)->find();
        if (!$batch) {
            throw new \RuntimeException('批次不存在');
        }
        if ((string) $batch['publish_mode'] !== 'draft') {
            throw new \RuntimeException('这个批次生成时选择了直接发布，不能再设定时发布');
        }
        $drafts = (int) Db::name('ai_batch_item')->where('batch_id', $batchId)->where('status', 'draft')->count();
        if ($drafts === 0) {
            throw new \RuntimeException('这个批次还没有可发布的草稿');
        }

        $ts = strtotime(str_replace('T', ' ', trim($startAt)));
        if ($ts === false) {
            throw new \RuntimeException('开始时间格式不正确');
        }
        $start = date('Y-m-d H:i:s', $ts);
        $interval = max(5, min(10080, $intervalMinutes));
        $perRun = max(1, min(10, $perRun));
        $now = date('Y-m-d H:i:s');

        $id = (int) Db::name('ai_schedule')->insertGetId([
            'batch_id'        => $batchId,
            'start_at'        => $start,
            'interval_minutes'=> $interval,
            'per_run'         => $perRun,
            'enabled'         => 1,
            'last_run_at'     => null,
            'next_run_at'     => $start,
            'run_count'       => 0,
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);

        return self::detail($id);
    }

    public static function detail(int $id): array
    {
        self::ensureTables();
        $row = Db::name('ai_schedule')->where('id', $id)->find();
        if (!$row) {
            throw new \RuntimeException('发布计划不存在');
        }
        $row['batch_name'] = (string) Db::name('ai_batch')->where('id', (int) $row['batch_id'])->value('name');
        $row['interval_text'] = self::intervalText((int) $row['interval_minutes']);
        return $row;
    }

    public static function listSchedules(int $limit = 20): array
    {
        self::ensureTables();
        $rows = Db::name('ai_schedule')->order('id desc')->limit($limit)->select()->toArray();
        foreach ($rows as &$row) {
            $row['batch_name'] = (string) Db::name('ai_batch')->where('id', (int) $row['batch_id'])->value('name');
            $row['interval_text'] = self::intervalText((int) $row['interval_minutes']);
            $row['pending_drafts'] = (int) Db::name('ai_batch_item')->where('batch_id', (int) $row['batch_id'])->where('status', 'draft')->count();
        }
        unset($row);
        return $rows;
    }

    public static function toggle(int $id, bool $enabled): array
    {
        self::ensureTables();
        $row = Db::name('ai_schedule')->where('id', $id)->find();
        if (!$row) {
            throw new \RuntimeException('发布计划不存在');
        }
        $data = [
            'enabled'    => $enabled ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($enabled && strtotime((string) $row['next_run_at']) < time()) {
            $data['next_run_at'] = date('Y-m-d H:i:s', time() + 60);
        }
        Db::name('ai_schedule')->where('id', $id)->update($data);
        return self::detail($id);
    }

    /**
     * 补跑到期计划。每个计划最多发布 per_run 篇。
     *
     * @return array{ok:bool,plans:int,published:int,items:array}
     */
    public static function runDue(int $maxPlans = 5): array
    {
        self::ensureTables();
        $now = date('Y-m-d H:i:s');
        $plans = Db::name('ai_schedule')
            ->where('enabled', 1)
            ->where('next_run_at', '<=', $now)
            ->order('next_run_at asc')
            ->limit($maxPlans)
            ->select()
            ->toArray();

        $published = 0;
        $items = [];
        foreach ($plans as $plan) {
            $batchId = (int) $plan['batch_id'];
            $rows = Db::name('ai_batch_item')
                ->where('batch_id', $batchId)
                ->where('status', 'draft')
                ->where('article_id', '>', 0)
                ->order('seq asc')
                ->limit(max(1, (int) $plan['per_run']))
                ->select()
                ->toArray();

            $count = 0;
            foreach ($rows as $item) {
                $articleId = (int) $item['article_id'];
                try {
                    $article = Db::name('article')->where('id', $articleId)->find();
                    if (!$article) {
                        Db::name('ai_batch_item')->where('id', (int) $item['id'])->update(['status' => 'failed', 'error' => '文章不存在', 'update_time' => date('Y-m-d H:i:s')]);
                        continue;
                    }
                    if ((int) $article['status'] !== 1) {
                        $article['status'] = 1;
                        ArticleService::save($article, ['author' => 'AI 定时发布']);
                    }
                    Db::name('ai_batch_item')->where('id', (int) $item['id'])->update(['status' => 'published', 'update_time' => date('Y-m-d H:i:s')]);
                    $items[] = [
                        'schedule_id' => (int) $plan['id'],
                        'batch_id'    => $batchId,
                        'article_id'  => $articleId,
                        'title'       => (string) $article['title'],
                    ];
                    $count++;
                } catch (\Throwable $e) {
                    Db::name('ai_batch_item')->where('id', (int) $item['id'])->update([
                        'status' => 'failed',
                        'error'  => mb_substr($e->getMessage(), 0, 1000),
                        'update_time' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            $pending = (int) Db::name('ai_batch_item')
                ->where('batch_id', $batchId)
                ->where('status', 'draft')
                ->where('article_id', '>', 0)
                ->count();
            $next = max(time(), strtotime((string) $plan['next_run_at'])) + ((int) $plan['interval_minutes'] * 60);
            $data = [
                'last_run_at' => $now,
                'next_run_at' => date('Y-m-d H:i:s', $next),
                'run_count'   => (int) $plan['run_count'] + $count,
                'updated_at'  => $now,
            ];
            // 草稿已发完就自动暂停，避免计划空转。
            if ($pending === 0) {
                $data['enabled'] = 0;
            }
            Db::name('ai_schedule')->where('id', (int) $plan['id'])->update($data);
            $published += $count;
        }

        return ['ok' => true, 'plans' => count($plans), 'published' => $published, 'items' => $items];
    }

    public static function cronUrl(string $domain): string
    {
        return rtrim($domain, '/') . '/ai/schedule/run?token=' . self::token();
    }

    public static function intervalText(int $minutes): string
    {
        if ($minutes % 1440 === 0) {
            return ($minutes / 1440) . ' 天';
        }
        if ($minutes % 60 === 0) {
            return ($minutes / 60) . ' 小时';
        }
        return $minutes . ' 分钟';
    }
}
