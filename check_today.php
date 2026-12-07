<?php
require 'backend/config/config_sqlite.php';
$conn = getDBConnection();
$today = date('Y-m-d');
echo "Today: $today" . PHP_EOL;
$stmt = $conn->prepare("SELECT b.id, b.booking_code, b.start_date, b.status, u.name FROM bookings b LEFT JOIN users u ON b.user_id = u.id WHERE b.start_date = ?");
$stmt->execute([$today]);
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' | ' . $row['booking_code'] . ' | ' . $row['start_date'] . ' | ' . $row['status'] . ' | ' . $row['name'] . PHP_EOL;
}
echo "--- all bookings ---" . PHP_EOL;
$stmt = $conn->query("SELECT id, booking_code, start_date, status FROM bookings");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' | ' . $row['booking_code'] . ' | ' . $row['start_date'] . ' | ' . $row['status'] . PHP_EOL;
}
?>