<?php
$activeTheme = \app\service\ThemeManager::current();
if ($activeTheme === 'default') {
    include __DIR__ . '/_docs_style.php';
    include __DIR__ . '/_top.php';
    include __DIR__ . '/_docs_index_body.php';
    include __DIR__ . '/_bottom.php';
    return;
}
ob_start();
include __DIR__ . '/_docs_index_body.php';
$docsContent = ob_get_clean();
include __DIR__ . '/_docs_layout.php';
