<?php
require_once __DIR__ . '/config_sqlite.php';
$db = getDBConnection();
$accounts = [
    ['admin@demo.test', 'Admin#2026'],
    ['staff@demo.test', 'Staff#2026'],
    ['user@demo.test', 'User#2026']
];
$stmt = $db->prepare('UPDATE users SET password = ? WHERE email = ?');
foreach ($accounts as [$email, $password]) $stmt->execute([password_hash($password, PASSWORD_BCRYPT), $email]);
echo "Demo accounts updated.\n";
