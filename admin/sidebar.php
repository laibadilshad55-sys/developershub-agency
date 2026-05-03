<?php
if(!isset($_SESSION['admin_role'])) {
    $_SESSION['admin_role'] = 'viewer';
}
require_once 'permissions.php';
?>
<nav class="nav flex-column">
    <?php if(showMenu('view_dashboard')): ?>
    <a href="dashboard.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <?php endif; ?>
    
    <?php if(showMenu('view_services')): ?>
    <a href="view_services.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-cogs"></i> Services
    </a>
    <?php endif; ?>
    
    <?php if(showMenu('view_portfolio')): ?>
    <a href="view_portfolio.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-briefcase"></i> Portfolio
    </a>
    <?php endif; ?>
    
    <?php if(showMenu('view_inquiries')): ?>
    <a href="view_inquiries.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-envelope"></i> Inquiries
    </a>
    <?php endif; ?>
    
    <?php if(showMenu('view_bookings')): ?>
    <a href="view_bookings.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-calendar"></i> Bookings
    </a>
    <?php endif; ?>
    
    <?php if(showMenu('view_tickets')): ?>
    <a href="view_tickets.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-ticket-alt"></i> Support Tickets
    </a>
    <?php endif; ?>
    
    <?php if(showMenu('view_users')): ?>
    <a href="view_users.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-users"></i> Users
    </a>
    <?php endif; ?>
    
    <hr class="bg-light">
    
    <a href="../index.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-globe"></i> View Website
    </a>
    <a href="logout.php" class="nav-link text-white py-3 px-4">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</nav>