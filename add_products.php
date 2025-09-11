<?php
header("Content-Type: application/json");
require_once("db.php");

ini_set('display_errors', 0);
error_reporting(E_ALL);

$data = json_decode(file_get_contents("php://input"), true);

$name     = $data['name'] ?? '';
$price    = $data['price'] ?? '';
$image    = $data['image'] ?? '';
$category = $data['category'] ?? '';

if (!$name || !$price || !$image || !$category) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$stmt->bind_result($cat_id);
$stmt->fetch();
$stmt->close();

if (!$cat_id) {
    echo json_encode(["success" => false, "message" => "Invalid category"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO products (name, price, image, category_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $name, $price, $image, $cat_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Product added"]);
} else {
    echo json_encode(["success" => false, "message" => "Insert failed: " . $stmt->error]);
}
