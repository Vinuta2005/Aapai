<?php require_once __DIR__ . '/guard.php'; ?><?php

include "../php/config.php";

/* ADMIN CHECK */

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* FETCH BOOKINGS */

$sql = "SELECT * FROM bookings ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>All Bookings</title>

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

/* HEADER */

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
flex-wrap:wrap;
gap:20px;
}

.title-box h1{
font-size:36px;
font-weight:700;
color:#111827;
}

.title-box p{
color:#6b7280;
margin-top:6px;
}

.zoom-img{
width:80px;
height:80px;
object-fit:cover;
border-radius:10px;
cursor:pointer;
transition:0.3s;
}

.zoom-img:hover{
transform:scale(1.1);
}

.actions{
display:flex;
gap:15px;
}

.btn{
padding:14px 22px;
border:none;
border-radius:14px;
font-weight:600;
cursor:pointer;
text-decoration:none;
transition:0.3s;
font-size:14px;
}

.primary-btn{
background:#2563eb;
color:#fff;
}

.primary-btn:hover{
background:#1d4ed8;
}

.logout-btn{
background:#ef4444;
color:#fff;
}

.logout-btn:hover{
background:#dc2626;
}

/* TABLE CARD */

.table-card{
background:#fff;
border-radius:28px;
padding:30px;
box-shadow:
0 12px 30px rgba(0,0,0,0.08);
overflow-x:auto;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
min-width:1000px;
}

thead{
background:#eff6ff;
}

th{
padding:18px;
text-align:left;
font-size:14px;
font-weight:700;
color:#2563eb;
}

td{
padding:20px 18px;
border-bottom:1px solid #f1f5f9;
font-size:15px;
color:#374151;
}

tr:hover{
background:#f9fafb;
}

/* STATUS */

.status{
padding:8px 16px;
border-radius:30px;
font-size:13px;
font-weight:600;
display:inline-block;
}

.pending{
background:#fef3c7;
color:#d97706;
}

.assigned{
background:#dbeafe;
color:#2563eb;
}

.completed{
background:#dcfce7;
color:#16a34a;
}

.modal{
display:none;
position:fixed;
z-index:999;
left:0;
top:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.9);
justify-content:center;
align-items:center;
}

.modal img{
max-width:90%;
max-height:90%;
border-radius:12px;
}

.close{
position:absolute;
top:20px;
right:30px;
color:#fff;
font-size:35px;
cursor:pointer;
}

/* USER */

.user-box{
display:flex;
align-items:center;
gap:12px;
}

.avatar{
width:45px;
height:45px;
border-radius:50%;
background:#2563eb;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-weight:700;
font-size:16px;
}

/* SERVICE */

.service{
font-weight:600;
color:#111827;
}

/* ACTION BUTTON */

.assign-btn{
padding:12px 18px;
background:#2563eb;
color:#fff;
border-radius:12px;
text-decoration:none;
font-size:14px;
font-weight:600;
display:inline-flex;
align-items:center;
gap:8px;
transition:0.3s;
}

.assign-btn:hover{
background:#1d4ed8;
transform:translateY(-2px);
}

/* EMPTY */

.empty{
text-align:center;
padding:60px 20px;
}

.empty i{
font-size:70px;
color:#cbd5e1;
margin-bottom:20px;
}

.empty h2{
font-size:30px;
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

.topbar{
flex-direction:column;
align-items:flex-start;
}

.title-box h1{
font-size:28px;
}

.table-card{
padding:20px;
}

}

</style>

</head>

<body>

<!-- TOPBAR -->

<div class="topbar">

<div class="title-box">

<h1>
<i class="fa-solid fa-calendar-check"></i>
All Bookings
</h1>

<p>
Manage customer bookings and assign workers
</p>

</div>

<div class="actions">

<a href="dashboard.php"
class="btn primary-btn">

<i class="fa-solid fa-arrow-left"></i>

Dashboard

</a>

<a href="logout.php"
class="btn logout-btn">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</div>

<!-- TABLE -->

<div class="table-card">

<?php if(mysqli_num_rows($result) > 0){ ?>

<table>

<thead>

<tr>

<th>ID</th>

<th>User</th>

<th>Service</th>

<th>Full Address</th>

<th>Phone</th>

<th>Image</th>

<th>Status</th>

<th>Action</th>

<th>Payment</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
#<?= $row['id'] ?>
</td>

<td>

<div class="user-box">

<div class="avatar">

<?= strtoupper(substr($row['user_name'],0,1)) ?>

</div>

<div>

<strong>
<?= $row['user_name'] ?>
</strong>

</div>

</div>

</td>

<td>

<div class="service">

<?= $row['service_name'] ?>

</div>

</td>


<td style="min-width:320px; line-height:1.8;">
    <i class="fa-solid fa-location-dot"
style="color:#2563eb;"></i>

<b>House:</b>
<?= $row['house'] ?>
<br>

<b>  Landmark:</b>
<?= $row['landmark'] ?>
<br>

<b>  Pincode:</b>
<?= $row['pincode'] ?>
<br>

<b>  Address:</b>
<?= $row['full_address'] ?>

</td>

<td>
<?= $row['phone'] ?>
</td>

<td>
<?php if(!empty($row['image'])) { ?>

    <img src="../uploads/<?= $row['image'] ?>" 
         class="zoom-img"
         onclick="openImage(this)">

<?php } else { ?>

    No Image

<?php } ?>
</td>


<td>

<?php

$status = strtolower($row['status']);

?>

<span class="status <?= $status ?>">

<?= $row['status'] ?>

</span>

</td>

<td>

<a href="assign_worker.php?id=<?= $row['id'] ?>"
class="assign-btn">

<i class="fa-solid fa-user-check"></i>

Assign Worker

</a>

</td>

<td>
<?= $row['payment_status'] ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<?php } else { ?>

<div class="empty">

<i class="fa-solid fa-calendar-xmark"></i>

<h2>
No Bookings Found
</h2>

<p>
No customers have booked any service yet
</p>

</div>

<?php } ?>

</div>
<div id="imgModal" class="modal">
    <span class="close" onclick="closeImage()">&times;</span>
    <img id="modalImg">
</div>

<script>
function openImage(img){
    document.getElementById("imgModal").style.display = "flex";
    document.getElementById("modalImg").src = img.src;
}

function closeImage(){
    document.getElementById("imgModal").style.display = "none";
}
</script>


</body>
</html>

