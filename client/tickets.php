<?php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit();
}

$client_id = $_SESSION['client_id'];

// Create ticket
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_ticket'])) {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $priority = $_POST['priority'];
    
    $ticket_no = 'TKT' . date('Ymd') . rand(1000, 9999);
    
    $stmt = $pdo->prepare("INSERT INTO support_tickets (client_id, ticket_no, subject, message, priority) VALUES (?, ?, ?, ?, ?)");
    if($stmt->execute([$client_id, $ticket_no, $subject, $message, $priority])) {
        header('Location: tickets.php?msg=created');
        exit();
    }
}

// Reply to ticket
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_ticket'])) {
    $ticket_id = $_POST['ticket_id'];
    $message = trim($_POST['message']);
    
    $stmt = $pdo->prepare("INSERT INTO ticket_replies (ticket_id, user_type, message) VALUES (?, 'client', ?)");
    $stmt->execute([$ticket_id, $message]);
    
    header('Location: tickets.php?msg=replied');
    exit();
}

// Get tickets
$tickets = $pdo->prepare("SELECT * FROM support_tickets WHERE client_id = ? ORDER BY created_at DESC");
$tickets->execute([$client_id]);
$tickets = $tickets->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Tickets - DevelopersHub</title>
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
        .sidebar .nav-link { color: white; padding: 12px 20px; transition: all 0.3s; }
        .sidebar .nav-link:hover { background: #FF6B35; padding-left: 30px; }
        .sidebar .nav-link.active { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); }
        .sidebar .nav-link i { margin-right: 10px; }
        .main-content { margin-left: 260px; padding: 20px; background: #F8FAFC; min-height: 100vh; }
        .priority-urgent { background: #dc3545; }
        .priority-high { background: #fd7e14; }
        .priority-medium { background: #ffc107; color: #000; }
        .priority-low { background: #198754; }
        .status-open { background: #dc3545; }
        .status-in_progress { background: #fd7e14; }
        .status-resolved { background: #198754; }
        .status-closed { background: #6c757d; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; position: relative; min-height: auto; }
            .main-content { margin-left: 0; }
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
                    <a href="tickets.php" class="nav-link active"><i class="fas fa-ticket-alt"></i> Support Tickets</a>
                    <a href="invoices.php" class="nav-link"><i class="fas fa-file-invoice"></i> Invoices</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> Profile</a>
                    <hr class="bg-light">
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-ticket-alt text-primary me-2"></i> Support Tickets</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newTicketModal">
                        <i class="fas fa-plus"></i> New Ticket
                    </button>
                </div>
                
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'created'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> Ticket created successfully! We'll respond shortly.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'replied'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> Reply sent successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(count($tickets) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Ticket #</th>
                                    <th>Subject</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($tickets as $ticket): ?>
                                <tr>
                                    <td><strong><?php echo $ticket['ticket_no']; ?></strong></td>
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
                                    <td><?php echo date('M d, Y', strtotime($ticket['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewTicketModal<?php echo $ticket['id']; ?>">
                                            <i class="fas fa-eye"></i> View & Reply
                                        </button>
                                    </td>
                                </tr>
                                
                                <!-- View Ticket Modal -->
                                <div class="modal fade" id="viewTicketModal<?php echo $ticket['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title">Ticket #<?php echo $ticket['ticket_no']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Ticket Message -->
                                                <div class="card mb-3">
                                                    <div class="card-header bg-light">
                                                        <strong><i class="fas fa-user me-2"></i> Your Message</strong>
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
                                                                    <?php echo $reply['user_type'] == 'admin' ? 'Admin Response' : 'Your Reply'; ?>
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
                                                    <button type="submit" name="reply_ticket" class="btn btn-primary">
                                                        <i class="fas fa-paper-plane"></i> Send Reply
                                                    </button>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <div class="me-auto">
                                                    <span class="badge priority-<?php echo $ticket['priority']; ?> me-1"><?php echo ucfirst($ticket['priority']); ?> Priority</span>
                                                    <span class="badge status-<?php echo $ticket['status']; ?>"><?php echo str_replace('_', ' ', ucfirst($ticket['status'])); ?></span>
                                                </div>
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
                        <p>Create a ticket and we'll get back to you.</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newTicketModal">Create First Ticket</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- New Ticket Modal -->
    <div class="modal fade" id="newTicketModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Create Support Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Subject *</label>
                            <input type="text" name="subject" class="form-control" placeholder="Brief description of your issue" required>
                        </div>
                        <div class="mb-3">
                            <label>Priority</label>
                            <select name="priority" class="form-control">
                                <option value="low">Low - General inquiry</option>
                                <option value="medium">Medium - Need response within 48 hours</option>
                                <option value="high">High - Urgent matter</option>
                                <option value="urgent">Urgent - Critical issue</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Message *</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Please provide detailed information about your issue..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="create_ticket" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>