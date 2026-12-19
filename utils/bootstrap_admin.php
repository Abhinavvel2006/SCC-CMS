<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/lib/db.php';

$username = trim(ADMIN_BOOTSTRAP_USERNAME);
$password = ADMIN_BOOTSTRAP_PASSWORD;
if ($username === '' || strlen($username) > 100 || strlen($password) < 16) {
    fwrite(STDERR, "Set ADMIN_BOOTSTRAP_USERNAME and an ADMIN_BOOTSTRAP_PASSWORD of at least 16 characters in .env before running this command.\n");
    exit(1);
}

try {
    $stmt = db()->prepare(
        'INSERT INTO admin (admin_username, admin_password_hash, is_active) VALUES (?, ?, 1)
         ON DUPLICATE KEY UPDATE admin_password_hash = VALUES(admin_password_hash), is_active = 1'
    );
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    fwrite(STDOUT, "Admin account is ready. Remove ADMIN_BOOTSTRAP_PASSWORD from .env after setup.\n");
} catch (Throwable $error) {
    fwrite(STDERR, 'Admin bootstrap failed: ' . $error->getMessage() . "\n");
    exit(1);
}
