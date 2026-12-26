<?php
$siteName    = setting('site_name', '我的站点');
$siteLogo    = setting('site_logo', '');
$docsTitle   = $docsTitle ?? '资料库';
$seoTitle    = $seoTitle ?? $docsTitle;
$seoDesc     = $seoDesc ?? setting('site_description', '');
$seoKeywords = $seoKeywords ?? setting('site_keywords', '');
$nav         = $nav ?? [];
$curLang     = function_exists('current_lang') ? current_lang() : 'zh-cn';
?>
<!DOCTYPE html>
<html lang="<?= e(str_replace('_', '-', (string) $curLang)) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($seoTitle) ?></title>
<meta name="keywords" content="<?= e($seoKeywords) ?>">
<meta name="description" content="<?= e($seoDesc) ?>">
<link rel="icon" type="image/svg+xml" href="<?= e(asset_public_url('favicon.svg')) ?>?v=20261130">
<link rel="alternate icon" href="<?= e(asset_public_url('favicon.ico')) ?>?v=20261130">
<?php include __DIR__ . '/_docs_style.php'; ?>
</head>
<body class="docs-body">
<header class="docs-shell-head">
  <div class="docs-shell-in">
    <a class="docs-brand" href="/">
      <?php if ($siteLogo !== ''): ?>
        <img src="<?= e($siteLogo) ?>" alt="<?= e($siteName) ?>">
      <?php else: ?>
        <span class="docs-brand-mark"><?= e(mb_substr($siteName, 0, 1)) ?></span>
      <?php endif; ?>
      <span class="docs-brand-txt"><b><?= e($siteName) ?></b><i>DOCUMENT LIBRARY</i></span>
    </a>
    <nav class="docs-shell-nav">
      <a href="/">首页</a>
      <?php foreach (array_slice($nav, 0, 3) as $c): ?>
        <?php if (!empty($c['slug'])): ?><a href="<?= e(lang_path('/c/' . $c['slug'])) ?>"><?= e($c['name']) ?></a><?php endif; ?>
      <?php endforeach; ?>
      <a class="on" href="/docs"><?= e($docsTitle) ?></a>
    </nav>
  </div>
</header>
<main class="docs-shell-main"><?= $docsContent ?></main>
<footer class="docs-shell-foot">
  © <?= date('Y') ?> <?= e($siteName) ?> · <?= e($docsTitle) ?> · Powered by Modera CMS
</footer>
</body>
</html>
