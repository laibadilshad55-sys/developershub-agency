<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
require_once 'permissions.php';

// Check if user has permission to view bookings
if(!hasPermission('view_bookings')) {
    header('Location: dashboard.php?error=access_denied');
    exit();
}

// Update status - ONLY if user has edit_bookings permission
if(isset($_POST['update_status']) && hasPermission('edit_bookings')) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header('Location: view_bookings.php');
    exit();
}

// Handle delete - ONLY if user has delete_bookings permission (only Super Admin)
if(isset($_GET['delete']) && hasPermission('delete_bookings')) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: view_bookings.php?msg=deleted');
    exit();
}

$stmt = $pdo->query("SELECT * FROM bookings ORDER BY appointment_date DESC, appointment_time DESC");
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings - DevelopersHub</title>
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
                    <h2>Meeting Bookings</h2>
                    <a href="../index.php" class="btn btn-success" target="_blank">
                        <i class="fas fa-globe"></i> View Website
                    </a>
                </div>
                
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Booking deleted successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Service Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($bookings) > 0): ?>
                                <?php foreach($bookings as $booking): ?>
                                <tr>
                                    <td><?php echo $booking['id']; ?></td>
                                    <td><?php echo htmlspecialchars($booking['client_name']); ?></td>
                                    <td><?php echo $booking['client_email']; ?></td>
                                    <td><?php echo $booking['client_phone']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['appointment_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($booking['appointment_time'])); ?></td>
                                    <td><?php echo $booking['service_type']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $booking['status'] == 'pending' ? 'warning' : ($booking['status'] == 'confirmed' ? 'success' : ($booking['status'] == 'completed' ? 'info' : 'danger')); 
                                        ?>">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <!-- View Button - Sabko dikhega -->
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $booking['id']; ?>">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        
                                        <!-- Status Update - Sirf Admin, Manager aur Super Admin -->
                                        <?php if(hasPermission('edit_bookings')): ?>
                                        <form method="POST" style="display: inline-block;">
                                            <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm d-inline-block w-auto">
                                                <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                        <?php endif; ?>
                                        
                                        <!-- Delete Button - Sirf Super Admin -->
                                        <?php if(hasPermission('delete_bookings')): ?>
                                        <a href="?delete=<?php echo $booking['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this booking?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if(!hasPermission('edit_bookings')): ?>
                                    <div class="mt-2">
                                        <small class="text-muted">(Status change not allowed)</small>
                                    </div>
                                    <?php endif; ?>
                                    </td>
                                </tr>
                                
                                <!-- View Modal -->
                                <div class="modal fade" id="viewModal<?php echo $booking['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title">Booking Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Client Name:</strong> <?php echo htmlspecialchars($booking['client_name']); ?></p>
                                                <p><strong>Email:</strong> <?php echo $booking['client_email']; ?></p>
                                                <p><strong>Phone:</strong> <?php echo $booking['client_phone']; ?></p>
                                                <p><strong>Date:</strong> <?php echo $booking['appointment_date']; ?></p>
                                                <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($booking['appointment_time'])); ?></p>
                                                <p><strong>Service Type:</strong> <?php echo $booking['service_type']; ?></p>
                                                <p><strong>Status:</strong> <?php echo ucfirst($booking['status']); ?></p>
                                                <p><strong>Message:</strong></p>
                                                <p><?php echo nl2br(htmlspecialchars($booking['message'])); ?></p>
                                                <p><strong>Booked On:</strong> <?php echo $booking['created_at']; ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <a href="mailto:<?php echo $booking['client_email']; ?>" class="btn btn-primary">
                                                    <i class="fas fa-envelope"></i> Email Client
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No bookings found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>