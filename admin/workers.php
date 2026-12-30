<?php require_once __DIR__ . '/guard.php'; ?><?php
include "../php/config.php";

$result = mysqli_query($conn,"SELECT * FROM workers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Worker Approval</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background:#f4f7fb;
}

/* HEADER */
.header{
padding:20px 30px;
background:#111827;
color:#fff;
font-size:22px;
font-weight:600;
}

/* CONTAINER */
.container{
padding:30px;
}

/* CARD TABLE */
.table-box{
background:#fff;
padding:25px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.05);
overflow:auto;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th{
background:#2563eb;
color:#fff;
padding:14px;
text-align:left;
font-size:14px;
}

td{
padding:14px;
border-bottom:1px solid #eee;
font-size:14px;
vertical-align:middle;
}

/* IMAGES */
img{
width:60px;
height:60px;
object-fit:cover;
border-radius:10px;
cursor:pointer;
transition:0.3s;
}

img:hover{
transform:scale(1.1);
}

/* STATUS */
.status{
padding:6px 12px;
border-radius:20px;
font-size:12px;
font-weight:600;
display:inline-block;
}

.Pending{
background:#fef3c7;
color:#92400e;
}

.Approved{
background:#dcfce7;
color:#166534;
}

.Rejected{
background:#fee2e2;
color:#991b1b;
}

/* BUTTONS */
a{
text-decoration:none;
padding:8px 12px;
border-radius:10px;
font-size:13px;
font-weight:600;
margin:2px;
display:inline-block;
}

.approve{
background:#16a34a;
color:#fff;
}

.reject{
background:#ef4444;
color:#fff;
}

.approve:hover{background:#15803d;}
.reject:hover{background:#dc2626;}

/* POPUP */
.popup{
position:fixed;
top:0;left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.8);
display:none;
justify-content:center;
align-items:center;
z-index:999;
}

.popup img{
width:400px;
height:auto;
border-radius:15px;
}

.delete{
background:#111827;
color:#fff;
padding:8px 12px;
border-radius:10px;
font-size:13px;
font-weight:600;
text-decoration:none;
}

.delete:hover{
background:#000;
}

</style>

</head>

<body>

<div class="header">
Worker Approval Dashboard
</div>

<div class="container">

<div class="table-box">

<table>

<tr>
<th>Name</th>
<th>City</th>
<th>Experience</th>
<th>Photo</th>
<th>ID Proof</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?= $row['name'] ?></td>
<td><?= $row['city'] ?></td>
<td><?= $row['experience'] ?></td>

<td>
<?php if(!empty($row['profile_pic'])) { ?>
<img src="../uploads/<?= $row['profile_pic'] ?>" onclick="openImg(this.src)">
<?php } ?>
</td>

<td>
<?php if(!empty($row['id_proof'])) { ?>
<img src="../uploads/<?= $row['id_proof'] ?>" onclick="openImg(this.src)">
<?php } ?>
</td>

<td>
<span class="status <?= $row['status'] ?>">
<?= $row['status'] ?>
</span>
</td>

<td>

<?php if($row['status'] == "Pending") { ?>

    <a class="approve" href="approve_worker.php?id=<?= $row['id'] ?>">
        Approve
    </a>

    <a class="reject" href="reject_worker.php?id=<?= $row['id'] ?>">
        Reject
    </a>

<?php } else { ?>

    <!-- AFTER ACTION SHOW ONLY DELETE -->
    <a class="delete" href="delete_worker.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Are you sure you want to delete this worker?')">
        Delete
    </a>

<?php } ?>

</td>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- IMAGE POPUP -->
<div class="popup" id="popup" onclick="this.style.display='none'">
    <img id="popupImg">
</div>

<script>
function openImg(src){
document.getElementById("popup").style.display="flex";
document.getElementById("popupImg").src=src;
}
</script>

</body>
</html>
