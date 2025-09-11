<?php
header("Content-Type: application/json");
require_once("db.php");

ini_set('display_errors', 0);
error_reporting(E_ALL);

$category = $_GET['category'] ?? '';

try {
    if ($category === 'all' || $category === '') {
        $sql = "SELECT p.id, p.name, p.price, p.image, p.in_stock, c.name AS category
                FROM products p
                JOIN categories c ON p.category_id = c.id
                ORDER BY p.id DESC";
        $stmt = $conn->prepare($sql);
    } else {
        $sql = "SELECT p.id, p.name, p.price, p.image, p.in_stock, c.name AS category
                FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE c.name = ?
                ORDER BY p.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $category);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    echo json_encode($products);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
