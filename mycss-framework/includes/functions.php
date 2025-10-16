<?php
session_start();

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect(string $path): void {
    header("Location: {$path}");
    exit;
}

function sanitize(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function requireAuth(): void {
    if (!isLoggedIn()) {
        redirect('/mycss-framework/login.php');
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        redirect('/mycss-framework/home.php');
    }
}
