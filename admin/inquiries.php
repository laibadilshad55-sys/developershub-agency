<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';

// Update status
if(isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE inquiries SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['id']]);
    header('Location: inquiries.php');
    exit();
}

// Delete inquiry
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: inquiries.php?msg=deleted');
    exit();
}

$inquiries = $pdo->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries</title>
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
                    <a href="inquiries.php" class="nav-link text-white py-3 px-4 bg-primary">Inquiries</a>
                    <a href="bookings.php" class="nav-link text-white py-3 px-4">Bookings</a>
                    <a href="users.php" class="nav-link text-white py-3 px-4">Users</a>
                    <a href="logout.php" class="nav-link text-white py-3 px-4">Logout</a>
                </nav>
            </div>
            <div class="col-md-10 p-4">
                <h2>Client Inquiries</h2>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success">Inquiry deleted successfully!</div>
                <?php endif; ?>
                
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($inquiries as $inquiry): ?>
                            <tr>
                                <td><?php echo $inquiry['id']; ?></td>
                                <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                                <td><?php echo $inquiry['email']; ?></td>
                                <td><?php echo $inquiry['phone']; ?></td>
                                <td><?php echo htmlspecialchars($inquiry['subject']); ?></td>
                                <td><?php echo substr(htmlspecialchars($inquiry['message']), 0, 50); ?>...</td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $inquiry['status'] == 'new' ? 'danger' : ($inquiry['status'] == 'read' ? 'warning' : 'success'); 
                                    ?>">
                                        <?php echo $inquiry['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $inquiry['id']; ?>">View</button>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $inquiry['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
                                            <option value="new" <?php echo $inquiry['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                                            <option value="read" <?php echo $inquiry['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                            <option value="replied" <?php echo $inquiry['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                    <a href="?delete=<?php echo $inquiry['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this inquiry?')">Delete</a>
                                </td>
                            </tr>
                            
                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $inquiry['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Inquiry Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Name:</strong> <?php echo htmlspecialchars($inquiry['name']); ?></p>
                                            <p><strong>Email:</strong> <?php echo $inquiry['email']; ?></p>
                                            <p><strong>Phone:</strong> <?php echo $inquiry['phone']; ?></p>
                                            <p><strong>Subject:</strong> <?php echo htmlspecialchars($inquiry['subject']); ?></p>
                                            <p><strong>Message:</strong></p>
                                            <p><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
                                            <p><strong>Date:</strong> <?php echo $inquiry['created_at']; ?></p>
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