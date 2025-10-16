<?php
function is_logged_in(): bool {
  return isset(['user']);
}
function require_login(): void {
  if (!is_logged_in()) {
    header('Location: /mycss-framework/login.php');
    exit;
  }
}
function is_admin(): bool {
  return isset(['user']) && (['user']['role'] ?? '') === 'admin';
}
function e(string ): string {
  return htmlspecialchars(, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
