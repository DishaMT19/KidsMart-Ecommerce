<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$name = trim($data['name']);
$email = trim($data['email']);
$password = trim($data['password']);

// Validate
if (!$name || !$email || !$password) {
  echo json_encode(['success' => false, 'message' => 'All fields are required']);
  exit;
}

// Check if user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
  echo json_encode(['success' => false, 'message' => 'Email already registered']);
  exit;
}

// Save new user
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $password); // or hash password here
$stmt->execute();

echo json_encode(['success' => true]);
?>
