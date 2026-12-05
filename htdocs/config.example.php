<?php
/**
 * Copy this file to config.php and fill in real values.
 * config.php is git-ignored and must never be committed or submitted.
 */
return [
    // 'production' hides every content item that still contains TODO_FILL / TODO_VERIFY.
    // 'dev' shows them with a dashed outline so you can see what is missing.
    'env' => 'production',

    // Public base URL, used for canonical / hreflang links (no trailing slash).
    'site_url' => 'https://YOUR-SUBDOMAIN.free.nf',

    // Database. InfinityFree: Control Panel → MySQL Databases shows host, name and user.
    // Leave dsn empty to run without a database (contact form and login then show a
    // friendly "temporarily unavailable" message).
    // Local development can use SQLite: 'sqlite:' . __DIR__ . '/../.local/site.sqlite'
    'db' => [
        'dsn'  => 'mysql:host=sqlXXX.infinityfree.com;dbname=if0_XXXXXXXX_site;charset=utf8mb4',
        'user' => 'if0_XXXXXXXX',
        'pass' => 'CHANGE_ME',
    ],

    // Random secret used to hash visitor IPs for rate limiting (never store raw IPs).
    // Generate: php -r "echo bin2hex(random_bytes(32));"
    'pepper' => 'CHANGE_ME_TO_64_RANDOM_HEX_CHARS',

    // Folder with private photos. Protected by a deny-all .htaccess and served only by
    // gallery.php after a session check.
    'private_dir' => __DIR__ . '/private_store',

    // Session lifetime limits (seconds).
    'session_idle'     => 1800,  // 30 min of inactivity
    'session_absolute' => 28800, // 8 h max
];
