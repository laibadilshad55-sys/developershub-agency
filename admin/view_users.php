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

// Handle delete
if(isset($_GET['delete']) && $_GET['delete'] != $_SESSION['admin_id']) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: view_users.php?msg=deleted');
    exit();
}

// Check if created_at column exists, if not, select without it
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll();
    $has_created_at = true;
} catch(PDOException $e) {
    // If created_at doesn't exist, select specific columns
    $stmt = $pdo->query("SELECT id, username, email, role FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll();
    $has_created_at = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - DevelopersHub</title>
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
        .table th {
            background: #2c3e50;
            color: white;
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
                    <h2>System Users</h2>
                    <div>
                        <a href="../index.php" class="btn btn-success me-2" target="_blank">
                            <i class="fas fa-globe"></i> View Website
                        </a>
                        <a href="add_user.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New User
                        </a>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                        if($_GET['msg'] == 'added') echo 'User added successfully!';
                        elseif($_GET['msg'] == 'updated') echo 'User updated successfully!';
                        elseif($_GET['msg'] == 'deleted') echo 'User deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <?php if($has_created_at): ?>
                                    <th>Created At</th>
                                <?php endif; ?>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($users) > 0): ?>
                                <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($user['username']); ?>
                                        <?php if($user['id'] == $_SESSION['admin_id']): ?>
                                            <span class="badge bg-primary ms-1">You</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo isset($user['email']) ? htmlspecialchars($user['email']) : '-'; ?></td>
                                    <td>
                                        <td>
    <span class="badge bg-<?php 
        echo $user['role'] == 'super_admin' ? 'danger' : 
             ($user['role'] == 'admin' ? 'warning' : 
             ($user['role'] == 'manager' ? 'info' : 'secondary')); 
    ?>">
        <?php echo ucfirst($user['role'] ?? 'editor'); ?>
    </span>
</td>
                                    </td>
                                    <?php if($has_created_at): ?>
                                        <td><?php echo isset($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : '-'; ?></td>
                                    <?php endif; ?>
                                   <td>
    <!-- Edit Button Logic -->
    <?php if($_SESSION['admin_role'] == 'super_admin' || $user['id'] == $_SESSION['admin_id']): ?>
        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
    <?php else: ?>
        <button class="btn btn-sm btn-secondary" disabled title="Only Super Admin can edit others">
            <i class="fas fa-lock"></i> Edit
        </button>
    <?php endif; ?>
    
    <!-- Delete Button Logic -->
    <?php if($user['id'] != $_SESSION['admin_id'] && $_SESSION['admin_role'] == 'super_admin'): ?>
        <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
            <i class="fas fa-trash"></i> Delete
        </a>
    <?php elseif($user['id'] == $_SESSION['admin_id']): ?>
        <button class="btn btn-sm btn-secondary" disabled>
            <i class="fas fa-lock"></i> Cannot Delete Self
        </button>
    <?php else: ?>
        <button class="btn btn-sm btn-secondary" disabled>
            <i class="fas fa-lock"></i> No Access
        </button>
    <?php endif; ?>
</td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo $has_created_at ? 6 : 5; ?>" class="text-center">No users found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Info Card -->
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Note:</strong> You cannot delete your own account (the account you're currently logged in with).
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>