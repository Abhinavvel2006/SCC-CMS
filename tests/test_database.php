<?php

ini_set('display_errors', '1');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../lib/db.php';

try {
    $pdo = db();

    echo "Database connection successful!";

} catch (Throwable $e) {
    echo "<h3>Database connection failed</h3>";
    echo "<pre>";
    echo htmlspecialchars(get_class($e) . ': ' . $e->getMessage());
    echo "</pre>";
}