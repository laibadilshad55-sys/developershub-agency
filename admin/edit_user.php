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
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if(!$user) {
    header('Location: view_users.php');
    exit();
}

// 🔒 SECURITY CHECK START
$can_edit = false;

// Case 1: User is editing their OWN profile (allowed)
if($user['id'] == $_SESSION['admin_id']) {
    $can_edit = true;
}
// Case 2: User is SUPER ADMIN (can edit anyone)
else if(isset($_SESSION['admin_role']) && $_SESSION['admin_role'] == 'super_admin') {
    $can_edit = true;
}
// Case 3: Anyone else trying to edit others (DENIED)
else {
    $can_edit = false;
}

if(!$can_edit) {
    header('Location: view_users.php?error=access_denied');
    exit();
}
// 🔒 SECURITY CHECK END

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    // Extra security: Only Super Admin can change role
    if($_SESSION['admin_role'] != 'super_admin') {
        $role = $user['role']; // Keep old role, don't change
    }
    
    if(!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, email=?, role=? WHERE id=?");
        $stmt->execute([$username, $password, $email, $role, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, role=? WHERE id=?");
        $stmt->execute([$username, $email, $role, $id]);
    }
    
    header('Location: view_users.php?msg=updated');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h3>Edit User</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Username *</label>
                                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Password (Leave blank to keep same)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Email *</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Role</label>
                                <select name="role" class="form-control" 
                                    <?php echo $_SESSION['admin_role'] != 'super_admin' ? 'disabled' : ''; ?>>
                                    <option value="super_admin" <?php echo ($user['role'] ?? '') == 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                                    <option value="admin" <?php echo ($user['role'] ?? '') == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    <option value="manager" <?php echo ($user['role'] ?? '') == 'manager' ? 'selected' : ''; ?>>Manager</option>
                                    <option value="editor" <?php echo ($user['role'] ?? '') == 'editor' ? 'selected' : ''; ?>>Editor</option>
                                    <option value="viewer" <?php echo ($user['role'] ?? '') == 'viewer' ? 'selected' : ''; ?>>Viewer</option>
                                </select>
                                <?php if($_SESSION['admin_role'] != 'super_admin'): ?>
                                    <small class="text-danger">Only Super Admin can change role</small>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-primary">Update User</button>
                            <a href="view_users.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>