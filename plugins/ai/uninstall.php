<?php
// AI 插件卸载：删除日志表与运行时索引。配置随 tp_plugin 记录由插件管理器清理
use think\facade\Db;

$table = Db::name('ai_log')->getTable();
Db::execute("DROP TABLE IF EXISTS `{$table}`");
@unlink(root_path() . 'runtime/ai_kb.json');
@unlink(root_path() . 'runtime/ai_rate.json');

return ['AI 插件已卸载：日志表与索引缓存已删除'];
