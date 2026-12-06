<?php
/**
 * Optional. Copy to config.php (git-ignored) to override the defaults on a host without
 * environment variables (e.g. InfinityFree). Environment variables win over this file:
 *   SITE_URL — public base URL, e.g. https://arseniykanshin.free.je (no trailing slash)
 *   APP_ENV  — 'dev' or 'production'
 * No database and no secrets are needed.
 */
return [
    // 'production' hides every content item that still contains TODO_FILL / TODO_VERIFY.
    // 'dev' shows them with a dashed outline so you can see what is missing.
    'env' => getenv('APP_ENV') ?: 'production',

    // Public base URL, used for canonical / hreflang links (no trailing slash).
    'site_url' => getenv('SITE_URL') ?: 'https://arseniykanshin.free.je',
];
