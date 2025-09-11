<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ REMOVE THESE:
// echo "✅ START db.php\n";
// echo "✅ DB CONNECTED\n";

$host = "localhost";
$username = "root";
$password = "";
$database = "kidsmart"; // ✅ use your actual DB name

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("❌ DB connection failed: " . $conn->connect_error);
}
