<?php
session_start();
include "config.php";

if(!isset($_SESSION['worker_id'])){
    header("Location: ../worker/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $worker_id = mysqli_real_escape_string($conn, $_SESSION['worker_id']);

    $booking = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM bookings WHERE id='$booking_id' AND worker_id='$worker_id'"));

    if(!$booking){
        echo "<script>alert('Booking not found');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    $awaiting = ($booking['status'] == 'Awaiting Payment' || $booking['status'] == 'Work Done');

    if(!$awaiting){
        echo "<script>alert('Booking is not awaiting payment');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    if($booking['payment_method'] != 'UPI'){
        echo "<script>alert('Payment Received is only for UPI payments');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    if(empty($booking['transaction_id'])){
        echo "<script>alert('Customer has not submitted a transaction ID yet');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    if(!empty($booking['completion_otp'])){
        echo "<script>alert('OTP already generated for this booking');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    mysqli_query($conn,
        "UPDATE bookings SET completion_otp='$otp', otp_verified=0
        WHERE id='$booking_id' AND worker_id='$worker_id'");

    echo "<script>alert('Payment confirmed. OTP generated for customer verification.');window.location.href='../worker/my_jobs.php';</script>";
}
?>
