<?php
// AI 插件停用：清理知识库索引缓存，保留配置与日志，方便再次启用
@unlink(root_path() . 'runtime/ai_kb.json');
return ['AI 插件已停用，配置与日志已保留'];
