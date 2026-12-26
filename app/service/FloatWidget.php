<?php
declare(strict_types=1);

namespace app\service;

/**
 * 右下角悬浮挂件统一排布：
 * AI、客服、会员互动、千人千面等插件各自 fixed 到右下角，全开时互相压盖。
 * 这里在页面底部注入一段轻量脚本，把符合「右下角小型启动器」特征的元素收进同一竖向队列：
 * 统一右边距、自下往上按实际高度 + 12px 间距堆叠、层级收敛到同一高位，
 * 并把队列总高度写进 --modera-float-stack-h，供一次性提示条等元素避让。
 * 另外处理主题侧两件会「吃掉」挂件的事：
 *   1) 主题自己的全屏装饰层（噪点/颗粒）层级高于挂件 —— 队列层级取高位，压过装饰层；
 *   2) 主题用 mix-blend-mode 做混合的元素会把同页 fixed 挂件一起混掉 —— 检测到与挂件相交时，
 *      给该区块加 isolation:isolate，把混合限制在区块内部。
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
  var STACK_Z = '2147483000';
  var RIGHT = 18;
  var BOTTOM = 22;
  var GAP = 12;

  function isLauncher(el, cs) {
    if (cs.position !== 'fixed') return false;
    if (cs.display === 'none' || cs.visibility === 'hidden') return false;
    if (el.hasAttribute('data-modera-float-panel')) return false;
    var r = el.getBoundingClientRect();
    if (r.width < 28 || r.width > 160 || r.height < 28 || r.height > 130) return false;
    var right = parseFloat(cs.right);
    var bottom = parseFloat(cs.bottom);
    if (!isFinite(right) || !isFinite(bottom)) return false;
    if (right < 0 || right > 80 || bottom < 0 || bottom > 160) return false;
    return true;
  }

  function collect() {
    var nodes = [];
    var all = document.querySelectorAll('body *');
    for (var i = 0; i < all.length; i++) {
      var el = all[i];
      if (el.closest('[data-modera-float-panel]')) continue;
      if (isLauncher(el, window.getComputedStyle(el))) nodes.push(el);
    }
    // 过滤掉包含另一个启动器的父容器，避免重复计算
    return nodes.filter(function (el) {
      return !nodes.some(function (other) { return other !== el && el.contains(other); });
    });
  }

  function layout() {
    var nodes = collect();
    if (!nodes.length) return;

    // 首次接管时记下原始 bottom，之后按「原本谁更靠下」决定堆叠顺序，
    // 避免 DOM 顺序与视觉顺序不一致时按钮上下跳位
    nodes.forEach(function (el) {
      if (el.dataset.moderaFloatSlot !== '1') {
        el.dataset.moderaFloatSlot = '1';
        el.dataset.moderaFloatRight = el.style.right;
        el.dataset.moderaFloatBottom = el.style.bottom;
        el.dataset.moderaFloatZ = el.style.zIndex;
        var orig = parseFloat(window.getComputedStyle(el).bottom);
        el.dataset.moderaFloatOrder = String(isFinite(orig) ? orig : 0);
      }
    });
    nodes.sort(function (a, b) {
      return parseFloat(b.dataset.moderaFloatOrder || '0') - parseFloat(a.dataset.moderaFloatOrder || '0');
    });

    var cursor = BOTTOM;
    nodes.forEach(function (el) {
      var h = el.getBoundingClientRect().height;
      if (!h || !isFinite(h)) h = 44;
      el.style.right = RIGHT + 'px';
      el.style.bottom = cursor + 'px';
      el.style.zIndex = STACK_Z;
      cursor += h + GAP;
    });
    document.documentElement.style.setProperty('--modera-float-stack-h', cursor + 'px');
  }

  // 主题里 mix-blend-mode 元素会把下层（含 fixed 挂件）一起混合掉，
  // 只在混合元素与挂件位置重叠时给所在区块加隔离，避免影响其它主题的原有观感
  function tameBlend(nodes) {
    var kids = document.body.children;
    for (var i = 0; i < kids.length; i++) {
      var kid = kids[i];
      if (!kid.dataset) continue;
      if (kid.dataset.moderaFloatSlot === '1' || kid.dataset.moderaBlendTamed === '1') continue;
      var list = kid.querySelectorAll('*');
      var blenders = [];
      for (var j = 0; j < list.length; j++) {
        var bm = window.getComputedStyle(list[j]).mixBlendMode;
        if (bm && bm !== 'normal') blenders.push(list[j]);
      }
      if (!blenders.length) continue;
      var clash = blenders.some(function (b) {
        var r = b.getBoundingClientRect();
        if (r.width < 1 || r.height < 1) return false;
        return nodes.some(function (n) {
          var q = n.getBoundingClientRect();
          return r.left < q.right && r.right > q.left && r.top < q.bottom && r.bottom > q.top;
        });
      });
      if (clash) {
        kid.style.isolation = 'isolate';
        kid.dataset.moderaBlendTamed = '1';
      }
    }
  }

  var pending = false;
  function schedule() {
    if (pending) return;
    pending = true;
    var run = function () { pending = false; layout(); };
    if (window.requestAnimationFrame) window.requestAnimationFrame(run);
    else setTimeout(run, 16);
  }

  function boot() {
    var nodes = collect();
    layout();
    if (nodes.length) tameBlend(nodes);
    if (window.MutationObserver) {
      var mo = new MutationObserver(function () { schedule(); });
      mo.observe(document.body, { childList: true, subtree: true });
    }
    window.addEventListener('resize', schedule);
    window.addEventListener('load', schedule);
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
