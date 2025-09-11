<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $new_status = $_POST['status'] ?? '';

    if (!$order_id || !$new_status) {
        die("Missing order ID or status");
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("ss", $new_status, $order_id);
    if ($stmt->execute()) {
        header("Location: ../admin_panel.php");
        exit;
    } else {
        echo "Failed to update status";
    }
}
?>
