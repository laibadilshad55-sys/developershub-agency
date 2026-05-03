<?php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit();
}

$client_id = $_SESSION['client_id'];

// Get client details
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

// Get projects
$projects = $pdo->prepare("SELECT * FROM client_projects WHERE client_id = ? ORDER BY created_at DESC");
$projects->execute([$client_id]);
$projects = $projects->fetchAll();

// Get bookings
$bookings = $pdo->prepare("SELECT * FROM bookings WHERE client_email = ? ORDER BY appointment_date DESC LIMIT 5");
$bookings->execute([$client['email']]);
$bookings = $bookings->fetchAll();

// Get tickets
$tickets = $pdo->prepare("SELECT * FROM support_tickets WHERE client_id = ? ORDER BY created_at DESC LIMIT 5");
$tickets->execute([$client_id]);
$tickets = $tickets->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - DevelopersHub</title>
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
        .main-content {
            margin-left: 260px;
            padding: 20px;
            background: #F8FAFC;
            min-height: 100vh;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #FF6B35;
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
                    <small class="text-white-50"><?php echo $_SESSION['client_code']; ?></small>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="projects.php" class="nav-link"><i class="fas fa-briefcase"></i> My Projects</a>
                    <a href="bookings.php" class="nav-link"><i class="fas fa-calendar"></i> Appointments</a>
                    <a href="tickets.php" class="nav-link"><i class="fas fa-ticket-alt"></i> Support Tickets</a>
                    <a href="invoices.php" class="nav-link"><i class="fas fa-file-invoice"></i> Invoices</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> Profile</a>
                    <hr class="bg-light">
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Welcome, <?php echo $_SESSION['client_name']; ?>!</h2>
                    <a href="../index.php" class="btn btn-outline-primary">
                        <i class="fas fa-globe"></i> View Website
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <i class="fas fa-briefcase fa-2x text-primary"></i>
                            <div class="stat-number"><?php echo count($projects); ?></div>
                            <div>Active Projects</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <i class="fas fa-calendar fa-2x text-success"></i>
                            <div class="stat-number"><?php echo count($bookings); ?></div>
                            <div>Appointments</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <i class="fas fa-ticket-alt fa-2x text-warning"></i>
                            <div class="stat-number"><?php echo count($tickets); ?></div>
                            <div>Support Tickets</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <i class="fas fa-clock fa-2x text-info"></i>
                            <div class="stat-number">In Progress</div>
                            <div>Project Status</div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Projects -->
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-briefcase"></i> My Projects</h5>
                    </div>
                    <div class="card-body">
                        <?php if(count($projects) > 0): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr><th>Project</th><th>Status</th><th>Progress</th><th>Deadline</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($projects as $project): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($project['project_title']); ?></td>
                                            <td><span class="badge bg-<?php echo $project['status'] == 'in_progress' ? 'warning' : ($project['status'] == 'completed' ? 'success' : 'secondary'); ?>"><?php echo $project['status']; ?></span></td>
                                            <td><div class="progress"><div class="progress-bar" style="width: <?php echo $project['progress']; ?>%"><?php echo $project['progress']; ?>%</div></div></td>
                                            <td><?php echo $project['deadline']; ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No projects yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Bookings -->
                <div class="card mt-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar"></i> Recent Appointments</h5>
                    </div>
                    <div class="card-body">
                        <?php if(count($bookings) > 0): ?>
                            <?php foreach($bookings as $booking): ?>
                                <div class="border-bottom mb-2 pb-2">
                                    <strong><?php echo $booking['service_type']; ?></strong><br>
                                    <small><?php echo $booking['appointment_date']; ?> at <?php echo $booking['appointment_time']; ?></small>
                                    <span class="badge bg-<?php echo $booking['status'] == 'pending' ? 'warning' : 'success'; ?> float-end"><?php echo $booking['status']; ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">No appointments yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>