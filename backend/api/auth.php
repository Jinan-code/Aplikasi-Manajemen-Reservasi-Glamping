<?php
require_once '../config/config_sqlite.php';

$conn = getDBConnection();
$data = getRequestData();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'register') {
    // Register
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $name = $data['name'] ?? '';
    $phone = $data['phone'] ?? '';
    
    if (empty($email) || empty($password) || empty($name)) {
        sendJSON(['message' => 'Email, password, dan nama wajib diisi'], 400);
    }
    
    // Check existing email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        sendJSON(['message' => 'Email sudah terdaftar'], 400);
    }
    
    // Insert user
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (email, password, name, phone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$email, $hashedPassword, $name, $phone]);
    $userId = $conn->lastInsertId();
    
    $token = generateToken($userId, $email, 'user');
    
    sendJSON([
        'message' => 'Registrasi berhasil',
        'token' => $token,
        'user' => [
            'id' => $userId,
            'email' => $email,
            'name' => $name,
            'role' => 'user'
        ]
    ], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'login') {
    // Login
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        sendJSON(['message' => 'Email dan password wajib diisi'], 400);
    }
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user || !password_verify($password, $user['password'])) {
        sendJSON(['message' => 'Email atau password salah'], 401);
    }
    
    $token = generateToken($user['id'], $user['email'], $user['role']);
    
    sendJSON([
        'message' => 'Login berhasil',
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => $user['role']
        ]
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'profile') {
    $user = authenticate();
    
    $stmt = $conn->prepare("SELECT id, email, name, phone, role, created_at FROM users WHERE id = ?");
    $stmt->execute([$user['id']]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);
    
    sendJSON($profile);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($_GET['action']) && $_GET['action'] === 'profile') {
    $user = authenticate();
    $data = getRequestData();
    
    $name = $data['name'] ?? '';
    $phone = $data['phone'] ?? '';
    
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
    $stmt->execute([$name, $phone, $user['id']]);
    
    sendJSON(['message' => 'Profile updated successfully']);
}

sendJSON(['message' => 'Invalid request'], 400);
?>
