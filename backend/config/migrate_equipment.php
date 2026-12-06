<?php
require_once __DIR__ . '/config_sqlite.php';

$db = getDBConnection();
$db->beginTransaction();

$categories = [
    ['Kenyamanan Outdoor', 'Perlengkapan santai dan kenyamanan di alam'],
    ['Aksesori Camping', 'Aksesori tambahan untuk camping']
];

foreach ($categories as [$name, $description]) {
    $stmt = $db->prepare('INSERT OR IGNORE INTO categories (name, description) VALUES (?, ?)');
    $stmt->execute([$name, $description]);
}

$categoryIds = [];
$stmt = $db->query("SELECT id, name FROM categories WHERE name IN ('Kenyamanan Outdoor', 'Aksesori Camping')");
foreach ($stmt->fetchAll() as $category) {
    $categoryIds[$category['name']] = $category['id'];
}

$items = [
    ['Hammock Relax', 'Kenyamanan Outdoor', 'Hammock nyaman untuk bersantai di antara pepohonan', 10, 75000, 'assets/images/hammock-relax.jpeg'],
    ['Matras Inflatable', 'Kenyamanan Outdoor', 'Matras angin empuk dan ringkas untuk tidur lebih nyaman', 15, 65000, 'assets/images/matras-inflatable.jpeg'],
    ['Lampu Lentera LED', 'Aksesori Camping', 'Lentera LED rechargeable untuk suasana malam yang hangat', 20, 30000, 'assets/images/lampu-lentera-led.jpeg'],
    ['Meja Kursi Lipat', 'Aksesori Camping', 'Satu set meja dan kursi lipat untuk makan di alam', 8, 85000, 'assets/images/meja-kursi-lipat.jpg'],
    ['Cooler Box Portable', 'Aksesori Camping', 'Cooler box untuk menjaga minuman dan makanan tetap segar', 7, 55000, 'assets/images/cooler-box-portable.webp']
];

$updates = [
    ['assets/images/matras-inflatable.jpeg', 'Matras Inflatable'],
    ['assets/images/lampu-lentera-led.jpeg', 'Lampu Lentera LED'],
    ['assets/images/meja-kursi-lipat.jpg', 'Meja Kursi Lipat'],
    ['assets/images/cooler-box-portable.webp', 'Cooler Box Portable'],
    ['assets/images/tenda-tunnel-6-orang.webp', 'Tenda Tunnel 6 Orang'],
    ['assets/images/kompor-portable.jpeg', 'Kompor Portable']
];

$update = $db->prepare('UPDATE equipment SET image_url = ? WHERE name = ?');
foreach ($updates as [$image, $name]) {
    $update->execute([$image, $name]);
}

$stmt = $db->prepare('INSERT OR IGNORE INTO equipment (name, category_id, description, stock_total, daily_rate, image_url) VALUES (?, ?, ?, ?, ?, ?)');
foreach ($items as [$name, $category, $description, $stock, $rate, $image]) {
    $stmt->execute([$name, $categoryIds[$category], $description, $stock, $rate, $image]);
}

$db->commit();
echo "Equipment migration completed.\n";
