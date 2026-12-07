<?php
require 'backend/config/config_sqlite.php';
$conn = getDBConnection();
$stmt = $conn->query('SELECT id, email, name, role FROM users');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' | ' . $row['email'] . ' | ' . $row['name'] . ' | ' . $row['role'] . PHP_EOL;
}
echo "--- bookings with user join ---" . PHP_EOL;
$stmt = $conn->query('SELECT b.id, b.booking_code, b.user_id, u.name as user_name, u.email as user_email FROM bookings b LEFT JOIN users u ON b.user_id = u.id');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' | ' . $row['booking_code'] . ' | user_id=' . $row['user_id'] . ' | user_name=' . ($row['user_name'] ?? 'NULL') . ' | user_email=' . ($row['user_email'] ?? 'NULL') . PHP_EOL;
}
?>