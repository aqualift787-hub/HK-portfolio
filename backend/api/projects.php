<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = $_GET['id']   ?? null;
$slug   = $_GET['slug'] ?? null;

// GET /projects.php              → list (public)
// GET /projects.php?slug=xxx     → single by slug (public)
// GET /projects.php?id=xxx       → single by id (public)
if ($method === 'GET') {
    if ($slug) {
        $p = db_find_one('projects', 'slug', $slug);
        if (!$p) error('Project not found', 404);
        send($p);
    }
    if ($id) {
        $p = db_find_one('projects', '_id', $id);
        if (!$p) error('Project not found', 404);
        send($p);
    }
    // List
    $status   = $_GET['status']   ?? 'published';
    $category = $_GET['category'] ?? null;
    $featured = $_GET['featured'] ?? null;

    $all = db_find_all('projects', function($p) use ($status, $category, $featured) {
        if ($status   && ($p['status']   ?? '') !== $status)            return false;
        if ($category && ($p['category'] ?? '') !== $category)          return false;
        if ($featured !== null && ($p['featured'] ?? false) !== ($featured === 'true')) return false;
        return true;
    });

    usort($all, fn($a,$b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));
    send($all);
}

// POST /projects.php  → create (admin)
if ($method === 'POST') {
    require_admin();
    $body = body();
    if (empty($body['title']) || empty($body['slug'])) error('Title and slug required');
    $p = db_insert('projects', $body);
    send($p, 'Project created', 201);
}

// PUT /projects.php?id=xxx  → update (admin)
if ($method === 'PUT') {
    require_admin();
    if (!$id) error('ID required');
    $body = body();
    $p    = db_update('projects', $id, $body);
    if (!$p) error('Project not found', 404);
    send($p, 'Project updated');
}

// DELETE /projects.php?id=xxx  → delete (admin)
if ($method === 'DELETE') {
    require_admin();
    if (!$id) error('ID required');
    if (!db_delete('projects', $id)) error('Project not found', 404);
    send(null, 'Project deleted');
}

error('Method not allowed', 405);
