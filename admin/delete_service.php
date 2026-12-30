<?php require_once __DIR__ . '/guard.php'; ?><?php
include "../php/config.php";

$id = intval($_GET['id']);

$service = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT icon FROM services WHERE id='$id'")
);

if($service){

$file = "../uploads/services/".$service['icon'];

if(file_exists($file)){
unlink($file);
}

mysqli_query($conn,
"DELETE FROM services WHERE id='$id'");
}

header("Location: manage_services.php");
exit();
?>
