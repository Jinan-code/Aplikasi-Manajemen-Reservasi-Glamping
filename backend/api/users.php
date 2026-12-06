<?php
require_once '../config/config_sqlite.php';

$user = authenticate();
requireRole($user, 'admin');

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get all users
    $role = $_GET['role'] ?? null;
    
    if ($role) {
        $stmt = $conn->prepare("SELECT id, email, name, phone, role, created_at FROM users WHERE role = ? ORDER BY created_at DESC");
        $stmt->execute([$role]);
    } else {
        $stmt = $conn->query("SELECT id, email, name, phone, role, created_at FROM users ORDER BY created_at DESC");
    }
    
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    sendJSON($users);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create user
    $data = getRequestData();
    
    // Check existing email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    if ($stmt->fetch()) {
        sendJSON(['message' => 'Email sudah terdaftar'], 400);
    }
    
    $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (email, password, name, phone, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['email'],
        $hashedPassword,
        $data['name'],
        $data['phone'] ?? null,
        $data['role'] ?? 'user'
    ]);
    
    $userId = $conn->lastInsertId();
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'CREATE_USER', "Created user: " . $data['email'] . " with role " . ($data['role'] ?? 'user')]);
    
    sendJSON(['message' => 'User created', 'id' => $userId], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($_GET['id'])) {
    // Update user
    $data = getRequestData();
    
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, role = ? WHERE id = ?");
    $stmt->execute([
        $data['name'],
        $data['phone'] ?? null,
        $data['role'],
        $_GET['id']
    ]);
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'UPDATE_USER', "Updated user ID: " . $_GET['id']]);
    
    sendJSON(['message' => 'User updated']);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    // Delete user
    if ($_GET['id'] == $user['id']) {
        sendJSON(['message' => 'Tidak bisa menghapus akun sendiri'], 400);
    }
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'DELETE_USER', "Deleted user ID: " . $_GET['id']]);
    
    sendJSON(['message' => 'User deleted']);
}
?>
