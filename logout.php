<?php
header("Content-Type: application/json");
require_once("db.php");

ini_set('display_errors', 0);
error_reporting(E_ALL);

// Get token from header or request
$token = $_SERVER['HTTP_AUTHORIZATION'] ?? $_GET['token'] ?? '';

if (!empty($token)) {
    // Clear the token in database
    $stmt = $conn->prepare("UPDATE users SET auth_token = NULL WHERE auth_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
}

echo json_encode([
    'success' => true,
    'message' => 'Logged out successfully'
]);