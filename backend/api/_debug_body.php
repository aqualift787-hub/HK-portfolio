<?php
header('Content-Type: application/json');
$raw = file_get_contents('php://input');
echo json_encode(['raw' => $raw, 'post' => $_POST, 'server' => $_SERVER['CONTENT_TYPE'] ?? null, 'method' => $_SERVER['REQUEST_METHOD'] ?? null], JSON_UNESCAPED_SLASHES);
