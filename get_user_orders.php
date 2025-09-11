<?php
header('Content-Type: application/json');
include 'db.php';

$email = $_GET['email'] ?? '';
if (!$email) {
    echo json_encode([]);
    exit;
}

$ordersData = [];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_email = ? ORDER BY id DESC");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

while ($order = $result->fetch_assoc()) {
    $orderId = $order['order_id'];

    $itemsStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $itemsStmt->bind_param("s", $orderId);
    $itemsStmt->execute();
    $itemsResult = $itemsStmt->get_result();
    $items = [];

    while ($item = $itemsResult->fetch_assoc()) {
        $items[] = $item;
    }

    $order['items'] = $items;
    $ordersData[] = $order;

    $itemsStmt->close();
}

$stmt->close();
echo json_encode($ordersData);
?>
