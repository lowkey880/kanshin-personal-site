<?php
declare(strict_types=1);

/**
 * Common entry point for every page: config, error handling, i18n, content helpers,
 * security headers. Pages call page_start() after including this file.
 */

define('ROOT', dirname(__DIR__));

// Configuration: environment variables (Docker / Render) → optional config.php → safe defaults.
// SITE_URL  public base URL for canonical/hreflang links (no trailing slash); empty = links omitted.
// APP_ENV   'dev' shows TODO items and PHP errors; anything else = production.
$cfgPath = ROOT . '/config.php';
$fileCfg = is_file($cfgPath) ? (array) require $cfgPath : [];
$envUrl = getenv('SITE_URL');
$envEnv = getenv('APP_ENV');
$GLOBALS['CONFIG'] = [
    'env' => ($envEnv !== false && $envEnv !== '') ? $envEnv : ($fileCfg['env'] ?? 'production'),
    'site_url' => rtrim(($envUrl !== false && $envUrl !== '') ? $envUrl : (string) ($fileCfg['site_url'] ?? ''), '/'),
];
// Only http(s) URLs are accepted (it is printed into <link href>).
if (!preg_match('#^https?://[A-Za-z0-9.-]+(:\d+)?$#', $GLOBALS['CONFIG']['site_url'])) {
    $GLOBALS['CONFIG']['site_url'] = '';
}

function cfg(string $key, $default = null)
{
    return $GLOBALS['CONFIG'][$key] ?? $default;
}

function is_dev(): bool
{
    return cfg('env') === 'dev';
}

// Never leak stack traces to visitors (graceful failure, NFR-09). Errors always go to the log;
// they are printed into the page only in the local dev environment.
ini_set('display_errors', is_dev() ? '1' : '0');
ini_set('display_startup_errors', is_dev() ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
set_exception_handler(function (Throwable $e): void {
    error_log('[site] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    echo '<!doctype html><meta charset="utf-8"><title>Error</title>'
        . '<p style="font-family:sans-serif;padding:2rem">Something went wrong. Please try again later. '
        . '/ Қате орын алды. / Произошла ошибка.</p>';
});

mb_internal_encoding('UTF-8');

require ROOT . '/lib/security.php';
require ROOT . '/lib/i18n.php';
require ROOT . '/lib/content.php';

/**
 * Prepare a page: resolve language, send headers. $page is the page id used for
 * titles (meta.<id>.title) and navigation highlighting.
 */
function page_start(string $page): void
{
    $GLOBALS['PAGE'] = $page;
    // Buffer the page so a stray notice can never "send headers" too early.
    if (ob_get_level() === 0) {
        ob_start();
    }
    i18n_init();
    send_security_headers();
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Language: ' . LANG);
    header('Vary: Cookie');
}
