/* ===== 素野 SUYE · 公共层（购物袋 / 工具 / 图标） ===== */
(function () {
  var S = window.SHOP || {};
  var KEY = 'suye:cart:v1';
  var FAV = 'suye:fav:v1';

  /* ---------- 小工具 ---------- */
  function $(sel, root) { return (root || document).querySelector(sel); }
  function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

  function money(n) {
    n = Number(n) || 0;
    return n % 1 === 0 ? String(n) : n.toFixed(2);
  }
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function param(name, fallback) {
    var v = new URLSearchParams(location.search).get(name);
    return v === null || v === '' ? (fallback === undefined ? '' : fallback) : v;
  }
  function byId(id) {
    return (S.products || []).filter(function (p) { return p.id === id; })[0] || null;
  }
  function catById(id) {
    return (S.cats || []).filter(function (c) { return c.id === id; })[0] || null;
  }
  function imgPath(file) { return '../assets/img/' + file; }

  /* ---------- 购物袋 ---------- */
  function readCart() {
    try {
      var raw = JSON.parse(localStorage.getItem(KEY) || '[]');
      return Array.isArray(raw) ? raw.filter(function (it) { return byId(it.id); }) : [];
    } catch (e) { return []; }
  }
  function writeCart(list) {
    try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) {}
    document.dispatchEvent(new CustomEvent('cart:change'));
    updateBadges();
  }
  function addToCart(id, opts) {
    if (!byId(id)) return 0;
    opts = opts || {};
    var color = opts.color || (byId(id).colors[0] && byId(id).colors[0].name) || '';
    var size = opts.size || byId(id).sizes[0] || '';
    var qty = Math.max(1, parseInt(opts.qty, 10) || 1);
    var list = readCart();
    var hit = list.filter(function (it) {
      return it.id === id && it.color === color && it.size === size;
    })[0];
    if (hit) {
      hit.qty = Math.min(99, hit.qty + qty);
    } else {
      list.push({ id: id, color: color, size: size, qty: qty });
    }
    writeCart(list);
    toast('已加入购物袋');
    return cartCount();
  }
  function setQty(key, qty) {
    var list = readCart();
    list.forEach(function (it) {
      if (lineKey(it) === key) it.qty = Math.max(1, Math.min(99, parseInt(qty, 10) || 1));
    });
    writeCart(list);
  }
  function removeLine(key) {
    writeCart(readCart().filter(function (it) { return lineKey(it) !== key; }));
  }
  function clearCart() { writeCart([]); }
  function lineKey(it) { return it.id + '|' + (it.color || '') + '|' + (it.size || ''); }

  function cartLines() {
    return readCart().map(function (it) {
      var p = byId(it.id), q = Math.max(1, it.qty || 1);
      return { key: lineKey(it), p: p, color: it.color, size: it.size, qty: q, sum: p.price * q };
    });
  }
  function cartCount() {
    return readCart().reduce(function (n, it) { return n + (it.qty || 0); }, 0);
  }
  function cartSubtotal() {
    return cartLines().reduce(function (n, l) { return n + l.sum; }, 0);
  }
  function shippingFee(subtotal, coupon) {
    subtotal = subtotal == null ? cartSubtotal() : subtotal;
    if (subtotal === 0) return 0;
    return subtotal >= 299 ? 0 : 18;
  }
  function discount(subtotal, code) {
    if (String(code || '').toUpperCase() === 'SUYE10') return Math.round(subtotal * 0.1);
    return 0;
  }
  function updateBadges() {
    var n = cartCount();
    $$('[data-cart-count]').forEach(function (el) {
      el.textContent = n > 99 ? '99+' : String(n);
      el.hidden = n === 0;
      el.classList.toggle('is-empty', n === 0);
    });
  }

  /* ---------- 收藏 ---------- */
  function favs() {
    try { return JSON.parse(localStorage.getItem(FAV) || '[]'); } catch (e) { return []; }
  }
  function toggleFav(id) {
    var l = favs(), i = l.indexOf(id);
    if (i > -1) l.splice(i, 1); else l.push(id);
    try { localStorage.setItem(FAV, JSON.stringify(l)); } catch (e) {}
    return i === -1;
  }

  /* ---------- 提示 ---------- */
  var toastBox;
  function toast(msg, type) {
    if (!toastBox) {
      toastBox = document.createElement('div');
      toastBox.className = 'toast-wrap';
      document.body.appendChild(toastBox);
    }
    var el = document.createElement('div');
    el.className = 'toast';
    el.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.5l5 5L20 6.5"/></svg><span>' + esc(msg) + '</span>';
    if (type === 'warn') el.querySelector('svg').style.stroke = '#e0a86a';
    toastBox.appendChild(el);
    setTimeout(function () {
      el.classList.add('is-out');
      setTimeout(function () { el.remove(); }, 320);
    }, 2000);
  }

  /* ---------- 图标 ---------- */
  var ICON = {
    bag: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="20" height="20"><path d="M6 8h12l-1 12H7L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>',
    search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="20" height="20"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4 4"/></svg>',
    user: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="20" height="20"><circle cx="12" cy="8" r="3.6"/><path d="M4.8 20c1.2-3.6 3.9-5.4 7.2-5.4S18 16.4 19.2 20"/></svg>',
    heart: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="17" height="17"><path d="M12 20s-7-4.4-7-9a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 4.6-7 9-7 9z"/></svg>',
    arrow: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="16" height="16"><path d="M4 12h15"/><path d="M13 6l6 6-6 6"/></svg>',
    close: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><path d="M6 6l12 12M18 6L6 18"/></svg>',
    menu: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><path d="M3 7h18M3 12h18M3 17h18"/></svg>',
    star: '<svg viewBox="0 0 24 24"><path d="M12 2.6l2.9 6.1 6.6.9-4.8 4.6 1.2 6.6L12 17.6 6.1 20.8l1.2-6.6L2.5 9.6l6.6-.9L12 2.6z"/></svg>',
    truck: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" width="20" height="20"><path d="M2 6h11v10H2z"/><path d="M13 9h4l3 3v4h-7z"/><circle cx="6" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>',
    shield: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" width="20" height="20"><path d="M12 3l7 3v6c0 4.4-3 7.6-7 9-4-1.4-7-4.6-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>',
    leaf: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" width="20" height="20"><path d="M5 19c0-8 5-13 14-13 0 9-5 13-14 13z"/><path d="M5 19c3-3 6-5 9-6"/></svg>',
    gift: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" width="20" height="20"><path d="M4 10h16v10H4z"/><path d="M3 7h18v3H3zM12 7v13"/><path d="M12 7S10 3.5 7.5 4.4C5.6 5.1 6.5 7 8 7h4zM12 7s2-3.5 4.5-2.6C18.4 5.1 17.5 7 16 7h-4z"/></svg>',
    home: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><path d="M4 10.5L12 4l8 6.5V20H4z"/><path d="M9.5 20v-5h5v5"/></svg>',
    grid: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" width="22" height="22"><rect x="4" y="4" width="7" height="7"/><rect x="13" y="4" width="7" height="7"/><rect x="4" y="13" width="7" height="7"/><rect x="13" y="13" width="7" height="7"/></svg>'
  };
  function stars(r) {
    var n = Math.round(Number(r) || 5), out = '';
    for (var i = 0; i < 5; i++) out += '<svg viewBox="0 0 24 24" style="fill:' + (i < n ? '#a8814f' : '#e2e0da') + '"><path d="M12 2.6l2.9 6.1 6.6.9-4.8 4.6 1.2 6.6L12 17.6 6.1 20.8l1.2-6.6L2.5 9.6l6.6-.9L12 2.6z"/></svg>';
    return '<span class="stars">' + out + '</span>';
  }

  window.SUYE = {
    $: $, $$: $$, money: money, esc: esc, param: param, byId: byId, catById: catById, imgPath: imgPath,
    cart: {
      read: readCart, lines: cartLines, count: cartCount, add: addToCart, setQty: setQty,
      remove: removeLine, clear: clearCart, subtotal: cartSubtotal, shipping: shippingFee,
      discount: discount, key: lineKey, updateBadges: updateBadges
    },
    favs: favs, toggleFav: toggleFav, toast: toast, ICON: ICON, stars: stars, data: S
  };

  document.addEventListener('DOMContentLoaded', function () {
    updateBadges();
    $$('[data-fav]').forEach(function (btn) {
      if (favs().indexOf(btn.getAttribute('data-fav')) > -1) btn.classList.add('is-on');
    });
  });
  window.addEventListener('storage', function (e) { if (e.key === KEY) updateBadges(); });
})();