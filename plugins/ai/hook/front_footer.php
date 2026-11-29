<?php
// 前台右下角 AI 问答入口：仅在插件开启且配置允许时显示
use plugins\ai\service\Config;

if (!Config::bool('front_enabled')) {
    return;
}
$aiFrontUrl = '/ai';
?>
<style>
#modera-ai-fab{position:fixed;right:18px;bottom:22px;z-index:2147483001;display:flex;align-items:center;gap:8px;padding:10px 15px;border-radius:99px;background:linear-gradient(135deg,#1f6feb,#3bb2a6);color:#fff!important;font:600 13px/1 -apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;text-decoration:none!important;box-shadow:0 10px 26px rgba(18,52,86,.24);transition:transform .18s ease,box-shadow .18s ease,opacity .18s ease}
#modera-ai-fab:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(18,52,86,.3);color:#fff!important}
#modera-ai-fab .dot{width:7px;height:7px;border-radius:50%;background:#bfffe9;box-shadow:0 0 0 3px rgba(191,255,233,.25)}
#modera-ai-fab.kf-stacked{bottom:86px}
#modera-ai-fab.kf-hidden{opacity:0;pointer-events:none;transform:translateY(8px) scale(.96)}
@media(max-width:560px){#modera-ai-fab{right:12px;bottom:14px;padding:9px 13px;font-size:12px}#modera-ai-fab.kf-stacked{bottom:130px}}
</style>
<a id="modera-ai-fab" href="<?= e($aiFrontUrl) ?>" aria-label="打开站内 AI 问答">
  <span class="dot"></span><span>AI 问答</span>
</a>
<script>
(function () {
  var fab = document.getElementById('modera-ai-fab');
  if (!fab) { return; }
  function init() {
    var root = document.querySelector('.kefu-root');
    if (!root) { return; }
    var isRight = root.classList.contains('kefu-right');
    if (isRight) { fab.classList.add('kf-stacked'); }
    function sync() {
      var panel = root.querySelector('.kf-panel.is-open');
      fab.classList.toggle('kf-hidden', !!panel && isRight);
    }
    if (window.MutationObserver) {
      new MutationObserver(sync).observe(root, {subtree: true, attributes: true, attributeFilter: ['class']});
    }
    sync();
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
</script>
