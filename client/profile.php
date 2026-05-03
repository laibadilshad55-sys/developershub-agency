<?php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit();
}

$client_id = $_SESSION['client_id'];
$message = '';
$error = '';

// Get client details
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

// Update profile
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_profile'])) {
        $fullname = trim($_POST['fullname']);
        $phone = trim($_POST['phone']);
        $company_name = trim($_POST['company_name']);
        $address = trim($_POST['address']);
        
        $stmt = $pdo->prepare("UPDATE clients SET fullname=?, phone=?, company_name=?, address=? WHERE id=?");
        if($stmt->execute([$fullname, $phone, $company_name, $address, $client_id])) {
            $_SESSION['client_name'] = $fullname;
            $message = '<div class="alert alert-success">Profile updated successfully!</div>';
            // Refresh client data
            $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
            $stmt->execute([$client_id]);
            $client = $stmt->fetch();
        } else {
            $error = '<div class="alert alert-danger">Error updating profile</div>';
        }
    }
    
    // Change password
    if(isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if(password_verify($current_password, $client['password'])) {
            if($new_password == $confirm_password && strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE clients SET password=? WHERE id=?");
                if($stmt->execute([$hashed_password, $client_id])) {
                    $message = '<div class="alert alert-success">Password changed successfully!</div>';
                } else {
                    $error = '<div class="alert alert-danger">Error changing password</div>';
                }
            } else {
                $error = '<div class="alert alert-danger">New password must be at least 6 characters and match</div>';
            }
        } else {
            $error = '<div class="alert alert-danger">Current password is incorrect</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - DevelopersHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #1E293B;
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
        }
        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background: #FF6B35;
            padding-left: 30px;
        }
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%);
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px;
            background: #F8FAFC;
            min-height: 100vh;
        }
        .nav-tabs .nav-link {
            color: #1E293B;
        }
        .nav-tabs .nav-link.active {
            color: #FF6B35;
            font-weight: 600;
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
                    <h5 class="text-white mt-2">Client Portal</h5>
                    <small class="text-white-50"><?php echo $_SESSION['client_name']; ?></small>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="bookings.php" class="nav-link"><i class="fas fa-calendar"></i> My Bookings</a>
                    <a href="projects.php" class="nav-link"><i class="fas fa-briefcase"></i> My Projects</a>
                    <a href="tickets.php" class="nav-link"><i class="fas fa-ticket-alt"></i> Support Tickets</a>
                    <a href="invoices.php" class="nav-link"><i class="fas fa-file-invoice"></i> Invoices</a>
                    <a href="profile.php" class="nav-link active"><i class="fas fa-user"></i> Profile</a>
                    <hr class="bg-light">
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-10 main-content">
                <h2>My Profile</h2>
                
                <?php echo $message; ?>
                <?php echo $error; ?>
                
                <ul class="nav nav-tabs mt-3">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#profile">Profile Information</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#password">Change Password</a>
                    </li>
                </ul>
                
                <div class="tab-content mt-3">
                    <!-- Profile Tab -->
                    <div class="tab-pane fade show active" id="profile">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label>Full Name *</label>
                                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($client['fullname']); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Email (Cannot be changed)</label>
                                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($client['email']); ?>" disabled>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Phone Number</label>
                                            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($client['phone'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Company Name</label>
                                            <input type="text" name="company_name" class="form-control" value="<?php echo htmlspecialchars($client['company_name'] ?? ''); ?>">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label>Address</label>
                                            <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($client['address'] ?? ''); ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" name="update_profile" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Update Profile
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Change Password Tab -->
                    <div class="tab-pane fade" id="password">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label>Current Password</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>New Password (min 6 characters)</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <button type="submit" name="change_password" class="btn btn-warning">
                                        <i class="fas fa-key"></i> Change Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>