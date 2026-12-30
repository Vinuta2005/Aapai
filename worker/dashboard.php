<?php
include "../php/config.php";
session_start();

if(!isset($_SESSION['worker_id'])){
    header("Location: login.php");
    exit();
}

$workerId = $_SESSION['worker_id'];
$workerName = $_SESSION['worker_name'];

/* TOTAL JOBS */
$totalJobs = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM bookings WHERE worker_id='$workerId'")
);

/* PENDING */
$pendingJobs = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM bookings
WHERE worker_id='$workerId' AND status='Pending'")
);

/* ACCEPTED */
$acceptedJobs = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM bookings
WHERE worker_id='$workerId' AND status='Accepted'")
);

/* COMPLETED */
$completedJobs = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM bookings
WHERE worker_id='$workerId' AND status='Completed'")
);

/* AWAITING PAYMENT */
$workDoneJobs = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM bookings
WHERE worker_id='$workerId' AND (status='Awaiting Payment' OR status='Work Done')")
);

/* RECENT JOBS */
$jobs = mysqli_query($conn,
"SELECT * FROM bookings
WHERE worker_id='$workerId'
ORDER BY id DESC
LIMIT 6");

/* ⭐ RATING */
$ratingQuery = mysqli_query($conn,
"SELECT AVG(worker_rating) as avg_rating
FROM bookings
WHERE worker_id='$workerId'
AND worker_rating IS NOT NULL");

$ratingData = mysqli_fetch_assoc($ratingQuery);
$avgRating = $ratingData['avg_rating'] ? round($ratingData['avg_rating'],1) : 0;

/* 💰 EARNINGS (FIXED - YOUR REAL DB) */
$workerData = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT service_charge, visiting_charge
FROM workers WHERE id='$workerId'")
);

$serviceCharge = $workerData['service_charge'];
$visitingCharge = $workerData['visiting_charge'];

$completedCount = mysqli_num_rows(
mysqli_query($conn,
"SELECT id FROM bookings
WHERE worker_id='$workerId'
AND status='Completed'")
);

/* earnings logic */
$perJob = ($serviceCharge > 0) ? $serviceCharge : $visitingCharge;
$totalEarnings = $completedCount * $perJob;

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Worker Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins;}

body{background:#f4f7fb;}

/* SIDEBAR */
.sidebar{
width:260px;height:100vh;background:#111827;
position:fixed;left:0;top:0;padding:30px 20px;
}

.logo{
font-size:34px;font-weight:700;color:#fff;
text-decoration:none;display:block;margin-bottom:50px;
}
.logo span{color:#3b82f6;}

.menu{display:flex;flex-direction:column;gap:15px;}

.menu a{
text-decoration:none;padding:14px 18px;
border-radius:14px;color:#d1d5db;
font-weight:500;
}
.menu a:hover,.active{background:#2563eb;color:#fff;}

/* MAIN */
.main{margin-left:260px;padding:35px;}

.topbar{
display:flex;justify-content:space-between;align-items:center;
margin-bottom:35px;
}

.topbar h1{font-size:34px;}

.worker-box{
background:#fff;padding:14px 20px;border-radius:14px;
font-weight:600;
}

/* CARDS */
.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:22px;
margin-bottom:35px;
}

.card{
background:#fff;padding:28px;border-radius:22px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
text-align:center;
}

.card i{font-size:40px;margin-bottom:15px;}

.card h2{font-size:32px;}

.card p{color:#6b7280;margin-top:5px;}

.blue i{color:#2563eb;}
.orange i{color:#f59e0b;}
.green i{color:#16a34a;}
.red i{color:#ef4444;}
.purple i{color:#9333ea;}

/* TABLE */
.jobs-box{
background:#fff;padding:30px;border-radius:24px;
}

table{width:100%;border-collapse:collapse;}

th{
background:#f3f4f6;padding:15px;text-align:left;
}

td{
padding:15px;border-bottom:1px solid #eee;
}

/* STATUS */
.status{
padding:6px 12px;border-radius:20px;font-size:12px;
}

.pending{background:#fef3c7;color:#92400e;}
.accepted{background:#dbeafe;color:#1d4ed8;}
.completed{background:#dcfce7;color:#166534;}
.workdone{background:#ede9fe;color:#6d28d9;}

.view-btn{
padding:8px 14px;background:#2563eb;
color:#fff;border-radius:8px;text-decoration:none;
}

/* REVIEW */
.review-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:20px;
margin-top:20px;
}

.review-card{
background:#fff;padding:20px;border-radius:18px;
}

.rating{color:#f59e0b;font-weight:700;margin-top:10px;}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<a href="#" class="logo">Aa<span>pai</span></a>

<div class="menu">
<a href="worker_profile_settings.php">Profile</a>
<a href="dashboard.php" class="active">Dashboard</a>
<a href="my_jobs.php">My Jobs</a>
<a href="logout.php">Logout</a>
</div>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
<h1>Worker Dashboard</h1>
<div class="worker-box"><?= $workerName ?></div>
</div>

<!-- CARDS -->
<div class="cards">

<div class="card blue">
<i class="fa fa-briefcase"></i>
<h2><?= $totalJobs ?></h2>
<p>Total Jobs</p>
</div>

<div class="card orange">
<i class="fa fa-clock"></i>
<h2><?= $pendingJobs ?></h2>
<p>Pending</p>
</div>

<div class="card purple">
<i class="fa fa-spinner"></i>
<h2><?= $acceptedJobs ?></h2>
<p>Accepted</p>
</div>

<div class="card red">
<i class="fa fa-check"></i>
<h2><?= $workDoneJobs ?></h2>
<p>Awaiting Payment</p>
</div>

<div class="card green">
<i class="fa fa-indian-rupee-sign"></i>
<h2>₹<?= $totalEarnings ?></h2>
<p>Earnings</p>
</div>

<div class="card blue">
<i class="fa fa-star"></i>
<h2>⭐ <?= $avgRating ?></h2>
<p>Rating</p>
</div>

</div>

<!-- RECENT JOBS -->
<div class="jobs-box">
<h2>Recent Jobs</h2>

<table>
<tr>
<th>ID</th>
<th>Service</th>
<th>Customer</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($jobs)){ ?>

<tr>
<td>#<?= $row['id'] ?></td>
<td><?= $row['service_name'] ?></td>
<td><?= $row['user_name'] ?></td>

<td>
<span class="status <?= strtolower($row['status']) ?>">
<?= $row['status'] ?>
</span>
</td>

<td>
<a class="view-btn" href="my_jobs.php">View</a>
</td>
</tr>

<?php } ?>

</table>
</div>

<!-- REVIEWS -->
<h2 style="margin-top:30px;">Reviews</h2>

<div class="review-grid">

<?php
$reviews = mysqli_query($conn,
"SELECT * FROM bookings
WHERE worker_id='$workerId'
AND review IS NOT NULL
ORDER BY id DESC");

while($r=mysqli_fetch_assoc($reviews)){
?>

<div class="review-card">
<h3><?= $r['service_name'] ?></h3>
<p><?= $r['review'] ?></p>
<div class="rating">⭐ <?= $r['worker_rating'] ?>/5</div>
</div>

<?php } ?>

</div>

</div>
</body>
</html>