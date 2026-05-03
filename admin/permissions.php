<?php
// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Check role based permissions
function hasPermission($permission) {
    if(!isset($_SESSION['admin_role'])) {
        return false;
    }
    
    $role = $_SESSION['admin_role'];
    
    // Role-based permissions
    $permissions = [
        'super_admin' => [
            // Full access to everything
            'view_dashboard', 'view_services', 'add_services', 'edit_services', 'delete_services',
            'view_portfolio', 'add_portfolio', 'edit_portfolio', 'delete_portfolio',
            'view_inquiries', 'edit_inquiries', 'delete_inquiries',
            'view_bookings', 'edit_bookings', 'delete_bookings',
            'view_users', 'add_users', 'edit_users', 'delete_users', 'change_roles',
            'view_tickets', 'reply_tickets', 'edit_tickets',
            'view_website'
        ],
        'admin' => [
            // Admin can do almost everything except user management
            'view_dashboard', 'view_services', 'add_services', 'edit_services', 'delete_services',
            'view_portfolio', 'add_portfolio', 'edit_portfolio', 'delete_portfolio',
            'view_inquiries', 'edit_inquiries',
            'view_bookings', 'edit_bookings',
            'view_tickets', 'reply_tickets',
            'view_website'
        ],
        'manager' => [
            // Manager can view and edit content, but NO inquiries edit/delete
            'view_dashboard', 'view_services', 'add_services', 'edit_services', 'delete_services',
            'view_portfolio', 'add_portfolio', 'edit_portfolio', 'delete_portfolio',
            'view_inquiries',  // Only view, NO edit_inquiries, NO delete_inquiries
            'view_bookings', 'edit_bookings',
            'view_website'
        ],
        'editor' => [
            // Editor can manage services and portfolio only
            'view_dashboard', 'view_services', 'add_services', 'edit_services', 'delete_services',
            'view_portfolio', 'add_portfolio', 'edit_portfolio', 'delete_portfolio',
            'view_website'
        ],
        'viewer' => [
            // Viewer can only view services and portfolio, no changes
            'view_dashboard', 'view_services', 'view_portfolio', 'view_website'
        ]
    ];
    
    if(isset($permissions[$role]) && in_array($permission, $permissions[$role])) {
        return true;
    }
    
    return false;
}

// Function to check if user can edit inquiries
function canEditInquiries() {
    return hasPermission('edit_inquiries');
}

// Function to check if user can delete inquiries
function canDeleteInquiries() {
    return hasPermission('delete_inquiries');
}

// Show menu items based on role
function showMenu($permission) {
    return hasPermission($permission);
}
?>