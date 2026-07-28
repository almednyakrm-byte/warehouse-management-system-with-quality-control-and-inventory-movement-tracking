<?php
// Import database connection
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to check user role
function checkUserRole($role) {
    // Assuming a session-based authentication system
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    if ($role === 'admin' && $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $warehouseId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($warehouseId === false) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid warehouse ID']);
        exit;
    }

    // Check user role
    checkUserRole('user');

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('SELECT * FROM warehouses WHERE id = :id');
    $stmt->execute([':id' => $warehouseId]);
    $warehouse = $stmt->fetch();

    // Process output
    if ($warehouse === false) {
        http_response_code(404);
        echo json_encode(['error' => 'Warehouse not found']);
    } else {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($warehouse);
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check user role
    checkUserRole('admin');

    // Read input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $address = filter_var($inputData['address'] ?? null, FILTER_SANITIZE_STRING);
    if ($name === false || $address === false) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('INSERT INTO warehouses (name, address) VALUES (:name, :address)');
    $stmt->execute([':name' => $name, ':address' => $address]);
    $warehouseId = $pdo->lastInsertId();

    // Process output
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $warehouseId, 'name' => $name, 'address' => $address]);
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check user role
    checkUserRole('admin');

    // Read input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $warehouseId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $address = filter_var($inputData['address'] ?? null, FILTER_SANITIZE_STRING);
    if ($warehouseId === false || $name === false || $address === false) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('UPDATE warehouses SET name = :name, address = :address WHERE id = :id');
    $stmt->execute([':id' => $warehouseId, ':name' => $name, ':address' => $address]);

    // Process output
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Warehouse not found']);
    } else {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['id' => $warehouseId, 'name' => $name, 'address' => $address]);
    }
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check user role
    checkUserRole('admin');

    // Read input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $warehouseId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    if ($warehouseId === false) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid warehouse ID']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('DELETE FROM warehouses WHERE id = :id');
    $stmt->execute([':id' => $warehouseId]);

    // Process output
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Warehouse not found']);
    } else {
        http_response_code(204);
    }
}