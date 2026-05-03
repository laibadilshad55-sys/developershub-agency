<?php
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

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if(!$project) {
    header('Location: view_portfolio.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image = $_POST['image'];
    
    $sql = "UPDATE portfolio SET title=?, description=?, image=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $description, $image, $id]);
    
    header('Location: view_portfolio.php?msg=updated');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portfolio Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h3>Edit Portfolio Project</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Project Title *</label>
                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Description *</label>
                                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($project['description']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Image URL</label>
                                <input type="text" name="image" class="form-control" value="<?php echo $project['image']; ?>" placeholder="https://picsum.photos/id/1/300/200">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Project</button>
                            <a href="view_portfolio.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>