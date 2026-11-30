<?php
// AI 插件卸载：删除日志、批量写作和定时发布表与运行时索引
use think\facade\Db;

foreach (['ai_log', 'ai_batch_item', 'ai_batch', 'ai_schedule'] as $name) {
    $table = Db::name($name)->getTable();
    Db::execute("DROP TABLE IF EXISTS `{$table}`");
}
@unlink(root_path() . 'runtime/ai_kb.json');
@unlink(root_path() . 'runtime/ai_rate.json');

return ['AI 插件已卸载：日志、批量写作与发布计划表已删除'];
