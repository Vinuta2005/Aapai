<?php require_once __DIR__ . '/../php/upload_check.php'; ?><?php
session_start();
include "config.php";

if (!isset($_SESSION['user_name'])) {
    header("Location: ../pages/register.php");
    exit();
}

$user_name = mysqli_real_escape_string($conn, $_SESSION['user_name']);

$service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
$worker_id = mysqli_real_escape_string($conn, $_POST['worker_id']);
$worker_name = mysqli_real_escape_string($conn, $_POST['worker_name']);

$house = mysqli_real_escape_string($conn, $_POST['final_house']);
$landmark = mysqli_real_escape_string($conn, $_POST['final_landmark']);
$city = mysqli_real_escape_string($conn, $_POST['final_city']);
$pincode = mysqli_real_escape_string($conn, $_POST['final_pincode']);

$full_address = $house . ", " . $landmark . ", " . $city . ", " . $pincode;

$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$date = mysqli_real_escape_string($conn, $_POST['date']);
$time = mysqli_real_escape_string($conn, $_POST['time']);
$problem = mysqli_real_escape_string($conn, $_POST['problem']);

$image = "";

if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
    $image = time() . "_" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
}

$sql = "
INSERT INTO bookings(
    user_name,
    service_name,
    city,
    worker_id,
    worker_name,
    status,
    booking_status,
    payment_status,
    house,
    landmark,
    pincode,
    full_address,
    phone,
    date,
    time,
    booking_date,
    booking_time,
    problem,
    image
) VALUES (
    '$user_name',
    '$service_name',
    '$city',
    '$worker_id',
    '$worker_name',
    'Pending',
    'Pending',
    'Pending',
    '$house',
    '$landmark',
    '$pincode',
    '$full_address',
    '$phone',
    '$date',
    '$time',
    '$date',
    '$time',
    '$problem',
    '$image'
)";

$result = mysqli_query($conn, $sql);

if ($result) {
    echo "
    <script>
    alert('Booking Successful');
    window.location.href='../index.php';
    </script>
    ";
} else {
    echo mysqli_error($conn);
}

