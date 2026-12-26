<?php
require_once __DIR__ . '/_helpers.php';
$cxPageType = 'page';
$cxBodyClass = 'cx-docs-detail';
$cxTitle = \app\service\DocLibrary::titleOf($doc) . ' - ' . ($docsTitle ?? \app\service\DocLibrary::title()) . ' - ' . setting('site_name', '潮汐笔记');
$cxDesc = \app\service\DocLibrary::summaryOf($doc, 150);
require __DIR__ . '/_top.php';
?>
<article class="cx-doc-detail">
  <div class="cx-doc-crumb">
    <a href="/docs"><?= e(\app\service\DocLibrary::title()) ?></a><i>/</i>
    <?php if (!empty($doc['category_slug'])): ?><a href="/docs?cat=<?= e(rawurlencode((string) $doc['category_slug'])) ?>"><?= e((string) ($doc['category_name'] ?? '未分类')) ?></a><i>/</i><?php endif; ?>
    <span><?= e(\app\service\DocLibrary::titleOf($doc)) ?></span>
  </div>

  <header class="cx-doc-head">
    <div class="cx-doc-head-main">
      <span class="cx-doc-head-ico"><?= e(\app\service\DocLibrary::icon((string) $doc['ext'])) ?></span>
      <div>
        <h1><?= e(\app\service\DocLibrary::titleOf($doc)) ?></h1>
        <div class="cx-doc-meta">
          <span><?= e(\app\service\DocLibrary::typeLabel((string) $doc['ext'])) ?></span>
          <span><?= e(\app\service\DocLibrary::humanSize((int) $doc['size'])) ?></span>
          <span><?= (int) ($doc['doc_views'] ?? 0) ?> 阅读</span>
          <span><?= (int) ($doc['doc_downloads'] ?? 0) ?> 下载</span>
          <?php if (!empty($doc['doc_indexed_at'])): ?><span>更新 <?= e(substr((string) $doc['doc_indexed_at'], 0, 10)) ?></span><?php endif; ?>
        </div>
      </div>
    </div>
    <div class="cx-doc-head-actions">
      <a class="cx-doc-btn primary" href="<?= e(\app\service\DocLibrary::downloadUrl($doc)) ?>">下载原文件</a>
      <a class="cx-doc-btn" href="/docs">返回资料库</a>
    </div>
  </header>

  <?php if (!empty($doc['doc_summary'])): ?><p class="cx-doc-summary"><?= e((string) $doc['doc_summary']) ?></p><?php endif; ?>

  <div class="cx-doc-body">
    <?php if ($renderMode === 'pdf'): ?>
      <iframe class="cx-doc-pdf" src="/docs/file/<?= (int) $doc['id'] ?>" title="<?= e(\app\service\DocLibrary::titleOf($doc)) ?>"></iframe>
      <?php if (trim((string) $docText) === ''): ?><p class="cx-doc-empty">这个 PDF 没有文字层，浏览器里可以直接翻页；需要摘录请下载后处理。</p><?php endif; ?>
    <?php elseif ($renderMode === 'markdown' && trim((string) $docHtml) !== ''): ?>
      <div class="cx-doc-content"><?= $docHtml ?></div>
    <?php elseif (trim((string) $docText) !== ''): ?>
      <div class="cx-doc-plain"><?= e((string) $docText) ?></div>
    <?php else: ?>
      <div class="cx-doc-empty">
        <b>暂时没有可提取的正文</b>
        <p><?= e((string) ($doc['doc_index_error'] ?? '这份文档可能是扫描件，或服务器缺少对应的解析命令。')) ?></p>
        <p>文件本身可以正常下载，用本地软件打开查看。</p>
      </div>
    <?php endif; ?>
  </div>

  <?php if (!empty($related)): ?>
  <section class="cx-doc-related">
    <div class="cx-card-title"><span>同分类文档</span><i></i></div>
    <div class="cx-doc-related-grid">
      <?php foreach ($related as $r): ?>
      <a href="<?= e(\app\service\DocLibrary::url($r)) ?>">
        <span><?= e(\app\service\DocLibrary::icon((string) $r['ext'])) ?></span>
        <b><?= e(\app\service\DocLibrary::titleOf($r)) ?></b>
        <em><?= e(\app\service\DocLibrary::typeLabel((string) $r['ext'])) ?> · <?= e(\app\service\DocLibrary::humanSize((int) $r['size'])) ?></em>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</article>

</main>
<?php include __DIR__ . '/_sidebar.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
