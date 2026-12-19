<?php

require_once __DIR__ . '/lib/env.php';

function config_value(string $name, string $default = ''): string
{
    $value = $_ENV[$name] ?? getenv($name);
    return $value === false || $value === null ? $default : (string) $value;
}

define('APP_ENV', strtolower(config_value('APP_ENV', 'development')));

define('DB_HOST', config_value('MYSQL_HOST', '127.0.0.1'));
define('DB_PORT', (int) config_value('MYSQL_PORT', '3306'));
define('DB_NAME', config_value('MYSQL_DATABASE', 'college_project_2'));
define('DB_USER', config_value('MYSQL_USER', 'root'));
define('DB_PASS', config_value('MYSQL_PASSWORD'));

define('ADMIN_BOOTSTRAP_USERNAME', config_value('ADMIN_BOOTSTRAP_USERNAME'));
define('ADMIN_BOOTSTRAP_PASSWORD', config_value('ADMIN_BOOTSTRAP_PASSWORD'));
