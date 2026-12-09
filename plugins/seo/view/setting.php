<?php $pageTitle = $pageTitle ?? 'SEO 设置'; include __DIR__ . '/../../../app/view/admin/_header.php'; ?>
<?php include __DIR__ . '/_style.php'; ?>
<?php $on = static fn (string $k): bool => (string) ($cfg[$k] ?? '0') === '1'; ?>

<form method="post" action="/admin/plugin/seo/setting/save">
<div class="seo-sec">
  <div class="card">
    <div class="card-head"><span>基础</span><span class="muted" style="font-weight:400;font-size:12px">留空就按主题自己的内容自动生成</span></div>
    <div class="card-body">
      <div class="form-row">
        <div class="form-item">
          <label>总开关</label>
          <select name="enabled">
            <option value="1" <?= $on('enabled') ? 'selected' : '' ?>>开启 SEO 优化</option>
            <option value="0" <?= !$on('enabled') ? 'selected' : '' ?>>关闭（只保留后台）</option>
          </select>
          <div class="seo-hint">关闭后前台 head 交回主题自己输出</div>
        </div>
        <div class="form-item">
          <label>站点地址（canonical / sitemap 用）</label>
          <input type="text" name="site_url" value="<?= e($cfg['site_url']) ?>" placeholder="https://www.example.com">
          <div class="seo-hint">不填就自动用当前访问的域名，绑了多域名建议手动填主域名</div>
        </div>
        <div class="form-item">
          <label>标题分隔符</label>
          <input type="text" name="title_sep" value="<?= e($cfg['title_sep']) ?>" placeholder=" - ">
        </div>
      </div>

      <div class="form-row">
        <div class="form-item">
          <label>首页标题</label>
          <input type="text" name="home_title" value="<?= e($cfg['home_title']) ?>" placeholder="留空用站点名称">
        </div>
        <div class="form-item">
          <label>首页描述</label>
          <input type="text" name="home_desc" value="<?= e($cfg['home_desc']) ?>" placeholder="留空用站点简介">
        </div>
        <div class="form-item">
          <label>首页关键词</label>
          <input type="text" name="home_kw" value="<?= e($cfg['home_kw']) ?>" placeholder="留空用站点关键词">
        </div>
      </div>

      <div class="form-row">
        <div class="form-item">
          <label>正文图 alt 前缀（可选）</label>
          <input type="text" name="alt_prefix" value="<?= e($cfg['alt_prefix']) ?>" placeholder="比如「站点名 ·」">
          <div class="seo-hint">只给文章正文图补 alt，加在前缀前面；logo、导航、页脚、侧栏图不处理</div>
        </div>
        <div class="form-item">
          <label>相关阅读条数</label>
          <input type="number" name="related_num" min="3" max="12" value="<?= (int) $cfg['related_num'] ?>">
        </div>
        <div class="form-item">
          <label>每篇最多自动内链</label>
          <input type="number" name="kw_max" min="1" max="8" value="<?= (int) $cfg['kw_max'] ?>">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="seo-sec">
  <div class="card">
    <div class="card-head"><span>开关</span><span class="muted" style="font-weight:400;font-size:12px">下面这些都能单独关</span></div>
    <div class="card-body">
      <div class="form-row">
        <label class="seo-switch"><input type="checkbox" name="canonical" <?= $on('canonical') ? 'checked' : '' ?>> canonical 规范地址</label>
        <label class="seo-switch"><input type="checkbox" name="robots_meta" <?= $on('robots_meta') ? 'checked' : '' ?>> robots meta</label>
        <label class="seo-switch"><input type="checkbox" name="noindex_search" <?= $on('noindex_search') ? 'checked' : '' ?>> 搜索页 noindex</label>
        <label class="seo-switch"><input type="checkbox" name="noindex_paged" <?= $on('noindex_paged') ? 'checked' : '' ?>> 列表翻页 noindex</label>
        <label class="seo-switch"><input type="checkbox" name="og" <?= $on('og') ? 'checked' : '' ?>> Open Graph / Twitter</label>
        <label class="seo-switch"><input type="checkbox" name="jsonld" <?= $on('jsonld') ? 'checked' : '' ?>> JSON-LD 结构化数据</label>
        <label class="seo-switch"><input type="checkbox" name="breadcrumb" <?= $on('breadcrumb') ? 'checked' : '' ?>> 面包屑</label>
        <label class="seo-switch"><input type="checkbox" name="alt_fill" <?= $on('alt_fill') ? 'checked' : '' ?>> 文章正文图片 alt 自动补全</label>
        <label class="seo-switch"><input type="checkbox" name="lazy" <?= $on('lazy') ? 'checked' : '' ?>> 图片懒加载</label>
        <label class="seo-switch"><input type="checkbox" name="related" <?= $on('related') ? 'checked' : '' ?>> 正文相关阅读</label>
        <label class="seo-switch"><input type="checkbox" name="kw_link" <?= $on('kw_link') ? 'checked' : '' ?>> 关键词自动内链</label>
      </div>
      <div class="seo-hint" style="margin-top:10px">面包屑会插在 <code>&lt;/header&gt;</code> 之后；主题头部结构特殊没插上时，结构化数据里的 BreadcrumbList 仍然有效。</div>
    </div>
  </div>
