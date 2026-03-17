<?php
session_start();

if(isset($_SESSION["token"]) && time() < $_SESSION["expiry"]){

    echo "Welcome! You are authorized.";

} else {
    echo "Access denied. Please login again.";
}
?>