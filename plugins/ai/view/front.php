<?php
$kbSources = (int) ($kb['sources'] ?? 0);
$kbChunks = (int) ($kb['chunks'] ?? 0);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>站内 AI 问答 - <?= e($siteName) ?></title>
<style>
:root{--ink:#14212b;--muted:#66727d;--line:#e5e9ee;--brand:#1f6feb;--brand-2:#1558c0;--soft:#f4f7fb;--ok:#14724a;--err:#a12318}
*{box-sizing:border-box}
body{margin:0;background:#f4f6f9;color:var(--ink);font:15px/1.7 -apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;overflow-x:hidden}
a{color:inherit;text-decoration:none}
.wrap{max-width:1040px;margin:0 auto;padding:0 18px}
.nav{background:#fff;border-bottom:1px solid var(--line)}
.nav-in{height:62px;display:flex;align-items:center;justify-content:space-between}
.brand{font-weight:700;letter-spacing:.02em}
.brand span{display:inline-flex;width:30px;height:30px;border-radius:9px;background:linear-gradient(135deg,#1f6feb,#3bb2a6);color:#fff;align-items:center;justify-content:center;margin-right:9px;font-size:15px}
.nav a.mini{font-size:13px;color:var(--muted)}
.hero{padding:42px 0 18px}
.hero h1{margin:0 0 8px;font-size:30px;letter-spacing:-.02em}
.hero p{margin:0;color:var(--muted);max-width:660px}
.pills{display:flex;gap:9px;flex-wrap:wrap;margin-top:16px;font-size:12px;color:var(--muted)}
.pill{background:#fff;border:1px solid var(--line);border-radius:99px;padding:6px 11px}
.grid{display:grid;grid-template-columns:1fr 340px;gap:18px;align-items:start}
.grid > *{min-width:0}
@media(max-width:880px){.grid{grid-template-columns:1fr}}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;min-width:0}
.card-head{padding:16px 18px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:10px}
.card-head b{font-size:14px}
.card-body{padding:18px}
label{display:block;font-size:12px;color:#4b5563;font-weight:600;margin:0 0 6px}
input,select,textarea{width:100%;border:1px solid #d9dee5;border-radius:9px;padding:10px 12px;font:inherit;font-size:14px;background:#fff;outline:none}
input:focus,select:focus,textarea:focus{border-color:#8fb3f6;box-shadow:0 0 0 3px rgba(31,111,235,.10)}
textarea{min-height:110px;resize:vertical}
.row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:560px){.row{grid-template-columns:1fr}}
.item{margin-bottom:14px}
.btn{border:1px solid #cfd6df;background:#fff;border-radius:9px;padding:10px 15px;font:inherit;font-size:14px;cursor:pointer}
.btn:hover{background:#f9fafb}
.btn-primary{background:var(--brand);border-color:var(--brand);color:#fff;font-weight:600}
.btn-primary:hover{background:var(--brand-2)}
.btn:disabled{opacity:.55;cursor:default}
.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:4px}
.answer{white-space:pre-wrap;word-break:break-word;min-height:80px;font-size:15px;line-height:1.85}
.answer.empty{color:#8a949e;font-size:14px}
.sources{margin-top:16px;padding-top:14px;border-top:1px dashed var(--line);font-size:12px;color:var(--muted)}
.sources a{color:var(--brand);margin-right:12px;display:inline-block;margin-bottom:5px}
.meta{font-size:12px;color:#8a949e;margin-top:12px;display:flex;gap:12px;flex-wrap:wrap}
.err{color:var(--err);font-size:13px;margin-top:12px;white-space:pre-wrap}
.side .card-body{font-size:13px;color:#4b5563}
.side h3{margin:0 0 8px;font-size:14px;color:var(--ink)}
.side p{margin:0 0 10px}
.foot{text-align:center;color:#98a2ad;font-size:12px;padding:34px 0 40px}
.note{font-size:12px;color:#8a949e;margin-top:8px}
</style>
</head>
<body>
<header class="nav">
  <div class="wrap nav-in">
    <a class="brand" href="/"><span>✦</span><?= e($siteName) ?></a>
    <a class="mini" href="/">← 返回首页</a>
  </div>
</header>

<main class="wrap">
  <section class="hero">
    <h1>站内 AI 问答</h1>
    <p>面向访客解答本站的产品、服务和常见问题。回答优先引用站内已发布的文章与单页，不把资料上传到第三方。</p>
    <div class="pills">
      <span class="pill">知识源 <?= $kbSources ?> 篇</span>
      <span class="pill">检索片段 <?= $kbChunks ?> 条</span>
      <span class="pill">模型 <?= e($cfg['model']) ?></span>
    </div>
  </section>

  <div class="grid">
    <section>
      <div class="card" id="panel-ask">
        <div class="card-head"><b>问本站资料</b><span class="pill">优先引用站内内容</span></div>
        <div class="card-body">
          <div class="item">
            <label for="q">你的问题</label>
            <textarea id="q" placeholder="例如：你们主要做哪些设备？售后响应多久？有没有精密加工能力？"></textarea>
          </div>
          <div class="actions">
            <button class="btn btn-primary" id="askBtn" type="button">发送问题</button>
            <span class="note">资料没覆盖时，助手会明确说明</span>
          </div>
          <div class="err" id="askErr" hidden></div>
          <div style="margin-top:18px">
            <div class="answer empty" id="answer">回答会显示在这里。</div>
            <div class="sources" id="sources" hidden></div>
            <div class="meta" id="askMeta" hidden></div>
          </div>
        </div>
      </div>
    </section>

    <aside class="side">
      <div class="card">
        <div class="card-head"><b>它是怎么工作的</b></div>
        <div class="card-body">
          <h3>私有知识库</h3>
          <p>从本站已发布的单页、产品文章与新闻中抽取文本，按片段检索后交给模型，不依赖外部搜索。</p>
          <h3>回答边界</h3>
          <p>前台只接收访客提问，不开放写稿和入库。回答优先使用站内已发布内容；资料没有覆盖的问题会明确说明，不编造参数和承诺。</p>
          <h3>模型</h3>
          <p>当前：<?= e($cfg['model']) ?>。如回答慢，可在后台把模型换成更小的量化版本。</p>
        </div>
      </div>
    </aside>
  </div>
</main>

<footer class="wrap foot">回答由 AI 辅助生成，涉及价格、参数与承诺请以人工确认为准。</footer>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
  function showErr(el, msg) { el.hidden = false; el.textContent = msg; }
  function hideErr(el) { el.hidden = true; el.textContent = ''; }
  function setBusy(btn, busy, text) { btn.disabled = busy; if (text) btn.textContent = text; }

  $('askBtn').addEventListener('click', function () {
    var q = $('q').value.trim();
    hideErr($('askErr'));
    if (!q) { showErr($('askErr'), '请先输入问题'); return; }
    var btn = $('askBtn');
    setBusy(btn, true, '思考中…');
    $('answer').classList.remove('empty');
    $('answer').textContent = '正在检索本站资料并生成回答…';
    $('sources').hidden = true;
    $('askMeta').hidden = true;

    var body = new URLSearchParams();
    body.set('question', q);
    fetch('/ai/ask', { method: 'POST', headers: {'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'}, body: body.toString() })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok) { throw new Error(res.error || '请求失败'); }
        $('answer').textContent = res.answer || '（空回答）';
        if (res.sources && res.sources.length) {
          var html = '<b>参考本站资料：</b><br>';
          res.sources.forEach(function (s) {
            html += '<a href="' + esc(s.url) + '" target="_blank">' + esc(s.title) + ' · ' + esc(s.category) + '</a>';
          });
          $('sources').innerHTML = html;
          $('sources').hidden = false;
        }
        var meta = '模型 ' + esc(res.model || '') + ' · 剩余次数 ' + (res.remaining != null ? res.remaining : '—');
        $('askMeta').textContent = meta;
        $('askMeta').hidden = false;
      })
      .catch(function (e) {
        $('answer').textContent = '暂时没有拿到回答。';
        $('answer').classList.add('empty');
        showErr($('askErr'), e.message || '请求失败');
      })
      .finally(function () { setBusy(btn, false, '发送问题'); });
  });
})();
</script>
</body>
</html>
