<?php
function send($data, $message = 'Success', $code = 200) {
    http_response_code($code);
    echo json_encode([
        'success' => $code < 400,
        'message' => $message,
        'data'    => $data,
    ]);
    exit();
}

function error($message, $code = 400) {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message, 'data' => null]);
    exit();
}

function method(...$allowed) {
    if (!in_array($_SERVER['REQUEST_METHOD'], $allowed)) {
        error('Method not allowed', 405);
    }
}

function body() {
    $raw = file_get_contents('php://input');
    if ($raw === '') {
        return $_POST ?? [];
    }

    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        return $decoded;
    }

    $parsed = [];
    parse_str($raw, $parsed);
    return $parsed;
}
