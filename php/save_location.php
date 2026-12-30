<?php
session_start();
include "config.php";

if(isset($_SESSION['user_name'])){

    $location = $_POST['location'];
    $name = $_SESSION['user_name'];

    $sql = "UPDATE users SET location='$location' WHERE name='$name'";

    if(mysqli_query($conn, $sql)){
        echo "success";
    }else{
        echo "error";
    }
}
?>