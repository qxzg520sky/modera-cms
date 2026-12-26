<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'page';
$cxBodyClass = 'cx-docs-page';
$cxTitle = ($docsTitle ?? '资料库') . ' - ' . setting('site_name', '潮汐笔记');
$cxDesc = $docsIntro ?? '';
require __DIR__ . '/_top.php';
$cxActiveCatName = $activeCat['name'] ?? '全部文档';
?>
<section class="cx-docs-hero">
  <div class="cx-docs-hero-txt">
    <span class="cx-eyebrow">DOCUMENT LIBRARY / 站内资料库</span>
    <h1><?= e($docsTitle ?? '资料库') ?></h1>
    <p><?= e($docsIntro ?? '说明书、规范、模板都收在这里。能搜、能看，也能下载。') ?></p>
    <div class="cx-docs-hero-nums">
      <span><b><?= (int) $total ?></b>篇文档</span>
      <span><b><?= count($categories ?? []) ?></b>个分类</span>
      <span><b><?= e($cxActiveCatName) ?></b>当前范围</span>
    </div>
  </div>
  <div class="cx-docs-hero-mark" aria-hidden="true"><span>DOC</span><i>库</i></div>
</section>

<div class="cx-docs-toolbar">
  <form class="cx-docs-search" action="/docs" method="get" role="search">
    <?php if (!empty($cat)): ?><input type="hidden" name="cat" value="<?= e($cat) ?>"><?php endif; ?>
    <label class="cx-sr-only" for="cxDocsKw">搜索文档</label>
    <input id="cxDocsKw" type="search" name="kw" value="<?= e($kw ?? '') ?>" placeholder="搜标题、简介或正文…" autocomplete="off">
    <button type="submit">搜索</button>
  </form>
  <a class="cx-docs-rss" href="/docs?cat=<?= e(rawurlencode((string) ($activeCat['slug'] ?? ''))) ?>">共 <?= (int) $total ?> 篇</a>
</div>

<nav class="cx-docs-cats" aria-label="文档分类">
  <a class="<?= empty($cat) ? 'is-on' : '' ?>" href="/docs<?= !empty($kw) ? '?kw=' . urlencode($kw) : '' ?>">全部 <em><?= (int) $total ?></em></a>
  <?php foreach (($categories ?? []) as $c): ?>
  <a class="<?= (string) $c['slug'] === (string) $cat ? 'is-on' : '' ?>" href="/docs?cat=<?= e(rawurlencode((string) $c['slug'])) ?><?= !empty($kw) ? '&kw=' . urlencode($kw) : '' ?>"><?= e($c['name']) ?> <em><?= (int) ($c['doc_count'] ?? 0) ?></em></a>
  <?php endforeach; ?>
</nav>

<div class="cx-docs-grid">
  <?php foreach (($docs ?? []) as $d): ?>
  <article class="cx-doc-card">
    <div class="cx-doc-card-top">
      <span class="cx-doc-ico"><?= e(\app\service\DocLibrary::icon((string) $d['ext'])) ?></span>
      <span class="cx-doc-type"><?= e(\app\service\DocLibrary::typeLabel((string) $d['ext'])) ?></span>
    </div>
    <h2><a href="<?= e(\app\service\DocLibrary::url($d)) ?>"><?= e(\app\service\DocLibrary::titleOf($d)) ?></a></h2>
    <p><?= e(\app\service\DocLibrary::summaryOf($d, 100) ?: '点开直接读正文，也可以下载原文件。') ?></p>
    <div class="cx-doc-card-foot">
      <span><?= e(\app\service\DocLibrary::humanSize((int) $d['size'])) ?> · <?= (int) ($d['doc_views'] ?? 0) ?> 阅读</span>
      <span><a href="<?= e(\app\service\DocLibrary::url($d)) ?>">查看</a><a href="<?= e(\app\service\DocLibrary::downloadUrl($d)) ?>">下载</a></span>
    </div>
  </article>
  <?php endforeach; ?>

  <?php if (empty($docs)): ?>
  <div class="cx-docs-empty">
    <b>还没有文档</b>
    <p><?= !empty($kw) ? '换个关键词再搜，或者切到别的分类。' : '管理员还没往资料库里放东西。' ?></p>
    <a href="/docs">看全部文档</a>
  </div>
  <?php endif; ?>
</div>

<?php if (($pagesCount ?? 1) > 1): ?>
<div class="cx-docs-pager">
  <?php
  $qBase = $pagerBase ?? '/docs';
  $sep = str_contains($qBase, '?') ? '&' : '?';
  for ($i = 1; $i <= (int) $pagesCount; $i++):
  ?>
    <?php if ($i === (int) $page): ?><span class="is-cur"><?= $i ?></span><?php else: ?><a href="<?= e($qBase . $sep . 'page=' . $i) ?>"><?= $i ?></a><?php endif; ?>
  <?php endfor; ?>
</div>
<?php endif; ?>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
