<?php require_once __DIR__ . '/guard.php'; ?><?php

include "../php/config.php";

if(!isset($_SESSION['admin'])){

    header("Location: login.php");
    exit();

}

/* TOTALS */

$totalUsers =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);

$totalWorkers =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM workers")
);

$totalServices =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM services")
);

$totalBookings =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM bookings")
);

$completed =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM bookings
WHERE status='Completed'"
)
);

$pending =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM bookings
WHERE status='Pending'"
)
);

$accepted =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM bookings
WHERE status='Accepted'"
)
);

$rejected =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM bookings
WHERE status='Rejected'"
)
);

/* EARNINGS 

$earningQuery =
mysqli_query(
$conn,
"SELECT SUM(price) as total
FROM bookings b
JOIN services s
ON b.service_name=s.service_name
WHERE b.status='Completed'"
);

$earningData =
mysqli_fetch_assoc($earningQuery);

$totalEarnings =
$earningData['total'];

if($totalEarnings == ""){
    $totalEarnings = 0;
} */

/* RECENT BOOKINGS */

$recent =
mysqli_query(
$conn,
"SELECT * FROM bookings
ORDER BY id DESC
LIMIT 5"
);


$totalReviews =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM bookings
WHERE service_rating IS NOT NULL")
);

$avgService =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT AVG(service_rating) as avg_rating
FROM bookings")
);

$avgWorker =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT AVG(worker_rating) as avg_rating
FROM bookings")
);

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Admin Dashboard
</title>

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f4f7fb;
display:flex;
}

/* SIDEBAR */

.sidebar{
width:280px;
height:100vh;
background:#111827;
padding:30px 20px;
position:fixed;
left:0;
top:0;
overflow:auto;
}

.logo{
font-size:34px;
font-weight:700;
color:#fff;
margin-bottom:40px;
}

.logo span{
color:#3b82f6;
}

.menu{
display:flex;
flex-direction:column;
gap:15px;
}

.menu a{
text-decoration:none;
color:#d1d5db;
padding:15px 18px;
border-radius:14px;
font-size:15px;
transition:0.3s;
display:flex;
align-items:center;
gap:12px;
}

.menu a:hover,
.menu .active{
background:#2563eb;
color:#fff;
}

/* MAIN */

.main{
margin-left:280px;
padding:35px;
width:calc(100% - 280px);
}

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

