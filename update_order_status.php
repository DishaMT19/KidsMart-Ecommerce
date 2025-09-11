<?php
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['order_id'], $data['status'])) {
    echo json_encode(["success" => false, "error" => "Invalid request"]);
    exit;
}

$orderId = $data['order_id'];
$newStatus = $data['status'];

$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
$stmt->bind_param("ss", $newStatus, $orderId);
$success = $stmt->execute();

echo json_encode(["success" => $success]);
?>
