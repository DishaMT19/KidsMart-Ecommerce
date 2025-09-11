<?php
require_once 'db.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';
$query = $conn->real_escape_string($query);

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT * FROM products 
        WHERE name LIKE '%$query%' 
        OR category LIKE '%$query%' 
        OR description LIKE '%$query%' 
        LIMIT 10";

$result = $conn->query($sql);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = [
        'id' => $row['id'],
        'name' => htmlspecialchars($row['name']),
        'price' => $row['price'],
        'image' => htmlspecialchars($row['image']),
        'category' => htmlspecialchars($row['category'])
    ];
}

echo json_encode($products);
?>