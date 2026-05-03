<?php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit();
}

$client_id = $_SESSION['client_id'];
$client_email = $_SESSION['client_email'];

// Get services booked by this client (as projects)
$projects = $pdo->prepare("
    SELECT b.*, s.image, s.icon 
    FROM bookings b 
    LEFT JOIN services s ON b.service_type = s.title 
    WHERE b.client_email = ? 
    ORDER BY b.appointment_date DESC
");
$projects->execute([$client_email]);
$projects = $projects->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - DevelopersHub</title>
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
        }
        .sidebar .nav-link:hover { background: #FF6B35; }
        .sidebar .nav-link.active { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); }
        .main-content { margin-left: 260px; padding: 20px; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; position: relative; }
            .main-content { margin-left: 0; }
        }
        .project-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .project-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center py-4">
                    <i class="fas fa-code fa-3x text-white"></i>
                    <h5 class="text-white mt-2">Client Portal</h5>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="bookings.php" class="nav-link"><i class="fas fa-calendar"></i> My Bookings</a>
                    <a href="projects.php" class="nav-link active"><i class="fas fa-briefcase"></i> My Projects</a>
                    <a href="tickets.php" class="nav-link"><i class="fas fa-ticket-alt"></i> Support Tickets</a>
                    <a href="invoices.php" class="nav-link"><i class="fas fa-file-invoice"></i> Invoices</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> Profile</a>
                    <hr><a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-10 main-content">
                <h2>My Projects</h2>
                
                <?php if(count($projects) > 0): ?>
                    <div class="row">
                        <?php foreach($projects as $project): ?>
                            <div class="col-md-4">
                                <div class="card project-card">
                                    <div class="card-body">
                                        <div class="text-center mb-3">
                                            <i class="fas <?php echo $project['icon'] ?? 'fa-code'; ?> fa-3x" style="color: #FF6B35;"></i>
                                        </div>
                                        <h5 class="card-title"><?php echo htmlspecialchars($project['service_type']); ?></h5>
                                        <p class="card-text text-muted small">
                                            Booked on: <?php echo date('M d, Y', strtotime($project['appointment_date'])); ?>
                                        </p>
                                        <span class="badge bg-<?php echo $project['status'] == 'confirmed' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($project['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-briefcase fa-3x mb-2"></i>
                        <h5>No Projects Yet</h5>
                        <p>You haven't booked any services yet.</p>
                        <a href="../index.php#services" class="btn btn-primary">Browse Services</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>