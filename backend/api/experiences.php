<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = $_GET['id'] ?? null;

if ($method === 'GET') {
    $all = db_read('experiences');
    usort($all, fn($a,$b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));
    send(array_values($all));
}

if ($method === 'POST') {
    require_admin();
    $body = body();
    if (empty($body['company']) || empty($body['role'])) error('Company and role required');
    $e = db_insert('experiences', $body);
    send($e, 'Experience created', 201);
}

if ($method === 'PUT') {
    require_admin();
    if (!$id) error('ID required');
    $body = body();
    $e    = db_update('experiences', $id, $body);
    if (!$e) error('Experience not found', 404);
    send($e, 'Experience updated');
}

if ($method === 'DELETE') {
    require_admin();
    if (!$id) error('ID required');
    if (!db_delete('experiences', $id)) error('Experience not found', 404);
    send(null, 'Experience deleted');
}

error('Method not allowed', 405);
