<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=portfolio;charset=utf8mb4','root','');
$hash = password_hash('Admin@1234!', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin' OR email = 'admin@hammad.dev'");
$stmt->execute([$hash]);
$row = $pdo->query("SELECT username, email, password FROM users WHERE username = 'admin' OR email = 'admin@hammad.dev'")->fetch(PDO::FETCH_ASSOC);
echo json_encode($row, JSON_UNESCAPED_SLASHES) . PHP_EOL;
