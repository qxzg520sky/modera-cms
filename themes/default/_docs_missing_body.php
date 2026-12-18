<?php
$errorTitle = $errorTitle ?? '这份资料暂时不在这儿';
$errorText  = $errorText ?? '可能是还没公开、已经被删除，或者链接里的编号不对。回资料库重新找一下。';
$errorButtonText = $errorButtonText ?? '返回资料库';
$errorButtonUrl  = $errorButtonUrl ?? lang_path('/docs');
?>
<div class="docs-page">
  <section class="docs-missing">
    <div class="docs-missing-icon" aria-hidden="true">
      <svg viewBox="0 0 48 48" fill="none">
        <path d="M13 6h15l7 7v29H13z" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
        <path d="M28 6v8h8" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
        <path d="M24 23v7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
        <circle cx="24" cy="35" r="1.6" fill="currentColor"/>
      </svg>
    </div>
    <div class="docs-missing-kicker">DOCUMENT NOT FOUND</div>
    <h1><?= e($errorTitle) ?></h1>
    <p><?= e($errorText) ?></p>
    <div class="docs-missing-actions">
      <a class="docs-btn primary" href="<?= e($errorButtonUrl) ?>"><?= e($errorButtonText) ?></a>
      <a class="docs-btn" href="<?= e(lang_path('/')) ?>">回首页</a>
    </div>
  </section>
</div>
