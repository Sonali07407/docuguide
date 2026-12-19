<?php
// auth.php &mdash; session helpers for User Account + Admin modules
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool {
    return !empty($_SESSION['user']['isAdmin']);
}

function require_login(string $redirect = 'login.php'): void {
    if (!current_user()) {
        header('Location: ' . $redirect);
        exit;
    }
}

function require_admin(string $redirect = 'admin/login.php'): void {
    if (!current_user() || !is_admin()) {
        header('Location: ' . $redirect);
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool {
    return !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token ?? '');
}
