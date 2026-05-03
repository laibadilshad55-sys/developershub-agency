<?php
session_start();

// Direct login - bypass database
$_SESSION['admin_id'] = 1;
$_SESSION['admin_username'] = 'admin';
header('Location: dashboard.php');
exit();
?>