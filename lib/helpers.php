<?php

function start_app_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function redirect(string $path): void
{
    $base = defined('APP_BASE') ? APP_BASE : '';
    if ($base !== '' && str_starts_with($path, '/') && !str_starts_with($path, $base . '/')) {
        $path = $base . $path;
    }
    header('Location: ' . $path);
    exit;
}

function flash(string $message, string $category = 'success'): void
{
    $_SESSION['flashes'][] = [
        'message' => $message,
        'category' => $category,
    ];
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

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        redirect('/admin-login');
    }
}

function student_logged_in(): bool
{
    return !empty($_SESSION['student_logged_in']) && !empty($_SESSION['student_id']);
}
