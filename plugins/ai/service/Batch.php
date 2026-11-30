<?php
declare(strict_types=1);

namespace plugins\ai\service;

use app\service\ArticleService;
use think\facade\Db;

/**
 * 单份资料拆分为多篇文章的批次管理。
 *
 * 设计目标：
 * - 每篇文章都能追溯到批次与来源资料
 * - 一次请求只生成一篇，避免 PHP 超时
 * - 默认进草稿，人工校对后再发布
 * - 用“文章角度”约束同批文章不要写成同一篇
 */
class Batch
{
    public const MAX_PER_BATCH = 20;
    public const RECOMMEND_PER_BATCH = 6;

    public const DEFAULT_ANGLES = [
        '行业背景与趋势',
        '核心概念与工作原理',
        '产品与方案能力拆解',
        '选型与对比指南',
        '典型应用场景',
        '实施与交付流程',
        '成本、效率与投入产出',
        '常见问题与避坑',
        '运维、安全与合规',
        '案例复盘',
        '采购与验收清单',
        '团队协作与落地建议',
    ];

    public static function ensureTables(): void
    {
        $batch = Db::name('ai_batch')->getTable();
        $item  = Db::name('ai_batch_item')->getTable();
        $sched = Db::name('ai_schedule')->getTable();

        Db::execute("CREATE TABLE IF NOT EXISTS `{$batch}` (
          `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
          `name` varchar(200) NOT NULL DEFAULT '',
          `source_name` varchar(255) NOT NULL DEFAULT '',
          `source_hash` char(64) NOT NULL DEFAULT '',
          `source_chars` int(10) unsigned NOT NULL DEFAULT '0',
          `source_excerpt` varchar(500) NOT NULL DEFAULT '',
          `source_text` longtext,
          `category_id` int(10) unsigned NOT NULL DEFAULT '0',
          `total` int(10) unsigned NOT NULL DEFAULT '0',
          `generated` int(10) unsigned NOT NULL DEFAULT '0',
          `failed` int(10) unsigned NOT NULL DEFAULT '0',
          `status` varchar(20) NOT NULL DEFAULT 'pending',
          `publish_mode` varchar(20) NOT NULL DEFAULT 'draft',
          `tone` varchar(50) NOT NULL DEFAULT '专业可信',
          `length` varchar(20) NOT NULL DEFAULT 'medium',
          `keywords` varchar(255) NOT NULL DEFAULT '',
          `instruction` varchar(1000) NOT NULL DEFAULT '',
          `model` varchar(100) NOT NULL DEFAULT '',
          `temperature` varchar(10) NOT NULL DEFAULT '',
          `angles` text,
          `admin_id` int(10) unsigned NOT NULL DEFAULT '0',
          `create_time` datetime DEFAULT NULL,
          `update_time` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `status` (`status`),
          KEY `source_hash` (`source_hash`),
          KEY `create_time` (`create_time`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='AI 批量写作批次'");

        Db::execute("CREATE TABLE IF NOT EXISTS `{$item}` (
          `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
          `batch_id` int(10) unsigned NOT NULL DEFAULT '0',
          `seq` int(10) unsigned NOT NULL DEFAULT '0',
          `angle` varchar(255) NOT NULL DEFAULT '',
          `title` varchar(255) NOT NULL DEFAULT '',
          `article_id` int(10) unsigned NOT NULL DEFAULT '0',
          `chars` int(10) unsigned NOT NULL DEFAULT '0',
          `status` varchar(20) NOT NULL DEFAULT 'pending',
          `error` varchar(1000) NOT NULL DEFAULT '',
          `create_time` datetime DEFAULT NULL,
          `update_time` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `batch_id` (`batch_id`),
          KEY `status` (`status`),
          KEY `article_id` (`article_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='AI 批量写作文章项'");

        Db::execute("CREATE TABLE IF NOT EXISTS `{$sched}` (
          `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
          `batch_id` int(10) unsigned NOT NULL DEFAULT '0',
          `start_at` datetime NOT NULL,
          `interval_minutes` int(10) unsigned NOT NULL DEFAULT '1440',
          `per_run` int(10) unsigned NOT NULL DEFAULT '1',
          `enabled` tinyint(1) NOT NULL DEFAULT '1',
          `last_run_at` datetime DEFAULT NULL,
          `next_run_at` datetime NOT NULL,
          `run_count` int(10) unsigned NOT NULL DEFAULT '0',
          `created_at` datetime DEFAULT NULL,
          `updated_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `batch_id` (`batch_id`),
          KEY `enabled` (`enabled`),
          KEY `next_run_at` (`next_run_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='AI 文章定时发布计划'");
    }

    /**
     * 创建批次。$sourceText 已经由 SourceFile 或手动粘贴提供。
     *
     * @return array{batch:array,items:array}
     */
    public static function create(array $input, string $sourceText, string $sourceName, int $categoryId, int $adminId): array
    {
        self::ensureTables();

        $sourceText = trim($sourceText);
        $sourceName = trim($sourceName) ?: '粘贴资料';
        $count = (int) ($input['count'] ?? 0);
        if ($sourceText === '') {
            throw new \RuntimeException('请上传资料文件，或粘贴资料正文');
        }
        if ($count < 1 || $count > self::MAX_PER_BATCH) {
            throw new \RuntimeException('每批生成数量必须在 1-' . self::MAX_PER_BATCH . ' 篇之间');
        }
        if ($categoryId <= 0 || !Db::name('category')->where('id', $categoryId)->find()) {
            throw new \RuntimeException('请选择有效的目标栏目');
        }

        $angles = self::buildAngles((string) ($input['angles'] ?? ''), $count);
        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            $name = date('m-d H:i') . ' · ' . mb_substr($sourceName, 0, 40);
        }

        $now = date('Y-m-d H:i:s');
        $mode = (string) ($input['publish_mode'] ?? 'draft') === 'publish' ? 'publish' : 'draft';
        $batchId = (int) Db::name('ai_batch')->insertGetId([
            'name'          => mb_substr($name, 0, 200),
            'source_name'   => mb_substr($sourceName, 0, 255),
            'source_hash'   => hash('sha256', $sourceText),
            'source_chars'  => mb_strlen($sourceText),
            'source_excerpt'=> mb_substr(preg_replace('/\s+/u', ' ', $sourceText) ?? $sourceText, 0, 480),
            'source_text'   => $sourceText,
            'category_id'   => $categoryId,
            'total'         => $count,
            'generated'     => 0,
            'failed'        => 0,
            'status'        => 'pending',
            'publish_mode'  => $mode,
            'tone'          => mb_substr(trim((string) ($input['tone'] ?? '专业可信')), 0, 50),
            'length'        => in_array((string) ($input['length'] ?? 'medium'), ['short', 'medium', 'long'], true) ? (string) $input['length'] : 'medium',
            'keywords'      => mb_substr(trim((string) ($input['keywords'] ?? '')), 0, 255),
            'instruction'   => mb_substr(trim((string) ($input['instruction'] ?? '')), 0, 1000),
            'model'         => mb_substr(trim((string) ($input['model'] ?? '')), 0, 100),
            'temperature'   => (string) ($input['temperature'] ?? ''),
            'angles'        => json_encode($angles, JSON_UNESCAPED_UNICODE),
            'admin_id'      => $adminId,
            'create_time'   => $now,
            'update_time'   => $now,
        ]);

        foreach ($angles as $i => $angle) {
            Db::name('ai_batch_item')->insert([
                'batch_id'    => $batchId,
                'seq'         => $i + 1,
                'angle'       => mb_substr($angle, 0, 255),
                'title'       => '',
                'article_id'  => 0,
                'chars'       => 0,
                'status'      => 'pending',
                'error'       => '',
                'create_time' => $now,
                'update_time' => $now,
            ]);
        }

        return self::detail($batchId);
    }

    /**
     * 生成批次里的下一篇文章。一次只调用一次模型，前端循环调用。
     */
    public static function next(int $batchId, string $author = '管理员'): array
    {
        self::ensureTables();
        $batch = Db::name('ai_batch')->where('id', $batchId)->find();
        if (!$batch) {
            throw new \RuntimeException('批次不存在');
        }

        $item = Db::name('ai_batch_item')
            ->where('batch_id', $batchId)
            ->where('status', 'pending')
            ->order('seq asc')
            ->find();
        if (!$item) {
            $pending = (int) Db::name('ai_batch_item')->where('batch_id', $batchId)->whereIn('status', ['pending', 'generating'])->count();
            $status = $pending > 0 ? 'running' : 'finished';
            Db::name('ai_batch')->where('id', $batchId)->update(['status' => $status, 'update_time' => date('Y-m-d H:i:s')]);
            return ['done' => true, 'batch' => self::detail($batchId)['batch'], 'items' => self::detail($batchId)['items']];
        }

        $now = date('Y-m-d H:i:s');
        Db::name('ai_batch_item')->where('id', $item['id'])->update(['status' => 'generating', 'error' => '', 'update_time' => $now]);
        Db::name('ai_batch')->where('id', $batchId)->update(['status' => 'running', 'update_time' => $now]);

        try {
            $angles = json_decode((string) $batch['angles'], true) ?: [];
            $others = [];
            foreach ($angles as $i => $angle) {
                if ((int) $i !== ((int) $item['seq'] - 1)) {
                    $others[] = $angle;
                }
            }

            $input = [
                'topic'            => (string) $item['angle'],
                'category_id'      => (int) $batch['category_id'],
                'keywords'         => (string) $batch['keywords'],
                'tone'             => (string) $batch['tone'],
                'length'           => (string) $batch['length'],
                'instruction'      => (string) $batch['instruction'],
                'model'            => (string) $batch['model'],
                'temperature'      => (string) $batch['temperature'],
                'source_file_text' => (string) $batch['source_text'],
                'source_file_name' => (string) $batch['source_name'],
                'batch_index'      => (int) $item['seq'],
                'batch_total'      => (int) $batch['total'],
                'batch_angles'     => $others,
                'batch_source'     => (string) $batch['source_name'],
            ];
            $ret = Generator::generate('article', $input, '', (int) $batch['admin_id']);
            if (!$ret['ok']) {
                throw new \RuntimeException((string) $ret['error']);
            }

            $draft = $ret['draft'];
            $draft['status'] = $batch['publish_mode'] === 'publish' ? 1 : 0;
            $draft['category_id'] = (int) $batch['category_id'];
            $saved = Generator::save($draft, $author);
            $chars = mb_strlen(Text::plain((string) $draft['content_html']));

            Db::name('ai_batch_item')->where('id', $item['id'])->update([
                'title'       => mb_substr((string) $draft['title'], 0, 255),
                'article_id'  => (int) $saved['id'],
                'chars'       => $chars,
                'status'      => $batch['publish_mode'] === 'publish' ? 'published' : 'draft',
                'error'       => '',
                'update_time' => date('Y-m-d H:i:s'),
            ]);
            Db::name('ai_batch')->where('id', $batchId)->inc('generated')->update(['update_time' => date('Y-m-d H:i:s')]);
        } catch (\Throwable $e) {
            Db::name('ai_batch_item')->where('id', $item['id'])->update([
                'status'      => 'failed',
                'error'       => mb_substr($e->getMessage(), 0, 1000),
                'update_time' => date('Y-m-d H:i:s'),
            ]);
            Db::name('ai_batch')->where('id', $batchId)->inc('failed')->update(['update_time' => date('Y-m-d H:i:s')]);
        }

        $pending = (int) Db::name('ai_batch_item')->where('batch_id', $batchId)->where('status', 'pending')->count();
        if ($pending === 0) {
            Db::name('ai_batch')->where('id', $batchId)->update(['status' => 'finished', 'update_time' => date('Y-m-d H:i:s')]);
        }

        $detail = self::detail($batchId);
        return ['done' => $pending === 0, 'batch' => $detail['batch'], 'items' => $detail['items']];
    }

    public static function detail(int $batchId): array
    {
        self::ensureTables();
        $batch = Db::name('ai_batch')->where('id', $batchId)->find();
        if (!$batch) {
            throw new \RuntimeException('批次不存在');
        }
        $items = Db::name('ai_batch_item')->where('batch_id', $batchId)->order('seq asc')->select()->toArray();
        foreach ($items as &$item) {
            $item['edit_url'] = (int) $item['article_id'] > 0 ? '/admin/article/edit?id=' . (int) $item['article_id'] : '';
            $item['view_url'] = (int) $item['article_id'] > 0 ? '/a/' . (int) $item['article_id'] : '';
            if ((int) $item['article_id'] > 0) {
                $status = (int) Db::name('article')->where('id', (int) $item['article_id'])->value('status');
                if ($status === 1) {
                    $item['status'] = 'published';
                }
            }
        }
        unset($item);
        $batch['source_text'] = '';
        $batch['items_draft'] = (int) Db::name('ai_batch_item')->where('batch_id', $batchId)->where('status', 'draft')->count();
        $batch['items_published'] = (int) Db::name('ai_batch_item')->where('batch_id', $batchId)->where('status', 'published')->count();
        return ['batch' => $batch, 'items' => $items];
    }

    public static function listBatches(int $limit = 12): array
    {
        self::ensureTables();
        $rows = Db::name('ai_batch')->order('id desc')->limit($limit)->select()->toArray();
        foreach ($rows as &$row) {
            $row['source_text'] = '';
            $row['items_draft'] = (int) Db::name('ai_batch_item')->where('batch_id', (int) $row['id'])->where('status', 'draft')->count();
            $row['items_published'] = (int) Db::name('ai_batch_item')->where('batch_id', (int) $row['id'])->where('status', 'published')->count();
        }
        unset($row);
        return $rows;
    }

    public static function buildAngles(string $raw, int $count): array
    {
        $parts = preg_split('/[\r\n]+/u', trim($raw)) ?: [];
        $angles = [];
        foreach ($parts as $p) {
            $p = trim(preg_replace('/^[\-\d.、\s]+/u', '', $p) ?? $p);
            if ($p !== '') {
                $angles[] = mb_substr($p, 0, 255);
            }
        }
        $angles = array_values(array_unique($angles));
        foreach (self::DEFAULT_ANGLES as $angle) {
            if (count($angles) >= $count) {
                break;
            }
            if (!in_array($angle, $angles, true)) {
                $angles[] = $angle;
            }
        }
        // 默认角度只有 12 个；用户要 13-20 篇时补足，保证每篇都有独立角度。
        $extra = [
            '读者最关心的问题',
            '落地执行检查清单',
            '与同类方案的差异',
            '长期维护成本',
            '管理者视角的价值',
            '一线执行者的难点',
            '效果指标怎么定',
            '上线前风险清单',
        ];
        foreach ($extra as $angle) {
            if (count($angles) >= $count) {
                break;
            }
            if (!in_array($angle, $angles, true)) {
                $angles[] = $angle;
            }
        }
        return array_slice($angles, 0, $count);
    }
}
