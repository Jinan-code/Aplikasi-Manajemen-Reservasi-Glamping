<?php
require 'backend/config/config_sqlite.php';
$conn = getDBConnection();
$stmt = $conn->query('SELECT COUNT(*) as cnt FROM bookings');
echo 'Total bookings: ' . $stmt->fetchColumn() . PHP_EOL;
$stmt = $conn->query('SELECT id, booking_code, user_id, equipment_id, start_date, end_date, status, payment_status FROM bookings ORDER BY id DESC LIMIT 10');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' | ' . $row['booking_code'] . ' | user=' . $row['user_id'] . ' | equip=' . $row['equipment_id'] . ' | ' . $row['start_date'] . ' -> ' . $row['end_date'] . ' | ' . $row['status'] . ' | ' . $row['payment_status'] . PHP_EOL;
}
?>