<?php
$cfg = $cfg ?? [];
$kb = $kb ?? [];
$logs = $logs ?? [];
$batches = $batches ?? [];
$schedules = $schedules ?? [];
$autoRun = $autoRun ?? null;
$cronUrl = $cronUrl ?? '';
$articleOptions = [];
foreach (($articles ?? []) as $a) {
    $articleOptions[(int) $a['id']] = (string) $a['title'];
}
?>
<?php include root_path() . 'app/view/admin/_header.php'; ?>
<style>
.ai-tabs{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 16px}
.ai-tab{border:1px solid #d8dee6;background:#fff;border-radius:8px;padding:8px 14px;font-size:13px;color:#4b5563;cursor:pointer}
.ai-tab.on{background:#14212b;border-color:#14212b;color:#fff}
.ai-grid{display:grid;grid-template-columns:1fr 330px;gap:16px;align-items:start}
@media(max-width:1080px){.ai-grid{grid-template-columns:1fr}}
.ai-panel{display:none}
.ai-panel.on{display:block}
/* 后台全局样式把 .card-body form 设成 inline-flex，会把多字段表单挤成一排，这里改回块级 */
.ai-panel .card-body form{display:block}
.ai-panel .form-row{display:flex}
@media(max-width:760px){.ai-panel .form-row{display:block}}
#genForm,.ai-settings-form{display:block!important}
.ai-status{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px}
@media(max-width:760px){.ai-status{grid-template-columns:1fr}}
.ai-stat{background:#fff;border:1px solid #e5e9ee;border-radius:10px;padding:14px 16px}
.ai-stat .k{font-size:11px;color:#6b7280;letter-spacing:.04em}
.ai-stat .v{font-size:17px;font-weight:600;margin-top:5px;word-break:break-all}
.ai-stat .s{font-size:12px;color:#8a949e;margin-top:4px}
.ai-tip{background:#f7f9fc;border:1px solid #e5e9ee;border-radius:10px;padding:13px 15px;font-size:12px;line-height:1.8;color:#4b5563}
.ai-tip b{color:#14212b}
.ai-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-top:8px}
.ai-result{margin-top:16px;display:none}
.ai-result.on{display:block}
.ai-result .content-edit{min-height:260px;font-family:ui-monospace,SFMono-Regular,Consolas,monospace;font-size:12px;line-height:1.6}
#testResult{white-space:pre-wrap}
.ai-badge{display:inline-block;padding:3px 9px;border-radius:99px;font-size:11px;background:#f1f3f5;color:#6b7280}
.ai-badge.ok{background:#e7f5ec;color:#14724a}
.ai-badge.err{background:#fdeceb;color:#a12318}
.ai-log{font-size:12px;color:#4b5563;word-break:break-all}
.ai-mono{font-family:ui-monospace,SFMono-Regular,Consolas,monospace;font-size:11px}
.ai-inline{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:700px){.ai-inline{grid-template-columns:1fr}}
.ai-label{font-size:12px;font-weight:600;color:#4b5563;margin-bottom:7px;display:block}
.ai-source{display:none;margin-top:8px;padding:9px 11px;border-radius:8px;background:#f0f7ff;border:1px solid #d6e7fb;color:#315b86;font-size:12px;line-height:1.7;word-break:break-all}
.ai-source.on{display:block}
.ai-upload-tip{font-size:12px;color:#6b7280;line-height:1.8;margin-top:6px}
.ai-warn{background:#fff8e8;border:1px solid #f0d49a;border-left:4px solid #d99a1b;border-radius:9px;padding:12px 14px;font-size:12px;line-height:1.8;color:#6b4b13}
.ai-warn b{color:#8a5400}
.ai-danger{border-left-color:#c0392b;background:#fdf0ee;border-color:#efc8c2;color:#752b23}
.ai-batch-table{width:100%;border-collapse:collapse;font-size:12px}
.ai-batch-table th{text-align:left;color:#6b7280;font-weight:600;background:#f8fafc;padding:9px 10px;border-bottom:1px solid #e8edf3;white-space:nowrap}
.ai-batch-table td{padding:10px;border-bottom:1px solid #eef2f6;vertical-align:top}
.ai-batch-table tr:last-child td{border-bottom:0}
.ai-batch-table .muted{color:#8a949e}
.ai-batch-title{font-weight:600;color:#1d2935}
.ai-batch-sub{font-size:11px;color:#8a949e;margin-top:3px;word-break:break-all}
.ai-chip{display:inline-block;padding:2px 8px;border-radius:99px;font-size:10px;background:#eef2f6;color:#586575;white-space:nowrap}
.ai-chip.ok{background:#e7f5ec;color:#14724a}
.ai-chip.warn{background:#fff3d9;color:#8a5400}
.ai-chip.err{background:#fdeceb;color:#a12318}
.ai-chip.blue{background:#e9f0ff;color:#244fa3}
.ai-progress{height:8px;border-radius:99px;background:#e9eef4;overflow:hidden;margin-top:8px}
.ai-progress>span{display:block;height:100%;background:#2f6fd0;transition:width .25s}
.ai-batch-list{max-height:420px;overflow:auto}
.ai-batch-row{display:grid;grid-template-columns:38px 1fr auto;gap:10px;align-items:center;padding:10px 0;border-bottom:1px solid #eef2f6}
.ai-batch-row:last-child{border-bottom:0}
.ai-batch-row .no{font-size:11px;color:#8a949e;font-family:ui-monospace,Consolas,monospace}
.ai-batch-row .title{font-size:12px;color:#1d2935;line-height:1.5}
.ai-batch-row .meta{font-size:10px;color:#8a949e;margin-top:3px}
.ai-batch-row .ops{display:flex;gap:6px;align-items:center;white-space:nowrap}
.ai-mini-btn{border:1px solid #d8dee6;background:#fff;border-radius:6px;padding:4px 8px;font-size:11px;color:#315b86;cursor:pointer}
.ai-mini-btn:hover{background:#f5f8fb}
.ai-mini-btn.dark{background:#14212b;color:#fff;border-color:#14212b}
.ai-mini-btn:disabled{opacity:.45;cursor:not-allowed}
.ai-cron{font-family:ui-monospace,Consolas,monospace;font-size:11px;word-break:break-all;background:#f7f9fc;border:1px solid #e5e9ee;border-radius:8px;padding:9px 10px;color:#315b86}
.ai-sched-form{display:grid;grid-template-columns:1.4fr .9fr .9fr .9fr auto;gap:10px;align-items:end}
@media(max-width:900px){.ai-sched-form{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.ai-sched-form{grid-template-columns:1fr}.ai-batch-row{grid-template-columns:28px 1fr}.ai-batch-row .ops{grid-column:1/-1;justify-content:flex-end}}
</style>

<?php if (!empty($flash)): ?>
<div class="alert alert-ok"><?= e($flash) ?></div>
<?php endif; ?>

<div class="ai-status">
    <div class="ai-stat">
        <div class="k">模型服务</div>
        <div class="v"><?= e($cfg['provider']) ?> · <?= e($cfg['model']) ?></div>
        <div class="s"><?= e($cfg['base_url']) ?></div>
    </div>
    <div class="ai-stat">
        <div class="k">站内知识库</div>
        <div class="v"><?= (int) ($kb['sources'] ?? 0) ?> 篇 / <?= (int) ($kb['chunks'] ?? 0) ?> 段</div>
        <div class="s"><?= !empty($kb['built_at']) ? '索引更新：' . e(date('m-d H:i', (int) $kb['built_at'])) : '尚未建立索引' ?></div>
    </div>
    <div class="ai-stat">
        <div class="k">前台入口</div>
        <div class="v"><?= $cfg['front_enabled'] === '1' ? '已开启 /ai' : '已关闭' ?></div>
        <div class="s">仅面向访客问答 · 每 IP <?= e($cfg['rate_limit']) ?> 次/时</div>
    </div>
</div>

<div class="ai-tabs">
    <button class="ai-tab on" type="button" data-panel="work">智能写作</button>
    <button class="ai-tab" type="button" data-panel="batch">批量生成</button>
    <button class="ai-tab" type="button" data-panel="schedule">发布计划</button>
    <button class="ai-tab" type="button" data-panel="settings">模型设置</button>
    <button class="ai-tab" type="button" data-panel="kb">知识库</button>
    <button class="ai-tab" type="button" data-panel="logs">调用日志</button>
</div>

<!-- 智能写作 -->
<section class="ai-panel on" id="panel-work">
  <div class="ai-grid">
    <div class="card">
      <div class="card-head"><span>生成内容</span><span style="font-size:12px;color:#8a949e">AI 只产出草稿，入库统一走 ArticleService</span></div>
      <div class="card-body">
        <form id="genForm" enctype="multipart/form-data">
          <div class="form-row">
            <div class="form-item">
              <label>动作</label>
              <select name="action" id="actionSel">
                <?php foreach ($actions as $key => $label): ?>
                <option value="<?= e($key) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-item">
              <label>目标栏目</label>
              <select name="category_id" id="catSel">
                <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?>（<?= e($cat['slug']) ?>）</option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-item">
            <label>写作参考资料（推荐上传，txt / Word / Excel / PPT）</label>
            <input type="file" name="source_file" id="sourceFile" accept=".txt,.md,.csv,.docx,.xlsx,.pptx">
            <div class="ai-upload-tip">
              支持 .txt、.md、.csv、.docx、.xlsx、.pptx，单个文件不超过 20MB。上传后 AI 会先读取里面的文字，再按资料写作；旧版 .doc / .xls / .ppt 请先在 Office 里另存为新格式。
            </div>
            <div class="ai-source" id="sourceInfo"></div>
          </div>

          <div id="fields-article">
            <div class="form-item">
              <label>文章主题（上传资料后可留空）</label>
              <input type="text" name="topic" value="" placeholder="例如：精密加工如何控制批量一致性；上传资料后可不填">
            </div>
            <div class="form-row">
              <div class="form-item">
                <label>关键词（逗号分隔）</label>
                <input type="text" name="keywords" value="" placeholder="精密加工, 批量一致性, 检测">
              </div>
              <div class="form-item">
                <label>语气</label>
                <select name="tone" id="toneArticle">
                  <option value="专业可信">专业可信</option>
                  <option value="务实简洁">务实简洁</option>
                  <option value="亲和自然">亲和自然</option>
                  <option value="营销转化">营销转化</option>
                </select>
              </div>
            </div>
            <div class="form-item">
              <label>篇幅</label>
              <select name="length">
                <option value="short">短篇（约 500 字）</option>
                <option value="medium" selected>中篇（约 900 字）</option>
                <option value="long">长篇（约 1500 字）</option>
              </select>
            </div>
          </div>

          <div id="fields-product" style="display:none">
            <div class="form-item">
              <label>产品名称（上传资料后可留空）</label>
              <input type="text" name="product_name" value="" placeholder="例如：智能视觉检测设备；上传资料后可不填">
            </div>
            <div class="form-item">
              <label>产品资料 / 卖点</label>
              <textarea name="product_info" placeholder="参数、适用场景、交付方式、客户痛点……"></textarea>
            </div>
            <div class="form-row">
              <div class="form-item">
                <label>关键词</label>
                <input type="text" name="keywords_product" value="" placeholder="视觉检测, 缺陷识别, 在线质检">
              </div>
              <div class="form-item">
                <label>语气</label>
                <select name="tone_product" id="toneProduct">
                  <option value="专业可信">专业可信</option>
                  <option value="务实简洁">务实简洁</option>
                  <option value="亲和自然">亲和自然</option>
                  <option value="营销转化">营销转化</option>
                </select>
              </div>
            </div>
          </div>

          <div id="fields-polish" style="display:none">
            <div class="form-item">
              <label>选择已有文章（可选）</label>
              <select name="article_id">
                <option value="0">不选择，直接粘贴文本</option>
                <?php foreach ($articleOptions as $id => $title): ?>
                <option value="<?= (int) $id ?>">#<?= (int) $id ?> · <?= e($title) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-item">
              <label>或粘贴需要处理的文本</label>
              <textarea name="source_text" style="min-height:150px" placeholder="把需要润色的正文粘贴到这里；选择了上面的文章可留空"></textarea>
            </div>
            <div class="form-row">
              <div class="form-item">
                <label>处理方式</label>
                <select name="mode">
                  <option value="polish">润色正文</option>
                  <option value="summary">只重写摘要与 SEO</option>
                </select>
              </div>
              <div class="form-item">
                <label>额外要求（可选）</label>
                <input type="text" name="instruction" placeholder="例如：压缩到 600 字，突出售后响应">
              </div>
            </div>
          </div>

          <div class="form-row">
            <div class="form-item">
              <label>模型覆盖（留空用默认）</label>
              <input type="text" name="model" value="" placeholder="<?= e($cfg['model']) ?>">
            </div>
            <div class="form-item">
              <label>温度（0-1，越低越稳）</label>
              <input type="number" step="0.1" min="0" max="1.5" name="temperature" value="<?= e($cfg['temperature']) ?>">
            </div>
            <div class="form-item">
              <label>入库状态</label>
              <select name="status">
                <option value="0" selected>草稿（推荐先校对）</option>
                <option value="1">直接发布</option>
              </select>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit" data-save="0">生成预览</button>
            <button class="btn" type="submit" data-save="1">生成并直接入库</button>
            <span class="ai-badge" id="genBadge">等待生成</span>
          </div>
        </form>
      </div>
    </div>

    <aside>
      <div class="card">
        <div class="card-head"><span>入库规则</span></div>
        <div class="card-body ai-tip">
          <b>不会直接写库</b><br>
          AI 生成后由 <span class="ai-mono">ArticleService::save()</span> 统一处理：栏目校验、slug 去重、摘要与 SEO 默认值、状态、时间字段，以及页面缓存和知识库缓存清理。<br><br>
          <b>建议流程</b><br>
          先生成预览 → 人工改标题/摘要/正文 → 再入库。产品参数类内容务必核对，不要让模型编造。
        </div>
      </div>
      <div class="card" style="margin-top:12px">
        <div class="card-head"><span>小提示</span></div>
        <div class="card-body ai-tip">
          本机 Ollama 的 <span class="ai-mono">qwen2.5-coder:3b</span> 偏代码，写文案可换 <span class="ai-mono">qwen2.5:7b</span> 或更小的 <span class="ai-mono">qwen2.5:3b</span>。生成慢时把最大输出降到 1024。
        </div>
      </div>
    </aside>
  </div>

  <div class="card ai-result" id="resultCard">
    <div class="card-head"><span>预览与修改</span><span class="ai-badge" id="resultBadge"></span></div>
    <div class="card-body">
      <div class="form-item">
        <label>标题</label>
        <input type="text" id="pTitle" value="">
      </div>
      <div class="form-row">
        <div class="form-item">
          <label>栏目</label>
          <select id="pCat">
            <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-item">
          <label>状态</label>
          <select id="pStatus"><option value="0" selected>草稿</option><option value="1">已发布</option></select>
        </div>
        <div class="form-item">
          <label>文章 ID（0 表示新建）</label>
          <input type="number" id="pId" value="0">
        </div>
      </div>
      <div class="form-item">
        <label>摘要</label>
        <textarea id="pSummary" style="min-height:70px"></textarea>
      </div>
      <div class="form-item">
        <label>正文（系统编辑器，可直接改）</label>
        <?= rich_editor('pContent', '', '360px') ?>
      </div>
      <div class="form-row">
        <div class="form-item">
          <label>SEO 标题</label>
          <input type="text" id="pSeoTitle">
        </div>
        <div class="form-item">
          <label>SEO 关键词</label>
          <input type="text" id="pSeoKeywords">
        </div>
      </div>
      <div class="form-item">
        <label>SEO 描述</label>
        <input type="text" id="pSeoDesc">
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" id="saveDraftBtn" type="button">保存到文章库</button>
        <span class="ai-badge" id="saveBadge"></span>
      </div>
    </div>
  </div>
</section>

<!-- 批量生成 -->
<section class="ai-panel" id="panel-batch">
  <?php if ($autoRun && ((int) ($autoRun['published'] ?? 0) > 0)): ?>
  <div class="alert alert-ok">打开后台时补跑了到期发布计划，已发布 <?= (int) $autoRun['published'] ?> 篇。</div>
  <?php endif; ?>

  <div class="ai-grid">
    <div class="card">
      <div class="card-head"><span>一份资料，拆成一组文章</span><span style="font-size:12px;color:#8a949e">每篇单独保存、可溯源</span></div>
      <div class="card-body">
        <form id="batchForm" enctype="multipart/form-data">
          <div class="form-row">
            <div class="form-item">
              <label>批次名称（可留空）</label>
              <input type="text" name="name" placeholder="例如：智能视觉检测 PPT · 11 月内容组">
            </div>
            <div class="form-item">
              <label>目标栏目</label>
              <select name="category_id">
                <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-item">
            <label>来源资料（推荐上传 txt / Word / Excel / PPT）</label>
            <input type="file" name="source_file" id="batchSourceFile" accept=".txt,.md,.csv,.docx,.xlsx,.pptx">
            <div class="ai-upload-tip">支持 .txt、.md、.csv、.docx、.xlsx、.pptx，单个不超过 20MB。上传后会自动提取文字，整批文章都从这份资料取材。</div>
          </div>
          <div class="form-item">
            <label>或粘贴资料正文（与文件二选一）</label>
            <textarea name="source_text" id="batchSourceText" style="min-height:130px" placeholder="可以直接粘贴会议记录、产品介绍、方案文档正文。"></textarea>
          </div>

          <div class="form-row">
            <div class="form-item">
              <label>生成篇数（1-20，建议 3-6）</label>
              <input type="number" name="count" id="batchCount" value="4" min="1" max="20">
            </div>
            <div class="form-item">
              <label>生成后状态</label>
              <select name="publish_mode">
                <option value="draft" selected>全部进草稿（推荐，先校对）</option>
                <option value="publish">生成后直接发布</option>
              </select>
            </div>
          </div>

          <div class="form-item">
            <label>文章角度（每行一个；留空则自动分配）</label>
            <textarea name="angles" style="min-height:110px" placeholder="例如：&#10;行业趋势&#10;产品选型指南&#10;典型应用场景&#10;常见问题与避坑"></textarea>
            <div class="ai-upload-tip">同一个角度容易写出重复内容。建议手动写出 3-6 个互不重叠的角度，AI 会按角度分别写。</div>
          </div>

          <div class="form-row">
            <div class="form-item">
              <label>语气</label>
              <select name="tone">
                <option value="专业可信">专业可信</option>
                <option value="务实简洁">务实简洁</option>
                <option value="亲和自然">亲和自然</option>
                <option value="营销转化">营销转化</option>
              </select>
            </div>
            <div class="form-item">
              <label>单篇篇幅</label>
              <select name="length">
                <option value="short">短篇（约 500 字）</option>
                <option value="medium" selected>中篇（约 900 字）</option>
                <option value="long">长篇（约 1500 字）</option>
              </select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-item">
              <label>关键词（逗号分隔，可留空）</label>
              <input type="text" name="keywords" placeholder="视觉检测, 在线质检, 缺陷识别">
            </div>
            <div class="form-item">
              <label>额外要求（可留空）</label>
              <input type="text" name="instruction" placeholder="例如：每篇都要有可执行清单，不要编造案例数字">
            </div>
          </div>

          <div class="form-row">
            <div class="form-item">
              <label>模型覆盖（留空用默认）</label>
              <input type="text" name="model" placeholder="<?= e($cfg['model']) ?>">
            </div>
            <div class="form-item">
              <label>温度（可留空）</label>
              <input type="number" step="0.1" min="0" max="1.5" name="temperature" placeholder="<?= e($cfg['temperature']) ?>">
            </div>
          </div>

          <div class="ai-warn ai-danger">
            <b>先提醒一句：同一份资料拆太多，质量会明显下降。</b><br>
            一份 PPT 通常只够支撑 3-6 个真正不同的角度。拆成十几二十篇时，标题、开头和段落会高度相似，读者和搜索引擎都会认为是低质重复内容。默认全部进草稿，就是为了让你逐篇删改；不建议长期用“直接发布 + 高频定时发布”堆量。
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit" id="batchStartBtn">创建批次并开始生成</button>
            <button class="btn" type="button" id="batchStopBtn" style="display:none">停止生成</button>
            <span class="ai-badge" id="batchBadge">等待创建</span>
          </div>
        </form>
      </div>
    </div>

    <aside>
      <div class="card">
        <div class="card-head"><span>溯源与质量规则</span></div>
        <div class="card-body ai-tip">
          <b>每篇文章都有来源</b><br>
          批次记录来源文件名、来源正文、内容哈希和生成篇数；每篇文章项记录“第几篇 / 什么角度 / 文章 ID”，后续在文章管理里编辑也不会丢来源。<br><br>
          <b>不会一次性占满请求</b><br>
          后台按顺序逐篇调用模型，每生成一篇就单独入库；浏览器显示进度，失败的那篇会记录原因，不影响其它篇。<br><br>
          <b>质量底线</b><br>
          同批文章按不同角度写，提示词会明确禁止复用其它篇的标题、开头和段落。正文过短的文章会标记“内容偏薄”，方便你优先处理。
        </div>
      </div>
      <div class="card" style="margin-top:12px">
        <div class="card-head"><span>推荐节奏</span></div>
        <div class="card-body ai-tip">
          一份资料 → 3-6 篇草稿 → 人工删掉重复段 → 每周发 2-3 篇。<br><br>
          不建议：一份 PPT → 20 篇 → 每天自动发 5 篇。这样短期看似“内容很多”，长期会把站点做成低质量内容库。
        </div>
      </div>
    </aside>
  </div>

  <div class="card ai-result" id="batchRunCard">
    <div class="card-head"><span id="batchRunTitle">批次进度</span><span class="ai-badge" id="batchRunBadge"></span></div>
    <div class="card-body">
      <div style="font-size:12px;color:#586575" id="batchRunMeta">—</div>
      <div class="ai-progress"><span id="batchProgressBar" style="width:0%"></span></div>
      <div class="ai-batch-list" id="batchRunList" style="margin-top:10px"></div>
    </div>
  </div>

  <div class="card" style="margin-top:16px">
    <div class="card-head"><span>最近批次</span><span style="font-size:12px;color:#8a949e">按来源资料归档，点开可查看每篇文章</span></div>
    <div class="card-body" style="padding:0;overflow:auto">
      <?php if (!$batches): ?>
      <div style="padding:18px;color:#8a949e;font-size:13px">还没有批次。上传一份资料，设置篇数和角度即可开始。</div>
      <?php else: ?>
      <table class="ai-batch-table">
        <thead><tr><th>批次</th><th>来源资料</th><th>进度</th><th>状态</th><th>操作</th></tr></thead>
        <tbody>
        <?php foreach ($batches as $b): ?>
          <?php
            $statusMap = ['pending' => ['待生成','warn'], 'running' => ['生成中','blue'], 'finished' => ['已完成','ok'], 'cancelled' => ['已停止','err']];
            $st = $statusMap[(string) $b['status']] ?? [(string) $b['status'], ''];
            $pct = (int) $b['total'] > 0 ? min(100, round((((int) $b['generated'] + (int) $b['failed']) / (int) $b['total']) * 100)) : 0;
          ?>
          <tr>
            <td>
              <div class="ai-batch-title">#<?= (int) $b['id'] ?> · <?= e($b['name']) ?></div>
              <div class="ai-batch-sub"><?= e($b['create_time'] ?? '') ?> · <?= (int) $b['total'] ?> 篇</div>
            </td>
            <td>
              <div style="font-size:12px;color:#1d2935;word-break:break-all"><?= e($b['source_name']) ?></div>
              <div class="ai-batch-sub"><?= (int) $b['source_chars'] ?> 字 · 哈希 <?= e(substr((string) $b['source_hash'], 0, 10)) ?></div>
            </td>
            <td style="min-width:130px">
              <div style="font-size:12px">已生成 <?= (int) $b['generated'] ?> / <?= (int) $b['total'] ?><?= (int) $b['failed'] > 0 ? '，失败 ' . (int) $b['failed'] : '' ?></div>
              <div class="ai-progress" style="margin-top:6px"><span style="width:<?= $pct ?>%"></span></div>
              <div class="ai-batch-sub">草稿 <?= (int) $b['items_draft'] ?> · 已发布 <?= (int) $b['items_published'] ?></div>
            </td>
            <td><span class="ai-chip <?= e($st[1]) ?>"><?= e($st[0]) ?></span><div class="ai-batch-sub"><?= $b['publish_mode'] === 'publish' ? '直接发布' : '草稿模式' ?></div></td>
            <td>
              <div class="ai-batch-row" style="display:flex;gap:6px;border:0;padding:0">
                <button class="ai-mini-btn" type="button" data-batch-view="<?= (int) $b['id'] ?>">查看</button>
                <?php if ((string) $b['status'] !== 'finished'): ?>
                <button class="ai-mini-btn dark" type="button" data-batch-run="<?= (int) $b['id'] ?>">继续生成</button>
                <?php endif; ?>
                <?php if ((int) $b['items_draft'] > 0): ?>
                <button class="ai-mini-btn" type="button" data-batch-plan="<?= (int) $b['id'] ?>">排发布</button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 发布计划 -->
<section class="ai-panel" id="panel-schedule">
  <div class="card">
    <div class="card-head"><span>按频率发布草稿</span><span style="font-size:12px;color:#8a949e">只发布已生成的文章，不再调用模型</span></div>
    <div class="card-body">
      <form id="scheduleForm" class="ai-sched-form">
        <div class="form-item" style="margin:0">
          <label>选择批次</label>
          <?php $hasScheduleBatch = false; foreach ($batches as $b) { if ((int) $b['items_draft'] > 0) { $hasScheduleBatch = true; break; } } ?>
          <select name="batch_id" id="scheduleBatch">
            <?php if (!$hasScheduleBatch): ?>
            <option value="">暂无可排期的草稿批次（先生成文章并保留草稿）</option>
            <?php endif; ?>
            <?php foreach ($batches as $b): ?>
              <?php if ((int) $b['items_draft'] > 0): ?>
              <option value="<?= (int) $b['id'] ?>">#<?= (int) $b['id'] ?> · <?= e($b['name']) ?>（草稿 <?= (int) $b['items_draft'] ?>）</option>
              <?php endif; ?>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-item" style="margin:0">
          <label>首次发布时间</label>
          <input type="datetime-local" name="start_at" id="scheduleStart" value="<?= e(date('Y-m-d\TH:i', time() + 3600)) ?>">
        </div>
        <div class="form-item" style="margin:0">
          <label>间隔（分钟）</label>
          <input type="number" name="interval_minutes" id="scheduleInterval" value="1440" min="5" max="10080">
          <div class="ai-upload-tip" id="intervalHint">1440 分钟 = 1 天</div>
        </div>
        <div class="form-item" style="margin:0">
          <label>每次发几篇</label>
          <input type="number" name="per_run" value="1" min="1" max="10">
        </div>
        <button class="btn btn-primary" type="submit" <?= $hasScheduleBatch ? '' : 'disabled' ?>>创建计划</button>
      </form>
      <div class="form-actions" style="margin-top:12px">
        <button class="btn" type="button" id="scheduleRunBtn">立即补跑到期计划</button>
        <span class="ai-badge" id="scheduleBadge">等待操作</span>
      </div>
      <div class="ai-warn" style="margin-top:14px">
        <b>定时任务说明</b><br>
        计划不会自动凭空运行：打开后台时会补跑一次到期计划；生产环境建议把下面的 Cron URL 加到宝塔计划任务，每 5-10 分钟访问一次。所有计划只发布本批次中的草稿，发布前仍可通过文章管理逐篇修改。
      </div>
      <div class="ai-cron" id="cronUrl"><?= e($cronUrl) ?></div>
      <div class="ai-upload-tip">这个 URL 带访问令牌，只用于服务器 Cron，不要发到公开页面。需要更换令牌时，可在数据库 <span class="ai-mono">tp_plugin.config</span> 里清空 <span class="ai-mono">schedule_token</span>，后台会自动重建。</div>
    </div>
  </div>

  <div class="card" style="margin-top:16px">
    <div class="card-head"><span>发布计划</span><span style="font-size:12px;color:#8a949e"><?= count($schedules) ?> 个</span></div>
    <div class="card-body" style="padding:0;overflow:auto">
      <?php if (!$schedules): ?>
      <div style="padding:18px;color:#8a949e;font-size:13px">还没有发布计划。先选一个有草稿的批次，再设置首次时间与间隔。</div>
      <?php else: ?>
      <table class="ai-batch-table">
        <thead><tr><th>批次</th><th>节奏</th><th>下次发布</th><th>已发</th><th>状态</th><th>操作</th></tr></thead>
        <tbody>
        <?php foreach ($schedules as $s): ?>
          <tr>
            <td><div class="ai-batch-title">#<?= (int) $s['batch_id'] ?> · <?= e($s['batch_name']) ?></div><div class="ai-batch-sub">计划 #<?= (int) $s['id'] ?> · 剩余草稿 <?= (int) $s['pending_drafts'] ?></div></td>
            <td>每 <?= e($s['interval_text']) ?> 发 <?= (int) $s['per_run'] ?> 篇</td>
            <td class="ai-mono"><?= e($s['next_run_at']) ?><div class="ai-batch-sub">上次：<?= e($s['last_run_at'] ?: '尚未运行') ?></div></td>
            <td><?= (int) $s['run_count'] ?> 篇</td>
            <td><span class="ai-chip <?= (int) $s['enabled'] === 1 ? 'ok' : 'err' ?>"><?= (int) $s['enabled'] === 1 ? '运行中' : '已暂停' ?></span></td>
            <td>
              <button class="ai-mini-btn" type="button" data-schedule-toggle="<?= (int) $s['id'] ?>" data-enabled="<?= (int) $s['enabled'] === 1 ? '0' : '1' ?>"><?= (int) $s['enabled'] === 1 ? '暂停' : '启用' ?></button>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 模型设置 -->
<section class="ai-panel" id="panel-settings">
  <div class="ai-grid">
    <div class="card">
      <div class="card-head"><span>模型服务</span><span style="font-size:12px;color:#8a949e">密钥只保存在服务端</span></div>
      <div class="card-body">
        <form method="post" action="/admin/plugin/ai/config" class="ai-settings-form">
          <div class="form-row">
            <div class="form-item">
              <label>服务类型</label>
              <select name="provider">
                <option value="ollama" <?= $cfg['provider'] === 'ollama' ? 'selected' : '' ?>>本机 / 内网 Ollama</option>
                <option value="openai" <?= $cfg['provider'] === 'openai' ? 'selected' : '' ?>>OpenAI 兼容 API</option>
              </select>
            </div>
            <div class="form-item">
              <label>模型名称</label>
              <input type="text" name="model" value="<?= e($cfg['model']) ?>" placeholder="qwen2.5:7b / gpt-4o-mini">
            </div>
          </div>
          <div class="form-row">
            <div class="form-item">
              <label>接口地址</label>
              <input type="text" name="base_url" value="<?= e($cfg['base_url']) ?>" placeholder="http://127.0.0.1:11434 或 https://api.deepseek.com">
            </div>
            <div class="form-item">
              <label>接口路径（留空自动判断）</label>
              <input type="text" name="api_path" value="<?= e($cfg['api_path']) ?>" placeholder="/api/chat 或 /v1/chat/completions">
            </div>
          </div>
          <div class="form-row">
            <div class="form-item">
              <label>API Key</label>
              <input type="password" name="api_key" value="" placeholder="<?= e($cfg['api_key_hint'] ?: 'Ollama 可留空') ?>" autocomplete="new-password">
            </div>
            <div class="form-item">
              <label>清空已保存的 Key</label>
              <select name="__clear_key"><option value="0">不清理</option><option value="1">清空</option></select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-item">
              <label>超时（秒）</label>
              <input type="number" name="timeout" value="<?= e($cfg['timeout']) ?>" min="5" max="600">
            </div>
            <div class="form-item">
              <label>默认温度</label>
              <input type="number" step="0.1" name="temperature" value="<?= e($cfg['temperature']) ?>" min="0" max="2">
            </div>
            <div class="form-item">
              <label>最大输出</label>
              <input type="number" name="max_tokens" value="<?= e($cfg['max_tokens']) ?>" min="128" max="8192">
            </div>
          </div>
          <div class="form-item">
            <label>系统提示词</label>
            <textarea name="system_prompt" style="min-height:90px"><?= e($cfg['system_prompt']) ?></textarea>
          </div>
          <div class="form-item">
            <label>知识库栏目过滤（逗号分隔栏目 ID，空表示全部）</label>
            <input type="text" name="kb_categories" value="<?= e($cfg['kb_categories']) ?>" placeholder="1,2,5">
          </div>
          <div class="form-row">
            <div class="form-item">
              <label>知识库检索</label>
              <select name="kb_enabled"><option value="1" <?= $cfg['kb_enabled'] === '1' ? 'selected' : '' ?>>开启</option><option value="0" <?= $cfg['kb_enabled'] === '0' ? 'selected' : '' ?>>关闭</option></select>
            </div>
            <div class="form-item">
              <label>每次片段数</label>
              <input type="number" name="kb_limit" value="<?= e($cfg['kb_limit']) ?>" min="1" max="12">
            </div>
            <div class="form-item">
              <label>写作时注入资料</label>
              <select name="kb_write"><option value="0" <?= $cfg['kb_write'] === '0' ? 'selected' : '' ?>>关闭（推荐，防串题）</option><option value="1" <?= $cfg['kb_write'] === '1' ? 'selected' : '' ?>>开启</option></select>
            </div>
            <div class="form-item">
              <label>前台 /ai 入口</label>
              <select name="front_enabled"><option value="1" <?= $cfg['front_enabled'] === '1' ? 'selected' : '' ?>>开启</option><option value="0" <?= $cfg['front_enabled'] === '0' ? 'selected' : '' ?>>关闭</option></select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-item">
              <label>每 IP 每小时次数</label>
              <input type="number" name="rate_limit" value="<?= e($cfg['rate_limit']) ?>" min="0" max="200">
            </div>
            <div class="form-item">
              <label>调用日志</label>
              <select name="log_enabled"><option value="1" <?= $cfg['log_enabled'] === '1' ? 'selected' : '' ?>>记录</option><option value="0" <?= $cfg['log_enabled'] === '0' ? 'selected' : '' ?>>不记录</option></select>
            </div>
            <div class="form-item">
              <label>后台补跑发布计划</label>
              <select name="schedule_auto"><option value="1" <?= ($cfg['schedule_auto'] ?? '1') === '1' ? 'selected' : '' ?>>开启（打开后台时补跑）</option><option value="0" <?= ($cfg['schedule_auto'] ?? '1') === '0' ? 'selected' : '' ?>>关闭（只用 Cron）</option></select>
            </div>
          </div>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit">保存设置</button>
            <button class="btn" id="testBtn" type="button">测试模型连接</button>
            <span class="ai-badge" id="testBadge">未测试</span>
          </div>
          <div class="ai-tip" id="testResult" style="margin-top:12px;display:none"></div>
        </form>
      </div>
    </div>
    <aside>
      <div class="card">
        <div class="card-head"><span>常见配置</span></div>
        <div class="card-body ai-tip">
          <b>本机 Ollama</b><br>
          <span class="ai-mono">http://127.0.0.1:11434</span><br>
          路径留空，自动走 <span class="ai-mono">/api/chat</span>。<br><br>
          <b>DeepSeek</b><br>
          <span class="ai-mono">https://api.deepseek.com</span><br>
          自动补 <span class="ai-mono">/v1/chat/completions</span>。<br><br>
          <b>通义 / 智谱 / Moonshot</b><br>
          地址填到 <span class="ai-mono">/v1</span> 或完整 <span class="ai-mono">/chat/completions</span>，都能识别。
        </div>
      </div>
    </aside>
  </div>
</section>

<!-- 知识库 -->
<section class="ai-panel" id="panel-kb">
  <div class="card">
    <div class="card-head"><span>站内知识库索引</span><span class="ai-badge"><?= (int) ($kb['sources'] ?? 0) ?> 篇 / <?= (int) ($kb['chunks'] ?? 0) ?> 段</span></div>
    <div class="card-body">
      <div class="ai-tip">
        索引来源：已发布单页（<?= (int) ($kb['pages'] ?? 0) ?> 段）与已发布文章（<?= (int) ($kb['articles'] ?? 0) ?> 段）。<br>
        文章入库、栏目修改后索引会自动失效；也可以手动重建。当前未接向量库，按关键词 2 字滑窗检索，适合中小站点。
      </div>
      <div class="ai-actions">
        <button class="btn btn-primary" id="rebuildBtn" type="button">立即重建索引</button>
        <span class="ai-badge" id="kbBadge"><?= !empty($kb['built_at']) ? '索引时间 ' . e(date('Y-m-d H:i', (int) $kb['built_at'])) : '尚未索引' ?></span>
      </div>
      <div style="margin-top:16px" class="ai-tip">
        前台入口：<a href="/ai" target="_blank"><b>/ai</b></a>　接口：<span class="ai-mono">POST /ai/ask</span>（前台仅问答，不开放写稿）<br>
        如需把知识库限定在“产品中心”和“服务支持”，在模型设置里填栏目 ID：<b>1,6</b>。
      </div>
    </div>
  </div>
</section>

<!-- 日志 -->
<section class="ai-panel" id="panel-logs">
  <div class="card">
    <div class="card-head"><span>最近 20 次 AI 调用</span><span style="font-size:12px;color:#8a949e">日志可在模型设置里关闭</span></div>
    <div class="card-body" style="padding:0">
      <?php if (!$logs): ?>
      <div style="padding:18px;color:#8a949e;font-size:13px">暂无日志。启用插件并调用一次模型后会出现在这里。</div>
      <?php else: ?>
      <table class="table">
        <thead><tr><th>时间</th><th>类型</th><th>模型</th><th>状态</th><th>耗时</th><th>提示 / 错误</th></tr></thead>
        <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td class="ai-log"><?= e($log['create_time'] ?? '') ?></td>
            <td class="ai-log"><?= e($log['kind'] ?? '') ?></td>
            <td class="ai-log ai-mono"><?= e($log['model'] ?? '') ?></td>
            <td><?= ($log['status'] ?? '') === 'ok' ? '<span class="ai-badge ok">成功</span>' : '<span class="ai-badge err">失败</span>' ?></td>
            <td class="ai-log">—</td>
            <td class="ai-log"><?= e(mb_substr(($log['error'] ?? '') !== '' ? $log['error'] : ($log['prompt'] ?? ''), 0, 120)) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  function setBadge(el, text, cls) {
    el.textContent = text;
    el.className = 'ai-badge' + (cls ? ' ' + cls : '');
  }
  document.querySelectorAll('.ai-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.ai-tab').forEach(function (t) { t.classList.remove('on'); });
      document.querySelectorAll('.ai-panel').forEach(function (p) { p.classList.remove('on'); });
      tab.classList.add('on');
      $('panel-' + tab.getAttribute('data-panel')).classList.add('on');
      try { localStorage.setItem('ai_tab', tab.getAttribute('data-panel')); } catch (e) {}
    });
  });
  try {
    var savedTab = localStorage.getItem('ai_tab');
    var savedBtn = savedTab ? document.querySelector('.ai-tab[data-panel="' + savedTab + '"]') : null;
    if (savedBtn) { savedBtn.click(); }
  } catch (e) {}

  var actionSel = $('actionSel');
  function syncAction() {
    var v = actionSel.value;
    $('fields-article').style.display = v === 'article' ? '' : 'none';
    $('fields-product').style.display = v === 'product' ? '' : 'none';
    $('fields-polish').style.display = v === 'polish' ? '' : 'none';
  }
  actionSel.addEventListener('change', syncAction);
  syncAction();

  var contentEditor = document.querySelector('textarea[name="pContent"]');
  function setContent(html) {
    html = html || '';
    if (window.ModeraEditor && window.ModeraEditor.instances && window.ModeraEditor.instances.pContent) {
      window.ModeraEditor.instances.pContent.set(html);
      return;
    }
    if (contentEditor) { contentEditor.value = html; }
  }
  function getContent() {
    if (window.ModeraEditor && window.ModeraEditor.instances && window.ModeraEditor.instances.pContent) {
      return window.ModeraEditor.instances.pContent.get();
    }
    return contentEditor ? contentEditor.value : '';
  }

  var result = $('resultCard');
  function fillPreview(d, saved) {
    $('pTitle').value = d.title || '';
    $('pSummary').value = d.summary || '';
    setContent(d.content_html || '');
    $('pSeoTitle').value = d.seo_title || '';
    $('pSeoKeywords').value = d.seo_keywords || '';
    $('pSeoDesc').value = d.seo_description || '';
    $('pId').value = d.article_id || 0;
    if (d.category_id) { $('pCat').value = String(d.category_id); }
    result.classList.add('on');
    if (saved) {
      setBadge($('saveBadge'), '已入库 #' + saved.id, 'ok');
      $('saveBadge').innerHTML = '已入库 #' + saved.id + ' <a href="' + saved.url + '" target="_blank">编辑</a> · <a href="' + saved.view + '" target="_blank">查看</a>';
    } else {
      setBadge($('saveBadge'), '未入库');
    }
  }

  var genForm = $('genForm');
  var sourceInfo = $('sourceInfo');
  var sourceFile = $('sourceFile');
  function showSource(source) {
    if (!source) {
      sourceInfo.classList.remove('on');
      sourceInfo.textContent = '';
      return;
    }
    var msg = '已读取：' + (source.name || '资料') + ' · ' + (source.ext || '').toUpperCase()
      + ' · 提取 ' + (source.chars || 0) + ' 字';
    if (source.truncated) {
      msg += '（超出上下文，已截取前 ' + (source.used_chars || 12000) + ' 字）';
    }
    sourceInfo.textContent = msg;
    sourceInfo.classList.add('on');
  }
  if (sourceFile) {
    sourceFile.addEventListener('change', function () {
      var f = sourceFile.files && sourceFile.files[0];
      if (!f) { showSource(null); return; }
      sourceInfo.textContent = '已选择：' + f.name + '（' + Math.round(f.size / 1024) + ' KB），生成时读取';
      sourceInfo.classList.add('on');
    });
  }
  var genBtns = genForm.querySelectorAll('button[type="submit"]');
  genForm.addEventListener('submit', function (e) {
    e.preventDefault();
    var save = e.submitter ? e.submitter.getAttribute('data-save') : '0';
    var fd = new FormData(genForm);
    fd.set('save', save);
    // 产品/润色表单里有重复的 tone，这里统一成后端字段
    var toneEl = actionSel.value === 'product' ? $('toneProduct') : $('toneArticle');
    fd.set('tone', toneEl ? toneEl.value : '专业可信');
    if (actionSel.value !== 'article') {
      fd.delete('keywords');
    }
    fd.set('keywords', actionSel.value === 'product' ? (fd.get('keywords_product') || '') : (fd.get('keywords') || ''));

    genBtns.forEach(function (b) { b.disabled = true; });
    setBadge($('genBadge'), '生成中…');
    fetch('/admin/plugin/ai/generate', { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.code !== 0) {
          showSource(res.source);
          setBadge($('genBadge'), res.msg || '生成失败', 'err');
          if (res.draft) fillPreview(res.draft, null);
          return;
        }
        showSource(res.source);
        setBadge($('genBadge'), (res.msg || '完成') + ' · ' + (res.latency || 0) + 's', 'ok');
        fillPreview(res.draft, res.saved);
      })
      .catch(function (err) { setBadge($('genBadge'), err.message || '请求失败', 'err'); })
      .finally(function () { genBtns.forEach(function (b) { b.disabled = false; }); });
  });

  $('saveDraftBtn').addEventListener('click', function () {
    var btn = $('saveDraftBtn');
    btn.disabled = true;
    var body = new URLSearchParams();
    body.set('article_id', $('pId').value || '0');
    body.set('category_id', $('pCat').value || '0');
    body.set('title', $('pTitle').value);
    body.set('summary', $('pSummary').value);
    body.set('content', getContent());
    body.set('seo_title', $('pSeoTitle').value);
    body.set('seo_keywords', $('pSeoKeywords').value);
    body.set('seo_description', $('pSeoDesc').value);
    body.set('status', $('pStatus').value || '1');
    fetch('/admin/plugin/ai/save', { method: 'POST', body: body })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.code !== 0) { setBadge($('saveBadge'), res.msg || '入库失败', 'err'); return; }
        setBadge($('saveBadge'), res.msg, 'ok');
        $('saveBadge').innerHTML = res.msg + ' <a href="' + res.url + '" target="_blank">编辑</a> · <a href="' + res.view + '" target="_blank">查看</a>';
      })
      .catch(function (err) { setBadge($('saveBadge'), err.message || '请求失败', 'err'); })
      .finally(function () { btn.disabled = false; });
  });

  $('testBtn').addEventListener('click', function () {
    var btn = $('testBtn');
    btn.disabled = true;
    setBadge($('testBadge'), '测试中…');
    $('testResult').style.display = 'none';
    fetch('/admin/plugin/ai/test', { method: 'POST', body: new URLSearchParams() })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        setBadge($('testBadge'), res.code === 0 ? '连接成功' : '连接失败', res.code === 0 ? 'ok' : 'err');
        $('testResult').style.display = 'block';
        $('testResult').textContent = (res.msg || '') + (res.endpoint ? '\n接口：' + res.endpoint + '\n模型：' + res.model + ' · HTTP ' + res.http + ' · ' + res.latency + 's' : '');
      })
      .catch(function (err) { setBadge($('testBadge'), err.message || '请求失败', 'err'); })
      .finally(function () { btn.disabled = false; });
  });

  $('rebuildBtn').addEventListener('click', function () {
    var btn = $('rebuildBtn');
    btn.disabled = true;
    setBadge($('kbBadge'), '重建中…');
    fetch('/admin/plugin/ai/kb-rebuild', { method: 'POST', body: new URLSearchParams() })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.code !== 0) { setBadge($('kbBadge'), res.msg || '失败', 'err'); return; }
        var s = res.stats || {};
        setBadge($('kbBadge'), '已重建：' + (s.sources || 0) + ' 篇 / ' + (s.chunks || 0) + ' 段', 'ok');
      })
      .catch(function (err) { setBadge($('kbBadge'), err.message || '请求失败', 'err'); })
      .finally(function () { btn.disabled = false; });
  });
})();

(function () {
  var $ = function (id) { return document.getElementById(id); };
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
    });
  }
  function setBadge(el, text, cls) {
    if (!el) { return; }
    el.textContent = text;
    el.className = 'ai-badge' + (cls ? ' ' + cls : '');
  }
  var statusText = { pending: '待生成', generating: '生成中', draft: '草稿', published: '已发布', failed: '失败' };
  var statusCls = { pending: 'warn', generating: 'blue', draft: 'blue', published: 'ok', failed: 'err' };

  function renderBatch(batch, items) {
    if (!$('batchRunCard') || !batch) { return; }
    $('batchRunCard').classList.add('on');
    $('batchRunTitle').textContent = '批次 #' + batch.id + ' · ' + (batch.name || '未命名批次');
    var done = Number(batch.generated || 0) + Number(batch.failed || 0);
    var pct = Number(batch.total || 0) > 0 ? Math.round(done / Number(batch.total) * 100) : 0;
    $('batchProgressBar').style.width = Math.max(0, Math.min(100, pct)) + '%';
    $('batchRunMeta').textContent = '来源：' + (batch.source_name || '—') + ' · ' + (batch.source_chars || 0) + ' 字 · 已生成 ' + (batch.generated || 0) + '/' + (batch.total || 0) + (Number(batch.failed || 0) > 0 ? ' · 失败 ' + batch.failed : '');
    setBadge($('batchRunBadge'), (statusText[batch.status] || batch.status) + ' · ' + pct + '%', statusCls[batch.status] || '');

    var html = '';
    (items || []).forEach(function (it) {
      var st = it.status || 'pending';
      var thin = Number(it.chars || 0) > 0 && Number(it.chars) < 400;
      html += '<div class="ai-batch-row">'
        + '<div class="no">' + String(it.seq || 0).padStart(2, '0') + '</div>'
        + '<div><div class="title">' + esc(it.title || ('待写：' + it.angle)) + '</div>'
        + '<div class="meta">角度：' + esc(it.angle || '—') + ' · 正文 ' + (it.chars || 0) + ' 字'
        + (it.article_id ? ' · 文章 #' + it.article_id : '') + '</div>'
        + (it.error ? '<div class="meta" style="color:#a12318">' + esc(it.error) + '</div>' : '')
        + '</div>'
        + '<div class="ops">'
        + '<span class="ai-chip ' + (statusCls[st] || '') + '">' + (statusText[st] || st) + '</span>'
        + (thin ? ' <span class="ai-chip warn">内容偏薄</span>' : '')
        + (it.edit_url ? ' <a class="ai-mini-btn" href="' + it.edit_url + '" target="_blank">编辑</a>' : '')
        + (it.view_url ? ' <a class="ai-mini-btn" href="' + it.view_url + '" target="_blank">查看</a>' : '')
        + '</div></div>';
    });
    $('batchRunList').innerHTML = html || '<div style="padding:12px;color:#8a949e;font-size:12px">这个批次还没有文章。</div>';
  }

  function addScheduleOption(batch) {
    var sel = $('scheduleBatch');
    if (!sel || Number(batch.items_draft || 0) <= 0) { return; }
    for (var i = 0; i < sel.options.length; i++) {
      if (sel.options[i].value === String(batch.id)) { return; }
    }
    var opt = document.createElement('option');
    opt.value = String(batch.id);
    opt.textContent = '#' + batch.id + ' · ' + (batch.name || '未命名批次') + '（草稿 ' + batch.items_draft + '）';
    sel.insertBefore(opt, sel.firstChild);
  }

  function runBatch(id) {
    if (window.__aiBatchRunning) { return; }
    window.__aiBatchRunning = true;
    window.__aiBatchStop = false;
    $('batchStopBtn').style.display = '';
    $('batchStartBtn').disabled = true;
    setBadge($('batchBadge'), '生成中…');

    function step() {
      if (window.__aiBatchStop) {
        window.__aiBatchRunning = false;
        $('batchStopBtn').style.display = 'none';
        $('batchStartBtn').disabled = false;
        setBadge($('batchBadge'), '已停止，可稍后继续生成', 'warn');
        return;
      }
      fetch('/admin/plugin/ai/batch-next', { method: 'POST', body: new URLSearchParams({ batch_id: String(id) }) })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.code !== 0) {
            window.__aiBatchRunning = false;
            $('batchStopBtn').style.display = 'none';
            $('batchStartBtn').disabled = false;
            setBadge($('batchBadge'), res.msg || '生成失败', 'err');
            return;
          }
          renderBatch(res.batch, res.items);
          addScheduleOption(res.batch);
          if (window.__aiBatchStop) { setTimeout(step, 50); return; }
          if (res.done) {
            window.__aiBatchRunning = false;
            $('batchStopBtn').style.display = 'none';
            $('batchStartBtn').disabled = false;
            setBadge($('batchBadge'), '本批次生成完毕', 'ok');
            return;
          }
          setTimeout(step, 250);
        })
        .catch(function (err) {
          window.__aiBatchRunning = false;
          $('batchStopBtn').style.display = 'none';
          $('batchStartBtn').disabled = false;
          setBadge($('batchBadge'), err.message || '请求失败', 'err');
        });
    }
    step();
  }

  var batchForm = $('batchForm');
  if (batchForm) {
    batchForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var file = $('batchSourceFile').files && $('batchSourceFile').files[0];
      var text = ($('batchSourceText').value || '').trim();
      if (!file && !text) {
        setBadge($('batchBadge'), '请上传资料或粘贴正文', 'err');
        return;
      }
      var count = Number($('batchCount').value || 0);
      if (count > 8 && !confirm('同一份资料拆 ' + count + ' 篇很容易出现重复和空洞内容。确定继续吗？')) {
        return;
      }
      var fd = new FormData(batchForm);
      $('batchStartBtn').disabled = true;
      setBadge($('batchBadge'), '正在创建批次…');
      fetch('/admin/plugin/ai/batch-create', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.code !== 0) {
            $('batchStartBtn').disabled = false;
            setBadge($('batchBadge'), res.msg || '创建失败', 'err');
            return;
          }
          renderBatch(res.batch, res.items);
          setBadge($('batchBadge'), '批次已创建，开始逐篇生成…');
          if (Number(res.batch.total || 0) > 0) { runBatch(Number(res.batch.id)); }
        })
        .catch(function (err) {
          $('batchStartBtn').disabled = false;
          setBadge($('batchBadge'), err.message || '请求失败', 'err');
        });
    });
  }
  if ($('batchStopBtn')) {
    $('batchStopBtn').addEventListener('click', function () {
      window.__aiBatchStop = true;
      setBadge($('batchBadge'), '正在停止，等当前这篇完成…', 'warn');
    });
  }

  document.querySelectorAll('[data-batch-view]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      fetch('/admin/plugin/ai/batch-detail', { method: 'POST', body: new URLSearchParams({ batch_id: btn.getAttribute('data-batch-view') }) })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.code !== 0) { setBadge($('batchBadge'), res.msg || '读取失败', 'err'); return; }
          renderBatch(res.batch, res.items);
          $('batchRunCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
        })
        .catch(function (err) { setBadge($('batchBadge'), err.message || '请求失败', 'err'); });
    });
  });
  document.querySelectorAll('[data-batch-run]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = Number(btn.getAttribute('data-batch-run'));
      btn.disabled = true;
      runBatch(id);
    });
  });
  document.querySelectorAll('[data-batch-plan]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var tab = document.querySelector('.ai-tab[data-panel="schedule"]');
      if (tab) { tab.click(); }
      setTimeout(function () {
        if ($('scheduleBatch')) { $('scheduleBatch').value = btn.getAttribute('data-batch-plan'); }
        if ($('panel-schedule')) { $('panel-schedule').scrollIntoView({ behavior: 'smooth', block: 'start' }); }
      }, 60);
    });
  });

  if ($('scheduleInterval')) {
    function intervalHint() {
      var n = Number($('scheduleInterval').value || 0);
      var text = n + ' 分钟';
      if (n >= 1440 && n % 1440 === 0) { text = (n / 1440) + ' 天'; }
      else if (n >= 60 && n % 60 === 0) { text = (n / 60) + ' 小时'; }
      $('intervalHint').textContent = n + ' 分钟 = ' + text;
    }
    $('scheduleInterval').addEventListener('input', intervalHint);
    intervalHint();
  }

  var scheduleForm = $('scheduleForm');
  if (scheduleForm) {
    scheduleForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(scheduleForm);
      setBadge($('scheduleBadge'), '创建中…');
      fetch('/admin/plugin/ai/schedule-create', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.code !== 0) { setBadge($('scheduleBadge'), res.msg || '创建失败', 'err'); return; }
          setBadge($('scheduleBadge'), res.msg + '，按 Ctrl+F5 刷新列表', 'ok');
        })
        .catch(function (err) { setBadge($('scheduleBadge'), err.message || '请求失败', 'err'); });
    });
  }

  document.querySelectorAll('[data-schedule-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.disabled = true;
      fetch('/admin/plugin/ai/schedule-toggle', { method: 'POST', body: new URLSearchParams({
        id: btn.getAttribute('data-schedule-toggle'),
        enabled: btn.getAttribute('data-enabled')
      }) })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          setBadge($('scheduleBadge'), res.msg || (res.code === 0 ? '已更新' : '更新失败'), res.code === 0 ? 'ok' : 'err');
          if (res.code === 0) { setTimeout(function () { location.reload(); }, 350); } else { btn.disabled = false; }
        })
        .catch(function (err) { btn.disabled = false; setBadge($('scheduleBadge'), err.message || '请求失败', 'err'); });
    });
  });

  if ($('scheduleRunBtn')) {
    $('scheduleRunBtn').addEventListener('click', function () {
      var btn = $('scheduleRunBtn');
      btn.disabled = true;
      setBadge($('scheduleBadge'), '运行中…');
      fetch('/admin/plugin/ai/schedule-run', { method: 'POST', body: new URLSearchParams() })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          setBadge($('scheduleBadge'), res.msg || (res.code === 0 ? '处理完成' : '处理失败'), res.code === 0 ? 'ok' : 'err');
        })
        .catch(function (err) { setBadge($('scheduleBadge'), err.message || '请求失败', 'err'); })
        .finally(function () { btn.disabled = false; });
    });
  }
})();
</script>

<?php include root_path() . 'app/view/admin/_footer.php'; ?>
