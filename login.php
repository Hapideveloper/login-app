<?php
session_start();  // Start session at the very top

$valid_user = "admin";
$valid_pass = "1234";

// Check if POST data exists
if(isset($_POST["username"]) && isset($_POST["password"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if($username == $valid_user && $password == $valid_pass){

        // Generate token
        $token = bin2hex(random_bytes(16));

        // Save token & expiry in session
        $_SESSION["token"] = $token;
        $_SESSION["expiry"] = time() + 300;  // 5 minutes from now

        echo json_encode([
            "status" => "success",
            "token" => $token,
            "expires_in" => "5 minutes"
        ]);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid login"
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "No data received"
    ]);
}
?>