<?php require_once __DIR__ . '/guard.php'; ?><?php

include "../php/config.php";

/* ADMIN CHECK */

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* BOOKING ID */

if(!isset($_GET['id'])){
    header("Location: bookings.php");
    exit();
}

$booking_id = $_GET['id'];

/* FETCH BOOKING */

$booking_query =
mysqli_query(
$conn,
"SELECT * FROM bookings WHERE id='$booking_id'"
);

$booking =
mysqli_fetch_assoc($booking_query);

$city = $booking['city'];

/* FETCH WORKERS */

$workers =
mysqli_query(
$conn,
"SELECT * FROM workers
WHERE city='$city'
"
);

/* ASSIGN WORKER */

if(isset($_POST['assign'])){

    $worker_id = $_POST['worker_id'];

    mysqli_query(
    $conn,

    "UPDATE bookings
    SET worker_id='$worker_id',
    status='Assigned'
    WHERE id='$booking_id'"
    );

    mysqli_query(
    $conn,

    "UPDATE workers
    SET status='Busy'
    WHERE id='$worker_id'"
    );

    echo "

    <script>

    alert('Worker Assigned Successfully');

    window.location.href='bookings.php';

    </script>

    ";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Assign Worker</title>

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f3f4f6;
padding:40px;
}

/* CARD */

.card{
max-width:800px;
margin:auto;
background:#fff;
padding:40px;
border-radius:30px;
box-shadow:
0 15px 40px rgba(0,0,0,0.08);
}

.title{
font-size:34px;
font-weight:700;
margin-bottom:10px;
color:#111827;
}

.subtitle{
color:#6b7280;
margin-bottom:35px;
}

/* BOOKING INFO */

.booking-box{
background:#eff6ff;
padding:25px;
border-radius:20px;
margin-bottom:35px;
}

.booking-box h3{
margin-bottom:15px;
font-size:22px;
}

.booking-info{
display:grid;
grid-template-columns:
1fr 1fr;
gap:20px;
}

.info{
background:#fff;
padding:18px;
border-radius:15px;
}

.info label{
display:block;
font-size:13px;
color:#6b7280;
margin-bottom:6px;
}

.info strong{
font-size:16px;
color:#111827;
}

/* WORKERS */

.workers-grid{
display:grid;
grid-template-columns:
repeat(auto-fit,minmax(240px,1fr));
gap:20px;
margin-top:20px;
}

.worker-card{
border:2px solid #e5e7eb;
border-radius:22px;
padding:25px;
cursor:pointer;
transition:0.3s;
position:relative;
}

.worker-card:hover{
border-color:#2563eb;
transform:translateY(-4px);
}

.worker-card input{
position:absolute;
top:20px;
right:20px;
transform:scale(1.4);
}

.avatar{
width:70px;
height:70px;
border-radius:50%;
background:#2563eb;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-size:24px;
font-weight:700;
margin-bottom:18px;
}

.worker-name{
font-size:22px;
font-weight:700;
margin-bottom:10px;
}

.worker-city{
color:#6b7280;
margin-bottom:8px;
}

.worker-status{
display:inline-block;
padding:7px 14px;
border-radius:30px;
background:#dcfce7;
color:#16a34a;
font-size:13px;
font-weight:600;
}

/* BUTTON */

.btn{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:#2563eb;
color:#fff;
font-size:17px;
font-weight:600;
cursor:pointer;
margin-top:35px;
transition:0.3s;
}

.btn:hover{
background:#1d4ed8;
}

/* EMPTY */

.empty{
text-align:center;
padding:50px 20px;
}

.empty i{
font-size:70px;
color:#cbd5e1;
margin-bottom:20px;
}

.empty h2{
font-size:28px;
margin-bottom:10px;
}

.empty p{
color:#6b7280;
}

/* MOBILE */

@media(max-width:768px){

body{
padding:20px;
}

.card{
padding:25px;
}

.booking-info{
grid-template-columns:1fr;
}

.title{
font-size:28px;
}

}

</style>

</head>

<body>

<div class="card">

<h1 class="title">
Assign Worker
</h1>

<p class="subtitle">
Select a worker for this booking
</p>

<!-- BOOKING -->

<div class="booking-box">

<h3>
Booking Details
</h3>

<div class="booking-info">

<div class="info">

<label>
Customer
</label>

<strong>
<?= $booking['user_name'] ?>
</strong>

</div>

<div class="info">

<label>
Service
</label>

<strong>
<?= $booking['service_name'] ?>
</strong>

</div>

<div class="info">

<label>
City
</label>

<strong>
<?= $booking['city'] ?>
</strong>

</div>

<div class="info">

<label>
House / Street
</label>

<strong>
<?= $booking['house'] ?>
</strong>

</div>

<div class="info">

<label>
Landmark
</label>

<strong>
<?= $booking['landmark'] ?>
</strong>

</div>

<div class="info">

<label>
Pincode
</label>

<strong>
<?= $booking['pincode'] ?>
</strong>

</div>

<div class="info" style="grid-column:1/-1;">

<label>
Full Address
</label>

<strong style="line-height:1.8;">
<?= $booking['full_address'] ?>
</strong>

</div>

<div class="info">

<label>
Status
</label>

<strong>
<?= $booking['status'] ?>
</strong>

</div>

<strong>
<?= $booking['city'] ?>
</strong>

</div>

<div class="info">

<label>
Status
</label>

<strong>
<?= $booking['status'] ?>
</strong>

</div>

</div>

</div>

<form method="POST">

<?php if(mysqli_num_rows($workers) > 0){ ?>

<div class="workers-grid">

<?php while($row = mysqli_fetch_assoc($workers)){ ?>

<label class="worker-card">

<input
type="radio"
name="worker_id"
value="<?= $row['id'] ?>"
required>

<div class="avatar">

<?= strtoupper(substr($row['name'],0,1)) ?>

</div>

<div class="worker-name">

<?= $row['name'] ?>

</div>

<div class="worker-city">

<i class="fa-solid fa-location-dot"></i>

<?= $row['city'] ?>

</div>

<div class="worker-city">

<i class="fa-solid fa-phone"></i>

<?= $row['phone'] ?>

</div>

<div class="worker-status">

<?= $row['status'] ?>

</div>

</label>

<?php } ?>

</div>

<button
type="submit"
name="assign"
class="btn">

<i class="fa-solid fa-user-check"></i>

Assign Worker

</button>

<?php } else { ?>

<div class="empty">

<i class="fa-solid fa-user-xmark"></i>

<h2>
No Workers Found
</h2>

<p>
No workers available in <?= $city ?>
</p>

</div>

<?php } ?>

</form>

</div>

</body>
</html>

