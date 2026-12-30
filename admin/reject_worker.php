<?php require_once __DIR__ . '/guard.php'; ?><?php
include "../php/config.php";

$id = $_GET['id'];

/* UPDATE STATUS TO REJECTED */
mysqli_query($conn,
"UPDATE workers SET status='Rejected' WHERE id='$id'");

header("Location: workers.php");
exit();
?>
