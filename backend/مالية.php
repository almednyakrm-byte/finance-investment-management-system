<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate input data
if (!isset($input['id']) && !isset($input['name']) && !isset($input['description'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Sanitize input data
$input['name'] = trim($input['name'] ?? '');
$input['description'] = trim($input['description'] ?? '');

// Handle GET request
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM مالية WHERE id = :id');
    $stmt->execute(['id' => $_GET['id']]);
    $row = $stmt->fetch();
    if ($row) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
    exit;
}

// Handle POST request
if (isset($input['name']) && isset($input['description'])) {
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    $stmt = $pdo->prepare('INSERT INTO مالية (name, description) VALUES (:name, :description)');
    $stmt->execute(['name' => $input['name'], 'description' => $input['description']]);
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Created successfully']);
    exit;
}

// Handle PUT request
if (isset($input['id']) && isset($input['name']) && isset($input['description'])) {
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    $stmt = $pdo->prepare('UPDATE مالية SET name = :name, description = :description WHERE id = :id');
    $stmt->execute(['name' => $input['name'], 'description' => $input['description'], 'id' => $input['id']]);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Updated successfully']);
    exit;
}

// Handle DELETE request
if (isset($input['id'])) {
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    $stmt = $pdo->prepare('DELETE FROM مالية WHERE id = :id');
    $stmt->execute(['id' => $input['id']]);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Deleted successfully']);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Invalid request']);
exit;

?>