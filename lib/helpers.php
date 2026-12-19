<?php

function start_app_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $secure = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            $secure = true;
        }

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function redirect(string $path): void
{
    if ($path === '' || !str_starts_with($path, '/') || str_starts_with($path, '//') || preg_match('/[\r\n]/', $path)) {
        $path = '/';
    }

    $base = defined('APP_BASE') ? APP_BASE : '';
    if ($base !== '' && str_starts_with($path, '/') && !str_starts_with($path, $base . '/')) {
        $path = $base . $path;
    }
    header('Location: ' . $path);
    exit;
}

function flash(string $message, string $category = 'success', array $extra = []): void
{
    $_SESSION['flashes'][] = array_merge([
        'message' => $message,
        'category' => $category,
    ], $extra);
}

function flashes(): array
{
    $messages = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $messages;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['_csrf_token'];
}

function require_csrf_token(): void
{
    $submitted = (string) ($_POST['_csrf_token'] ?? '');
    if ($submitted === '' || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(419);
        header('Content-Type: text/html; charset=UTF-8');
        echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Form expired</title>'
            . '<main><h1>Form expired</h1><p>Reload the page and submit the form again.</p></main></html>';
        exit;
    }
}

function rotate_session_id(): void
{
    session_regenerate_id(true);
    unset($_SESSION['_csrf_token']);
}

function current_app_target(): string
{
    $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $requestPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';
    $query = parse_url($requestUri, PHP_URL_QUERY);
    $base = defined('APP_BASE') ? APP_BASE : '';

    if ($base !== '' && ($requestPath === $base || str_starts_with($requestPath, $base . '/'))) {
        $requestPath = substr($requestPath, strlen($base)) ?: '/';
    }

    $requestPath = '/' . ltrim($requestPath, '/');
    $target = $requestPath . ($query !== null && $query !== '' ? '?' . $query : '');
    if (strlen($target) > 2048 || preg_match('/[\r\n]/', $target)) {
        return '/';
    }

    return $target;
}

function remember_auth_destination(string $role): void
{
    $target = current_app_target();
    $path = parse_url($target, PHP_URL_PATH) ?: '/';
    $allowed = match ($role) {
        'admin' => $path === '/admin' || str_starts_with($path, '/admin/') || $path === '/student_admission',
        'student' => $path === '/student',
        'staff' => $path === '/staff',
        default => false,
    };

    if ($allowed) {
        $_SESSION['auth_return_to'][$role] = $target;
    }
}

function auth_redirect_target(string $role, string $fallback): string
{
    $target = (string) ($_SESSION['auth_return_to'][$role] ?? '');
    unset($_SESSION['auth_return_to'][$role]);

    if ($target === '' || str_starts_with($target, '//') || preg_match('/[\r\n]/', $target)) {
        return $fallback;
    }

    $path = parse_url($target, PHP_URL_PATH) ?: '/';
    $allowed = match ($role) {
        'admin' => $path === '/admin' || str_starts_with($path, '/admin/') || $path === '/student_admission',
        'student' => $path === '/student',
        'staff' => $path === '/staff',
        default => false,
    };

    return $allowed ? $target : $fallback;
}

function clear_other_role_sessions(string $activeRole): void
{
    foreach (['admin', 'student', 'staff'] as $role) {
        if ($role === $activeRole) {
            continue;
        }
        if ($role === 'admin') {
            unset($_SESSION['admin_logged_in'], $_SESSION['admin_username']);
        } elseif ($role === 'student') {
            unset($_SESSION['student_logged_in'], $_SESSION['student_id']);
        } else {
            unset($_SESSION['staff_logged_in'], $_SESSION['staff_name']);
        }
        unset($_SESSION['auth_return_to'][$role]);
    }
}

function access_denied(): void
{
    http_response_code(403);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Access denied</title>'
        . '<main><h1>Access denied</h1><p>Your account does not have permission to view this page.</p></main></html>';
    exit;
}

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin(): void
{
    if (admin_logged_in()) {
        return;
    }

    if (!empty($_SESSION['student_logged_in']) || !empty($_SESSION['staff_logged_in'])) {
        access_denied();
    }

    remember_auth_destination('admin');
    redirect('/admin-login');
}

function require_student(): void
{
    if (student_logged_in()) {
        return;
    }

    if (admin_logged_in() || !empty($_SESSION['staff_logged_in'])) {
        access_denied();
    }

    remember_auth_destination('student');
    redirect('/student-login');
}

function require_staff(): void
{
    if (!empty($_SESSION['staff_logged_in'])) {
        return;
    }

    if (admin_logged_in() || student_logged_in()) {
        access_denied();
    }

    remember_auth_destination('staff');
    redirect('/staff-login');
}

function student_logged_in(): bool
{
    return !empty($_SESSION['student_logged_in']) && !empty($_SESSION['student_id']);
}
