<?php
declare(strict_types=1);

/**
 * Language handling (see docs/design.md §3 "Language-switching mechanism").
 * Order: ?lang= → cookie "lang" → kk (default for first visits).
 */

const LANGS = ['kk', 'ru', 'en'];
const LANG_LABELS = ['kk' => 'ҚАЗ', 'ru' => 'РУС', 'en' => 'ENG'];
const LANG_LOCALES = ['kk' => 'kk_KZ', 'ru' => 'ru_RU', 'en' => 'en_US'];

function detect_lang(): string
{
    $q = $_GET['lang'] ?? null;
    if (is_string($q) && in_array($q, LANGS, true)) {
        return $q;
    }
    $c = $_COOKIE['lang'] ?? null;
    if (is_string($c) && in_array($c, LANGS, true)) {
        return $c;
    }
    // First visit (no ?lang=, no cookie): Kazakh, whatever the browser language (owner decision 2026-12-06).
    return 'kk';
}

function i18n_init(): void
{
    if (defined('LANG')) {
        return;
    }
    $lang = detect_lang();
    define('LANG', $lang);

    if (isset($_GET['lang']) && ($_COOKIE['lang'] ?? '') !== $lang && !headers_sent()) {
        setcookie('lang', $lang, [
            'expires'  => time() + 31536000,
            'path'     => '/',
            'secure'   => is_https(),
            'httponly' => false, // JS reads it to keep localStorage in sync
            'samesite' => 'Lax',
        ]);
    }
    $GLOBALS['I18N'] = load_json(ROOT . '/i18n/' . $lang . '.json');
}

/** Translate a dot-separated key; {name} placeholders are replaced from $vars. */
function t(string $key, array $vars = []): string
{
    $node = $GLOBALS['I18N'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($node) || !array_key_exists($part, $node)) {
            error_log("[i18n] missing key {$key} for " . LANG);
            return is_dev() ? "⟦{$key}⟧" : '';
        }
        $node = $node[$part];
    }
    $s = is_string($node) ? $node : '';
    foreach ($vars as $k => $v) {
        $s = str_replace('{' . $k . '}', (string) $v, $s);
    }
    return $s;
}

/** Pick the current language from a content field {"en":…, "ru":…, "kk":…}. */
function L($field): string
{
    if (is_string($field)) {
        return $field;
    }
    if (is_array($field)) {
        return (string) ($field[LANG] ?? '');
    }
    return '';
}

/** URL of the current page in another language (keeps other query params). */
function lang_url(string $lang): string
{
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
    $q = $_GET;
    $q['lang'] = $lang;
    return $path . '?' . http_build_query($q);
}

/** Page-relative link that does not need ?lang= (the cookie carries the language). */
function url(string $page): string
{
    return $page === 'index' ? './' : $page . '.php';
}

/** "7 places" with the right plural form: plural.<key> holds en one|other, ru one|few|many, kk one form. */
function plural(int $n, string $key): string
{
    $f = explode('|', t('plural.' . $key));
    if (LANG === 'ru') {
        $m10 = $n % 10; $m100 = $n % 100;
        $i = ($m10 === 1 && $m100 !== 11) ? 0 : (($m10 >= 2 && $m10 <= 4 && ($m100 < 12 || $m100 > 14)) ? 1 : 2);
    } else {
        $i = $n === 1 ? 0 : 1;
    }
    return $n . ' ' . ($f[min($i, count($f) - 1)] ?? '');
}
