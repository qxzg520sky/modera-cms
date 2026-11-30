<?php
// AI 插件启用时执行：建立调用日志、批量写作与定时发布表（已存在则跳过）
use think\facade\Db;

require_once __DIR__ . '/service/Batch.php';

$table = Db::name('ai_log')->getTable();
Db::execute("CREATE TABLE IF NOT EXISTS `{$table}` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kind` varchar(30) NOT NULL DEFAULT '',
  `model` varchar(100) NOT NULL DEFAULT '',
  `prompt` text,
  `response` longtext,
  `status` varchar(10) NOT NULL DEFAULT 'ok',
  `error` varchar(1000) NOT NULL DEFAULT '',
  `ip` varchar(45) NOT NULL DEFAULT '',
  `admin_id` int(10) unsigned NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kind` (`kind`),
  KEY `create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='AI 插件调用日志'");

\plugins\ai\service\Batch::ensureTables();

@unlink(root_path() . 'runtime/ai_kb.json');

return ['AI 插件已启用：调用日志、批量写作和定时发布表已就绪'];
