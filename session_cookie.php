<?php
session_start();

// Create session
$_SESSION["username"] = "Happiness";

// Create cookie (expires in 1 hour)
setcookie("user", "Happiness", time()+3600, "/");

echo "Session and Cookie created successfully.";
?>