<?php
/**
 * Run this ONCE to set the correct admin password hash.
 * Open in browser: http://localhost/hammad-portfolio/backend/seed.php
 * Or run: php seed.php
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/Database.php';

$email    = 'admin@hammad.dev';
$password = 'Admin@1234!';
$hash     = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

$users = db_read('users');
$found = false;
foreach ($users as &$u) {
    if ($u['email'] === $email) {
        $u['password']  = $hash;
        $u['updatedAt'] = date('c');
        $found = true;
        break;
    }
}
if (!$found) {
    $users[] = [
        '_id'       => 'user_001',
        'username'  => 'admin',
        'email'     => $email,
        'password'  => $hash,
        'role'      => 'super-admin',
        'lastLogin' => null,
        'createdAt' => date('c'),
        'updatedAt' => date('c'),
    ];
}
db_write('users', $users);

$isCli = PHP_SAPI === 'cli';

if ($isCli) {
    echo "✅ Seed complete!\n";
    echo "Admin credentials:\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "You can now open http://localhost:5173/login\n";
    echo "⚠️ Delete this file after seeding in production!\n";
} else {
    echo "<h2 style='font-family:monospace;color:green'>✅ Seed complete!</h2>";
    echo "<p style='font-family:monospace'>Admin credentials:<br>";
    echo "<b>Email:</b> $email<br>";
    echo "<b>Password:</b> $password<br><br>";
    echo "You can now <a href='http://localhost:5173/login'>login here</a></p>";
    echo "<p style='color:red;font-family:monospace'>⚠️ Delete this file after seeding in production!</p>";
}
