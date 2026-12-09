<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';

// Préfixe de chemin : '' pour les pages à la racine, '../' pour celles du dossier admin
define('BASE', basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin' ? '../' : '');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check($token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

// À appeler au début de chaque page d'administration
function require_admin(): void
{
    if (!is_admin()) {
        redirect(BASE . 'index.php');
    }
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function take_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
