<?php
declare(strict_types=1);

namespace app\service;

/**
 * 右下角悬浮挂件统一排布：
 * AI、客服、会员互动、千人千面等插件各自 fixed 到右下角，层级从 9998 到 2147483001，
 * 全开时互相压盖。这里在页面底部注入一段轻量脚本，把符合「右下角小型启动器」特征的
 * 元素收进同一竖向队列，间距 12px、层级收敛到 9000 起，避免互相遮挡且不影响弹窗面板。
 */
class FloatWidget
{
    public static function inject(string $html): string
    {
        if (str_contains($html, 'data-modera-float-stack')) {
            return $html;
        }
        $script = <<<'JS'
<script data-modera-float-stack>
(function () {
  function isLauncher(el, cs) {
    if (cs.position !== 'fixed') return false;
    if (cs.display === 'none' || cs.visibility === 'hidden') return false;
    var r = el.getBoundingClientRect();
    if (r.width < 28 || r.width > 130 || r.height < 28 || r.height > 130) return false;
    var right = parseFloat(cs.right);
    var bottom = parseFloat(cs.bottom);
    if (!isFinite(right) || !isFinite(bottom)) return false;
    if (right < 0 || right > 80 || bottom < 0 || bottom > 160) return false;
    if (el.hasAttribute('data-modera-float-panel')) return false;
    return true;
  }

  function layout() {
    var nodes = [];
    var all = document.querySelectorAll('body *');
    for (var i = 0; i < all.length; i++) {
      var el = all[i];
      if (el.closest('[data-modera-float-panel]')) continue;
      var cs = window.getComputedStyle(el);
      if (isLauncher(el, cs)) nodes.push(el);
    }
    // 过滤掉包含另一个启动器的父容器，避免重复计算
    nodes = nodes.filter(function (el) {
      return !nodes.some(function (other) { return other !== el && el.contains(other); });
    });
    if (!nodes.length) return;
    var right = 18;
    var bottom = 22;
    var gap = 12;
    nodes.forEach(function (el, idx) {
      if (el.dataset.moderaFloatSlot !== '1') {
        el.dataset.moderaFloatSlot = '1';
        el.dataset.moderaFloatRight = el.style.right;
        el.dataset.moderaFloatBottom = el.style.bottom;
        el.dataset.moderaFloatZ = el.style.zIndex;
      }
      el.style.right = right + 'px';
      el.style.bottom = bottom + 'px';
      el.style.zIndex = String(9000 + idx);
    });
  }

  function boot() {
    layout();
    if (window.MutationObserver) {
      var mo = new MutationObserver(function () { layout(); });
      mo.observe(document.body, { childList: true, subtree: true });
    }
    window.addEventListener('resize', layout);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
</script>
JS;
        $pos = stripos($html, '</body>');
        if ($pos !== false) {
            return substr($html, 0, $pos) . $script . substr($html, $pos);
        }
        return $html . $script;
    }
}
