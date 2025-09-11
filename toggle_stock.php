<?php
header("Content-Type: application/json");
require_once("db.php");

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    echo json_encode(["success" => false, "message" => "Invalid ID"]);
    exit;
}

// Get current stock status
$stmt = $conn->prepare("SELECT in_stock FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($current_stock);
$stmt->fetch();
$stmt->close();

$new_stock = $current_stock ? 0 : 1;

$stmt = $conn->prepare("UPDATE products SET in_stock = ? WHERE id = ?");
$stmt->bind_param("ii", $new_stock, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed"]);
}
