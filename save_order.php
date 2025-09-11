<?php
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid data"]);
    exit;
}

$orderId = $data['id'];
$email = $data['email'];
$date = date('Y-m-d H:i:s');
$paymentMethod = $data['paymentMethod'];
$totalAmount = floatval(str_replace('₹', '', $data['total']));
$status = 'Processing';
$items = $data['items'];

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (order_id, user_email, order_date, payment_method, total_amount, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssds", $orderId, $email, $date, $paymentMethod, $totalAmount, $status);
$stmt->execute();
$stmt->close();

// Insert order items
foreach ($items as $item) {
    $name = $item['name'];
    $price = floatval(str_replace('₹', '', $item['price']));
    $qty = intval($item['quantity']);
    $image = $item['image'];

    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, quantity, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $orderId, $name, $price, $qty, $image);
    $stmt->execute();
    $stmt->close();
}

echo json_encode(["success" => true, "message" => "Order saved to DB"]);
?>
