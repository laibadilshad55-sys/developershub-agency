<<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';  // ← YEH IMPORTANT HAI

require_once 'permissions.php';

// Check permission
if(!hasPermission('view_services')) {
    header('Location: dashboard.php?error=access_denied');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];
    $price = $_POST['price'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Remove features column
$sql = "INSERT INTO services (title, description, icon, price, image, is_active) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
$stmt->execute([$title, $description, $icon, $price, $_POST['image'], $is_active]);    
    header('Location: view_services.php?msg=added');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3>Add New Service</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Service Title *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Description *</label>
                                <textarea name="description" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Icon (FontAwesome class)</label>
                                <input type="text" name="icon" class="form-control" placeholder="fa-code">
                            </div>
                            <div class="mb-3">
                                <label>Price ($)</label>
                                <input type="number" name="price" class="form-control" step="0.01">
                            </div>
                            <div class="mb-3">
    <label>Image URL</label>
    <input type="text" name="image" class="form-control" placeholder="https://picsum.photos/id/1/300/200">
    <small class="text-muted">Enter image URL for this service</small>
</div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" checked>
                                <label class="form-check-label">Active</label>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Service</button>
                            <a href="view_services.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>