<?php
require_once '../config/config_sqlite.php';

$conn = getDBConnection();

// Get all equipment
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['id']) && !isset($_GET['check_availability'])) {
    $stmt = $conn->query("
        SELECT e.*, c.name as category_name 
        FROM equipment e 
        LEFT JOIN categories c ON e.category_id = c.id
        ORDER BY e.created_at DESC
    ");
    $equipment = $stmt->fetchAll(PDO::FETCH_ASSOC);
    sendJSON($equipment);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    // Get equipment by ID
    $stmt = $conn->prepare("
        SELECT e.*, c.name as category_name 
        FROM equipment e 
        LEFT JOIN categories c ON e.category_id = c.id
        WHERE e.id = ?
    ");
    $stmt->execute([$_GET['id']]);
    $equipment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$equipment) {
        sendJSON(['message' => 'Equipment not found'], 404);
    }
    
    sendJSON($equipment);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['check_availability'])) {
    // Check availability
    $equipmentId = $_GET['equipment_id'] ?? '';
    $startDate = $_GET['start_date'] ?? '';
    $endDate = $_GET['end_date'] ?? '';
    
    $stmt = $conn->prepare("SELECT stock_total FROM equipment WHERE id = ?");
    $stmt->execute([$equipmentId]);
    $equipment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$equipment) {
        sendJSON(['message' => 'Equipment not found'], 404);
    }
    
    $stmt = $conn->prepare("
        SELECT SUM(quantity) as booked
        FROM bookings
        WHERE equipment_id = ?
          AND status IN ('pending', 'confirmed')
          AND NOT (end_date < ? OR start_date > ?)
    ");
    $stmt->execute([$equipmentId, $startDate, $endDate]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $booked = $result['booked'] ?? 0;
    $available = $equipment['stock_total'] - $booked;
    
    sendJSON([
        'available' => $available,
        'total' => $equipment['stock_total'],
        'booked' => $booked
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create equipment
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $data = getRequestData();
    $stmt = $conn->prepare("
        INSERT INTO equipment (name, category_id, description, stock_total, daily_rate, image_url) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $data['name'],
        $data['category_id'],
        $data['description'],
        $data['stock_total'],
        $data['daily_rate'],
        $data['image_url'] ?? null
    ]);
    
    $equipmentId = $conn->lastInsertId();
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'CREATE_EQUIPMENT', "Created equipment: " . $data['name']]);
    
    sendJSON(['message' => 'Equipment created', 'id' => $equipmentId], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($_GET['id'])) {
    // Update equipment
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $data = getRequestData();
    $stmt = $conn->prepare("
        UPDATE equipment 
        SET name = ?, category_id = ?, description = ?, stock_total = ?, daily_rate = ?, image_url = ? 
        WHERE id = ?
    ");
    $stmt->execute([
        $data['name'],
        $data['category_id'],
        $data['description'],
        $data['stock_total'],
        $data['daily_rate'],
        $data['image_url'] ?? null,
        $_GET['id']
    ]);
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'UPDATE_EQUIPMENT', "Updated equipment ID: " . $_GET['id']]);
    
    sendJSON(['message' => 'Equipment updated']);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    // Delete equipment
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $stmt = $conn->prepare("DELETE FROM equipment WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'DELETE_EQUIPMENT', "Deleted equipment ID: " . $_GET['id']]);
    
    sendJSON(['message' => 'Equipment deleted']);
}
?>
