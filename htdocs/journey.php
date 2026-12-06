<?php
// Merged into "About & Journey" (2026-12-06). Permanent redirect, keeps ?lang=.
require __DIR__ . '/lib/bootstrap.php';
$q = isset($_GET['lang']) && is_string($_GET['lang']) && in_array($_GET['lang'], LANGS, true) ? '?lang=' . $_GET['lang'] : '';
header('Location: about.php' . $q . '#journey', true, 301);
exit;
