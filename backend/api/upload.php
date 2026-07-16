<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/Auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') error('Method not allowed', 405);

require_admin();

if (empty($_FILES['file'])) error('No file provided');

$file     = $_FILES['file'];
$allowed  = ['image/jpeg','image/png','image/webp','image/gif','application/pdf'];
$maxSize  = 10 * 1024 * 1024; // 10MB

if (!in_array($file['type'], $allowed))  error('Unsupported file type');
if ($file['size'] > $maxSize)            error('File too large (max 10MB)');
if ($file['error'] !== UPLOAD_ERR_OK)    error('Upload error: ' . $file['error']);

// Generate unique filename
$ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid('upload_', true) . '.' . strtolower($ext);
$dest     = UPLOADS_DIR . $filename;

if (!is_dir(UPLOADS_DIR)) mkdir(UPLOADS_DIR, 0755, true);

if (!move_uploaded_file($file['tmp_name'], $dest)) {
    error('Failed to save file', 500);
}

// Build public URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'];
$dir      = dirname(dirname($_SERVER['PHP_SELF'])); // /backend
$url      = "$protocol://$host$dir/uploads/$filename";

send(['url' => $url, 'publicId' => $filename, 'filename' => $filename], 'File uploaded');
