<?php
require_once 'db.php';

// Get user role and authentication token from session
$userRole = $_SESSION['userRole'];
$authToken = $_SESSION['authToken'];

// Check if user is logged in
if (!$userRole || !$authToken) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get request method and data
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($method === 'GET') {
    // Check if user is admin to allow edit and delete operations
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Select all records
    $stmt = $pdo->prepare('SELECT * FROM التقنيات');
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return records as JSON
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
}

// Handle POST request
elseif ($method === 'POST') {
    // Validate and sanitize input data
    if (!isset($data['name']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Insert new record
    $name = $pdo->quote($data['name']);
    $description = $pdo->quote($data['description']);
    $stmt = $pdo->prepare('INSERT INTO التقنيات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return new record as JSON
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record created successfully'));
}

// Handle PUT request
elseif ($method === 'PUT') {
    // Check if user is admin to allow edit operations
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate and sanitize input data
    if (!isset($data['id']) || !isset($data['name']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Update existing record
    $id = $data['id'];
    $name = $pdo->quote($data['name']);
    $description = $pdo->quote($data['description']);
    $stmt = $pdo->prepare('UPDATE التقنيات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return updated record as JSON
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record updated successfully'));
}

// Handle DELETE request
elseif ($method === 'DELETE') {
    // Check if user is admin to allow delete operations
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate and sanitize input data
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Delete existing record
    $id = $data['id'];
    $stmt = $pdo->prepare('DELETE FROM التقنيات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return success message as JSON
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record deleted successfully'));
}

// Return error message for invalid request method
else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method not allowed'));
}