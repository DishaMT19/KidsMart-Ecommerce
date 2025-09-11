<?php
header('Content-Type: application/json');
require_once 'db_connection.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log the incoming request
file_put_contents('profile_update.log', date('Y-m-d H:i:s') . " - Request: " . file_get_contents('php://input') . "\n", FILE_APPEND);

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON input');
    }

    // Validate required fields
    if (empty($data['email']) || empty($data['firstName'])) {
        throw new Exception('First name and email are required');
    }

    // Get user ID - adjust based on your authentication
    session_start();
    $userId = $_SESSION['user_id'] ?? null;
    
    if (!$userId) {
        throw new Exception('Not authenticated');
    }

    // Prepare the update
    $firstName = trim($data['firstName']);
    $lastName = trim($data['lastName'] ?? '');
    $email = trim($data['email']);
    $phone = trim($data['phone'] ?? null);
    $dob = $data['dob'] ?? null;

    // Validate phone format if provided
    if ($phone && !preg_match('/^\d{10}$/', $phone)) {
        throw new Exception('Phone number must be 10 digits');
    }

    // Validate date format if provided
    if ($dob && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
        throw new Exception('Invalid date format');
    }

    $stmt = $pdo->prepare("
        UPDATE users 
        SET name = CONCAT(:firstName, ' ', :lastName),
            email = :email,
            phone = :phone,
            dob = :dob
        WHERE id = :userId
    ");
    
    $success = $stmt->execute([
        ':firstName' => $firstName,
        ':lastName' => $lastName,
        ':email' => $email,
        ':phone' => $phone,
        ':dob' => $dob,
        ':userId' => $userId
    ]);
    
    if (!$success) {
        throw new Exception('Database update failed');
    }

    $response = ['success' => true, 'message' => 'Profile updated successfully'];
    
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage(),
        'error_details' => $e->getTraceAsString()
    ];
    http_response_code(400);
}

// Log the response
file_put_contents('profile_update.log', date('Y-m-d H:i:s') . " - Response: " . json_encode($response) . "\n", FILE_APPEND);

echo json_encode($response);
?>