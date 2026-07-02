<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

// Define allowed fields for each operation
$allowedFields = [
    'get' => ['id', 'name', 'amount'],
    'post' => ['name', 'amount'],
    'put' => ['id', 'name', 'amount'],
    'delete' => ['id']
];

// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM investments');
    $stmt->execute();
    $investments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($investments);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate input data
    $requiredFields = ['name', 'amount'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
    }

    // Sanitize input data
    $input['name'] = trim($input['name']);
    $input['amount'] = (float) $input['amount'];

    // Insert data into database
    $stmt = $pdo->prepare('INSERT INTO investments (name, amount) VALUES (:name, :amount)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':amount', $input['amount']);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Investment created successfully']);
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Validate input data
    $requiredFields = ['id', 'name', 'amount'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
    }

    // Sanitize input data
    $input['name'] = trim($input['name']);
    $input['amount'] = (float) $input['amount'];

    // Check if investment exists
    $stmt = $pdo->prepare('SELECT * FROM investments WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    $investment = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$investment) {
        http_response_code(404);
        echo json_encode(['error' => 'Investment not found']);
        exit;
    }

    // Update data in database
    $stmt = $pdo->prepare('UPDATE investments SET name = :name, amount = :amount WHERE id = :id');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':amount', $input['amount']);
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Investment updated successfully']);
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Validate input data
    $requiredFields = ['id'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
    }

    // Check if investment exists
    $stmt = $pdo->prepare('SELECT * FROM investments WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    $investment = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$investment) {
        http_response_code(404);
        echo json_encode(['error' => 'Investment not found']);
        exit;
    }

    // Delete data from database
    $stmt = $pdo->prepare('DELETE FROM investments WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Investment deleted successfully']);
}

// Handle invalid request method
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}