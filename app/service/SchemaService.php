<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;

/**
 * 轻量结构升级：老站不需要手工跑 SQL，访问后台/前台时自动补齐评论、附件相关表和字段。
 * 用 runtime/schema_v3.lock 做标记，清缓存不会反复执行。
 */
class SchemaService
{
    public const VERSION = 4;

    public static function ensure(): void
    {
        $lock = root_path() . 'runtime' . DIRECTORY_SEPARATOR . 'schema_v' . self::VERSION . '.lock';
        if (is_file($lock)) {
            return;
        }

        try {
            $p = config('database.connections.mysql.prefix') ?: 'tp_';
            $p = (string) $p;

            Db::execute("CREATE TABLE IF NOT EXISTS `{$p}comment` (
              `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
              `article_id` int(10) unsigned NOT NULL DEFAULT '0',
              `parent_id` int(10) unsigned NOT NULL DEFAULT '0',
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
              KEY `parent_id` (`parent_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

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

            @file_put_contents($lock, date('Y-m-d H:i:s'));
        } catch (\Throwable $e) {
            // 还没安装数据库时忽略，安装流程会建表
        }
    }
}
