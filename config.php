
<?php
// $host = "localhost";
// $db = "daycare_db";
// $user = "root";
// $pass = "";

// $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
// $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$host = "localhost";
$db = "daycare_db";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

