<?php
require_once '../config/jwt_manual.php';

// Generate a token
$token = JWTManual::generateToken(1, 'admin', 'admin');
echo "Generated Token: " . $token . "<br><br>";

// Verify the token
$verified = JWTManual::verifyToken($token);
echo "Verified Data: <pre>";
print_r($verified);
echo "</pre>";
?>