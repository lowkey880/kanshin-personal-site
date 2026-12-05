<?php
declare(strict_types=1);
/**
 * The ONLY way to read private photos. Session is re-checked on every request; the id,
 * width and format are whitelisted against the manifest (no path traversal possible).
 * Direct requests to /private_store/* are blocked by that folder's "Require all denied".
 */
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/lib/db.php';
require ROOT . '/lib/auth.php';

if (!is_logged_in()) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Forbidden');
}
$id = (string) ($_GET['id'] ?? '');
$w  = (int) ($_GET['w'] ?? 0);
$f  = (string) ($_GET['f'] ?? 'webp');
$p = photo($id);
if (!$p || ($p['visibility'] ?? '') !== 'private' || !in_array($w, $p['widths'] ?? [], true) || !in_array($f, ['webp', 'jpg'], true)) {
    http_response_code(404);
    exit('Not found');
}
$path = rtrim((string) cfg('private_dir', ROOT . '/private_store'), '/') . '/' . $p['file'] . '-' . $w . '.' . $f;
$real = realpath($path);
$base = realpath((string) cfg('private_dir', ROOT . '/private_store'));
if (!$real || !$base || !str_starts_with($real, $base . DIRECTORY_SEPARATOR) || !is_file($real)) {
    http_response_code(404);
    exit('Not found');
}
header('Content-Type: ' . ($f === 'webp' ? 'image/webp' : 'image/jpeg'));
header('Content-Length: ' . filesize($real));
header('Cache-Control: private, no-store');
header('X-Robots-Tag: noindex');
header('X-Content-Type-Options: nosniff');
readfile($real);
