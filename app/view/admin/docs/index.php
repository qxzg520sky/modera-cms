<?php
$pageTitle = '文档库设置';
include __DIR__ . '/../_header.php';
?>
<style>
.da-wrap{--da-ink:#152232;--da-mut:#71808f;--da-line:#e3eaf1;--da-soft:#f6f9fc;--da-blue:#1b64d8;--da-green:#12855b;--da-amber:#b46a00;--da-red:#c93a3a;max-width:1280px}
.da-hero{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:18px}
.da-hero h1{margin:6px 0 8px;font-size:28px;letter-spacing:-.5px}
.da-hero p{margin:0;color:var(--da-mut);font-size:13px;line-height:1.8;max-width:760px}
.da-eyebrow{font-size:11px;letter-spacing:.18em;color:#8092a5;font-weight:700}
.da-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.da-btn{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--da-line);background:#fff;color:var(--da-ink);border-radius:9px;padding:9px 14px;font-size:13px;cursor:pointer;text-decoration:none;font-weight:600;white-space:nowrap}
.da-btn:hover{border-color:#b8c8d8;background:#fbfdff}
.da-btn.primary{background:var(--da-blue);border-color:var(--da-blue);color:#fff}
.da-btn.danger{color:var(--da-red);border-color:#f0c9c9;background:#fff7f7}
.da-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;margin-bottom:16px}
.da-stat{background:#fff;border:1px solid var(--da-line);border-radius:12px;padding:14px 16px}
.da-stat b{display:block;font-size:24px;line-height:1.1;letter-spacing:-.5px}
.da-stat span{display:block;color:var(--da-mut);font-size:12px;margin-top:5px}
.da-card{background:#fff;border:1px solid var(--da-line);border-radius:14px;margin-bottom:16px;overflow:hidden}
.da-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:15px 18px;border-bottom:1px solid var(--da-line);background:linear-gradient(180deg,#fbfdff,#f7fafc)}
.da-card-head h2{margin:0;font-size:15px;letter-spacing:.01em}
.da-card-head small{color:var(--da-mut);font-size:12px}
.da-card-body{padding:16px 18px}
.da-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.da-field{display:flex;flex-direction:column;gap:6px}
.da-field.full{grid-column:1/-1}
.da-field label{font-size:12px;color:#4c5d6d;font-weight:600}
.da-field input[type=text],.da-field input[type=number],.da-field input[type=file],.da-field select,.da-field textarea{border:1px solid #dbe4ec;border-radius:8px;padding:9px 11px;font-size:13px;background:#fff;width:100%;box-sizing:border-box}
.da-field textarea{min-height:72px;resize:vertical}
.da-field .hint{font-size:11px;color:#8a98a6;line-height:1.6}
.da-check{display:flex;align-items:center;gap:8px;font-size:13px;color:#33475b;padding-top:24px}
.da-inline{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.da-filter{display:flex;gap:8px;align-items:center;flex-wrap:wrap;padding:12px 18px;border-bottom:1px solid var(--da-line);background:#fcfdff}
.da-filter input,.da-filter select{border:1px solid #dbe4ec;border-radius:8px;padding:8px 10px;font-size:13px;background:#fff}
.da-filter input[type=text]{min-width:230px}
.da-table-wrap{overflow:auto}
.da-table{width:100%;border-collapse:collapse;min-width:1120px}
.da-table th,.da-table td{border-bottom:1px solid #edf2f7;padding:12px 12px;text-align:left;vertical-align:top;font-size:12.5px}
.da-table th{background:#f8fbfd;color:#5b6b7a;font-weight:700;white-space:nowrap}
.da-table tr:last-child td{border-bottom:0}
.da-table .doc-main{min-width:250px}
.da-table input[type=text],.da-table input[type=number],.da-table select{border:1px solid #dbe4ec;border-radius:7px;padding:7px 8px;font-size:12.5px;width:100%;box-sizing:border-box;background:#fff}
.da-table input[type=text].title{font-weight:700;font-size:13px;margin-bottom:5px}
.da-table textarea{border:1px solid #dbe4ec;border-radius:7px;padding:7px 8px;font-size:12px;width:100%;box-sizing:border-box;min-height:44px;resize:vertical}
.da-table .filemeta{color:#8291a0;font-size:11px;line-height:1.7;word-break:break-all}
.da-flag{display:inline-flex;align-items:center;gap:5px;border-radius:999px;padding:3px 9px;font-size:11px;font-weight:700;white-space:nowrap}
.da-flag.good{background:#e8f7f0;color:#0d7a50}.da-flag.warn{background:#fff5e6;color:#a15d00}.da-flag.bad{background:#fdecec;color:#bd2f2f}.da-flag.muted{background:#eef2f6;color:#61707e}
.da-flag .dot{width:6px;height:6px;border-radius:50%;background:currentColor}
.da-row-actions{display:flex;gap:6px;flex-wrap:wrap;margin-top:7px}
.da-linkbtn{border:0;background:none;color:var(--da-blue);font-size:11.5px;cursor:pointer;padding:0;font-weight:700}
.da-linkbtn.danger{color:var(--da-red)}
.da-note{font-size:11.5px;line-height:1.8;color:var(--da-mut)}
.da-empty{padding:44px 18px;text-align:center;color:var(--da-mut)}
.da-pager{display:flex;gap:6px;padding:14px 18px;justify-content:flex-end;flex-wrap:wrap}
.da-pager a,.da-pager span{border:1px solid var(--da-line);border-radius:7px;padding:6px 10px;font-size:12px;color:#43566a;text-decoration:none;background:#fff}
.da-pager .cur{background:var(--da-blue);border-color:var(--da-blue);color:#fff;font-weight:700}
.da-cats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.da-cat{border:1px solid var(--da-line);border-radius:11px;padding:13px;background:#fbfdff}
.da-cat .da-cat-top{display:flex;justify-content:space-between;gap:8px;align-items:flex-start;margin-bottom:8px}
.da-cat b{font-size:14px}
.da-cat .slug{font-size:11px;color:#8a98a6;font-family:ui-monospace,SFMono-Regular,Menlo,monospace}
.da-cat .da-field{margin-bottom:8px}
.da-cat .da-field input{font-size:12px;padding:7px 8px}
.da-code{display:flex;gap:8px;align-items:center}
.da-code input{flex:1;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:11.5px;background:#f7fafc}
.da-alert{border:1px solid #f3d6a4;background:#fffaf0;color:#7a5100;border-radius:10px;padding:11px 14px;font-size:12.5px;line-height:1.8;margin-bottom:14px}
.da-alert b{color:#5c3d00}
.da-tabs{display:flex;gap:6px;flex-wrap:wrap}
.da-tabs a{border:1px solid #dbe4ec;border-radius:999px;padding:6px 11px;font-size:12px;text-decoration:none;color:#516476;background:#fff}
.da-tabs a.on{background:#152232;border-color:#152232;color:#fff}
@media(max-width:900px){.da-stats{grid-template-columns:repeat(2,1fr)}.da-grid{grid-template-columns:1fr}.da-cats{grid-template-columns:1fr}.da-hero{flex-direction:column;align-items:flex-start}.da-actions{justify-content:flex-start}}
</style>

<div class="da-wrap">
  <div class="da-hero">
    <div>
      <div class="da-eyebrow">MEDIA / DOCUMENT LIBRARY</div>
      <h1>文档库设置</h1>
      <p>这里是媒体库的文档资料库设置。文档文件统一在 <b>媒体库 → 文档</b> 标签里管理，上传、公开、分类、简介都在那里完成；这个页面负责前台资料库开关、分类和索引维护。</p>
    </div>
    <div class="da-actions">
      <a class="da-btn" href="/admin/media">← 返回媒体库</a>
      <a class="da-btn" href="/docs" target="_blank" rel="noopener">前台资料库 ↗</a>
    </div>
  </div>

  <div class="da-stats">
    <div class="da-stat"><b><?= (int) $stats['docCount'] ?></b><span>文档附件总数</span></div>
    <div class="da-stat"><b><?= (int) $stats['public'] ?></b><span>已公开</span></div>
    <div class="da-stat"><b><?= (int) $stats['indexed'] ?></b><span>索引正常</span></div>
    <div class="da-stat"><b><?= (int) $stats['chunks'] ?></b><span>正文片段</span></div>
    <div class="da-stat"><b><?= (int) $stats['errors'] ?></b><span>索引失败</span></div>
  </div>

  <?php if ((int) $stats['errors'] > 0): ?>
  <div class="da-alert"><b>有 <?= (int) $stats['errors'] ?> 个文档索引失败。</b> 常见原因：老式 .doc/.xls/.ppt 服务器没装转换命令、扫描版 PDF 没有文字层、文件已被移动。文档仍可下载，前台会显示“暂无可提取正文”。点单行“重新索引”或看错误信息。</div>
  <?php endif; ?>

  <div class="da-card" id="settings">
    <div class="da-card-head">
      <div><h2>文档库设置</h2><small>控制前台入口、列表密度和 AI 检索开关</small></div>
      <span class="da-note">上次索引：<?= e($lastRun !== '' ? $lastRun : '还没跑过') ?></span>
    </div>
    <div class="da-card-body">
      <form method="post" action="/admin/docs/settings">
        <div class="da-grid">
          <div class="da-field">
            <label>资料库名称</label>
            <input type="text" name="docs_title" value="<?= e((string) $settings['title']) ?>" maxlength="40">
          </div>
          <div class="da-field">
            <label>每页条数</label>
            <input type="number" name="docs_per_page" value="<?= e((string) $settings['per_page']) ?>" min="1" max="60">
          </div>
          <div class="da-field full">
            <label>资料库简介</label>
            <textarea name="docs_intro" maxlength="300"><?= e((string) $settings['intro']) ?></textarea>
          </div>
          <label class="da-check"><input type="checkbox" name="docs_enabled" value="1" <?= (string) $settings['enabled'] === '1' ? 'checked' : '' ?>> 启用前台资料库</label>
          <label class="da-check"><input type="checkbox" name="docs_nav_show" value="1" <?= (string) $settings['nav'] === '1' ? 'checked' : '' ?>> 导航自动加“资料库”</label>
          <label class="da-check"><input type="checkbox" name="docs_ai_enabled" value="1" <?= (string) $settings['ai'] === '1' ? 'checked' : '' ?>> 文档正文参与 AI 检索</label>
          <div class="da-field">
            <label>首页推荐数量</label>
            <input type="number" name="docs_home_size" value="<?= e((string) $settings['home_size']) ?>" min="0" max="24">
            <span class="hint">给主题首页“最近文档”区块用，0 表示不显示。</span>
          </div>
        </div>
        <div class="da-inline" style="margin-top:12px"><button class="da-btn primary" type="submit">保存设置</button></div>
      </form>
    </div>
  </div>

  <div class="da-card" id="cats">
    <div class="da-card-head">
      <div><h2>文档分类</h2><small>独立于文章栏目，资料库前台按这个分组</small></div>
    </div>
    <div class="da-card-body">
      <form method="post" action="/admin/docs/category/save" class="da-grid" style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px dashed #e3eaf1">
        <div class="da-field"><label>新分类名称</label><input type="text" name="name" placeholder="例如：部署手册" required maxlength="60"></div>
        <div class="da-field"><label>标识（可留空）</label><input type="text" name="slug" placeholder="deploy" maxlength="80"></div>
        <div class="da-field full"><label>简介</label><input type="text" name="description" placeholder="一句话说明这个分类收什么" maxlength="240"></div>
        <input type="hidden" name="sort" value="0"><input type="hidden" name="status" value="1">
        <div class="da-inline"><button class="da-btn primary" type="submit">添加分类</button></div>
      </form>

      <div class="da-cats">
        <?php foreach ($cats as $c): ?>
        <div class="da-cat">
          <form method="post" action="/admin/docs/category/save">
            <div class="da-cat-top">
              <b><?= e($c['name']) ?></b>
              <span class="slug">/docs?cat=<?= e($c['slug']) ?></span>
            </div>
            <div class="da-field"><label>名称</label><input type="text" name="name" value="<?= e($c['name']) ?>" required></div>
            <div class="da-field"><label>标识</label><input type="text" name="slug" value="<?= e($c['slug']) ?>"></div>
            <div class="da-field"><label>简介</label><input type="text" name="description" value="<?= e((string) $c['description']) ?>"></div>
            <div class="da-grid" style="gap:8px">
              <div class="da-field"><label>排序</label><input type="number" name="sort" value="<?= (int) $c['sort'] ?>"></div>
              <div class="da-field"><label>状态</label><select name="status"><option value="1" <?= (int) $c['status'] === 1 ? 'selected' : '' ?>>显示</option><option value="0" <?= (int) $c['status'] !== 1 ? 'selected' : '' ?>>隐藏</option></select></div>
            </div>
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <div class="da-row-actions"><button class="da-btn" type="submit" style="padding:6px 10px">保存</button></div>
          </form>
          <form method="post" action="/admin/docs/category/delete" onsubmit="return confirm('删除这个分类？文档不会删，只会变成未分类。')" style="margin-top:6px">
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <button class="da-linkbtn danger" type="submit">删除分类</button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="da-card" id="docs">
    <div class="da-card-head">
      <div><h2>索引维护</h2><small>文档的增删改、公开状态和分类都在媒体库里做</small></div>
    </div>
    <div class="da-card-body">
      <div class="da-alert" style="margin:0 0 12px">
        当前共 <b><?= (int) $stats['docCount'] ?></b> 个文档附件，<b><?= (int) $stats['public'] ?></b> 个已公开，索引片段 <b><?= (int) $stats['chunks'] ?></b> 条。
        修改文档标题、分类或公开状态后会自动重建该文档索引；文件换了内容可以在这里重建全部。
      </div>
      <div class="da-inline">
        <a class="da-btn primary" href="/admin/media?type=doc">去媒体库管理文档 →</a>
        <form method="post" action="/admin/docs/rebuild" onsubmit="return confirm('重建全部公开文档索引？文档多时会跑一会儿。')" style="display:inline">
          <button class="da-btn" type="submit">重建全部索引</button>
        </form>
        <form method="post" action="/admin/docs/clear" onsubmit="return confirm('清空全部文档索引？前台文档和下载不受影响，之后可重新建。')" style="display:inline">
          <button class="da-btn danger" type="submit">清空索引</button>
        </form>
      </div>
    </div>
  </div>

  <div class="da-card">
    <div class="da-card-head">
      <div><h2>定时索引</h2><small>宝塔计划任务每天跑一次即可；只处理新增或文件有变化的公开文档</small></div>
    </div>
    <div class="da-card-body">
      <div class="da-field">
        <label>计划任务 URL</label>
        <div class="da-code"><input type="text" readonly value="<?= e($cronUrl) ?>" id="daCron"><button class="da-btn" type="button" id="daCopy">复制</button></div>
        <span class="hint">宝塔 → 计划任务 → 访问 URL，建议每天凌晨 3 点跑一次。加 <code>&force=1</code> 会强制重读全部文档，平时不加即可增量更新。</span>
      </div>
      <div class="da-alert" style="margin:12px 0 0">AI 插件只读取公开文档的分片索引，不读取未公开或索引失败的文档。文档正文不会重复传给模型，按问题只召回最相关的 1–2 段，成本可控。</div>
    </div>
  </div>
</div>

<script>
(function(){
  var btn=document.getElementById('daCopy'), input=document.getElementById('daCron');
  if(!btn||!input) return;
  btn.addEventListener('click',function(){
    input.select(); input.setSelectionRange(0,99999);
    var done=function(){btn.textContent='已复制';setTimeout(function(){btn.textContent='复制';},1500);};
    if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(input.value).then(done,function(){document.execCommand('copy');done();});}
    else{document.execCommand('copy');done();}
  });
})();
</script>
<?php include __DIR__ . '/../_footer.php'; ?>

