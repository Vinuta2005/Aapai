<?php
include "../php/config.php";
session_start();

if(!isset($_SESSION['worker_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['status'])){

    $id = $_GET['id'];
    $status = $_GET['status'];

    if(
        $status == "Accepted" ||
        $status == "Rejected" ||
        $status == "Work Done" ||
        $status == "Awaiting Payment"
    ){

        if($status == "Work Done" || $status == "Awaiting Payment"){

            mysqli_query(
                $conn,
                "UPDATE bookings
                SET status='Awaiting Payment',
                booking_status='Awaiting Payment',
                completion_otp=NULL,
                otp_verified=0
                WHERE id='$id'"
            );

        } else {

            mysqli_query(
                $conn,
                "UPDATE bookings
                SET status='$status',
                booking_status='$status'
                WHERE id='$id'"
            );
        }

    }

}

header("Location: my_jobs.php");
exit();
?>
