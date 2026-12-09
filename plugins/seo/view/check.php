<?php $pageTitle = $pageTitle ?? 'SEO 体检'; include __DIR__ . '/../../../app/view/admin/_header.php'; ?>
<?php include __DIR__ . '/_style.php'; ?>

<div class="seo-score">
  <div class="seo-ring" style="--s:<?= (int) $check['score'] ?>"><i><?= (int) $check['score'] ?></i><span>评分</span></div>
  <div style="flex:1">
    <div style="font-size:15px;font-weight:600;color:#111827">共检查 <?= (int) $check['articles'] ?> 篇文章、<?= (int) $check['cats'] ?> 个栏目、<?= (int) $check['pages'] ?> 个单页</div>
    <div style="font-size:13px;color:#6b7280;margin-top:6px">评分只是参考，先把「缺描述」「重复标题」「正文过薄」这三项处理掉，收录会明显变好。</div>
  </div>
  <form method="post" action="/admin/plugin/seo/check/fill" onsubmit="return confirm('将用摘要或正文前 130 字为缺描述的文章自动补上 seo_description，继续？')">
    <button class="btn btn-sm btn-primary" type="submit">一键补全文章描述</button>
  </form>
</div>

<div class="card">
  <div class="card-head"><span>检查项</span><span class="muted" style="font-weight:400;font-size:12px">点条目直接去后台编辑</span></div>
  <div class="card-body" style="padding:6px 0">
    <?php foreach ($check['issues'] as $it): ?>
      <div class="seo-issue" style="padding:14px 18px">
        <div style="flex:1">
          <div class="t"><?= e($it['label']) ?>
            <?php if ($it['count'] > 0): ?>
              <span class="seo-badge <?= $it['count'] > 5 ? 'bad' : 'warn' ?>" style="margin-left:6px"><?= (int) $it['count'] ?> 处</span>
            <?php else: ?>
              <span class="seo-badge ok" style="margin-left:6px">全部通过</span>
            <?php endif; ?>
          </div>
          <div class="d"><?= e($it['tip']) ?></div>
          <?php if ($it['count'] > 0 && !empty($it['items'])): ?>
            <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap">
              <?php foreach ($it['items'] as $x): ?>
                <?php if (isset($x['ids'])): ?>
                  <?php foreach ((array) $x['ids'] as $aid): ?>
                    <a class="seo-chip" href="/admin/article/edit/<?= (int) $aid ?>" target="_blank">#<?= (int) $aid ?> <?= e(mb_substr((string) $x['title'], 0, 16)) ?></a>
                  <?php endforeach; ?>
                <?php elseif ($it['key'] === 'cat_desc'): ?>
                  <a class="seo-chip" href="/admin/category/edit/<?= (int) $x['id'] ?>" target="_blank"><?= e((string) $x['title']) ?></a>
                <?php elseif ($it['key'] === 'page_desc'): ?>
                  <a class="seo-chip" href="/admin/page/edit/<?= (int) $x['id'] ?>" target="_blank"><?= e((string) $x['title']) ?></a>
                <?php else: ?>
                  <a class="seo-chip" href="/admin/article/edit/<?= (int) $x['id'] ?>" target="_blank">#<?= (int) $x['id'] ?> <?= e(mb_substr((string) $x['title'], 0, 18)) ?></a>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="c"><?= (int) $it['count'] ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="card" style="margin-top:18px">
  <div class="card-head"><span>接下来可以做的事</span></div>
  <div class="card-body" style="font-size:13px;color:#4b5563;line-height:2">
    1. 到百度搜索资源平台「普通收录」拿 token，填进「SEO 设置」，然后推送一次；<br>
    2. 在百度/谷歌/必应站长平台提交 <b>/sitemap.xml</b>，让爬虫自己来抓；<br>
    3. 在宝塔计划任务里每天请求一次 <b>/seo/push?key=…</b>，新文章当天就能进百度；<br>
    4. 关键词内链先加 5~10 个核心业务词，比一次加一百个泛词有用。
  </div>
</div>

<?php include __DIR__ . '/../../../app/view/admin/_footer.php'; ?>
