<?php

require_once __DIR__ . '/lib/env.php';

define('DB_HOST', $_ENV['MYSQL_HOST'] ?? '127.0.0.1');
define('DB_PORT', (int) ($_ENV['MYSQL_PORT'] ?? 3307));
define('DB_NAME', $_ENV['MYSQL_DATABASE'] ?? 'college_project_2');
define('DB_USER', $_ENV['MYSQL_USER'] ?? 'root');
define('DB_PASS', $_ENV['MYSQL_PASSWORD'] ?? '');

define('BREVO_API_KEY', $_ENV['BREVO_API_KEY'] ?? '');
define('BREVO_SENDER_EMAIL', $_ENV['BREVO_SENDER_EMAIL'] ?? '');