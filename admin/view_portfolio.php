<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
require_once 'permissions.php';

// Check if user has permission to view portfolio
if(!hasPermission('view_portfolio')) {
    header('Location: dashboard.php?error=access_denied');
    exit();
}

// Handle delete - ONLY if user has delete_portfolio permission (Super Admin and Admin only)
if(isset($_GET['delete']) && hasPermission('delete_portfolio')) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: view_portfolio.php?msg=deleted');
    exit();
}

$stmt = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC");
$portfolio = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Portfolio - DevelopersHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            z-index: 100;
        }
        
        .sidebar .nav-link {
            color: white;
            padding: 15px 20px;
            transition: all 0.3s;
            display: block;
        }
        
        .sidebar .nav-link:hover {
            background: #34495e;
            padding-left: 30px;
        }
        
        .sidebar .nav-link.active {
            background: #3498db;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            background: #f5f5f5;
            min-height: 100vh;
        }
        
        .portfolio-card {
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .portfolio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center py-4">
                    <i class="fas fa-code fa-3x text-white"></i>
                    <h5 class="text-white mt-2">DevelopersHub</h5>
                </div>
                <?php include 'sidebar.php'; ?>
            </div>
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Portfolio Projects</h2>
                    <div>
                        <a href="../index.php" class="btn btn-success me-2" target="_blank">
                            <i class="fas fa-globe"></i> View Website
                        </a>
                        <?php if(hasPermission('add_portfolio')): ?>
                        <a href="add_portfolio.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Project
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                        if($_GET['msg'] == 'added') echo 'Project added successfully!';
                        elseif($_GET['msg'] == 'updated') echo 'Project updated successfully!';
                        elseif($_GET['msg'] == 'deleted') echo 'Project deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(count($portfolio) > 0): ?>
                    <div class="row">
                        <?php foreach($portfolio as $project): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card portfolio-card h-100">
                                <?php if(!empty($project['image'])): ?>
                                    <img src="<?php echo $project['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($project['title']); ?>">
                                <?php else: ?>
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-image fa-3x text-white"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h5>
                                    <p class="card-text text-muted">
                                        <?php echo substr(htmlspecialchars($project['description']), 0, 100); ?>...
                                    </p>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <!-- Edit Button - Sirf users with edit_portfolio permission -->
                                    <?php if(hasPermission('edit_portfolio')): ?>
                                    <a href="edit_portfolio.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <?php endif; ?>
                                    
                                    <!-- Delete Button - Sirf users with delete_portfolio permission -->
                                    <?php if(hasPermission('delete_portfolio')): ?>
                                    <a href="?delete=<?php echo $project['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this project?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if(!hasPermission('edit_portfolio') && !hasPermission('delete_portfolio')): ?>
                                    <span class="text-muted">(Read only)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                        <h5>No Portfolio Projects Yet</h5>
                        <p>Click the "Add New Project" button to create your first portfolio item.</p>
                        <a href="add_portfolio.php" class="btn btn-primary">Add Your First Project</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>