</div>

<div class="seo-sec">
  <div class="card">
    <div class="card-head"><span>站点地图与 robots</span><span class="muted" style="font-weight:400;font-size:12px">全部动态生成，文章更新自动反映</span></div>
    <div class="card-body">
      <div class="form-row">
        <label class="seo-switch"><input type="checkbox" name="sitemap" <?= $on('sitemap') ? 'checked' : '' ?>> 启用 /sitemap.xml</label>
        <label class="seo-switch"><input type="checkbox" name="sitemap_images" <?= $on('sitemap_images') ? 'checked' : '' ?>> 输出图片 sitemap</label>
        <label class="seo-switch"><input type="checkbox" name="sitemap_html" <?= $on('sitemap_html') ? 'checked' : '' ?>> 启用 /sitemap 页面</label>
        <label class="seo-switch"><input type="checkbox" name="sitemap_page" <?= $on('sitemap_page') ? 'checked' : '' ?>> sitemap 页可被收录</label>
        <label class="seo-switch"><input type="checkbox" name="robots" <?= $on('robots') ? 'checked' : '' ?>> 接管 /robots.txt</label>
      </div>
      <div class="form-row" style="margin-top:14px">
        <div class="form-item">
          <label>每片 URL 数</label>
          <input type="number" name="sitemap_size" min="200" max="10000" value="<?= (int) $cfg['sitemap_size'] ?>">
          <div class="seo-hint">默认 2000，站点地图协议单文件上限 5 万条</div>
        </div>
      </div>
      <div class="form-item">
        <label>robots.txt 内容</label>
        <textarea name="robots_text" rows="8" style="width:100%;font-family:Consolas,Menlo,monospace;font-size:12px"
          placeholder="留空用默认规则；可用 {sitemap} 占位站点地图地址"><?= e($cfg['robots_text']) ?></textarea>
        <div class="seo-hint">支持占位符 {sitemap}（站点地图地址）、{site}（站点地址）、{host}（域名）；没写 Sitemap 行时插件自动补上</div>
      </div>
    </div>
  </div>
</div>

<div class="seo-sec">
  <div class="card">
    <div class="card-head"><span>主动推送</span><span class="muted" style="font-weight:400;font-size:12px">百度普通收录 + IndexNow（Bing / Yandex）</span></div>
    <div class="card-body">
      <div class="form-row">
        <div class="form-item">
          <label>百度推送 token</label>
          <input type="text" name="baidu_token" value="<?= e($cfg['baidu_token']) ?>" placeholder="在百度搜索资源平台 → 普通收录 → API 提交里拿">
        </div>
        <div class="form-item">
          <label>百度验证站点（域名）</label>
          <input type="text" name="baidu_site" value="<?= e($cfg['baidu_site']) ?>" placeholder="www.example.com">
          <div class="seo-hint">要和搜索资源平台里绑定的站点完全一致，不带 http://</div>
        </div>
        <div class="form-item">
          <label>单批上限（每批最多提交几条，建议 10）</label>
          <input type="number" name="baidu_daily" min="1" max="5000" value="<?= (int) $cfg['baidu_daily'] ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-item">
          <label>IndexNow key</label>
          <input type="text" name="indexnow_key" value="<?= e($cfg['indexnow_key']) ?>" placeholder="留空自动生成">
          <div class="seo-hint">
            key 文件地址：<span class="seo-code" style="display:inline-block;padding:2px 6px"><?= e($base ?? '') ?>/<?= e($cfg['indexnow_key']) ?>.txt</span>
          </div>
        </div>
        <div class="form-item">
          <label>定时推送密钥（cron_key）</label>
          <input type="text" name="cron_key" value="<?= e($cfg['cron_key']) ?>" placeholder="留空自动生成">
          <div class="seo-hint">宝塔计划任务里请求：<span class="seo-code" style="display:inline-block;padding:2px 6px">/seo/push?key=<?= e($cfg['cron_key']) ?>&amp;n=20</span></div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-item">
          <label>百度验证码（baidu_verify_xxx.html 里的 xxx）</label>
          <input type="text" name="verify_baidu" value="<?= e($cfg['verify_baidu']) ?>" placeholder="一般形如 codexxxxxx">
        </div>
        <div class="form-item">
          <label>谷歌验证码</label>
          <input type="text" name="verify_google" value="<?= e($cfg['verify_google']) ?>" placeholder="google 后面的那串">
        </div>
        <div class="form-item">
          <label>必应验证码</label>
          <input type="text" name="verify_bing" value="<?= e($cfg['verify_bing']) ?>" placeholder="BingSiteAuth.xml 里的 user 值">
        </div>
      </div>
      <div class="seo-hint">填了验证码后，对应文件地址就能直接打开：/baidu_verify_{码}.html、/google{码}.html、/BingSiteAuth.xml</div>
    </div>
  </div>
</div>

<div style="display:flex;gap:10px;align-items:center">
  <button type="submit" class="btn btn-primary">保存设置</button>
  <a class="btn" href="/admin/plugin/seo">返回概览</a>
  <a class="btn" href="/admin/plugin" style="margin-left:auto">插件列表</a>
</div>
</form>

<?php include __DIR__ . '/../../../app/view/admin/_footer.php'; ?>
