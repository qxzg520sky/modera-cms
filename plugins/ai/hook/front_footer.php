<?php
// 前台右下角 AI 问答入口：仅在插件开启且配置允许时显示
use plugins\ai\service\Config;

if (!Config::bool('front_enabled')) {
    return;
}
$aiFrontUrl = '/ai';
?>
<style>
#modera-ai-fab{position:fixed;right:18px;bottom:22px;z-index:2147483001;display:flex;align-items:center;gap:8px;padding:10px 15px;border-radius:99px;background:linear-gradient(135deg,#1f6feb,#3bb2a6);color:#fff!important;font:600 13px/1 -apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;text-decoration:none!important;box-shadow:0 10px 26px rgba(18,52,86,.24);transition:transform .18s ease,box-shadow .18s ease}
#modera-ai-fab:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(18,52,86,.3);color:#fff!important}
#modera-ai-fab .dot{width:7px;height:7px;border-radius:50%;background:#bfffe9;box-shadow:0 0 0 3px rgba(191,255,233,.25)}
@media(max-width:560px){#modera-ai-fab{right:12px;bottom:14px;padding:9px 13px;font-size:12px}}
</style>
<a id="modera-ai-fab" href="<?= e($aiFrontUrl) ?>" aria-label="打开站内 AI 问答">
  <span class="dot"></span><span>AI 问答</span>
</a>
