<?php
// CLI only: prints a password_hash() for pasting into sql/setup.sql INSERTs.
// The password is read without echo and never stored anywhere.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
fwrite(STDERR, "Password (min 12 chars, hidden): ");
system('stty -echo 2>/dev/null');
$pw = rtrim((string) fgets(STDIN), "\r\n");
system('stty echo 2>/dev/null');
fwrite(STDERR, "\n");
if (mb_strlen($pw) < 12) {
    fwrite(STDERR, "Too short: use at least 12 characters.\n");
    exit(1);
}
$algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
echo password_hash($pw, $algo), "\n";
