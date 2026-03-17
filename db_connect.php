<?php
$host = "localhost";
$db = "testdb";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected using PDO<br>";

    $stmt = $conn->query("SELECT NOW()");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Database time: " . $row["NOW()"];

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>