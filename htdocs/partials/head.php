<?php
/** Expects: $GLOBALS['PAGE'] (set by page_start). Opens <html>…<body>, preloader, skip link, header. */
$page = $GLOBALS['PAGE'];
$titleKey = 'meta.' . $page;
$base = rtrim((string) cfg('site_url', ''), '/');
$self = ($page === 'home') ? '' : ($page === 'e404' ? '404.php' : $page . '.php');
$cyr = LANG !== 'en';
?><!doctype html>
<html lang="<?= e(LANG) ?>" data-lang="<?= e(LANG) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e(t($titleKey . '.title')) ?></title>
<meta name="description" content="<?= e(t($titleKey . '.description')) ?>">
<meta name="theme-color" content="#FFFFFF" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#0B1626" media="(prefers-color-scheme: dark)">
<?php if (in_array($page, ['login', 'private', 'e404'], true)): ?>
<meta name="robots" content="noindex">
<?php endif; ?>
<meta property="og:title" content="<?= e(t($titleKey . '.title')) ?>">
<meta property="og:description" content="<?= e(t($titleKey . '.description')) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= e(LANG_LOCALES[LANG]) ?>">
<?php if ($base !== '' && !in_array($page, ['login', 'private', 'e404'], true)): ?>
<link rel="canonical" href="<?= e($base . '/' . $self . (LANG !== 'en' ? '?lang=' . LANG : '')) ?>">
<?php foreach (LANGS as $l): ?>
<link rel="alternate" hreflang="<?= e($l) ?>" href="<?= e($base . '/' . $self . '?lang=' . $l) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e($base . '/' . $self) ?>">
<?php endif; ?>
<link rel="icon" href="assets/svg/favicon.svg" type="image/svg+xml">
<link rel="preload" href="assets/fonts/onest-<?= $cyr ? 'cyrillic' : 'latin' ?>.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/ibm-plex-mono-<?= $cyr ? 'cyrillic' : 'latin' ?>.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/inter-<?= $cyr ? 'cyrillic' : 'latin' ?>.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/css/tokens.css">
<link rel="stylesheet" href="assets/css/base.css">
<link rel="stylesheet" href="assets/css/components.css">
<link rel="stylesheet" href="assets/css/motion.css">
<script src="assets/js/theme-init.js"></script>
</head>
<body class="page-<?= e($page) ?>">
<div class="preloader" aria-hidden="true"><div class="mark"><?= e(t('site.short')) ?></div></div>
<a class="skip-link" href="#main"><?= e(t('ui.skip')) ?></a>
<div class="progress" role="progressbar" aria-label="<?= e(t('ui.progress')) ?>" aria-hidden="true"></div>
<?php include ROOT . '/partials/header.php'; ?>
<main id="main" tabindex="-1">
