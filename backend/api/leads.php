<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = $_GET['id'] ?? null;

// POST /leads.php  → public contact form submission
if ($method === 'POST' && !$id) {
    $body = body();
    if (empty($body['name']))    error('Name is required');
    if (empty($body['email']))   error('Email is required');
    if (empty($body['message'])) error('Message is required');

    $body['status'] = 'new';
    $body['ip']     = $_SERVER['REMOTE_ADDR'] ?? '';
    $lead = db_insert('leads', $body);
    send(['id' => $lead['_id']], "Message received! I'll get back to you within 24 hours.", 201);
}

// GET /leads.php  → admin list
if ($method === 'GET') {
    require_admin();
    $status = $_GET['status'] ?? null;
    $page   = (int)($_GET['page']  ?? 1);
    $limit  = (int)($_GET['limit'] ?? 20);

    $all = db_find_all('leads', $status ? fn($l) => ($l['status'] ?? '') === $status : null);
    usort($all, fn($a,$b) => strtotime($b['createdAt']) - strtotime($a['createdAt']));

    $total  = count($all);
    $leads  = array_slice($all, ($page - 1) * $limit, $limit);
    send(['leads' => array_values($leads), 'total' => $total, 'page' => $page, 'pages' => (int)ceil($total / $limit)]);
}

// PUT /leads.php?id=xxx  → update lead details/status (admin)
if ($method === 'PUT') {
    require_admin();
    if (!$id) error('ID required');
    $body = body();
    $lead = db_update('leads', $id, $body);
    if (!$lead) error('Lead not found', 404);
    send($lead, 'Lead updated');
}

// DELETE /leads.php?id=xxx  → remove a lead (admin)
if ($method === 'DELETE') {
    require_admin();
    if (!$id) error('ID required');
    $deleted = db_delete('leads', $id);
    if (!$deleted) error('Lead not found', 404);
    send([], 'Lead deleted');
}

error('Method not allowed', 405);
