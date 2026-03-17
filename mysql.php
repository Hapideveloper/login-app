<?php
$host = "localhost";
$db = "testdb";
$user = "root";
$pass = "";

// MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected using MySQLi<br>";

// Run query
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

// Fetch and display results
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo $row["name"] . "<br>";
    }
} else {
    echo "No records found";
}

$conn->close();
?>