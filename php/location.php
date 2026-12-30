<?php
session_start();

$lat = $_POST['lat'];
$lng = $_POST['lng'];

/*
Simple city mapping (you can upgrade later with Google API)
*/

function getCity($lat){
    if($lat > 12 && $lat < 13) return "Bengaluru";
    if($lat > 17 && $lat < 18) return "Hyderabad";
    if($lat > 13 && $lat < 14) return "Chennai";
    return "Other";
}

$_SESSION['city'] = getCity($lat);
$_SESSION['lat'] = $lat;
$_SESSION['lng'] = $lng;

echo "OK";
?>