-- MySQL schema for InfinityFree (phpMyAdmin → select your database → Import / SQL tab).
-- Timestamps are UNIX integers (same code runs on SQLite locally).

CREATE TABLE IF NOT EXISTS users (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(64)  NOT NULL UNIQUE,            -- stored lower-case
  pass_hash  VARCHAR(255) NOT NULL,                   -- password_hash() output, never plaintext
  role       ENUM('owner','viewer') NOT NULL DEFAULT 'viewer',
  created_at INT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS login_attempts (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ip_hash    CHAR(64) NOT NULL,                       -- HMAC-SHA256(ip, pepper): no raw IPs
  user_hash  CHAR(64) NOT NULL,
  success    TINYINT(1) NOT NULL,
  created_at INT UNSIGNED NOT NULL,
  KEY idx_ip (ip_hash, created_at),
  KEY idx_user (user_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS messages (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(80)   NOT NULL,
  email      VARCHAR(254)  NOT NULL,
  message    VARCHAR(2000) NOT NULL,
  ip_hash    CHAR(64) NOT NULL,
  created_at INT UNSIGNED NOT NULL,
  KEY idx_ip (ip_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create accounts: generate the hash on YOUR computer, then paste it here.
--   php tools/hash_password.php          (prompts for the password, prints the hash)
-- INSERT INTO users (username, pass_hash, role, created_at)
--   VALUES ('owner',  '<paste hash>', 'owner',  UNIX_TIMESTAMP());
-- INSERT INTO users (username, pass_hash, role, created_at)
--   VALUES ('teacher', '<paste hash of a throw-away password>', 'viewer', UNIX_TIMESTAMP());
