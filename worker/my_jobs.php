<?php
include "../php/config.php";
session_start();

if(!isset($_SESSION['worker_id'])){
    header("Location: login.php");
    exit();
}

$workerId = $_SESSION['worker_id'];
$workerName = $_SESSION['worker_name'];

/* UPDATE JOB STATUS */

if(isset($_GET['action']) && isset($_GET['id'])){

    $id = $_GET['id'];
    $action = $_GET['action'];

    /* ACCEPT */

    if($action == "accept"){

        mysqli_query(
        $conn,
        "UPDATE bookings
        SET status='Accepted',
        booking_status='Accepted'
        WHERE id='$id'
        AND worker_id='$workerId'"
        );

    }

    /* REJECT */

    if($action == "reject"){

        mysqli_query(
        $conn,
        "UPDATE bookings
        SET status='Rejected',
        booking_status='Rejected',
        worker_id=NULL
        WHERE id='$id'
        AND worker_id='$workerId'"
        );

    }

    /* WORK COMPLETED → Awaiting Payment (no OTP yet) */

    if($action == "complete"){

        mysqli_query(
        $conn,
        "UPDATE bookings
        SET status='Awaiting Payment',
        booking_status='Awaiting Payment',
        completion_otp=NULL,
        otp_verified=0
        WHERE id='$id'
        AND worker_id='$workerId'"
        );

    }

    header("Location: my_jobs.php");
    exit();
}

/* FETCH WORKER JOBS */

$sql = "
SELECT * FROM bookings
WHERE worker_id='$workerId'
ORDER BY id DESC
";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Jobs</title>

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
background:#f3f6fb;
}

/* SIDEBAR */

.sidebar{
width:270px;
height:100vh;
background:#111827;
position:fixed;
top:0;
left:0;
padding:30px 20px;
}

.logo{
font-size:34px;
font-weight:700;
color:#fff;
text-decoration:none;
display:block;
margin-bottom:50px;
}

.logo span{
color:#3b82f6;
}

.menu{
display:flex;
flex-direction:column;
gap:18px;
}

.menu a{
text-decoration:none;
padding:15px 18px;
border-radius:14px;
color:#d1d5db;
font-size:16px;
transition:0.3s;
font-weight:500;
}

.menu a:hover,
.active{
background:#2563eb;
color:#fff !important;
}

.menu i{
margin-right:10px;
}

/* MAIN */

.main{
margin-left:270px;
padding:35px;
}


.job-img{
width:70px;
height:70px;
object-fit:cover;
border-radius:10px;
cursor:pointer;
transition:0.3s;
}

.job-img:hover{
transform:scale(1.1);
}

/* TOPBAR */

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
}

.topbar h1{
font-size:34px;
color:#111827;
}

.worker-box{
background:#fff;
padding:12px 18px;
border-radius:14px;
box-shadow:0 5px 20px rgba(0,0,0,0.05);
font-weight:600;
}

/* JOB TABLE */

.jobs-box{
background:#fff;
padding:30px;
border-radius:24px;
box-shadow:0 8px 25px rgba(0,0,0,0.06);
overflow:auto;
}

.jobs-box h2{
margin-bottom:25px;
font-size:28px;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
text-align:left;
padding:16px;
background:#f3f4f6;
font-size:15px;
}

table td{
padding:18px 16px;
border-bottom:1px solid #e5e7eb;
font-size:15px;
}

/* STATUS */

.status{
padding:8px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
display:inline-block;
}

.pending{
background:#fef3c7;
color:#92400e;
}

.accepted{
background:#dbeafe;
color:#1d4ed8;
}

.completed{
background:#dcfce7;
color:#166534;
}

.workdone{
background:#ede9fe;
color:#6d28d9;
}

.rejected{
background:#fee2e2;
color:#991b1b;
}

/* BUTTONS */

.action-btn{
padding:10px 14px;
border-radius:10px;
text-decoration:none;
font-size:13px;
font-weight:600;
display:inline-block;
margin:4px;
transition:0.3s;
}

.accept-btn{
background:#2563eb;
color:#fff;
}

.reject-btn{
background:#ef4444;
color:#fff;
}

.complete-btn{
background:#16a34a;
color:#fff;
}

.accept-btn:hover{
background:#1d4ed8;
}

.reject-btn:hover{
background:#dc2626;
}

.complete-btn:hover{
background:#15803d;
}

/* MOBILE */

@media(max-width:900px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
}

table{
display:block;
overflow-x:auto;
}

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<a href="#" class="logo">
Aa<span>pai</span>
</a>

<div class="menu">

<a href="dashboard.php">
<i class="fa-solid fa-house"></i>
Dashboard
</a>

<a href="my_jobs.php" class="active">
<i class="fa-solid fa-briefcase"></i>
My Jobs
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOPBAR -->

<div class="topbar">

<h1>
Assigned Jobs
</h1>

<div class="worker-box">

<i class="fa-solid fa-user"></i>

<?= $workerName ?>

</div>

</div>

<!-- JOB TABLE -->

<div class="jobs-box">

<h2>
Service Requests
</h2>

<table>

<tr>
<th>ID</th>
<th>Customer</th>
<th>Phone</th>
<th>Service</th>
<th>Address</th>
<th>Image</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

$class = "pending";

if($row['status']=="Assigned"){
$class = "accepted";
}

if($row['status']=="Accepted"){
$class = "accepted";
}

