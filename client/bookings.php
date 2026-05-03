<?php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit();
}

$client_id = $_SESSION['client_id'];

// Get client email
$stmt = $pdo->prepare("SELECT email FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

// Get all bookings
$bookings = $pdo->prepare("SELECT * FROM bookings WHERE client_email = ? ORDER BY appointment_date DESC");
$bookings->execute([$client['email']]);
$bookings = $bookings->fetchAll();

// Cancel booking
if(isset($_GET['cancel'])) {
    $booking_id = $_GET['cancel'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND client_email = ?");
    $stmt->execute([$booking_id, $client['email']]);
    header('Location: bookings.php?msg=cancelled');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - DevelopersHub</title>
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
                    <a href="bookings.php" class="nav-link active"><i class="fas fa-calendar"></i> My Bookings</a>
                    <a href="projects.php" class="nav-link"><i class="fas fa-briefcase"></i> My Projects</a>
                    <a href="tickets.php" class="nav-link"><i class="fas fa-ticket-alt"></i> Support Tickets</a>
                    <a href="invoices.php" class="nav-link"><i class="fas fa-file-invoice"></i> Invoices</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> Profile</a>
                    <hr class="bg-light">
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>My Appointments</h2>
                    <a href="../index.php#contact" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Book New Appointment
                    </a>
                </div>
                
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'cancelled'): ?>
                    <div class="alert alert-success">Booking cancelled successfully!</div>
                <?php endif; ?>
                
                <?php if(count($bookings) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Message</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($bookings as $booking): ?>
                                <tr>
                                    <td>#<?php echo $booking['id']; ?></td>
                                    <td><?php echo htmlspecialchars($booking['service_type']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['appointment_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($booking['appointment_time'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $booking['status'] == 'confirmed' ? 'success' : 
                                                 ($booking['status'] == 'pending' ? 'warning' : 
                                                 ($booking['status'] == 'cancelled' ? 'danger' : 'secondary')); 
                                        ?>">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($booking['message'], 0, 50)); ?></td>
                                    <td>
                                        <?php if($booking['status'] == 'pending'): ?>
                                            <a href="?cancel=<?php echo $booking['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">
                                                <i class="fas fa-times"></i> Cancel
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>No Action</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-calendar fa-3x mb-2"></i>
                        <h5>No Appointments Yet</h5>
                        <p>You haven't booked any appointments.</p>
                        <a href="../index.php#contact" class="btn btn-primary">Book Your First Appointment</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>