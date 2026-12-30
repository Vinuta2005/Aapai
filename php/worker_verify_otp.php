<?php
session_start();
include "config.php";

if(!isset($_SESSION['worker_id'])){
    header("Location: ../worker/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $entered_otp = mysqli_real_escape_string($conn, $_POST['otp']);
    $worker_id = mysqli_real_escape_string($conn, $_SESSION['worker_id']);

    $booking = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM bookings WHERE id='$booking_id' AND worker_id='$worker_id'"));

    if(!$booking){
        echo "<script>alert('Booking not found');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    if($booking['otp_verified'] == 1 || empty($booking['completion_otp'])){
        echo "<script>alert('OTP already used or expired');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    $awaiting = ($booking['status'] == 'Awaiting Payment' || $booking['status'] == 'Work Done');

    if(!$awaiting){
        echo "<script>alert('Booking is not in payment verification stage');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    if(empty($booking['payment_method'])){
        echo "<script>alert('Customer has not selected a payment method yet');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    if($entered_otp !== $booking['completion_otp']){
        echo "<script>alert('Invalid OTP. Please try again.');window.location.href='../worker/my_jobs.php';</script>";
        exit();
    }

    mysqli_query($conn,
        "UPDATE bookings SET
        otp_verified=1,
        completion_otp=NULL,
        payment_status='Paid',
        status='Completed',
        booking_status='Completed'
        WHERE id='$booking_id' AND worker_id='$worker_id' AND completion_otp='$entered_otp'");

    echo "<script>alert('OTP Verified! Booking completed successfully.');window.location.href='../worker/my_jobs.php';</script>";
}
?>
