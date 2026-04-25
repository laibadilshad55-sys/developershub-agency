<?php
require_once '../config/db.php';
require_once '../middleware/auth_jwt.php';

$method = $_SERVER['REQUEST_METHOD'];

// Public endpoints (no auth required)
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $query = "SELECT * FROM services WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->execute();
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    } else {
        $query = "SELECT * FROM services WHERE is_active = 1";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    exit();
}

// Protected endpoints (JWT required)
$user = authenticateAPI(); // This will validate JWT token

switch($method) {
    case 'POST':
        // Add service logic here
        break;
    case 'PUT':
        // Update service logic here
        break;
    case 'DELETE':
        // Delete service logic here
        break;
}
?>