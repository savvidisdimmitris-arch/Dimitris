<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}
function current_user(): ?array {
    return isset($_SESSION['user_id']) ? [
        'user_id' => (int)$_SESSION['user_id'],
        'username' => (string)($_SESSION['username'] ?? ''),
        'role_id' => (int)($_SESSION['role_id'] ?? 0),
        'role_name' => (string)($_SESSION['role_name'] ?? ''),
    ] : null;
}
function require_login(): array {
    $user = current_user();
    if (!$user) redirect('/library/public/login.php');
    return $user;
}
function require_role(string $role): array {
    $user = require_login();
    if ($user['role_name'] !== $role) {
        http_response_code(403);
        include __DIR__ . '/forbidden.php';
        exit;
    }
    return $user;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $posted = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals(csrf_token(), $posted)) {
        http_response_code(400);
        exit('Invalid request token. Please reload the page.');
    }
}
