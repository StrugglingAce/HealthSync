<?php
// ============================================================
// Health Sync — Auth Helper
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Build an absolute URL path to a file in this project,
 * e.g. appUrl('login.php') => '/HealthSync/login.php'
 * Works regardless of subfolder depth.
 */
function appUrl(string $file): string {
    // __DIR__ is /path/to/htdocs/HealthSync/includes
    // We want  /HealthSync/filename
    $docRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
    $appRoot = rtrim(str_replace('\\', '/', realpath(__DIR__ . '/..')), '/');
    $urlPath = str_replace($docRoot, '', $appRoot);
    return $urlPath . '/' . ltrim($file, '/');
}

function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . appUrl('login.php'));
        exit;
    }
}

function redirectIfLoggedIn(): void {
    if (!empty($_SESSION['user_id'])) {
        header('Location: ' . appUrl('dashboard.php'));
        exit;
    }
}

function currentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function currentUser(): array {
    return [
        'id'       => $_SESSION['user_id']    ?? null,
        'name'     => $_SESSION['user_name']  ?? 'User',
        'email'    => $_SESSION['user_email'] ?? '',
        'initials' => strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)),
    ];
}

function loginUser(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
}

function logoutUser(): void {
    session_unset();
    session_destroy();
    header('Location: ' . appUrl('login.php'));
    exit;
}