<div class="docs-detail">
  <section class="docs-detail-head">
    <div class="docs-crumb"><a href="/docs">资料库</a><span> / </span>
      <?php if (!empty($doc['category_slug'])): ?><a href="/docs?cat=<?= e(rawurlencode((string) $doc['category_slug'])) ?>"><?= e((string) ($doc['category_name'] ?? '未分类')) ?></a><?php else: ?>未分类<?php endif; ?>
      <span> / </span><span><?= e(\app\service\DocLibrary::titleOf($doc)) ?></span>
    </div>
    <h1><?= e(\app\service\DocLibrary::titleOf($doc)) ?></h1>
    <div class="docs-detail-meta">
      <span><?= e(\app\service\DocLibrary::typeLabel((string) $doc['ext'])) ?></span>
      <span><?= e(\app\service\DocLibrary::humanSize((int) $doc['size'])) ?></span>
      <span><?= (int) ($doc['doc_views'] ?? 0) ?> 次阅读</span>
      <span><?= (int) ($doc['doc_downloads'] ?? 0) ?> 次下载</span>
      <?php if (!empty($doc['doc_indexed_at'])): ?><span>更新于 <?= e(substr((string) $doc['doc_indexed_at'], 0, 10)) ?></span><?php endif; ?>
    </div>
    <div class="docs-detail-actions">
      <?php if (!empty($doc['__member_locked'])): ?>
        <a class="docs-btn primary" href="/member/login?redirect=<?= rawurlencode((string) request()->url()) ?>">登录会员阅读</a>
      <?php else: ?>
        <a class="docs-btn primary" href="<?= e(\app\service\DocLibrary::downloadUrl($doc)) ?>">下载原文件</a>
      <?php endif; ?>
      <a class="docs-btn" href="/docs">返回资料库</a>
    </div>
  </section>

  <div class="docs-detail-body">
    <article class="docs-article">
      <?php if (!empty($doc['doc_summary'])): ?>
      <p class="docs-plain" style="font-size:14px;color:#5d7086;background:#f6f9fd;border-left:3px solid #b7cee8;padding:12px 16px;border-radius:0 8px 8px 0;margin:0 0 22px"><?= e((string) $doc['doc_summary']) ?></p>
      <?php endif; ?>

      <?php if ($renderMode === 'pdf'): ?>
        <iframe class="docs-pdf" src="/docs/file/<?= (int) $doc['id'] ?>" title="<?= e(\app\service\DocLibrary::titleOf($doc)) ?>"></iframe>
        <?php if (trim((string) $docText) === ''): ?>
        <p class="docs-empty-body">这个 PDF 没有文字层，浏览器里可以直接翻页查看；需要摘录内容请下载后处理。</p>
        <?php endif; ?>
      <?php elseif (in_array($renderMode, ['markdown', 'table'], true) && trim((string) $docHtml) !== ''): ?>
        <div class="docs-content"><?= $docHtml ?></div>
      <?php elseif (trim((string) $docText) !== ''): ?>
        <div class="docs-plain"><?= e((string) $docText) ?></div>
      <?php else: ?>
        <div class="docs-empty-body">
          <b>暂时没有可提取的正文</b><br>
          <?= e((string) ($doc['doc_index_error'] ?? '这份文档可能是扫描件，或服务器缺少对应的解析命令。')) ?><br>
          文件本身可以正常下载，用本地软件打开查看。
        </div>
      <?php endif; ?>
    </article>

    <aside class="docs-side">
      <div class="docs-side-card">
        <h4>文档信息</h4>
        <dl>
          <dt>类型</dt><dd><?= e(\app\service\DocLibrary::typeLabel((string) $doc['ext'])) ?></dd>
          <dt>大小</dt><dd><?= e(\app\service\DocLibrary::humanSize((int) $doc['size'])) ?></dd>
          <dt>分类</dt><dd><?= e((string) ($doc['category_name'] ?? '未分类')) ?></dd>
          <dt>文件</dt><dd><?= e((string) $doc['name']) ?></dd>
        </dl>
      </div>
      <?php if (!empty($related)): ?>
      <div class="docs-side-card">
        <h4>同分类文档</h4>
        <ul class="docs-related">
          <?php foreach ($related as $r): ?>
          <li><a href="<?= e(\app\service\DocLibrary::url($r)) ?>"><?= e(\app\service\DocLibrary::titleOf($r)) ?><em><?= e(\app\service\DocLibrary::typeLabel((string) $r['ext'])) ?> · <?= e(\app\service\DocLibrary::humanSize((int) $r['size'])) ?></em></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <div class="docs-side-card">
        <h4>怎么用</h4>
        <p style="margin:0;font-size:12px;line-height:1.9;color:#71839a">文档正文会进入站内检索；未公开的文档不会出现在资料库，也不会被 AI 回答引用。</p>
      </div>
    </aside>
  </div>
</div>
