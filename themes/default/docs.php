<?php
include __DIR__ . '/_docs_style.php';
include __DIR__ . '/_top.php';
$activeCatName = $activeCat['name'] ?? '全部文档';
?>
<div class="docs-page">
  <section class="docs-hero">
    <div class="kicker">DOCUMENT LIBRARY / 站内资料库</div>
    <h1><?= e($docsTitle ?? '资料库') ?></h1>
    <p><?= e($docsIntro ?? '把说明书、规范和模板收在一个地方，能搜、能看、也能下载。') ?></p>
    <div class="docs-hero-meta">
      <div><b><?= (int) $total ?></b><span>篇文档</span></div>
      <div><b><?= count($categories ?? []) ?></b><span>个分类</span></div>
      <div><b><?= e($activeCatName) ?></b><span>当前范围</span></div>
    </div>
  </section>

  <div class="docs-tools">
    <form class="docs-search" action="/docs" method="get" role="search">
      <?php if (!empty($cat)): ?><input type="hidden" name="cat" value="<?= e($cat) ?>"><?php endif; ?>
      <input type="search" name="kw" value="<?= e($kw ?? '') ?>" placeholder="搜文档标题、简介或正文…" autocomplete="off">
      <button type="submit">搜索</button>
    </form>
  </div>

  <nav class="docs-cats" aria-label="文档分类">
    <a class="<?= empty($cat) ? 'on' : '' ?>" href="/docs<?= !empty($kw) ? '?kw=' . urlencode($kw) : '' ?>">全部 <em><?= (int) $total ?></em></a>
    <?php foreach (($categories ?? []) as $c): ?>
    <a class="<?= (string) $c['slug'] === (string) $cat ? 'on' : '' ?>" href="/docs?cat=<?= e(rawurlencode((string) $c['slug'])) ?><?= !empty($kw) ? '&kw=' . urlencode($kw) : '' ?>"><?= e($c['name']) ?> <em><?= (int) ($c['doc_count'] ?? 0) ?></em></a>
    <?php endforeach; ?>
  </nav>

  <div class="docs-grid">
    <?php foreach (($docs ?? []) as $d): ?>
    <article class="docs-card">
      <div class="docs-card-top">
        <span class="docs-ico"><?= e(\app\service\DocLibrary::icon((string) $d['ext'])) ?></span>
        <span class="docs-type"><?= e(\app\service\DocLibrary::typeLabel((string) $d['ext'])) ?></span>
      </div>
      <h3><a href="<?= e(\app\service\DocLibrary::url($d)) ?>"><?= e(\app\service\DocLibrary::titleOf($d)) ?></a></h3>
      <p><?= e(\app\service\DocLibrary::summaryOf($d, 110) ?: '这篇文档还没有填写简介，点开可以直接阅读正文。') ?></p>
      <div class="docs-card-foot">
        <span><?= e(\app\service\DocLibrary::humanSize((int) $d['size'])) ?> · <?= (int) ($d['doc_views'] ?? 0) ?> 次阅读</span>
        <span class="links">
          <a href="<?= e(\app\service\DocLibrary::url($d)) ?>">查看</a>
          <?php if (setting('docs_enabled', '1') === '1'): ?><a class="ghost" href="<?= e(\app\service\DocLibrary::downloadUrl($d)) ?>">下载</a><?php endif; ?>
        </span>
      </div>
    </article>
    <?php endforeach; ?>
    <?php if (empty($docs)): ?>
    <div class="docs-empty">
      <b>没有找到文档</b>
      <p><?= !empty($kw) ? '换个关键词，或者切换分类试试。' : '资料库还在整理，先看看别的分类。' ?></p>
    </div>
    <?php endif; ?>
  </div>

  <?= pager_html((int) $page, (int) $total, (int) $size, (string) $pagerBase) ?>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
