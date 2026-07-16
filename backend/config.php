<?php
// ── Config ────────────────────────────────────────────────
define('DATA_DIR',    __DIR__ . '/data/');
define('UPLOADS_DIR', __DIR__ . '/uploads/');
define('TOKEN_EXPIRY', 86400); // 24 hours

// ── CORS ──────────────────────────────────────────────────
$isCli = PHP_SAPI === 'cli';
if (!$isCli) {
    $allowed = [
        'http://localhost:5173',
        'http://localhost:5174',
        'http://localhost:5175',
        'http://localhost:5176',
        'http://localhost:3000',
        'http://localhost/portfolio/client',
        'http://localhost/portfolio/client-dist',
        'http://127.0.0.1:5173',
        'http://127.0.0.1:5174',
        'http://127.0.0.1:5175',
        'http://127.0.0.1:5176',
        'http://127.0.0.1:3000',
        'http://127.0.0.1/portfolio/client',
        'http://127.0.0.1/portfolio/client-dist',
        'http://localhost/portfolio',
        'http://127.0.0.1/portfolio',
    ];
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowOrigin = in_array($origin, $allowed, true) ? $origin : 'http://localhost/portfolio/client';

    header_remove('Access-Control-Allow-Origin');
    header('Access-Control-Allow-Origin: ' . $allowOrigin);
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Vary: Origin');
    header('Content-Type: application/json; charset=UTF-8');

    // ── Preflight ─────────────────────────────────────────────
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        http_response_code(204);
        exit();
    }
}
