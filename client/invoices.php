<?php
session_start();
require_once '../config/db.php';

if(!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit();
}

$client_id = $_SESSION['client_id'];
$client_email = $_SESSION['client_email'];
$client_name = $_SESSION['client_name'];

// Get bookings as invoices
$invoices = $pdo->prepare("
    SELECT *, 
           appointment_date as invoice_date,
           service_type as service_name
    FROM bookings 
    WHERE client_email = ? 
    ORDER BY appointment_date DESC
");
$invoices->execute([$client_email]);
$invoices = $invoices->fetchAll();

// Handle payment simulation
if(isset($_GET['pay']) && isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    // Simulate payment - in real world, integrate payment gateway
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'paid' WHERE id = ? AND client_email = ?");
    $stmt->execute([$booking_id, $client_email]);
    header('Location: invoices.php?msg=paid');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices - DevelopersHub</title>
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
        .invoice-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .invoice-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .status-paid { background: #10B981; color: white; }
        .status-pending { background: #F59E0B; color: white; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; position: relative; min-height: auto; }
            .main-content { margin-left: 0; }
        }
        @media print {
            .sidebar, .btn, .card-footer, .modal, .no-print { display: none !important; }
            .main-content { margin-left: 0; padding: 0; }
            .invoice-card { box-shadow: none; }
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
                    <small class="text-white-50"><?php echo $client_name; ?></small>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="bookings.php" class="nav-link"><i class="fas fa-calendar"></i> My Bookings</a>
                    <a href="projects.php" class="nav-link"><i class="fas fa-briefcase"></i> My Projects</a>
                    <a href="tickets.php" class="nav-link"><i class="fas fa-ticket-alt"></i> Support Tickets</a>
                    <a href="invoices.php" class="nav-link active"><i class="fas fa-file-invoice"></i> Invoices</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> Profile</a>
                    <hr class="bg-light">
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-file-invoice text-primary me-2"></i> My Invoices</h2>
                    <button class="btn btn-secondary no-print" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> Print All
                    </button>
                </div>
                
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'paid'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> Payment successful! Thank you for your business.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(count($invoices) > 0): ?>
                    <div class="row">
                        <?php foreach($invoices as $invoice): 
                            $invoice_no = 'INV-' . date('Ymd', strtotime($invoice['appointment_date'])) . '-' . str_pad($invoice['id'], 4, '0', STR_PAD_LEFT);
                            $amount = rand(500, 5000); // In real scenario, get from service price
                            $is_paid = $invoice['status'] == 'paid';
                        ?>
                            <div class="col-md-6">
                                <div class="card invoice-card" id="invoice-<?php echo $invoice['id']; ?>">
                                    <div class="card-header <?php echo $is_paid ? 'status-paid' : 'status-pending'; ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong><i class="fas fa-receipt me-2"></i> <?php echo $invoice_no; ?></strong>
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-calendar me-1"></i> <?php echo date('M d, Y', strtotime($invoice['appointment_date'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <h5 class="mb-1"><?php echo htmlspecialchars($invoice['service_type']); ?></h5>
                                                <small class="text-muted">Service ID: #<?php echo $invoice['id']; ?></small>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-1"><i class="fas fa-user me-2 text-primary"></i> <strong>Bill To:</strong></p>
                                                <p class="mb-0"><?php echo $client_name; ?></p>
                                                <small class="text-muted"><?php echo $client_email; ?></small>
                                            </div>
                                            <div class="col-6 text-end">
                                                <p class="mb-1"><i class="fas fa-clock me-2 text-primary"></i> <strong>Date:</strong></p>
                                                <p class="mb-0"><?php echo date('F d, Y', strtotime($invoice['appointment_date'])); ?></p>
                                                <small class="text-muted"><?php echo date('h:i A', strtotime($invoice['appointment_time'])); ?></small>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-6">
                                                <p><strong>Status:</strong><br>
                                                    <span class="badge <?php echo $is_paid ? 'bg-success' : 'bg-warning'; ?>">
                                                        <i class="fas <?php echo $is_paid ? 'fa-check-circle' : 'fa-clock'; ?> me-1"></i>
                                                        <?php echo $is_paid ? 'Paid' : 'Pending'; ?>
                                                    </span>
                                                </p>
                                            </div>
                                            <div class="col-6 text-end">
                                                <p><strong>Amount:</strong><br>
                                                    <span class="h4 text-primary">$<?php echo number_format($amount, 2); ?></span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-transparent no-print">
                                        <div class="d-flex justify-content-between">
                                            <button class="btn btn-sm btn-outline-primary" onclick="downloadPDF(<?php echo $invoice['id']; ?>, '<?php echo $invoice_no; ?>', '<?php echo addslashes($invoice['service_type']); ?>', <?php echo $amount; ?>, '<?php echo $client_name; ?>', '<?php echo $client_email; ?>', '<?php echo $invoice['appointment_date']; ?>', '<?php echo $invoice['appointment_time']; ?>', <?php echo $is_paid ? 'true' : 'false'; ?>)">
                                                <i class="fas fa-download"></i> Download PDF
                                            </button>
                                            <?php if(!$is_paid): ?>
                                                <button class="btn btn-sm btn-success" onclick="processPayment(<?php echo $invoice['id']; ?>, <?php echo $amount; ?>)">
                                                    <i class="fas fa-credit-card"></i> Pay Now
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary" disabled>
                                                    <i class="fas fa-check-circle"></i> Paid
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-file-invoice fa-3x mb-2"></i>
                        <h5>No Invoices Yet</h5>
                        <p>No invoices found for your account.</p>
                        <a href="../index.php#services" class="btn btn-primary">Book a Service</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-credit-card me-2"></i> Complete Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-receipt fa-3x text-primary"></i>
                        <h4 class="mt-2">Invoice #<span id="modalInvoiceNo"></span></h4>
                        <p class="text-muted">Amount to Pay: <strong class="h4 text-primary">$<span id="modalAmount"></span></strong></p>
                    </div>
                    <hr>
                    <form id="paymentForm">
                        <div class="mb-3">
                            <label>Card Number</label>
                            <input type="text" class="form-control" placeholder="1234 5678 9012 3456" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Expiry Date</label>
                                <input type="text" class="form-control" placeholder="MM/YY" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>CVV</label>
                                <input type="text" class="form-control" placeholder="123" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Cardholder Name</label>
                            <input type="text" class="form-control" placeholder="<?php echo $client_name; ?>" required>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Demo Payment - No real charge will be made.
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-lock me-2"></i> Pay Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <script>
    let currentBookingId = null;
    let currentAmount = null;
    
    // Process Payment
    function processPayment(bookingId, amount) {
        currentBookingId = bookingId;
        currentAmount = amount;
        document.getElementById('modalAmount').innerText = amount;
        document.getElementById('modalInvoiceNo').innerText = 'INV-' + bookingId;
        new bootstrap.Modal(document.getElementById('paymentModal')).show();
    }
    
    // Handle Payment Form Submit
    document.getElementById('paymentForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Simulate payment processing
        setTimeout(function() {
            window.location.href = 'invoices.php?pay=1&id=' + currentBookingId;
        }, 1000);
        alert('Processing payment...');
    });
    
    // Download PDF Function
    function downloadPDF(invoiceId, invoiceNo, serviceType, amount, clientName, clientEmail, date, time, isPaid) {
        const invoiceHTML = `
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Invoice ${invoiceNo}</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 40px; }
                    .invoice-header { text-align: center; margin-bottom: 30px; }
                    .invoice-title { color: #FF6B35; font-size: 28px; margin-bottom: 10px; }
                    .invoice-number { color: #666; font-size: 14px; }
                    .company-info { text-align: right; margin-bottom: 30px; }
                    .client-info { margin-bottom: 30px; padding: 15px; background: #f5f5f5; border-radius: 8px; }
                    .details-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
                    .details-table th, .details-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
                    .total-amount { text-align: right; font-size: 20px; font-weight: bold; color: #FF6B35; margin-top: 20px; }
                    .status { display: inline-block; padding: 5px 15px; border-radius: 20px; color: white; background: ${isPaid ? '#10B981' : '#F59E0B'}; }
                    .footer { text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class="invoice-header">
                    <div class="invoice-title">DevelopersHub</div>
                    <div class="invoice-number">INVOICE #${invoiceNo}</div>
                </div>
                <div class="company-info">
                    I&T Center, Office No.7 Second Floor<br>
                    Khumrial Center, G-8/4 Islamabad<br>
                    Tel: 051-8447063<br>
                    Email: info@developershub.com
                </div>
                <div class="client-info">
                    <strong>Bill To:</strong><br>
                    ${clientName}<br>
                    ${clientEmail}
                </div>
                <table class="details-table">
                    <tr><th>Description</th><th>Date</th><th>Time</th><th>Amount</th></tr>
                    <tr><td>${serviceType}</td><td>${new Date(date).toLocaleDateString()}</td><td>${time}</td><td>$${amount}</td></tr>
                </table>
                <div class="total-amount">
                    Total Amount: $${amount}
                </div>
                <div class="status">Status: ${isPaid ? 'PAID' : 'PENDING'}</div>
                <div class="footer">
                    Thank you for choosing DevelopersHub!<br>
                    For any queries, contact us at info@developershub.com
                </div>
            </body>
            </html>
        `;
        
        const win = window.open('', '_blank');
        win.document.write(invoiceHTML);
        win.document.close();
        win.print();
    }
    </script>
</body>
</html>