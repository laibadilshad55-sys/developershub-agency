<?php
require_once 'config/db.php';

// Check if admin exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute(['admin']);
$existing = $stmt->fetch();

if($existing) {
    echo "Admin user already exists!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123";
} else {
    // Create admin user (password: admin123)
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    
    if($stmt->execute(['admin', $password, 'admin@developershub.com'])) {
        echo "Admin user created successfully!<br>";
        echo "Username: admin<br>";
        echo "Password: admin123";
    } else {
        echo "Error creating admin user";
    }
}
?>