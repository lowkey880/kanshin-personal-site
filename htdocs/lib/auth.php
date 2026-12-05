<?php
declare(strict_types=1);

/**
 * Authentication (docs/security.md). Real access control: every protected endpoint
 * calls require_login() / require_role(), and private photos are only reachable via
 * gallery.php, which re-checks the session on every request.
 */

const LOGIN_WINDOW = 900;      // 15 minutes
const LOGIN_MAX_IP = 5;        // failures per IP hash in the window
const LOGIN_MAX_USER = 10;     // failures per username hash in the window

/** Cheap check that does NOT start a session (and set a cookie) for anonymous visitors. */
function has_session_cookie(): bool
{
    return isset($_COOKIE['ak_sid']);
}

function is_logged_in(): bool
{
    if (!has_session_cookie()) {
        return false;
    }
    session_boot();
    return !empty($_SESSION['uid']);
}

function current_user(): ?array
{
    return is_logged_in() ? ['id' => $_SESSION['uid'], 'name' => $_SESSION['uname'], 'role' => $_SESSION['role']] : null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function is_owner(): bool
{
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'owner';
}

function login_locked(PDO $pdo, string $ipHash, string $userHash): bool
{
    $since = time() - LOGIN_WINDOW;
    $q = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND success = 0 AND created_at > ?');
    $q->execute([$ipHash, $since]);
    if ((int) $q->fetchColumn() >= LOGIN_MAX_IP) {
        return true;
    }
    $q = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE user_hash = ? AND success = 0 AND created_at > ?');
    $q->execute([$userHash, $since]);
    return (int) $q->fetchColumn() >= LOGIN_MAX_USER;
}

/**
 * Try to log in. Returns true on success. On failure (wrong credentials OR lockout) the
 * caller shows the same generic message, so attackers learn nothing.
 */
function attempt_login(string $username, string $password): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }
    $username = mb_strtolower(trim($username));
    $ipHash = ip_hash();
    $userHash = hash_hmac('sha256', $username, (string) cfg('pepper', 'pepper'));

    if (login_locked($pdo, $ipHash, $userHash)) {
        return false; // even a correct password is refused while locked out (AC-10)
    }

    $q = $pdo->prepare('SELECT id, username, pass_hash, role FROM users WHERE username = ?');
    $q->execute([$username]);
    $user = $q->fetch();

    // Always run password_verify (against a dummy hash when the user is unknown) so the
    // response time does not reveal which usernames exist.
    static $dummy = '$2y$10$usesomesillystringforsaltuo4kG0m9v7C1h6Z3o0xE2Q9s8m5a1b2c3d4e';
    $ok = password_verify($password, $user['pass_hash'] ?? $dummy) && $user;

    $ins = $pdo->prepare('INSERT INTO login_attempts (ip_hash, user_hash, success, created_at) VALUES (?,?,?,?)');
    $ins->execute([$ipHash, $userHash, $ok ? 1 : 0, time()]);
    // housekeeping: keep the table small
    $pdo->prepare('DELETE FROM login_attempts WHERE created_at < ?')->execute([time() - 86400]);

    if (!$ok) {
        return false;
    }

    session_boot();
    session_regenerate_id(true);                 // defeats session fixation
    $_SESSION['uid']   = (int) $user['id'];
    $_SESSION['uname'] = $user['username'];
    $_SESSION['role']  = $user['role'];
    $_SESSION['csrf']  = bin2hex(random_bytes(32)); // fresh CSRF token for the new session
    if (password_needs_rehash($user['pass_hash'], PASSWORD_DEFAULT)) {
        $pdo->prepare('UPDATE users SET pass_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }
    return true;
}

function do_logout(): void
{
    if (!has_session_cookie()) {
        return;
    }
    session_boot();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'],
            'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Strict']);
    }
    session_destroy();
}
