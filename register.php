<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log the raw input
$rawInput = file_get_contents('php://input');
file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - RAW INPUT: " . $rawInput . "\n", FILE_APPEND);

// Decode JSON
$data = json_decode($rawInput, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - JSON ERROR: " . json_last_error_msg() . "\n", FILE_APPEND);
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Invalid JSON data']));
}

// Validate input
if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - VALIDATION ERROR: Missing fields\n", FILE_APPEND);
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'All fields are required']));
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - VALIDATION ERROR: Invalid email\n", FILE_APPEND);
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Invalid email format']));
}

if (strlen($data['password']) < 6) {
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - VALIDATION ERROR: Password too short\n", FILE_APPEND);
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']));
}

// Database connection
$conn = new mysqli("localhost", "your_username", "your_password", "your_database");
if ($conn->connect_error) {
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - DB CONNECTION ERROR: " . $conn->connect_error . "\n", FILE_APPEND);
    http_response_code(500);
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Check if email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $data['email']);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - DB ERROR: Email exists\n", FILE_APPEND);
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Email already registered']));
}
$stmt->close();

// Hash password
$hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $data['name'], $data['email'], $hashedPassword);

file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - ATTEMPTING INSERT: " . print_r($data, true) . "\n", FILE_APPEND);

if ($stmt->execute()) {
    $userId = $conn->insert_id;
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - INSERT SUCCESS: User ID $userId\n", FILE_APPEND);
    
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful',
        'user' => [
            'id' => $userId,
            'name' => $data['name'],
            'email' => $data['email']
        ]
    ]);
} else {
    file_put_contents('register_log.txt', date('Y-m-d H:i:s') . " - INSERT FAILED: " . $stmt->error . "\n", FILE_APPEND);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>