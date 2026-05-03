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

// Get all tickets with client info
$tickets = $pdo->prepare("
    SELECT t.*, c.fullname, c.email, c.phone 
    FROM support_tickets t 
    JOIN clients c ON t.client_id = c.id 
    ORDER BY 
        CASE t.priority 
            WHEN 'urgent' THEN 1 
            WHEN 'high' THEN 2 
            WHEN 'medium' THEN 3 
            WHEN 'low' THEN 4 
        END, t.created_at DESC
");
$tickets->execute();
$tickets = $tickets->fetchAll();

// Update ticket status
if(isset($_POST['update_status'])) {
    $ticket_id = $_POST['ticket_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE support_tickets SET status = ? WHERE id = ?");
    $stmt->execute([$status, $ticket_id]);
    header('Location: view_tickets.php?msg=updated');
    exit();
}

// Add reply
if(isset($_POST['add_reply'])) {
    $ticket_id = $_POST['ticket_id'];
    $message = $_POST['message'];
    
    $stmt = $pdo->prepare("INSERT INTO ticket_replies (ticket_id, user_type, message) VALUES (?, 'admin', ?)");
    $stmt->execute([$ticket_id, $message]);
    
    // Update ticket status to in_progress
    $stmt = $pdo->prepare("UPDATE support_tickets SET status = 'in_progress' WHERE id = ?");
    $stmt->execute([$ticket_id]);
    
    header('Location: view_tickets.php?msg=replied');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Tickets - Admin</title>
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
        .priority-urgent { background: #dc3545; }
        .priority-high { background: #fd7e14; }
        .priority-medium { background: #ffc107; color: #000; }
        .priority-low { background: #198754; }
        .status-open { background: #dc3545; }
        .status-in_progress { background: #fd7e14; }
        .status-resolved { background: #198754; }
        .status-closed { background: #6c757d; }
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
                    <h2><i class="fas fa-ticket-alt text-primary me-2"></i> Support Tickets</h2>
                    <a href="../index.php" class="btn btn-success" target="_blank">
                        <i class="fas fa-globe"></i> View Website
                    </a>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $_GET['msg'] == 'updated' ? 'Ticket status updated successfully!' : 'Reply sent successfully!'; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(count($tickets) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Ticket #</th>
                                    <th>Client</th>
                                    <th>Subject</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($tickets as $ticket): ?>
                                <tr>
                                    <td><?php echo $ticket['id']; ?></td>
                                    <td><strong><?php echo $ticket['ticket_no']; ?></strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($ticket['fullname']); ?><br>
                                        <small class="text-muted"><?php echo $ticket['email']; ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($ticket['subject']); ?></td>
                                    <td>
                                        <span class="badge priority-<?php echo $ticket['priority']; ?>">
                                            <?php echo ucfirst($ticket['priority']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge status-<?php echo $ticket['status']; ?>">
                                            <?php echo str_replace('_', ' ', ucfirst($ticket['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($ticket['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $ticket['id']; ?>">
                                            <i class="fas fa-eye"></i> View & Reply
                                        </button>
                                    </td>
                                </tr>
                                
                                <!-- View & Reply Modal -->
                                <div class="modal fade" id="viewModal<?php echo $ticket['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title">Ticket #<?php echo $ticket['ticket_no']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Client Info -->
                                                <div class="alert alert-info">
                                                    <strong><i class="fas fa-user me-2"></i> Client Information</strong><br>
                                                    Name: <?php echo htmlspecialchars($ticket['fullname']); ?><br>
                                                    Email: <?php echo $ticket['email']; ?><br>
                                                    Phone: <?php echo $ticket['phone'] ?? 'Not provided'; ?>
                                                </div>
                                                
                                                <!-- Ticket Message -->
                                                <div class="card mb-3">
                                                    <div class="card-header bg-light">
                                                        <strong><i class="fas fa-envelope me-2"></i> Client Message</strong>
                                                        <span class="float-end"><?php echo date('M d, Y h:i A', strtotime($ticket['created_at'])); ?></span>
                                                    </div>
                                                    <div class="card-body">
                                                        <?php echo nl2br(htmlspecialchars($ticket['message'])); ?>
                                                    </div>
                                                </div>
                                                
                                                <!-- Get Replies -->
                                                <?php
                                                $replies = $pdo->prepare("SELECT * FROM ticket_replies WHERE ticket_id = ? ORDER BY created_at ASC");
                                                $replies->execute([$ticket['id']]);
                                                $replies = $replies->fetchAll();
                                                ?>
                                                
                                                <!-- Conversation History -->
                                                <?php if(count($replies) > 0): ?>
                                                    <h6 class="mt-3"><i class="fas fa-history me-2"></i> Conversation History</h6>
                                                    <?php foreach($replies as $reply): ?>
                                                        <div class="card mb-2">
                                                            <div class="card-header <?php echo $reply['user_type'] == 'admin' ? 'bg-success text-white' : 'bg-secondary text-white'; ?>">
                                                                <strong>
                                                                    <i class="fas <?php echo $reply['user_type'] == 'admin' ? 'fa-user-shield' : 'fa-user'; ?> me-2"></i>
                                                                    <?php echo $reply['user_type'] == 'admin' ? 'Admin Response' : 'Client Reply'; ?>
                                                                </strong>
                                                                <span class="float-end"><?php echo date('M d, Y h:i A', strtotime($reply['created_at'])); ?></span>
                                                            </div>
                                                            <div class="card-body">
                                                                <?php echo nl2br(htmlspecialchars($reply['message'])); ?>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                                
                                                <!-- Reply Form -->
                                                <hr>
                                                <h6><i class="fas fa-reply me-2"></i> Add Reply</h6>
                                                <form method="POST">
                                                    <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                                                    <div class="mb-3">
                                                        <textarea name="message" class="form-control" rows="4" placeholder="Type your reply here..." required></textarea>
                                                    </div>
                                                    <button type="submit" name="add_reply" class="btn btn-primary">
                                                        <i class="fas fa-paper-plane"></i> Send Reply
                                                    </button>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" class="d-inline me-auto">
                                                    <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                                                    <select name="status" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
                                                        <option value="open" <?php echo $ticket['status'] == 'open' ? 'selected' : ''; ?>>Open</option>
                                                        <option value="in_progress" <?php echo $ticket['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                                        <option value="resolved" <?php echo $ticket['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                                        <option value="closed" <?php echo $ticket['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                                    </select>
                                                    <input type="hidden" name="update_status" value="1">
                                                </form>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-ticket-alt fa-3x mb-2"></i>
                        <h5>No Support Tickets</h5>
                        <p>No tickets have been created yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>