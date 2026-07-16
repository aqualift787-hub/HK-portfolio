<?php
function get_request_header(string $name): ?string {
    $headers = [];
    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
    }
    if (function_exists('getallheaders')) {
        $all = getallheaders();
        if (is_array($all)) {
            $headers = array_merge($headers, $all);
        }
    }

    $candidates = [
        $name,
        strtolower($name),
        'HTTP_' . str_replace('-', '_', strtoupper($name)),
        'REDIRECT_' . 'HTTP_' . str_replace('-', '_', strtoupper($name)),
    ];

    foreach ($candidates as $candidate) {
        if (isset($headers[$candidate])) return (string) $headers[$candidate];
        if (isset($_SERVER[$candidate])) return (string) $_SERVER[$candidate];
    }

    return null;
}

function get_bearer_token(): string {
    $header = get_request_header('Authorization');
    if ($header === null) {
        $header = get_request_header('X-Authorization');
    }
    if ($header === null) {
        $header = get_request_header('X-Forwarded-Access-Token');
    }
    if ($header === null) {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    }
    if ($header === null) {
        $header = '';
    }

    if (str_starts_with($header, 'Bearer ')) {
        return substr($header, 7);
    }
    if (str_starts_with($header, 'Token ')) {
        return substr($header, 6);
    }
    return trim($header);
}

function generate_token(): string {
    return bin2hex(random_bytes(32));
}

function save_token(string $token, array $user): void {
    $tokens = db_read('tokens');
    // Remove old tokens for same user
    $tokens = array_values(array_filter($tokens, fn($t) => ($t['user_id'] ?? '') !== ($user['_id'] ?? '')));
    $tokens[] = [
        'token'      => $token,
        'user_id'    => $user['_id'],
        'role'       => $user['role'],
        'expires_at' => (string) (time() + TOKEN_EXPIRY),
        'created_at' => date('c'),
    ];
    db_write('tokens', $tokens);
}

function validate_token(): array {
    $token = get_bearer_token();
    if ($token === '') error('No token provided', 401);
    $tokens  = db_read('tokens');
    foreach ($tokens as $t) {
        if (($t['token'] ?? '') === $token) {
            $expiresAt = (int) ($t['expires_at'] ?? 0);
            if ($expiresAt < time()) error('Token expired', 401);
            return $t;
        }
    }
    error('Invalid token', 401);
}

function require_admin(): array {
    $t = validate_token();
    if (!in_array($t['role'], ['admin','super-admin'])) error('Forbidden', 403);
    return $t;
}

function delete_token(string $token): void {
    $tokens = db_read('tokens');
    $tokens = array_values(array_filter($tokens, fn($t) => ($t['token'] ?? '') !== $token));
    db_write('tokens', $tokens);
}
