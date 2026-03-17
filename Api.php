<?php
$url = "https://api.coindesk.com/v1/bpi/currentprice.json";

$response = file_get_contents($url);

if($response !== false){
    $data = json_decode($response, true);
    echo "Bitcoin Price: " . $data["bpi"]["USD"]["rate"];
} else {
    echo "Failed to fetch Bitcoin price.";
}
?>