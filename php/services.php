<?php
session_start();
include "config.php";

$userLat = $_SESSION['lat'] ?? 0;
$userLng = $_SESSION['lng'] ?? 0;
$city = $_SESSION['city'] ?? 'Bengaluru';

/* Distance formula (Haversine simplified) */
function distance($lat1,$lng1,$lat2,$lng2){
    $earth = 6371;
    $dLat = deg2rad($lat2-$lat1);
    $dLng = deg2rad($lng2-$lng1);

    $a = sin($dLat/2)*sin($dLat/2) +
         cos(deg2rad($lat1))*cos(deg2rad($lat2))*
         sin($dLng/2)*sin($dLng/2);

    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earth * $c;
}

$sql = "SELECT * FROM services";
$result = mysqli_query($conn,$sql);

echo "<h2>Services near you ($city)</h2>";

while($row = mysqli_fetch_assoc($result)){

    $dist = distance($userLat,$userLng,$row['lat'],$row['lng']);

    if($dist <= 10){ // 10 KM radius only

        echo "
        <div style='border:1px solid #ccc;padding:10px;margin:10px'>
            <h3>{$row['name']}</h3>
            <p>₹{$row['price']}</p>
            <p>Distance: ".round($dist,2)." KM</p>

            <form method='POST' action='book.php'>
                <input type='hidden' name='service_id' value='{$row['id']}'>
                <button>Book Now</button>
            </form>
        </div>
        ";
    }
}
?>