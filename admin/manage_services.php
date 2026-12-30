<?php require_once __DIR__ . '/guard.php'; ?><?php
include "../php/config.php";

$services = mysqli_query($conn,"SELECT * FROM services ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Services</title>

<style>
body{
font-family:Poppins,sans-serif;
background:#f4f6f9;
padding:30px;
}

.container{
max-width:1200px;
margin:auto;
background:#fff;
padding:25px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,.08);
}

h2{
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#2563eb;
color:#fff;
padding:10px;
}

td{
padding:15px;
border-bottom:1px solid #eee;
}

img{
width:60px;
height:60px;
object-fit:cover;
border-radius:10px;
}

.delete-btn{
background:#ef4444;
color:#fff;
padding:8px 14px;
border-radius:8px;
text-decoration:none;
font-size:14px;
}

.delete-btn:hover{
background:#dc2626;
}
</style>
</head>

<body>

<div class="container">

<h2>Manage Services</h2>

<table>

<tr>
<th>ID</th>
<th>Service</th>
<th>Category</th>
<th>City</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($services)){ ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['service_name'] ?></td>

<td><?= $row['category'] ?></td>

<td><?= $row['city'] ?></td>

<td>
<a
class="delete-btn"
href="delete_service.php?id=<?= $row['id'] ?>"
onclick="return confirm('Delete this service?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
