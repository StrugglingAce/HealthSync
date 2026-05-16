<?php
// ============================================================
// Health Sync — Database Configuration
// ============================================================

// ── Timezone — set to match my local timezone ───────────────────────────────
// Without this, PHP defaults to UTC, causing date() to show the wrong day.
date_default_timezone_set('America/Toronto');

define('DB_HOST', 'localhost');
define('DB_NAME', 'health_sync');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$pdo_options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $pdo_options);
} catch (PDOException $e) {
    // In production, log error and show friendly message
    error_log($e->getMessage());
    die(json_encode(['error' => 'Database connection failed.']));
}