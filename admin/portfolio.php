<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';

// Handle delete
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: portfolio.php?msg=deleted');
    exit();
}

$portfolio = $pdo->query("SELECT * FROM portfolio ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 bg-dark vh-100 p-0">
                <div class="text-center py-4">
                    <i class="fas fa-code fa-3x text-white"></i>
                    <h5 class="text-white mt-2">DevelopersHub</h5>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php" class="nav-link text-white py-3 px-4">Dashboard</a>
                    <a href="services.php" class="nav-link text-white py-3 px-4">Services</a>
                    <a href="portfolio.php" class="nav-link text-white py-3 px-4 bg-primary">Portfolio</a>
                    <a href="inquiries.php" class="nav-link text-white py-3 px-4">Inquiries</a>
                    <a href="bookings.php" class="nav-link text-white py-3 px-4">Bookings</a>
                    <a href="users.php" class="nav-link text-white py-3 px-4">Users</a>
                    <a href="logout.php" class="nav-link text-white py-3 px-4">Logout</a>
                </nav>
            </div>
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h2>Portfolio Projects</h2>
                    <a href="add_portfolio.php" class="btn btn-primary">Add New Project</a>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success">Project <?php echo $_GET['msg']; ?> successfully!</div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Technologies</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($portfolio as $project): ?>
                            <tr>
                                <td><?php echo $project['id']; ?></td>
                                <td>
                                    <?php if($project['image_url']): ?>
                                        <img src="<?php echo $project['image_url']; ?>" width="50" height="50" style="object-fit: cover;">
                                    <?php else: ?>
                                        <i class="fas fa-image fa-2x text-muted"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $project['title']; ?></td>
                                <td><?php echo $project['category']; ?></td>
                                <td><?php echo $project['technologies']; ?></td>
                                <td>
                                    <a href="edit_portfolio.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="?delete=<?php echo $project['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this project?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>