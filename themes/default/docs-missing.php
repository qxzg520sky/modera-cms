<?php
$docsContent = \app\service\View::fetch(__DIR__ . '/_docs_missing_body.php', get_defined_vars());
include __DIR__ . '/_docs_layout.php';
