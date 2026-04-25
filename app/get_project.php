<?php
header('Content-Type: application/json');
require_once '../config/db.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($project) {
        echo json_encode([
            'success' => true,
            'project' => [
                'id' => $project['id'],
                'title' => htmlspecialchars($project['title']),
                'description' => nl2br(htmlspecialchars($project['description'])),
                'image' => $project['image'] ?? 'https://via.placeholder.com/600x400'
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Project not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No project ID provided']);
}
?>