if($row['status']=="Completed"){
$class = "completed";
}

if($row['status']=="Awaiting Payment" || $row['status']=="Work Done"){
$class = "workdone";
}

if($row['status']=="Rejected"){
$class = "rejected";
}

?>

<tr>
<td>#<?= $row['id'] ?></td>

<td><?= $row['user_name'] ?></td>

<!-- PHONE -->
<td>
<i class="fa-solid fa-phone" style="color:#16a34a;"></i>
<?= $row['phone'] ?>
</td>

<td><?= $row['service_name'] ?></td>

<!-- ADDRESS -->
<td style="min-width:300px; line-height:1.8;">

<b>House:</b>
<?= $row['house'] ?>
<br>

<b>Landmark:</b>
<?= $row['landmark'] ?>
<br>

<b>Pincode:</b>
<?= $row['pincode'] ?>
<br>

<b>Address:</b>
<?= $row['full_address'] ?>

</td>

<!-- IMAGE -->
<td>
<?php if(!empty($row['image'])) { ?>
    
    <img src="../uploads/<?= $row['image'] ?>" 
         class="job-img"
         onclick="openImage(this.src)">

<?php } else { ?>
    No Image
<?php } ?>
</td>

<!-- STATUS -->
<td>
<span class="status <?= strtolower(str_replace(' ','',$row['status'])) ?>">
<?= ($row['status'] == 'Work Done' || $row['status'] == 'Awaiting Payment') ? 'Awaiting Payment' : $row['status'] ?>
</span>
</td>

<td>

<?php if(
$row['status']=="Assigned"
|| $row['status']=="Pending"
){ ?>

<a href="?action=accept&id=<?= $row['id'] ?>"
class="action-btn accept-btn">
Accept
</a>

<a href="?action=reject&id=<?= $row['id'] ?>"
class="action-btn reject-btn">
Reject
</a>

<?php } ?>

<?php if($row['status']=="Accepted"){ ?>

<a href="?action=complete&id=<?= $row['id'] ?>"
class="action-btn complete-btn">
Mark Work Done
</a>

<?php } ?>

<?php if($row['status']=="Awaiting Payment" || $row['status']=="Work Done"){ ?>

<?php if($row['payment_status'] == 'Paid' && $row['otp_verified'] == 1){ ?>

<span style="background:#dcfce7;color:#166534;padding:10px 14px;border-radius:10px;font-size:13px;font-weight:600;display:inline-block;">
Payment Verified
</span>

<?php } elseif(!empty($row['completion_otp'])){ ?>

<form method="POST" action="../php/worker_verify_otp.php" style="margin-top:8px;">
<input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
<input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" pattern="[0-9]{6}" required
style="padding:10px;border:1px solid #e5e7eb;border-radius:8px;width:140px;font-size:14px;">
<button type="submit" class="action-btn complete-btn" style="border:none;cursor:pointer;">
Verify OTP
</button>
</form>

<?php } elseif(empty($row['payment_method'])){ ?>

<span style="background:#fef3c7;color:#92400e;padding:10px 14px;border-radius:10px;font-size:13px;font-weight:600;display:inline-block;">
Waiting for payment method
</span>

<?php } elseif($row['payment_method'] == 'Cash'){ ?>

<form method="POST" action="../php/worker_request_otp.php" style="margin-top:4px;">
<input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
<button type="submit" class="action-btn accept-btn" style="border:none;cursor:pointer;">
Request OTP
</button>
</form>
<p style="font-size:11px;color:#64748b;margin-top:6px;">Click after receiving cash</p>

<?php } elseif($row['payment_method'] == 'UPI' && empty($row['transaction_id'])){ ?>

<span style="background:#fef3c7;color:#92400e;padding:10px 14px;border-radius:10px;font-size:13px;font-weight:600;display:inline-block;">
Waiting for transaction ID
</span>

<?php } elseif($row['payment_method'] == 'UPI' && !empty($row['transaction_id'])){ ?>

<p style="font-size:12px;color:#475569;margin-bottom:6px;">
Txn: <b><?= htmlspecialchars($row['transaction_id']) ?></b>
</p>
<form method="POST" action="../php/worker_payment_received.php" style="margin-top:4px;">
<input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
<button type="submit" class="action-btn complete-btn" style="border:none;cursor:pointer;">
Payment Received
</button>
</form>
<p style="font-size:11px;color:#64748b;margin-top:6px;">Confirm after checking your UPI app</p>

<?php } ?>

<?php } ?>

<?php if($row['status']=="Completed"){ ?>

<span style="
background:#dcfce7;
color:#166534;
padding:10px 14px;
border-radius:10px;
font-size:13px;
font-weight:600;
display:inline-block;
">
Job Completed
</span>

<?php } ?>

</td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="6"
style="
text-align:center;
padding:40px;
font-size:20px;
color:#6b7280;
">

No Jobs Assigned

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- IMAGE POPUP -->
<div id="imgModal" style="
display:none;
position:fixed;
top:0;left:0;
width:100%;height:100%;
background:rgba(0,0,0,0.8);
justify-content:center;
align-items:center;
z-index:999;
">

<img id="bigImg" style="
max-width:90%;
max-height:90%;
border-radius:10px;
">

</div>


<script>
function openImage(src){
    let modal = document.getElementById("imgModal");
    let img = document.getElementById("bigImg");

    modal.style.display = "flex";
    img.src = src;
}
</script>

</body>
</html>