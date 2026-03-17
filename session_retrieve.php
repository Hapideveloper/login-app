<?php
session_start();

if(isset($_SESSION["username"])) {
    echo "Session User: " . $_SESSION["username"];
} else {
    echo "Session User: Not set";
}

echo "<br>";

if(isset($_COOKIE["user"])) {
    echo "Cookie User: " . $_COOKIE["user"];
} else {
    echo "Cookie User: Not set";
}
?>