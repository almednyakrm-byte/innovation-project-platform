<?php
// Import database connection file
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to check if user is logged in
function isLoggedIn() {
    // Implement your own logic to check if user is logged in
    // For demonstration purposes, assume a logged-in user
    return true;
}

// Function to check if user is admin
function isAdmin() {
    // Implement your own logic to check if user is admin
    // For demonstration purposes, assume an admin user
    return true;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input parameters
    $projectId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // Prepare and execute SQL query to retrieve projects
    if ($projectId) {
        $stmt = $pdo->prepare('SELECT * FROM مشاريع WHERE id = :id');
        $stmt->execute([':id' => $projectId]);
        $project = $stmt->fetch();
        
        if (!$project) {
            http_response_code(404);
            echo json_encode(['error' => 'Project not found']);
            exit;
        }
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($project);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM مشاريع');
        $stmt->execute();
        $projects = $stmt->fetchAll();
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($projects);
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // Get input data from request body
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input data
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);
    
    if (!$name || !$description) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }
    
    // Prepare and execute SQL query to create a new project
    $stmt = $pdo->prepare('INSERT INTO مشاريع (name, description) VALUES (:name, :description)');
    $stmt->execute([':name' => $name, ':description' => $description]);
    
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project created successfully']);
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // Get input data from request body
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input data
    $projectId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);
    
    if (!$projectId || !$name || !$description) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }
    
    // Prepare and execute SQL query to update a project
    $stmt = $pdo->prepare('UPDATE مشاريع SET name = :name, description = :description WHERE id = :id');
    $stmt->execute([':id' => $projectId, ':name' => $name, ':description' => $description]);
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project updated successfully']);
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // Get input data from request body
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input data
    $projectId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    
    if (!$projectId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }
    
    // Prepare and execute SQL query to delete a project
    $stmt = $pdo->prepare('DELETE FROM مشاريع WHERE id = :id');
    $stmt->execute([':id' => $projectId]);
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project deleted successfully']);
}