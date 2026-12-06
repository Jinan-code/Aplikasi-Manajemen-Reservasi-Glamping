<?php
require_once '../config/config_sqlite.php';

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get all categories
    $stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    sendJSON($categories);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create category
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $data = getRequestData();
    
    $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$data['name'], $data['description'] ?? null]);
    
    sendJSON(['message' => 'Category created', 'id' => $conn->lastInsertId()], 201);
}
?>
