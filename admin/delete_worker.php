<?php require_once __DIR__ . '/guard.php'; ?><?php
include "../php/config.php";

$id = $_GET['id'];

/* DELETE WORKER */
mysqli_query($conn, "DELETE FROM workers WHERE id='$id'");

header("Location: workers.php");
exit();
?>
