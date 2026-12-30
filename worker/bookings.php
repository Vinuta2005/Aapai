<?php
session_start();
include "../php/config.php";

if(!isset($_SESSION['worker_id'])){
header("Location: login.php");
exit();
}

$worker_id = $_SESSION['worker_id'];

$result = mysqli_query(
$conn,
"SELECT * FROM bookings
WHERE worker_id='$worker_id'
ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<style>

body{
font-family:Poppins;
background:#f3f6fb;
padding:30px;
}

.card{
background:white;
padding:20px;
border-radius:15px;
margin-bottom:20px;
box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.btn{
padding:10px 15px;
border-radius:8px;
text-decoration:none;
color:white;
margin-right:10px;
}

.accept{
background:green;
}

.reject{
background:red;
}

</style>
</head>

<body>

<h2>My Bookings</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card">

<h3>
<?= $row['user_name'] ?>
</h3>

<p>
Service:
<?= $row['service_name'] ?>
</p>

<p>
Address:
<?= $row['full_address'] ?>
</p>

<p>
Date:
<?= $row['date'] ?>
</p>

<p>
Time:
<?= $row['time'] ?>
</p>

<p>
Problem:
<?= $row['problem'] ?>
</p>

<p>
Status:
<?= $row['status'] ?>
</p>

<?php if($row['status']=="Pending"){ ?>

<a
class="btn accept"
href="accept_booking.php?id=<?= $row['id'] ?>">
Accept
</a>

<a
class="btn reject"
href="reject_booking.php?id=<?= $row['id'] ?>">
Reject
</a>

<?php } ?>

</div>

<?php } ?>

</body>
</html>