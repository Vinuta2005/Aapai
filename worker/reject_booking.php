<?php

include "../php/config.php";

$id = $_GET['id'];

mysqli_query(
$conn,
"UPDATE bookings
SET status='Rejected'
WHERE id='$id'"
);

header("Location: bookings.php");