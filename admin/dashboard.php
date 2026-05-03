<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
require_once 'permissions.php';

// Get counts based on permissions
$services_count = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$portfolio_count = $pdo->query("SELECT COUNT(*) FROM portfolio")->fetchColumn();

// Only show inquiries count if user has permission
$inquiries_count = 0;
if(hasPermission('view_inquiries')) {
    $inquiries_count = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
}

// Only show bookings count if user has permission
$bookings_count = 0;
if(hasPermission('view_bookings')) {
    $bookings_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
}

// Only show users count if user has permission
$users_count = 0;
if(hasPermission('view_users')) {
    $users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
}

// Get recent inquiries (only if has permission)
$recent_inquiries = [];
if(hasPermission('view_inquiries')) {
    $recent_inquiries = $pdo->query("SELECT * FROM inquiries ORDER BY id DESC LIMIT 5")->fetchAll();
}

// Get recent bookings (only if has permission)
$recent_bookings = [];
if(hasPermission('view_bookings')) {
    $recent_bookings = $pdo->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 5")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DevelopersHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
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
        }
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            cursor: pointer;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .stats-number {
            font-size: 32px;
            font-weight: bold;
        }
        
        .top-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-website {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-website:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
            color: white;
        }
        
        .welcome-text {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .role-badge {
            background: #6c5ce7;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            margin-left: 10px;
        }
        
        .admin-badge {
            background: #3498db;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
        }
        
        hr {
            margin: 10px 0;
            border-color: #34495e;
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
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center py-4">
            <i class="fas fa-code fa-3x text-white"></i>
            <h5 class="text-white mt-2">DevelopersHub</h5>
            <span class="admin-badge d-inline-block mt-2">Admin Panel</span>
        </div>
        <?php include 'sidebar.php'; ?>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div>
                <span class="welcome-text">Welcome, <?php echo $_SESSION['admin_username']; ?>!</span>
                <span class="role-badge"><?php echo ucfirst($_SESSION['admin_role'] ?? 'Viewer'); ?></span>
                <br>
                <small class="text-muted">Manage your website content from here</small>
            </div>
            <a href="../index.php" class="btn-website" target="_blank">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>
        </div>
        
        <!-- Stats Cards - Based on Role -->
        <div class="row mt-3">
            <!-- Services - Everyone can see -->
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='view_services.php'">
                    <i class="fas fa-cogs fa-2x text-primary"></i>
                    <div class="stats-number text-primary"><?php echo $services_count; ?></div>
                    <div>Total Services</div>
                    <small class="text-muted">Click to manage services</small>
                </div>
            </div>
            
            <!-- Portfolio - Everyone can see -->
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='view_portfolio.php'">
                    <i class="fas fa-briefcase fa-2x text-success"></i>
                    <div class="stats-number text-success"><?php echo $portfolio_count; ?></div>
                    <div>Portfolio Items</div>
                    <small class="text-muted">Click to manage portfolio</small>
                </div>
            </div>
            
            <!-- Inquiries - Only if has permission -->
            <?php if(hasPermission('view_inquiries')): ?>
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='view_inquiries.php'">
                    <i class="fas fa-envelope fa-2x text-warning"></i>
                    <div class="stats-number text-warning"><?php echo $inquiries_count; ?></div>
                    <div>Inquiries</div>
                    <small class="text-muted">Click to view messages</small>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Bookings - Only if has permission -->
            <?php if(hasPermission('view_bookings')): ?>
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='view_bookings.php'">
                    <i class="fas fa-calendar fa-2x text-info"></i>
                    <div class="stats-number text-info"><?php echo $bookings_count; ?></div>
                    <div>Bookings</div>
                    <small class="text-muted">Click to manage appointments</small>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Users - Only if has permission -->
            <?php if(hasPermission('view_users')): ?>
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='view_users.php'">
                    <i class="fas fa-users fa-2x text-danger"></i>
                    <div class="stats-number text-danger"><?php echo $users_count; ?></div>
                    <div>Users</div>
                    <small class="text-muted">Click to manage users</small>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Website - Everyone can see -->
            <div class="col-md-4">
                <div class="stats-card" onclick="window.open('../index.php', '_blank')">
                    <i class="fas fa-globe fa-2x text-primary"></i>
                    <div class="stats-number text-primary">Live</div>
                    <div>Website</div>
                    <small class="text-muted">Click to visit website</small>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions - Based on Role -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php if(hasPermission('add_services')): ?>
                            <div class="col-md-3 mb-2">
                                <a href="add_service.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-plus"></i> Add Service
                                </a>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(hasPermission('add_portfolio')): ?>
                            <div class="col-md-3 mb-2">
                                <a href="add_portfolio.php" class="btn btn-outline-success w-100">
                                    <i class="fas fa-plus"></i> Add Portfolio
                                </a>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(hasPermission('view_inquiries')): ?>
                            <div class="col-md-3 mb-2">
                                <a href="view_inquiries.php" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-envelope"></i> Check Inquiries
                                </a>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(hasPermission('view_bookings')): ?>
                            <div class="col-md-3 mb-2">
                                <a href="view_bookings.php" class="btn btn-outline-info w-100">
                                    <i class="fas fa-calendar"></i> View Bookings
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity Section - Based on Role -->
        <div class="row mt-4">
            <!-- Recent Inquiries - Only if has permission -->
            <?php if(hasPermission('view_inquiries') && count($recent_inquiries) > 0): ?>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-question-circle"></i> Recent Inquiries</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach($recent_inquiries as $inquiry): ?>
                            <div class="border-bottom mb-2 pb-2">
                                <strong><?php echo htmlspecialchars($inquiry['name']); ?></strong><br>
                                <small><?php echo htmlspecialchars(substr($inquiry['message'], 0, 50)); ?>...</small>
                                <span class="badge bg-secondary float-end"><?php echo date('M d', strtotime($inquiry['created_at'])); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Recent Bookings - Only if has permission -->
            <?php if(hasPermission('view_bookings') && count($recent_bookings) > 0): ?>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Recent Bookings</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach($recent_bookings as $booking): ?>
                            <div class="border-bottom mb-2 pb-2">
                                <strong><?php echo htmlspecialchars($booking['client_name']); ?></strong> - <?php echo $booking['service_type']; ?><br>
                                <small><?php echo $booking['appointment_date']; ?> at <?php echo $booking['appointment_time']; ?></small>
                                <span class="badge bg-<?php echo ($booking['status'] == 'pending' ? 'warning' : 'success'); ?> float-end"><?php echo $booking['status']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Make stats cards clickable
        document.querySelectorAll('.stats-card').forEach(card => {
            card.style.cursor = 'pointer';
        });
    </script>
</body>
</html>