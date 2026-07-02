<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM مشاريع');
        $stmt->execute();
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($projects);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    try {
        // Validate project ID
        if (!isset($input_data['id']) || !is_numeric($input_data['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid project ID'));
            exit;
        }
        $project_id = $input_data['id'];
        
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM مشاريع WHERE id = :id');
        $stmt->bindParam(':id', $project_id);
        $stmt->execute();
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Check if project exists
        if (!$project) {
            http_response_code(404);
            echo json_encode(array('error' => 'Project not found'));
            exit;
        }
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($project);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_by_name') {
    try {
        // Validate project name
        if (!isset($input_data['name']) || empty($input_data['name'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid project name'));
            exit;
        }
        $project_name = $input_data['name'];
        
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM مشاريع WHERE name = :name');
        $stmt->bindParam(':name', $project_name);
        $stmt->execute();
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Check if project exists
        if (!$project) {
            http_response_code(404);
            echo json_encode(array('error' => 'Project not found'));
            exit;
        }
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($project);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    try {
        // Validate project data
        if (!isset($input_data['name']) || empty($input_data['name']) ||
            !isset($input_data['description']) || empty($input_data['description'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid project data'));
            exit;
        }
        $project_name = $input_data['name'];
        $project_description = $input_data['description'];
        
        // Prepare SQL query
        $stmt = $pdo->prepare('INSERT INTO مشاريع (name, description) VALUES (:name, :description)');
        $stmt->bindParam(':name', $project_name);
        $stmt->bindParam(':description', $project_description);
        $stmt->execute();
        
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Project created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    try {
        // Validate project ID and data
        if (!isset($input_data['id']) || !is_numeric($input_data['id']) ||
            !isset($input_data['name']) || empty($input_data['name']) ||
            !isset($input_data['description']) || empty($input_data['description'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid project ID or data'));
            exit;
        }
        $project_id = $input_data['id'];
        $project_name = $input_data['name'];
        $project_description = $input_data['description'];
        
        // Prepare SQL query
        $stmt = $pdo->prepare('UPDATE مشاريع SET name = :name, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $project_id);
        $stmt->bindParam(':name', $project_name);
        $stmt->bindParam(':description', $project_description);
        $stmt->execute();
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Project updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        // Validate project ID
        if (!isset($input_data['id']) || !is_numeric($input_data['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid project ID'));
            exit;
        }
        $project_id = $input_data['id'];
        
        // Prepare SQL query
        $stmt = $pdo->prepare('DELETE FROM مشاريع WHERE id = :id');
        $stmt->bindParam(':id', $project_id);
        $stmt->execute();
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Project deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}