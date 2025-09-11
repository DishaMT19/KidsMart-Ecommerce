<?php
header("Content-Type: application/json");
require_once("db.php");

// Ensure no output before headers
if (ob_get_level()) ob_end_clean();

try {
    // Get JSON input
    $json = file_get_contents('php://input');
    if (!$json) {
        throw new Exception("No input data", 400);
    }
    
    $data = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON format", 400);
    }

    // Validate credentials
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        throw new Exception("Email and password are required", 400);
    }

    // Database query
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    if (!$stmt) {
        throw new Exception("Database error", 500);
    }
    
    $stmt->bind_param("s", $email);
    if (!$stmt->execute()) {
        throw new Exception("Database error", 500);
    }

    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        throw new Exception("Invalid credentials", 401);
    }

    $user = $result->fetch_assoc();
    
    // Password verification
    if (!password_verify($password, $user['password'])) {
        throw new Exception("Invalid credentials", 401);
    }

    // Successful login
    $response = [
        'success' => true,
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ],
        'token' => bin2hex(random_bytes(16))
    ];

    http_response_code(200);
    echo json_encode($response);
    
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

exit; // Ensure no further output