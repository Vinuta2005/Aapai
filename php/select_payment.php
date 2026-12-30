<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_name'])){
    header("Location: ../pages/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $user_name = mysqli_real_escape_string($conn, $_SESSION['user_name']);

    if($payment_method !== 'Cash' && $payment_method !== 'UPI'){
        echo "<script>alert('Invalid payment method');window.location.href='../pages/my_bookings.php';</script>";
        exit();
    }

    $booking = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM bookings WHERE id='$booking_id' AND user_name='$user_name'
        AND (status='Awaiting Payment' OR status='Work Done')"));

    if(!$booking){
        echo "<script>alert('Booking not found');window.location.href='../pages/my_bookings.php';</script>";
        exit();
    }

    if($payment_method == 'UPI' && !empty($booking['worker_id'])){
        $worker = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT upi_id, qr_code FROM workers WHERE id='{$booking['worker_id']}'"));
        if(empty($worker['upi_id'])){
            echo "<script>alert('Worker has not set up UPI details yet. Please choose Cash Payment.');window.location.href='../pages/my_bookings.php';</script>";
            exit();
        }
    }

    mysqli_query($conn,
        "UPDATE bookings SET payment_method='$payment_method' WHERE id='$booking_id' AND user_name='$user_name'");

    echo "<script>window.location.href='../pages/my_bookings.php';</script>";
}
?>
