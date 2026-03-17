<?php
header("Content-Type: application/json");

$users = [
    ["id" => 1, "name" => "John Doe"],
    ["id" => 2, "name" => "Jane Smith"]
];

echo json_encode([
    "status" => "success",
    "data" => $users
]);
?>