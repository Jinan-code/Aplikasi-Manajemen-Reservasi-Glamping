<?php
require 'backend/config/config_sqlite.php';
$conn = getDBConnection();
$stmt = $conn->query('SELECT id, email, name, role FROM users');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' | ' . $row['email'] . ' | ' . $row['name'] . ' | ' . $row['role'] . PHP_EOL;
}