.admin-box{
background:#fff;
padding:12px 20px;
border-radius:14px;
font-weight:600;
box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

/* CARDS */

.cards{
display:grid;
grid-template-columns:
repeat(auto-fit,minmax(240px,1fr));
gap:25px;
margin-bottom:35px;
}

.card{
background:#fff;
padding:28px;
border-radius:24px;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
position:relative;
overflow:hidden;
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

.card .icon{
width:65px;
height:65px;
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
margin-bottom:20px;
color:#fff;
}

.blue{
background:#2563eb;
}

.green{
background:#16a34a;
}

.orange{
background:#f59e0b;
}

.red{
background:#ef4444;
}

.purple{
background:#7c3aed;
}

.card h2{
font-size:38px;
margin-bottom:8px;
color:#111827;
}

.card p{
color:#6b7280;
font-size:15px;
}

/* GRAPH */

.graph-section{
display:grid;
grid-template-columns:2fr 1fr;
gap:25px;
margin-bottom:35px;
}

.graph-card,
.status-card{
background:#fff;
padding:30px;
border-radius:24px;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.graph-card h3,
.status-card h3{
margin-bottom:20px;
font-size:24px;
color:#111827;
}

.status-item{
display:flex;
justify-content:space-between;
padding:16px 0;
border-bottom:1px solid #eee;
font-size:16px;
}

.status-item:last-child{
border:none;
}

/* TABLE */

.table-card{
background:#fff;
padding:30px;
border-radius:24px;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.table-card h3{
margin-bottom:20px;
font-size:24px;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#2563eb;
color:#fff;
padding:15px;
text-align:left;
}

table td{
padding:15px;
border-bottom:1px solid #eee;
}

.badge{
padding:7px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

.pending{
background:#fef3c7;
color:#92400e;
}

.accepted{
background:#dbeafe;
color:#1e40af;
}

.completed{
background:#dcfce7;
color:#166534;
}

.rejected{
background:#fee2e2;
color:#991b1b;
}

/* MOBILE */

@media(max-width:1000px){

.graph-section{
grid-template-columns:1fr;
}

}

@media(max-width:768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
width:100%;
}

body{
flex-direction:column;
}

.topbar{
flex-direction:column;
gap:20px;
align-items:flex-start;
}

}
.review-grid{
display:grid;
grid-template-columns:
repeat(auto-fit,minmax(300px,1fr));
gap:20px;
margin-top:20px;
}

.review-card{
background:#fff;
padding:25px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.review-card h3{
margin-bottom:10px;
}

.review-card p{
color:#6b7280;
line-height:1.7;
margin-bottom:15px;
}

.rating{
font-weight:600;
margin-top:8px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
Aa<span>pai</span>
</div>

<div class="menu">

<a href="dashboard.php" class="active">
<i class="fa-solid fa-chart-line"></i>
Dashboard
</a>

<a href="add_service.php">
<i class="fa-solid fa-plus"></i>
Add Service
</a>

<a href="add_category.php">
    <i class="fa-solid fa-tags"></i>
    Add Category
</a>

<a href="assign_worker.php">
<i class="fa-solid fa-user-plus"></i>
Add Worker
</a>

<a href="bookings.php">
<i class="fa-solid fa-calendar-check"></i>
Bookings
</a>

<a href="approve_worker.php">
<i class="fa-solid fa-plus"></i>
Approve Worker
</a>

<a href="complaints.php">
<i class="fa-solid fa-inbox"></i> Complaints
</a>

<a href="ai_dashboard.php">
<i class="fa-solid fa-robot"></i> AI Dashboard
</a>

<a href="manage_services.php">
<i class="fa-solid fa-edit"></i>
Manage Services
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<!-- MAIN -->

<div class="main">

<div class="topbar">

<h1>
Admin Dashboard
</h1>

<div class="admin-box">
Welcome Admin
</div>

</div>

<!-- TOP CARDS -->

<div class="cards">

<div class="card">

<div class="icon blue">
<i class="fa-solid fa-users"></i>
</div>

<h2>
<?= $totalUsers ?>
</h2>

<p>
Total Users
</p>

</div>

<div class="card">

<div class="icon green">
<i class="fa-solid fa-user-tie"></i>
</div>

<h2>
<?= $totalWorkers ?>
</h2>

<p>
Active Workers
</p>

</div>

<div class="card">

<div class="icon orange">
<i class="fa-solid fa-layer-group"></i>
</div>

<h2>
<?= $totalServices ?>
</h2>

<p>
Services
</p>

</div>

<div class="card">

<div class="icon red">
<i class="fa-solid fa-calendar-check"></i>
</div>

<h2>
<?= $totalBookings ?>
</h2>

<p>
Total Bookings
</p>

</div>

</div>

<!-- GRAPH -->

<div class="graph-section">

<div class="graph-card">

<h3>
Booking Analytics
</h3>

<canvas id="bookingChart"></canvas>

</div>

<div class="status-card">

<h3>
Job Status
</h3>

<div class="status-item">
<span>Pending Jobs</span>
<strong><?= $pending ?></strong>
</div>

<div class="status-item">
<span>Accepted Jobs</span>
<strong><?= $accepted ?></strong>
</div>

<div class="status-item">
<span>Completed Jobs</span>
<strong><?= $completed ?></strong>
</div>

<div class="status-item">
<span>Rejected Jobs</span>
<strong><?= $rejected ?></strong>
</div>

</div>

</div>

<!-- RECENT BOOKINGS -->

<div class="table-card">

<h3>
Recent Bookings
</h3>

<table>

<tr>

<th>ID</th>
<th>User</th>
<th>Service Name</th>
<th>Address</th>
<th>Status</th>

</tr>

<?php while($row = mysqli_fetch_assoc($recent)){ ?>

<tr>

<td>
#<?= $row['id'] ?>
</td>

<td>
<?= $row['user_name'] ?>
</td>

<td>
<?= $row['service_name'] ?>
</td>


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

<td>

<span class="badge <?= strtolower($row['status']) ?>">
<?= $row['status'] ?>
</span>

</td>

</tr>

<?php } ?>

</table>

</div>
<div class="stats-grid">

<div class="stat-card">
<h3>Total Reviews</h3>
<h1><?= $totalReviews ?></h1>
</div>

<div class="stat-card">
<h3>Avg Service Rating</h3>
<h1>
⭐ <?= round($avgService['avg_rating'],1) ?>
</h1>
</div>

<div class="stat-card">
<h3>Avg Worker Rating</h3>
<h1>
⭐ <?= round($avgWorker['avg_rating'],1) ?>
</h1>
</div>

</div>
<h2 class="section-title">
Customer Reviews
</h2>

<div class="review-grid">

<?php

$reviews =
mysqli_query($conn,
"SELECT * FROM bookings
WHERE review IS NOT NULL
ORDER BY id DESC");

while($r = mysqli_fetch_assoc($reviews)){

?>

<div class="review-card">

<h3>
<?= $r['service_name'] ?>
</h3>

<p>
<?= $r['review'] ?>
</p>

<div class="rating">
⭐ Service:
<?= $r['service_rating'] ?>/5
</div>

<div class="rating">
👷 Worker:
<?= $r['worker_rating'] ?>/5
</div>

</div>

<?php } ?>

</div>

</div>

<script>

const ctx =
document.getElementById(
'bookingChart'
);

new Chart(ctx, {

type: 'bar',

data: {

labels: [

'Pending',
'Accepted',
'Completed',
'Rejected'

],

datasets: [{

label: 'Jobs',

data: [

<?= $pending ?>,
<?= $accepted ?>,
<?= $completed ?>,
<?= $rejected ?>

],

borderWidth: 1,
borderRadius: 10

}]

},

options: {

responsive: true,

plugins: {

legend: {

display: false

}

},

scales: {

y: {

beginAtZero: true

}

}

}

});

</script>

</body>
</html>
