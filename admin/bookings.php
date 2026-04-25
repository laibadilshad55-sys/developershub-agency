<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';

// Update status
if(isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['id']]);
    header('Location: bookings.php');
    exit();
}

// Delete booking
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: bookings.php?msg=deleted');
    exit();
}

$bookings = $pdo->query("SELECT * FROM bookings ORDER BY appointment_date DESC, appointment_time DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings</title>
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
                    <a href="bookings.php" class="nav-link text-white py-3 px-4 bg-primary">Bookings</a>
                    <a href="users.php" class="nav-link text-white py-3 px-4">Users</a>
                    <a href="logout.php" class="nav-link text-white py-3 px-4">Logout</a>
                </nav>
            </div>
            <div class="col-md-10 p-4">
                <h2>Meeting Bookings</h2>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success">Booking deleted successfully!</div>
                <?php endif; ?>
                
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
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
                                        <?php echo $booking['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $booking['id']; ?>">View</button>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
                                            <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                    <a href="?delete=<?php echo $booking['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this booking?')">Delete</a>
                                </td>
                            </tr>
                            
                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $booking['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Booking Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Client Name:</strong> <?php echo htmlspecialchars($booking['client_name']); ?></p>
                                            <p><strong>Email:</strong> <?php echo $booking['client_email']; ?></p>
                                            <p><strong>Phone:</strong> <?php echo $booking['client_phone']; ?></p>
                                            <p><strong>Date:</strong> <?php echo $booking['appointment_date']; ?></p>
                                            <p><strong>Time:</strong> <?php echo $booking['appointment_time']; ?></p>
                                            <p><strong>Service Type:</strong> <?php echo $booking['service_type']; ?></p>
                                            <p><strong>Message:</strong></p>
                                            <p><?php echo nl2br(htmlspecialchars($booking['message'])); ?></p>
                                            <p><strong>Booked On:</strong> <?php echo $booking['created_at']; ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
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