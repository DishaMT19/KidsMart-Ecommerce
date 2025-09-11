<?php
require_once("db.php");

// Map of category keys => actual DB names (must match 'categories' table)
$categoryMap = [
    "clothing" => "Clothes",
    "toys" => "Toys",
    "babycare" => "Babycare",
    "books" => "Books"
];

$products = [
  "clothing" => [
    [ "name" => "Onesie (Bodysuit)", "price" => 779, "image" => "images/baby.jpeg" ],
    [ "name" => "Rompers", "price" => 889, "image" => "images/dmt3.jpeg" ],
    [ "name" => "Baby Hoodi", "price" => 1000, "image" => "images/dress2.jpeg" ],
    [ "name" => "Baby Plush", "price" => 999, "image" => "images/dress5.jpeg" ],
    [ "name" => "Baby Bib", "price" => 1200, "image" => "images/d3.jpg" ],
    [ "name" => "Baby Mittens", "price" => 899, "image" => "images/dr6.jpeg" ],
    [ "name" => "Baby Overalls", "price" => 1099, "image" => "images/dr7.jpeg" ],
    [ "name" => "Bloomers", "price" => 1299, "image" => "images/cl1.jpg" ]
  ],
  "toys" => [
    [ "name" => "Mr. Fluffy Toy", "price" => 799, "image" => "images/teddy1.jpeg" ],
    [ "name" => "Race Car Toy", "price" => 999, "image" => "images/car2.jpeg" ],
    [ "name" => "Teddy Bear", "price" => 899, "image" => "images/teddy6.jpeg" ],
    [ "name" => "Classic Brown Teddy Bear", "price" => 999, "image" => "images/teddy7.jpeg" ],
    [ "name" => "Fancy CarToy", "price" => 899, "image" => "images/car1.jpeg" ],
    [ "name" => "Soft Plush Toy", "price" => 850, "image" => "images/teddy4.jpeg" ],
    [ "name" => "Cube Toy", "price" => 899, "image" => "images/cube toy.jpeg" ],
    [ "name" => "Car", "price" => 1090, "image" => "images/car.jpeg" ],
    [ "name" => "Teddy Boo Toy", "price" => 888, "image" => "images/teddy3.jpeg" ]
  ],
  "babycare" => [
    [ "name" => "Anti-Biotic Bottle", "price" => 999, "image" => "images/anti.png" ],
    [ "name" => "Baby Stroller", "price" => 3399, "image" => "images/stroller1.jpeg" ],
    [ "name" => "Baby Towel", "price" => 499, "image" => "images/towel.jpg" ],
    [ "name" => "Baby Powder", "price" => 999, "image" => "images/es3.jpg" ],
    [ "name" => "Baby Moistuization Lotion", "price" => 990, "image" => "images/ess8.jpg" ],
    [ "name" => "Anti-Colic Bottel", "price" => 1000, "image" => "images/Anti-Colic.jpeg" ],
    [ "name" => "Baby Bottel", "price" => 899, "image" => "images/bottel2.jpeg" ],
    [ "name" => "Baby Shapo", "price" => 1100, "image" => "images/shapo.jpeg" ],
    [ "name" => "Diaper", "price" => 999, "image" => "images/diper.jpeg" ]
  ],
  "books" => [
    [ "name" => "Learn and Play", "price" => 199, "image" => "images/bk1.webp" ],
    [ "name" => "Alphabet:", "price" => 99, "image" => "images/bk2.webp" ],
    [ "name" => "Snuggle Time", "price" => 90, "image" => "images/bk3.webp" ],
    [ "name" => "Baby Shower", "price" => 99, "image" => "images/bk4.jpg" ],
    [ "name" => "Counting Book", "price" => 100, "image" => "images/bk5.jpg" ],
    [ "name" => "3D Books and Story", "price" => 99, "image" => "images/bk7.webp" ],
    [ "name" => "Little Kristna", "price" => 90, "image" => "images/li kirstna.webp" ],
    [ "name" => "My Little Book of Firsts", "price" => 99, "image" => "images/bk7.jpg" ],
    [ "name" => "Dora", "price" => 999, "image" => "images/dora.webp" ]
  ]
];

$inserted = 0;

foreach ($products as $key => $productList) {
    $categoryName = $categoryMap[$key];

    // Get category_id
    $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
    $stmt->bind_param("s", $categoryName);
    $stmt->execute();
    $stmt->bind_result($cat_id);
    $stmt->fetch();
    $stmt->close();

    if (!$cat_id) {
        echo "Category not found: $categoryName<br>";
        continue;
    }

    foreach ($productList as $prod) {
        $name = $prod['name'];
        $price = $prod['price'];
        $image = $prod['image'];

        $stmt = $conn->prepare("INSERT INTO products (name, price, image, category_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $name, $price, $image, $cat_id);
        if ($stmt->execute()) {
            $inserted++;
        }
    }
}

echo "<h3>✅ $inserted products inserted successfully!</h3>";
