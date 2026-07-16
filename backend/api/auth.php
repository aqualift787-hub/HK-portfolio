<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// POST /auth.php?action=login
if ($method === 'POST' && $action === 'login') {
    $body     = body();
    $identifier = trim($body['email'] ?? '');
    $password = trim($body['password'] ?? '');

    if (!$identifier || !$password) error('Email/username and password required');

    $user = null;
    $users = db_read('users');
    $input = strtolower($identifier);
    foreach ($users as $candidate) {
        $candidateEmail = strtolower(trim($candidate['email'] ?? ''));
        $candidateUsername = strtolower(trim($candidate['username'] ?? ''));
        if ($candidateEmail === $input || $candidateUsername === $input) {
            $user = $candidate;
            break;
        }
    }

    if (!$user || !password_verify($password, $user['password'])) {
        error('Invalid credentials', 401);
    }

    $token = generate_token();
    save_token($token, $user);

    // Remove password from response
    unset($user['password']);
    send(['access' => $token, 'user' => $user], 'Login successful');
}

// POST /auth.php?action=refresh
if ($method === 'POST' && $action === 'refresh') {
    // For simplicity, re-validate existing token and return same token
    $t = validate_token();
    $user = db_find_one('users', '_id', $t['user_id']);
    if (!$user) error('User not found', 401);
    unset($user['password']);
    send(['access' => substr($_SERVER['HTTP_AUTHORIZATION'], 7), 'user' => $user], 'Token valid');
}

// POST /auth.php?action=forgot-password
if ($method === 'POST' && $action === 'forgot-password') {
    $body = body();
    $identifier = trim($body['identifier'] ?? '');
    $password = trim($body['password'] ?? '');
    $confirmPassword = trim($body['confirmPassword'] ?? '');

    if (!$identifier) error('Email or username required');
    if (!$password || !$confirmPassword) error('New password and confirmation required');
    if ($password !== $confirmPassword) error('Passwords do not match');
    if (strlen($password) < 6) error('Password must be at least 6 characters');

    $users = db_read('users');
    $user = null;
    $input = strtolower($identifier);
    foreach ($users as $candidate) {
        $candidateEmail = strtolower(trim($candidate['email'] ?? ''));
        $candidateUsername = strtolower(trim($candidate['username'] ?? ''));
        if ($candidateEmail === $input || $candidateUsername === $input) {
            $user = $candidate;
            break;
        }
    }

    if (!$user) {
        send(null, 'If this account exists, the password has been updated.');
    }

    $updated = db_update('users', $user['_id'], [
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    if (!$updated) error('Could not reset password', 500);

    send(null, 'Password updated successfully.');
}

// POST /auth.php?action=update-credentials
if ($method === 'POST' && $action === 'update-credentials') {
    $tokenData = require_admin();
    $body = body();
    $currentPassword = trim($body['currentPassword'] ?? '');
    $newUsername = trim($body['username'] ?? '');
    $newPassword = trim($body['newPassword'] ?? '');
    $confirmPassword = trim($body['confirmPassword'] ?? '');

    $user = db_find_one('users', '_id', $tokenData['user_id']);
    if (!$user) error('User not found', 404);
    if (!$currentPassword || !password_verify($currentPassword, $user['password'])) {
        error('Current password is incorrect', 401);
    }

    if ($newUsername !== '') {
        if (strlen($newUsername) < 3) error('Username must be at least 3 characters');
        $existing = db_find_one('users', 'username', $newUsername);
        if ($existing && $existing['_id'] !== $user['_id']) error('Username already taken', 409);
        $user['username'] = $newUsername;
    }

    if ($newPassword !== '' || $confirmPassword !== '') {
        if ($newPassword === '') error('New password is required');
        if ($confirmPassword === '') error('Please confirm the new password');
        if ($newPassword !== $confirmPassword) error('New passwords do not match');
        if (strlen($newPassword) < 6) error('New password must be at least 6 characters');
        $user['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
    }

    $updated = db_update('users', $user['_id'], [
        'username' => $user['username'],
        'password' => $user['password'],
    ]);
    if (!$updated) error('Could not update credentials', 500);
    unset($updated['password']);
    send($updated, 'Credentials updated successfully');
}

// POST /auth.php?action=logout
if ($method === 'POST' && $action === 'logout') {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (str_starts_with($header, 'Bearer ')) {
        delete_token(substr($header, 7));
    }
    send(null, 'Logged out');
}

error('Invalid action', 404);
