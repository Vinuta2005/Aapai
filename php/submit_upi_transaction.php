<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_name'])){
    header("Location: ../pages/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $transaction_id = mysqli_real_escape_string($conn, trim($_POST['transaction_id']));
    $user_name = mysqli_real_escape_string($conn, $_SESSION['user_name']);

    if($transaction_id === ''){
        echo "<script>alert('Please enter your UPI transaction ID');window.location.href='../pages/my_bookings.php';</script>";
        exit();
    }

    $booking = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM bookings WHERE id='$booking_id' AND user_name='$user_name'
        AND (status='Awaiting Payment' OR status='Work Done')"));

    if(!$booking){
        echo "<script>alert('Booking not found');window.location.href='../pages/my_bookings.php';</script>";
        exit();
    }

    if($booking['payment_method'] != 'UPI'){
        echo "<script>alert('Transaction ID is only required for UPI payments');window.location.href='../pages/my_bookings.php';</script>";
        exit();
    }

    mysqli_query($conn,
        "UPDATE bookings SET transaction_id='$transaction_id'
        WHERE id='$booking_id' AND user_name='$user_name'");

    echo "<script>alert('Transaction ID submitted. Worker will verify payment on their phone.');window.location.href='../pages/my_bookings.php';</script>";
}
?>
