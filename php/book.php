<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_name'])){
    header("Location: ../pages/register.php");
    exit();
}

if(isset($_POST['service_name'])){

    $user_name = $_SESSION['user_name'];

    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);

    /* ADDRESS */
    $house = mysqli_real_escape_string($conn, $_POST['house'] ?? '');
    $landmark = mysqli_real_escape_string($conn, $_POST['landmark'] ?? '');
    $city = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode'] ?? '');

    /* AUTO BUILD FULL ADDRESS */
    $full_address = $house . ", " . $landmark . ", " . $city . ", " . $pincode;

    /* INSERT BOOKING */
    $sql = "INSERT INTO bookings(
        user_name,
        service_name,
        house,
        landmark,
        city,
        pincode,
        full_address,
        status,
        booking_status,
        payment_status
    ) VALUES (
        '$user_name',
        '$service_name',
        '$house',
        '$landmark',
        '$city',
        '$pincode',
        '$full_address',
        'Pending',
        'Pending',
        'Pending'
    )";

    mysqli_query($conn, $sql);

    echo "
    <script>
        alert('Service Booked Successfully');
        window.location.href='../index.php';
    </script>
    ";
}
?>