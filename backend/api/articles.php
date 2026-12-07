<?php
require_once '../config/config_sqlite.php';

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['slug'])) {
    // Get all articles
$published = isset($_GET['published']) ? $_GET['published'] : '1';

    if ($published === '' || $published === 'all') {
        $stmt = $conn->prepare("
            SELECT a.*, u.name as author_name
            FROM articles a
            LEFT JOIN users u ON a.author_id = u.id
            ORDER BY a.created_at DESC
        ");
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("
            SELECT a.*, u.name as author_name
            FROM articles a
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.published = ?
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$published]);
    }
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendJSON($articles);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['slug'])) {
    // Get article by slug
    $stmt = $conn->prepare("
        SELECT a.*, u.name as author_name
        FROM articles a
        LEFT JOIN users u ON a.author_id = u.id
        WHERE a.slug = ?
    ");
    $stmt->execute([$_GET['slug']]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article) {
        sendJSON(['message' => 'Article not found'], 404);
    }
    
    sendJSON($article);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create article
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $data = getRequestData();
    
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title'])));
    
    $stmt = $conn->prepare("
        INSERT INTO articles (title, slug, content, author_id, image_url, published) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $data['title'],
        $slug,
        $data['content'],
        $user['id'],
        $data['image_url'] ?? null,
        $data['published'] ?? true
    ]);
    
    $articleId = $conn->lastInsertId();
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'CREATE_ARTICLE', "Created article: " . $data['title']]);
    
    sendJSON(['message' => 'Article created', 'id' => $articleId, 'slug' => $slug], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($_GET['id'])) {
    // Update article
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $data = getRequestData();
    
    // Generate slug if title changed
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title'])));
    
    $stmt = $conn->prepare("
        UPDATE articles 
        SET title = ?, slug = ?, content = ?, image_url = ?, published = ? 
        WHERE id = ?
    ");
    $stmt->execute([
        $data['title'],
        $slug,
        $data['content'],
        $data['image_url'] ?? null,
        $data['published'] ?? true,
        $_GET['id']
    ]);
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'UPDATE_ARTICLE', "Updated article ID: " . $_GET['id']]);
    
    sendJSON(['message' => 'Article updated', 'slug' => $slug]);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    // Delete article
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], 'DELETE_ARTICLE', "Deleted article ID: " . $_GET['id']]);
    
    sendJSON(['message' => 'Article deleted']);
}
?>
