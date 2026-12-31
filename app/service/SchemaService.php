<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;

/**
 * 轻量结构升级：老站不需要手工跑 SQL，访问后台/前台时自动补齐评论、附件、文档库相关表和字段。
 * 用 runtime/schema_v{VERSION}.lock 做标记，清缓存不会反复执行。
 */
class SchemaService
{
    public const VERSION = 9;

    public static function ensure(): void
    {
        self::cleanupLegacyDocsDir();

        $lock = root_path() . 'runtime' . DIRECTORY_SEPARATOR . 'schema_v' . self::VERSION . '.lock';
        if (is_file($lock)) {
            return;
        }

        try {
            $p = config('database.connections.mysql.prefix') ?: 'tp_';
            $p = (string) $p;

            // 1.3.16：插件/主题描述放宽为 TEXT。
            // 老库是 varchar(500)，单个长描述插件（如 personalize 929 字）会让
            // PluginManager::scan() 抛 1406 并中断整个扫描循环，后续插件全部注册失败。
            foreach (['plugin', 'theme'] as $moduleTable) {
                try {
                    $col = Db::query("SHOW COLUMNS FROM `{$p}{$moduleTable}` LIKE 'description'");
                    if ($col) {
                        $type = (string) ($col[0]['Type'] ?? $col[0]['type'] ?? '');
                        if ($type !== '' && stripos($type, 'text') === false) {
                            Db::execute("ALTER TABLE `{$p}{$moduleTable}` MODIFY `description` TEXT");
                        }
                    }
                } catch (\Throwable $e) {
                    // 表尚未建立时忽略，安装流程会按新结构建表
                }
            }

            Db::execute("CREATE TABLE IF NOT EXISTS `{$p}comment` (
              `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
              `article_id` int(10) unsigned NOT NULL DEFAULT '0',
              `parent_id` int(10) unsigned NOT NULL DEFAULT '0',
              `member_id` int(10) unsigned NOT NULL DEFAULT '0',
              `author` varchar(60) NOT NULL DEFAULT '',
              `email` varchar(120) NOT NULL DEFAULT '',
              `url` varchar(200) NOT NULL DEFAULT '',
              `content` text,
              `status` tinyint(3) NOT NULL DEFAULT '0',
              `ip` varchar(64) NOT NULL DEFAULT '',
              `ua` varchar(255) NOT NULL DEFAULT '',
              `create_time` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `article_id` (`article_id`),
              KEY `status` (`status`),
              KEY `parent_id` (`parent_id`),
              KEY `idx_member` (`member_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

            // 老库补会员评论字段：会员登录后评论自动带 member_id，访客仍为 0
            try {
                $cols = Db::query("SHOW COLUMNS FROM `{$p}comment` LIKE 'member_id'");
                if (!$cols) {
                    Db::execute("ALTER TABLE `{$p}comment` ADD COLUMN `member_id` int(10) unsigned NOT NULL DEFAULT '0' AFTER `parent_id`");
                }
                $idx = Db::query("SHOW INDEX FROM `{$p}comment` WHERE Key_name = 'idx_member'");
                if (!$idx) {
                    Db::execute("ALTER TABLE `{$p}comment` ADD KEY `idx_member` (`member_id`)");
                }
            } catch (\Throwable $e) {
            }

            Db::execute("CREATE TABLE IF NOT EXISTS `{$p}attachment` (
              `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
              `article_id` int(10) unsigned NOT NULL DEFAULT '0',
              `name` varchar(200) NOT NULL DEFAULT '',
              `url` varchar(255) NOT NULL DEFAULT '',
              `path` varchar(255) NOT NULL DEFAULT '',
              `ext` varchar(20) NOT NULL DEFAULT '',
              `mime` varchar(100) NOT NULL DEFAULT '',
              `size` int(10) unsigned NOT NULL DEFAULT '0',
              `is_image` tinyint(3) NOT NULL DEFAULT '0',
              `create_time` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `article_id` (`article_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

            Db::execute("CREATE TABLE IF NOT EXISTS `{$p}article_category` (
              `article_id` int(10) unsigned NOT NULL DEFAULT '0',
              `category_id` int(10) unsigned NOT NULL DEFAULT '0',
              `sort_no` int(11) NOT NULL DEFAULT '0',
              PRIMARY KEY (`article_id`,`category_id`),
              KEY `idx_cat` (`category_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

            // 老站按主栏目回填透视表，已有副栏目数据不覆盖
            Db::execute("INSERT IGNORE INTO `{$p}article_category` (`article_id`,`category_id`,`sort_no`)
              SELECT `id`,`category_id`,`sort` FROM `{$p}article` WHERE `category_id` > 0");

            try {
                $cols = Db::query("SHOW COLUMNS FROM `{$p}article` LIKE 'allow_comment'");
                if (!$cols) {
                    Db::execute("ALTER TABLE `{$p}article` ADD COLUMN `allow_comment` tinyint(3) NOT NULL DEFAULT '1' AFTER `is_top`");
                }
            } catch (\Throwable $e) {
            }

            // 采集/来源追踪：记录原文链接，AI 插件采集入库接口按它去重。
            try {
                $cols = Db::query("SHOW COLUMNS FROM `{$p}article` LIKE 'external_url'");
                if (!$cols) {
                    Db::execute("ALTER TABLE `{$p}article` ADD COLUMN `external_url` varchar(255) NOT NULL DEFAULT '' AFTER `cover`");
                }
            } catch (\Throwable $e) {
            }

            // 1.3.12：给后台/前台的高频列表补复合索引。数据量上来后，
            // status + 排序字段、评论 article_id + status + parent_id 是最容易走 filesort 的地方。
            // 老站首次访问自动补齐，不需要手工执行 SQL；索引已存在时直接跳过。
            foreach ([
                ['article',  'idx_status_id',              ['status', 'id']],
                ['article',  'idx_status_top_id',          ['status', 'is_top', 'id']],
                ['category', 'idx_status_pid_sort',        ['status', 'pid', 'sort', 'id']],
                ['comment',  'idx_article_status_parent',  ['article_id', 'status', 'parent_id', 'id']],
                ['comment',  'idx_ip_id',                  ['ip', 'id']],
            ] as [$table, $index, $columns]) {
                try {
                    self::ensureIndex($p . $table, $index, $columns);
                } catch (\Throwable $e) {
                    // 单条索引失败不影响其他升级项，也不阻塞站点访问
                }
            }

            // 文档库：分类、全文分片索引，以及附件上的公开/展示字段。
            // 索引和附件分开存，AI 插件只是消费者，插件停用也不影响文档本身和前台文档库。
            Db::execute("CREATE TABLE IF NOT EXISTS `{$p}doc_category` (
              `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
              `name` varchar(60) NOT NULL DEFAULT '',
              `slug` varchar(80) NOT NULL DEFAULT '',
              `description` varchar(255) NOT NULL DEFAULT '',
              `sort` int(11) NOT NULL DEFAULT '0',
              `status` tinyint(3) NOT NULL DEFAULT '1',
              `create_time` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `slug` (`slug`),
              KEY `status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

            Db::execute("CREATE TABLE IF NOT EXISTS `{$p}doc_index` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `attachment_id` int(10) unsigned NOT NULL DEFAULT '0',
              `chunk_no` int(10) unsigned NOT NULL DEFAULT '0',
              `title` varchar(200) NOT NULL DEFAULT '',
              `category` varchar(80) NOT NULL DEFAULT '',
              `ext` varchar(20) NOT NULL DEFAULT '',
              `slug` varchar(160) NOT NULL DEFAULT '',
              `content` mediumtext,
              `chars` int(10) unsigned NOT NULL DEFAULT '0',
              `create_time` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `attachment_id` (`attachment_id`),
              KEY `slug` (`slug`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

            $docCols = [
                'doc_public'       => "tinyint(3) NOT NULL DEFAULT '0' AFTER `create_time`",
                'doc_category_id'  => "int(10) unsigned NOT NULL DEFAULT '0' AFTER `doc_public`",
                'doc_title'        => "varchar(200) NOT NULL DEFAULT '' AFTER `doc_category_id`",
                'doc_summary'      => "varchar(500) NOT NULL DEFAULT '' AFTER `doc_title`",
                'doc_slug'         => "varchar(160) NOT NULL DEFAULT '' AFTER `doc_summary`",
                'doc_sort'         => "int(11) NOT NULL DEFAULT '0' AFTER `doc_slug`",
                'doc_views'        => "int(10) unsigned NOT NULL DEFAULT '0' AFTER `doc_sort`",
                'doc_downloads'    => "int(10) unsigned NOT NULL DEFAULT '0' AFTER `doc_views`",
                'doc_file_hash'    => "varchar(40) NOT NULL DEFAULT '' AFTER `doc_downloads`",
                'doc_index_hash'   => "varchar(40) NOT NULL DEFAULT '' AFTER `doc_file_hash`",
                'doc_indexed_at'   => "datetime DEFAULT NULL AFTER `doc_index_hash`",
                'doc_index_chars'  => "int(10) unsigned NOT NULL DEFAULT '0' AFTER `doc_indexed_at`",
                'doc_index_error'  => "varchar(255) NOT NULL DEFAULT '' AFTER `doc_index_chars`",
                'doc_text'         => "mediumtext AFTER `doc_index_error`",
            ];
            foreach ($docCols as $col => $def) {
                try {
                    $exists = Db::query("SHOW COLUMNS FROM `{$p}attachment` LIKE '{$col}'");
                    if (!$exists) {
                        Db::execute("ALTER TABLE `{$p}attachment` ADD COLUMN `{$col}` {$def}");
                    }
                } catch (\Throwable $e) {
                }
            }

            $docDefaults = [
                ['docs_enabled', '1', 'docs'],
                ['docs_title', '资料库', 'docs'],
                ['docs_intro', '可在线阅读、可下载的站内文档。手册、规范、表格都收在这里。', 'docs'],
                ['docs_per_page', '12', 'docs'],
                ['docs_home_size', '6', 'docs'],
                ['docs_ai_enabled', '1', 'docs'],
                ['docs_nav_show', '1', 'docs'],
                ['docs_index_token', bin2hex(random_bytes(16)), 'docs'],
                ['docs_index_last_run', '', 'docs'],
            ];
            foreach ($docDefaults as [$name, $value, $group]) {
                $exists = Db::name('setting')->where('name', $name)->find();
                if (!$exists) {
                    Db::name('setting')->insert([
                        'name'  => $name,
                        'value' => $value,
                        'group' => $group,
                    ]);
                }
            }

            $catCount = (int) Db::name('doc_category')->count();
            if ($catCount === 0) {
                $seed = [
                    ['name' => '使用手册', 'slug' => 'manual', 'description' => '产品说明、操作步骤与常见问题', 'sort' => 10],
                    ['name' => '开发文档', 'slug' => 'dev', 'description' => '接口、规范与技术说明', 'sort' => 20],
                    ['name' => '表格模板', 'slug' => 'template', 'description' => '可下载的表格与表单模板', 'sort' => 30],
                ];
                foreach ($seed as $row) {
                    $row['status'] = 1;
                    $row['create_time'] = date('Y-m-d H:i:s');
                    Db::name('doc_category')->insert($row);
                }
            }

            @file_put_contents($lock, date('Y-m-d H:i:s'));
        } catch (\Throwable $e) {
            // 还没安装数据库时忽略，安装流程会建表；其他异常留痕，方便排查升级失败
            @file_put_contents(
                root_path() . 'runtime' . DIRECTORY_SEPARATOR . 'schema_error.log',
                date('Y-m-d H:i:s') . ' ' . $e->getMessage() . PHP_EOL,
                FILE_APPEND
            );
        }
    }

    /**
     * 幂等补索引：表不存在或同名索引已存在时直接返回，避免重复 ALTER。
     * 表名、索引名、字段名都来自代码常量，不接受外部输入。
     */
    private static function ensureIndex(string $table, string $index, array $columns): void
    {
        $exists = Db::query("SHOW TABLES LIKE '" . str_replace("'", "''", $table) . "'");
        if (!$exists) {
            return;
        }
        $has = Db::query("SHOW INDEX FROM `{$table}` WHERE Key_name = '" . str_replace("'", "''", $index) . "'");
        if ($has) {
            return;
        }
        $cols = '`' . implode('`,`', $columns) . '`';
        Db::execute("ALTER TABLE `{$table}` ADD KEY `{$index}` ({$cols})");
    }

    /**
     * 老版本把说明文档放在站点根 docs/ 里，会顶掉 /docs 文档库路由：
     * Nginx 先命中真实目录，直接 403。这里把已知的说明文件挪到 doc-src/，
     * 只在目录里全是已知文件时动手，用户自己放的文件不碰。
     */
    public static function cleanupLegacyDocsDir(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        $root = rtrim(root_path(), '/\\');
        $legacy = $root . DIRECTORY_SEPARATOR . 'docs';
        if (!is_dir($legacy)) {
            return;
        }

        $known = [
            'nginx-theme-404.md', 'theme-config.md', 'article-media-panel.md',
            'media-library.md', 'multi-category-update.md', 'rss-feed.md',
        ];
        $entries = array_values(array_diff(scandir($legacy) ?: [], ['.', '..']));
        foreach ($entries as $entry) {
            if (!in_array($entry, $known, true) || !is_file($legacy . DIRECTORY_SEPARATOR . $entry)) {
                return;
            }
        }

        $target = $root . DIRECTORY_SEPARATOR . 'doc-src';
        if (!is_dir($target) && !@mkdir($target, 0755, true) && !is_dir($target)) {
            return;
        }
        foreach ($entries as $entry) {
            $from = $legacy . DIRECTORY_SEPARATOR . $entry;
            $to   = $target . DIRECTORY_SEPARATOR . $entry;
            if (is_file($to)) {
                @unlink($from);
                continue;
            }
            if (!@rename($from, $to)) {
                @copy($from, $to);
                @unlink($from);
            }
        }
        @rmdir($legacy);
    }
}
