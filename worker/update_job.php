<?php
include "../php/config.php";

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn,
"UPDATE bookings
SET status='$status'
WHERE id='$id'");

header("Location: my_jobs.php");
?>