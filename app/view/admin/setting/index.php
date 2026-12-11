<?php $pageTitle = '系统设置'; include __DIR__ . '/../_header.php'; ?>

<form method="post" action="/admin/setting/save">
<div class="card">
  <div class="card-head"><span>站点信息</span></div>
  <div class="card-body">
    <div class="form-row">
      <div class="form-item"><label>站点名称</label><input type="text" name="site_name" value="<?= e($s['site_name'] ?? '') ?>"></div>
      <div class="form-item"><label>站点标语</label><input type="text" name="site_slogan" value="<?= e($s['site_slogan'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-item"><label>LOGO 地址</label><input type="text" name="site_logo" value="<?= e($s['site_logo'] ?? '') ?>" placeholder="/uploads/logo.png"></div>
      <div class="form-item"><label>备案号</label><input type="text" name="site_icp" value="<?= e($s['site_icp'] ?? '') ?>" placeholder="陇ICP备xxxxxxxx号"></div>
    </div>
    <div class="form-row">
      <div class="form-item"><label>SEO 关键词</label><input type="text" name="site_keywords" value="<?= e($s['site_keywords'] ?? '') ?>"></div>
      <div class="form-item"><label>SEO 描述</label><input type="text" name="site_description" value="<?= e($s['site_description'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-item"><label>联系电话</label><input type="text" name="site_phone" value="<?= e($s['site_phone'] ?? '') ?>"></div>
      <div class="form-item"><label>邮箱</label><input type="text" name="site_email" value="<?= e($s['site_email'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-item"><label>公司地址</label><input type="text" name="site_address" value="<?= e($s['site_address'] ?? '') ?>"></div>
      <div class="form-item"><label>版权信息</label><input type="text" name="site_copyright" value="<?= e($s['site_copyright'] ?? '') ?>"></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head"><span>内容与多语言</span></div>
  <div class="card-body">
    <div class="form-row">
      <div class="form-item"><label>列表每页条数</label><input type="number" name="article_page_size" value="<?= e($s['article_page_size'] ?? '10') ?>"></div>
      <div class="form-item">
        <label>手机端模板</label>
        <select name="mobile_enable">
          <option value="1" <?= ($s['mobile_enable'] ?? '1') === '1' ? 'selected' : '' ?>>开启（自动识别手机 UA）</option>
          <option value="0" <?= ($s['mobile_enable'] ?? '1') === '0' ? 'selected' : '' ?>>关闭（手机也显示 PC 模板）</option>
        </select>
        <div class="hint">手机模板放在 themes/当前主题/mobile/，没写就自动回落 PC 模板；PC 上预览用 ?mobile=1，回到电脑版用 ?mobile=0</div>
      </div>
      <?php
        $mlCfg   = multilang_config();
        $mlLabel = ['中文'];
        foreach ($mlCfg['langs'] as $__c) {
            $mlLabel[] = $mlCfg['names'][$__c] ?? strtoupper($__c);
        }
      ?>
      <div class="form-item">
        <label>前台语言</label>
        <input type="text" value="<?= e(implode('、', $mlLabel)) ?>" disabled>
        <div class="hint">
          <?php if (!$mlCfg['enabled']): ?>
            多语言插件未启用，前台只有中文。到「插件扩展 → 多语言」启用后即可添加语言。
          <?php elseif (!$mlCfg['langs']): ?>
            插件里只配了中文，前台不显示切换器。在插件里再加语言，前台会自动出现。
          <?php else: ?>
            语言由「插件扩展 → 多语言」管理：插件里配几种，前台就显示几个切换项；只留一种时切换器自动隐藏。
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head"><span>评论设置</span><span class="muted" style="font-weight:400;font-size:12px">博客文章底部的评论区</span></div>
  <div class="card-body">
    <div class="form-row">
      <div class="form-item">
        <label>评论功能</label>
        <label class="chk"><input type="checkbox" name="comment_enable" value="1" <?= ($s['comment_enable'] ?? '1') === '1' ? 'checked' : '' ?>> 开启文章评论</label>
        <div class="hint">关闭后前台不显示评论区，已有评论保留。</div>
      </div>
      <div class="form-item">
        <label>审核</label>
        <label class="chk"><input type="checkbox" name="comment_moderation" value="1" <?= ($s['comment_moderation'] ?? '1') === '1' ? 'checked' : '' ?>> 所有评论先审核后显示</label>
        <div class="hint">关闭则直接显示；带敏感词或 3 个以上链接的评论仍会自动转待审。</div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-item">
        <label>昵称 / 邮箱 / 网站</label>
        <label class="chk"><input type="checkbox" name="comment_require_email" value="1" <?= ($s['comment_require_email'] ?? '1') === '1' ? 'checked' : '' ?>> 必须填邮箱（不公开）</label>
        <label class="chk"><input type="checkbox" name="comment_require_url" value="1" <?= ($s['comment_require_url'] ?? '0') === '1' ? 'checked' : '' ?>> 必须填网站地址</label>
        <label class="chk"><input type="checkbox" name="comment_gravatar" value="1" <?= ($s['comment_gravatar'] ?? '1') === '1' ? 'checked' : '' ?>> 使用 Gravatar 头像</label>
      </div>
      <div class="form-item">
        <label>列表与排序</label>
        <div style="display:flex;gap:8px">
          <input type="number" name="comment_page_size" min="1" max="100" value="<?= e($s['comment_page_size'] ?? '20') ?>" style="width:90px">
          <select name="comment_order" style="flex:1">
            <option value="old" <?= ($s['comment_order'] ?? 'old') === 'old' ? 'selected' : '' ?>>较早的在前</option>
            <option value="new" <?= ($s['comment_order'] ?? 'old') === 'new' ? 'selected' : '' ?>>最新的在前</option>
          </select>
        </div>
        <div class="hint">数字为每页顶层评论数。</div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-item">
        <label>回复与关闭</label>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
          <span>最多</span><input type="number" name="comment_reply_depth" min="1" max="20" value="<?= e($s['comment_reply_depth'] ?? '5') ?>" style="width:70px"><span>层回复</span>
          <span>发布</span><input type="number" name="comment_close_days" min="0" value="<?= e($s['comment_close_days'] ?? '0') ?>" style="width:80px"><span>天后关闭（0 不关）</span>
        </div>
      </div>
      <div class="form-item">
        <label>防刷</label>
        <div style="display:flex;gap:8px;align-items:center">
          <span>同一 IP 间隔</span><input type="number" name="comment_interval" min="0" value="<?= e($s['comment_interval'] ?? '60') ?>" style="width:90px"><span>秒</span>
        </div>
        <div class="hint">0 表示不限制。</div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-item">
        <label>敏感词 / 黑名单</label>
        <textarea name="comment_blacklist" style="min-height:80px" placeholder="词1 词2，空格或逗号分隔；命中先转待审"><?= e($s['comment_blacklist'] ?? '') ?></textarea>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head"><span>上传与附件</span><span class="muted" style="font-weight:400;font-size:12px">图片超限自动压缩，附件按上限拒绝</span></div>
  <div class="card-body">
    <div class="form-row">
      <div class="form-item">
        <label>图片类型</label>
        <input type="text" name="upload_image_ext" value="<?= e($s['upload_image_ext'] ?? 'jpg,jpeg,png,gif,webp,svg') ?>">
        <div class="hint">逗号分隔。编辑器插图只能传这些类型。</div>
      </div>
      <div class="form-item">
        <label>图片目标大小（MB）</label>
        <input type="number" step="0.1" min="1" name="upload_image_max_size" value="<?= e($s['upload_image_max_size'] ?? '5') ?>">
        <div class="hint">超过这个大小会自动压缩，不是直接拒绝；GIF/SVG 无法压缩，超限会提示。</div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-item">
        <label>图片最长边（px）</label>
        <input type="number" step="1" min="0" name="upload_image_max_edge" value="<?= e($s['upload_image_max_edge'] ?? '1920') ?>">
        <div class="hint">超过就等比缩小，0 表示不限制尺寸，只按大小压缩。</div>
      </div>
      <div class="form-item">
        <label>图片压缩质量</label>
        <input type="number" step="1" min="50" max="95" name="upload_image_quality" value="<?= e($s['upload_image_quality'] ?? '82') ?>">
        <div class="hint">50–95，默认 82。越高越清晰，文件也越大。</div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-item">
        <label>附件类型</label>
        <input type="text" name="upload_attachment_ext" value="<?= e($s['upload_attachment_ext'] ?? 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,7z,txt,csv,mp3,mp4,webm,ogg') ?>">
        <div class="hint">文章「附件」标签页可上传的类型，逗号分隔；图片类型也能直接当附件传。</div>
      </div>
      <div class="form-item">
        <label>附件大小上限（MB）</label>
        <input type="number" step="0.1" min="1" name="upload_attachment_max_size" value="<?= e($s['upload_attachment_max_size'] ?? '50') ?>">
        <div class="hint">超过直接拒绝，不会压缩。PHP 的 upload_max_filesize 和 Nginx client_max_body_size 也要不小于这个值。</div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head"><span>永久链接（URL 结构）</span></div>
  <div class="card-body">
    <div class="form-row">
      <div class="form-item">
        <label>文章前缀</label>
        <input type="text" id="pl-post" name="permalink_post_prefix" value="<?= e($s['permalink_post_prefix'] ?? 'a') ?>" placeholder="a" maxlength="30">
        <div class="hint">默认 a，文章地址形如 /a/12；改成 post 就是 /post/12</div>
      </div>
      <div class="form-item">
        <label>栏目前缀</label>
        <input type="text" id="pl-cat" name="permalink_cat_prefix" value="<?= e($s['permalink_cat_prefix'] ?? 'c') ?>" placeholder="c" maxlength="30">
        <div class="hint">默认 c，栏目地址形如 /c/news；改成 category 就是 /category/news</div>
      </div>
      <div class="form-item">
        <label>单页前缀</label>
        <input type="text" id="pl-page" name="permalink_page_prefix" value="<?= e($s['permalink_page_prefix'] ?? 'p') ?>" placeholder="p" maxlength="30">
        <div class="hint">默认 p，单页地址形如 /p/about</div>
      </div>
    </div>
    <div class="hint" style="margin-top:4px">
      当前效果：<code id="pl-demo">/a/12 · /c/news · /p/about</code>
    </div>
    <div class="hint">
      这里改的是路由层，属于整站结构，所以放在系统设置里，而不是 SEO 插件：SEO 站点地图、canonical、微信文章原文链接都会跟着新前缀走。<br>
      只能用小写字母、数字、- 和 _；文章 / 栏目 / 单页三个前缀不能重复，也不能占用 admin、search、theme 这类系统地址。<br>
      保存后页面缓存会自动清空，老的 /a、/c、/p 地址会 301 跳转到新地址；建议定好之后不要再频繁改，避免站外旧链接多次跳转。
    </div>
  </div>
</div>

<script>
(function () {
  var map = [['pl-post', 'a', '/a/12'], ['pl-cat', 'c', '/c/news'], ['pl-page', 'p', '/p/contact']];
  function refresh() {
    var parts = map.map(function (m) {
      var el = document.getElementById(m[0]);
      var v = (el.value || m[1]).trim().replace(/^\/+|\/+$/g, '').toLowerCase() || m[1];
      return '/' + v + m[2].slice(2);
    });
    document.getElementById('pl-demo').textContent = parts.join(' · ');
  }
  map.forEach(function (m) {
    var el = document.getElementById(m[0]);
    el.addEventListener('input', refresh);
    el.addEventListener('blur', function () {
      el.value = el.value.trim().replace(/^\/+|\/+$/g, '').toLowerCase();
      refresh();
    });
  });
  refresh();
})();
</script>

<div style="display:flex;gap:10px">
  <button class="btn btn-primary" type="submit">保存设置</button>
  <a class="btn" href="/" target="_blank">查看前台</a>
</div>
</form>

<?php include __DIR__ . '/../_footer.php'; ?>

