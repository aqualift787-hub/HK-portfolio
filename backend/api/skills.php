<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $all = db_read('skills');
    usort($all, fn($a,$b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));
    send(array_values($all));
}

if ($method === 'PUT') {
    require_admin();
    $body   = body();
    $skills = $body['skills'] ?? [];
    $result = [];
    foreach ($skills as $s) {
        $existing = db_find_one('skills', 'category', $s['category']);
        if ($existing) {
            $updated = db_update('skills', $existing['_id'], $s);
            $result[] = $updated;
        } else {
            $result[] = db_insert('skills', $s);
        }
    }
    send($result, 'Skills updated');
}

error('Method not allowed', 405);
