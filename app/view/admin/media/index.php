<?php $pageTitle = '媒体库'; include __DIR__ . '/../_header.php'; ?>
<link rel="stylesheet" href="/static/admin/media-page.css?v=20261218h">
<div class="mp-page">

  <div class="at-page-head">
    <div>
      <p class="at-eyebrow">CONTENT / MEDIA</p>
      <h1>媒体库</h1>
      <p class="at-desc">本地附件、视频音频、公开图床外链，还有可公开到资料库的文档，都在这里统一管理。文档在「文档」标签里单独设置分类、简介和索引，前台 /docs 与 AI 问答会自动读取。</p>
    </div>
    <button type="button" class="mp-add" id="mpUploadBtn">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      上传媒体
    </button>
  </div>

  <div class="mp-stats" id="mpStats">
    <div class="mp-stat"><span class="mp-stat-ico is-blue">🗂</span><div><b data-stat="all">0</b><span>全部媒体</span></div></div>
    <div class="mp-stat"><span class="mp-stat-ico is-green">🖼</span><div><b data-stat="images">0</b><span>图片</span></div></div>
    <div class="mp-stat"><span class="mp-stat-ico is-violet">🎬</span><div><b data-stat="videoAudio">0</b><span>视频 / 音频</span></div></div>
    <div class="mp-stat"><span class="mp-stat-ico is-doc">📚</span><div><b data-stat="docs">0</b><span>文档</span></div></div>
    <div class="mp-stat"><span class="mp-stat-ico is-amber">🔗</span><div><b data-stat="external">0</b><span>外链媒体</span></div></div>
    <div class="mp-stat"><span class="mp-stat-ico is-rose">💾</span><div><b data-stat="bytes">0 B</b><span>本地占用</span></div></div>
  </div>

  <div class="mp-bar">
    <div class="mp-tabs" id="mpTabs">
      <button type="button" class="mp-tab on" data-type="all">全部 <em>0</em></button>
      <button type="button" class="mp-tab" data-type="image">图片 <em>0</em></button>
      <button type="button" class="mp-tab" data-type="video">视频 <em>0</em></button>
      <button type="button" class="mp-tab" data-type="audio">音频 <em>0</em></button>
      <button type="button" class="mp-tab" data-type="file">文件 <em>0</em></button>
      <button type="button" class="mp-tab" data-type="doc">文档 <em>0</em></button>
    </div>
    <div class="mp-tools">
      <label class="mp-search">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M15.5 15.5L21 21" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        <input type="search" id="mpSearch" placeholder="搜索文件名或链接…" autocomplete="off">
      </label>
      <a class="mp-btn" href="/admin/media/settings">文档库设置</a>
      <button type="button" class="mp-btn" id="mpExternalBtn">🔗 添加外链</button>
    </div>
  </div>

  <div class="mp-grid" id="mpGrid">
    <div class="mp-loading">正在加载媒体…</div>
  </div>

  <div class="mp-pager" id="mpPager"></div>

  <input type="file" id="mpFile" multiple style="display:none">

  <div class="mp-drop-hint" id="mpDropHint" hidden>松开鼠标即可上传到媒体库</div>
</div>

<div class="mp-modal" id="mpExternalModal" hidden>
  <div class="mp-modal-box">
    <div class="mp-modal-head">
      <div><h3>添加外链媒体</h3><small>公开图床直链、视频地址或站内 /uploads 路径</small></div>
      <button type="button" class="mp-modal-close" data-close="external">×</button>
    </div>
    <div class="mp-modal-body">
      <label class="mp-field"><span>外链地址 <i>*</i></span><input type="url" id="mpExtUrl" placeholder="https://img.example.com/photo.jpg"></label>
      <label class="mp-field"><span>名称</span><input type="text" id="mpExtName" placeholder="留空则自动取文件名"></label>
      <label class="mp-field"><span>类型</span>
        <select id="mpExtType">
          <option value="image">图片</option>
          <option value="video">视频</option>
          <option value="audio">音频</option>
          <option value="file">其他文件</option>
        </select>
      </label>
      <p class="mp-note">只登记链接，不下载、不代理。图床需要允许外链访问，否则前台会裂图。</p>
      <div class="mp-modal-error" id="mpExtError"></div>
    </div>
    <div class="mp-modal-foot">
      <button type="button" class="mp-btn" data-close="external">取消</button>
      <button type="button" class="mp-btn primary" id="mpExtSave">保存到媒体库</button>
    </div>
  </div>
</div>

<div class="mp-modal" id="mpPreviewModal" hidden>
  <div class="mp-modal-box mp-preview-box">
    <div class="mp-modal-head">
      <div><h3 id="mpPreviewName">媒体预览</h3><small id="mpPreviewMeta"></small></div>
      <button type="button" class="mp-modal-close" data-close="preview">×</button>
    </div>
    <div class="mp-preview-body" id="mpPreviewBody"></div>
    <div class="mp-modal-foot">
      <span class="mp-preview-url" id="mpPreviewUrl"></span>
      <button type="button" class="mp-btn" id="mpPreviewCopy">复制链接</button>
      <a class="mp-btn primary" id="mpPreviewOpen" target="_blank" rel="noopener">新窗口打开</a>
    </div>
  </div>
</div>

<div class="mp-modal" id="mpDocModal" hidden>
  <div class="mp-modal-box mp-doc-modal-box">
    <div class="mp-modal-head">
      <div><h3>管理文档</h3><small id="mpDocModalSub">设置分类、简介和公开状态，保存后自动建索引</small></div>
      <button type="button" class="mp-modal-close" data-close="doc">×</button>
    </div>
    <div class="mp-modal-body">
      <input type="hidden" id="mpDocId">
      <label class="mp-field"><span>文档标题</span><input type="text" id="mpDocTitle" placeholder="留空则用文件名"></label>
      <div class="mp-field-row">
        <label class="mp-field"><span>文档分类</span><select id="mpDocCat"><option value="0">未分类</option></select></label>
        <label class="mp-field"><span>排序（越大越靠前）</span><input type="number" id="mpDocSort" value="0"></label>
      </div>
      <label class="mp-field"><span>一句话简介</span><textarea id="mpDocSummary" rows="3" placeholder="列表和搜索结果会显示，留空自动截取正文"></textarea></label>
      <label class="mp-field"><span>地址标识</span><input type="text" id="mpDocSlug" placeholder="留空自动生成 doc-数字"></label>
      <label class="mp-check"><input type="checkbox" id="mpDocPublic" value="1"> 前台公开，并加入资料库 / AI 检索</label>
      <p class="mp-note">公开后前台 <b>/docs</b> 能看到，AI 问答只召回公开文档。取消公开会同步清空索引。</p>
      <div class="mp-modal-error" id="mpDocError"></div>
    </div>
    <div class="mp-modal-foot">
      <button type="button" class="mp-btn" data-close="doc">取消</button>
      <button type="button" class="mp-btn primary" id="mpDocSave">保存并索引</button>
    </div>
  </div>
</div>

<div class="mp-toast" id="mpToast"></div>
<script src="/static/admin/media-page.js?v=20261218h"></script>
<?php include __DIR__ . '/../_footer.php'; ?>




