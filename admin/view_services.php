<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
require_once 'permissions.php';

// Check if user has permission to view services
if(!hasPermission('view_services')) {
    header('Location: dashboard.php?error=access_denied');
    exit();
}

// Handle delete - ONLY if user has delete_services permission
if(isset($_GET['delete']) && hasPermission('delete_services')) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: view_services.php?msg=deleted');
    exit();
}

$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - DevelopersHub</title>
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
        }
        .sidebar .nav-link {
            color: white;
            padding: 15px 20px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background: #34495e;
            padding-left: 30px;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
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
                    <h2>Services</h2>
                    <div>
                        <a href="../index.php" class="btn btn-success me-2" target="_blank">
                            <i class="fas fa-globe"></i> View Website
                        </a>
                        <?php if(hasPermission('add_services')): ?>
                        <a href="add_service.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Service
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Service <?php echo $_GET['msg']; ?> successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Icon</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($services as $service): ?>
                            <tr>
                                <td><?php echo $service['id']; ?></td>
                                <td><i class="fas <?php echo $service['icon'] ?: 'fa-code'; ?> fa-2x"></i></td>
                                <td><?php echo htmlspecialchars($service['title']); ?></td>
                                <td><?php echo substr(htmlspecialchars($service['description']), 0, 100); ?>...</td>
                                <td>$<?php echo $service['price']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $service['is_active'] ? 'success' : 'danger'; ?>">
                                        <?php echo $service['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Edit Button - Sirf users with edit_services permission -->
                                    <?php if(hasPermission('edit_services')): ?>
                                    <a href="edit_service.php?id=<?php echo $service['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <?php endif; ?>
                                    
                                    <!-- Delete Button - Sirf users with delete_services permission -->
                                    <?php if(hasPermission('delete_services')): ?>
                                    <a href="?delete=<?php echo $service['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this service?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if(!hasPermission('edit_services') && !hasPermission('delete_services')): ?>
                                    <span class="text-muted">(Read only)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>