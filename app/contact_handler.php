<?php
require_once '../config/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Your table has exactly these columns
    $sql = "INSERT INTO inquiries (name, email, phone, subject, message, status) 
            VALUES (?, ?, ?, ?, ?, 'new')";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$name, $email, $phone, $subject, $message])) {
        header('Location: ../index.php?msg=success#contact');
    } else {
        header('Location: ../index.php?msg=error#contact');
    }
    exit();
}
?>