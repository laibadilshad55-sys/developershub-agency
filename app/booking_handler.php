<?php
require_once '../config/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_name = $_POST['client_name'];
    $client_email = $_POST['client_email'];
    $client_phone = $_POST['client_phone'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $service_type = $_POST['service_type'];
    $message = $_POST['message'];
    
    // Correct INSERT statement - 7 columns, 7 values (status has default 'pending')
    $sql = "INSERT INTO bookings (client_name, client_email, client_phone, appointment_date, appointment_time, service_type, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$client_name, $client_email, $client_phone, $appointment_date, $appointment_time, $service_type, $message])) {
        header('Location: ../index.php?booking=success');
    } else {
        header('Location: ../index.php?booking=error');
    }
    exit();
}
?>