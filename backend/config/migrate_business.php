<?php
require_once __DIR__ . '/config_sqlite.php';
$db = getDBConnection();
$columns = $db->query('PRAGMA table_info(bookings)')->fetchAll();
$existing = array_column($columns, 'name');
foreach ([
    'checkout_condition TEXT DEFAULT \'baik\'',
    'return_condition TEXT',
    'damage_notes TEXT',
    'replacement_fee REAL DEFAULT 0'
] as $definition) {
    $name = explode(' ', $definition, 2)[0];
    if (!in_array($name, $existing, true)) $db->exec("ALTER TABLE bookings ADD COLUMN $definition");
}
echo "Business migration completed.\n";
