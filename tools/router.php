<?php
// Router for `php -S` (local only): mirrors the production .htaccess rules, because the
// built-in server ignores .htaccess. Usage: php -S localhost:8000 -t htdocs tools/router.php
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$docroot = $_SERVER['DOCUMENT_ROOT'];
if (preg_match('#^/(private_store|lib|partials|content|i18n)(/|$)|^/config(\.example)?\.php$|/\.ht#', $path)) {
    http_response_code(403);
    exit('Forbidden');
}
if ($path !== '/' && !file_exists($docroot . $path)) {
    http_response_code(404);
    require $docroot . '/404.php';
    exit;
}
return false; // let the built-in server handle existing files
