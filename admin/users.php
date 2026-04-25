<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';

// Handle delete
if(isset($_GET['delete']) && $_GET['delete'] != $_SESSION['admin_id']) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: users.php?msg=deleted');
    exit();
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
                    <a href="portfolio.php" class="nav-link text-white py-3 px-4">Portfolio</a>
                    <a href="inquiries.php" class="nav-link text-white py-3 px-4">Inquiries</a>
                    <a href="bookings.php" class="nav-link text-white py-3 px-4">Bookings</a>
                    <a href="users.php" class="nav-link text-white py-3 px-4 bg-primary">Users</a>
                    <a href="logout.php" class="nav-link text-white py-3 px-4">Logout</a>
                </nav>
            </div>
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h2>System Users</h2>
                    <a href="add_user.php" class="btn btn-primary">Add New User</a>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success">User <?php echo $_GET['msg']; ?> successfully!</div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($user['username']); ?>
                                    <?php if($user['id'] == $_SESSION['admin_id']): ?>
                                        <span class="badge bg-primary">You</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['role'] ?? 'admin'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <?php if($user['id'] != $_SESSION['admin_id']): ?>
                                        <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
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
</body>
</html><?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';

// Handle delete
if(isset($_GET['delete']) && $_GET['delete'] != $_SESSION['admin_id']) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: users.php?msg=deleted');
    exit();
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
                    <a href="portfolio.php" class="nav-link text-white py-3 px-4">Portfolio</a>
                    <a href="inquiries.php" class="nav-link text-white py-3 px-4">Inquiries</a>
                    <a href="bookings.php" class="nav-link text-white py-3 px-4">Bookings</a>
                    <a href="users.php" class="nav-link text-white py-3 px-4 bg-primary">Users</a>
                    <a href="logout.php" class="nav-link text-white py-3 px-4">Logout</a>
                </nav>
            </div>
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h2>System Users</h2>
                    <a href="add_user.php" class="btn btn-primary">Add New User</a>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success">User <?php echo $_GET['msg']; ?> successfully!</div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($user['username']); ?>
                                    <?php if($user['id'] == $_SESSION['admin_id']): ?>
                                        <span class="badge bg-primary">You</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['role'] ?? 'admin'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <?php if($user['id'] != $_SESSION['admin_id']): ?>
                                        <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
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
</body>
</html>