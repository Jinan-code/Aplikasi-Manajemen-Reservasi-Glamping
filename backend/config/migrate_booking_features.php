<?php
require __DIR__ . '/config_sqlite.php';
$c = getDBConnection();
// add payment_proof column if missing
$cols = $c->query("PRAGMA table_info(bookings)")->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('payment_proof', $cols, true)) {
    $c->exec("ALTER TABLE bookings ADD COLUMN payment_proof TEXT");
    echo "added payment_proof\n";
}
// notifications table
$c->exec("CREATE TABLE IF NOT EXISTS notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    booking_id INTEGER,
    type TEXT,
    message TEXT,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
)");
echo "notifications ready\n";
// reschedule support: ensure updated_at exists (already)
echo "done\n";
