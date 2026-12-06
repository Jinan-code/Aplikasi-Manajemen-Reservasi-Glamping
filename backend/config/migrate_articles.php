<?php
require_once __DIR__ . '/config_sqlite.php';

$db = getDBConnection();
$images = [
    ['https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=85', 'tips-memilih-tenda-untuk-pemula'],
    ['https://images.unsplash.com/photo-1475483768296-6163e08872a1?auto=format&fit=crop&w=1200&q=85', 'checklist-alat-camping-lengkap'],
    ['https://images.unsplash.com/photo-1520984032042-162d526883e0?auto=format&fit=crop&w=1200&q=85', 'glamping-minimalis-budget']
];

$stmt = $db->prepare('UPDATE articles SET image_url = ? WHERE slug = ?');
foreach ($images as [$image, $slug]) {
    $stmt->execute([$image, $slug]);
}

echo "Article migration completed.\n";
