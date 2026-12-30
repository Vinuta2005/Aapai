<?php require_once __DIR__ . '/../php/upload_check.php'; ?><?php
session_start();
include "../php/config.php";

if(!isset($_SESSION['worker_id'])){
    header("Location: login.php");
    exit();
}

$worker_id = $_SESSION['worker_id'];

$result = mysqli_query($conn,
"SELECT * FROM workers WHERE id='$worker_id'"
);

$worker = mysqli_fetch_assoc($result);

if(!$worker){
    die("Worker not found");
}

if(isset($_POST['update'])){

$name = $_POST['name'];
$phone = $_POST['phone'];
$service_charge = $_POST['service_charge'];
$visiting_charge = $_POST['visiting_charge'];
$about_me = $_POST['about_me'];

$profile_pic = $worker['profile_pic'];

if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name'] != ""){

    $profile_pic = time() . "_" . $_FILES['profile_pic']['name'];

    move_uploaded_file(
        $_FILES['profile_pic']['tmp_name'],
        "../uploads/" . $profile_pic
    );
}

mysqli_query($conn,
"UPDATE workers SET
name='$name',
phone='$phone',
service_charge='$service_charge',
visiting_charge='$visiting_charge',
about_me='$about_me',
profile_pic='$profile_pic'
WHERE id='$worker_id'"
);

echo "<script>
alert('Profile Updated Successfully');
window.location.href='worker_profile_settings.php';
</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Worker Profile Settings</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#eef2ff,#f5f7fb);
padding:40px;
}

/* CARD */
.container{
max-width:850px;
margin:auto;
background:#fff;
border-radius:25px;
padding:40px;
box-shadow:0 20px 60px rgba(0,0,0,.08);
}

/* HEADER */
h2{
text-align:center;
font-size:28px;
font-weight:800;
margin-bottom:25px;
color:#111827;
}

.back{
display:inline-block;
margin-bottom:20px;
color:#2563eb;
font-weight:600;
text-decoration:none;
}

/* PROFILE IMAGE */
.profile-img{
width:140px;
height:140px;
border-radius:50%;
object-fit:cover;
display:block;
margin:0 auto 15px;
border:6px solid #2563eb;
box-shadow:0 10px 25px rgba(37,99,235,.2);
}

/* INPUTS */
input, textarea{
width:100%;
padding:15px;
margin-top:15px;
border-radius:14px;
border:1px solid #e5e7eb;
font-size:15px;
transition:.3s;
background:#f9fafb;
}

input:focus, textarea:focus{
border-color:#2563eb;
box-shadow:0 0 0 4px rgba(37,99,235,.12);
outline:none;
background:#fff;
}

textarea{
height:130px;
resize:none;
}

/* FILE */
.file-input{
margin-top:15px;
background:#fff;
padding:10px;
border-radius:12px;
border:1px dashed #cbd5e1;
}

/* BUTTON */
button{
width:100%;
padding:16px;
margin-top:25px;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
color:#fff;
border:none;
border-radius:14px;
font-size:16px;
font-weight:700;
cursor:pointer;
transition:.3s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 15px 30px rgba(37,99,235,.25);
}

/* LABEL STYLE FEEL */
input::placeholder, textarea::placeholder{
color:#9ca3af;
}

/* MOBILE */
@media(max-width:600px){
body{
padding:20px;
}

.container{
padding:25px;
}
}
</style>

</head>

<body>

<div class="container">

<a class="back" href="dashboard.php">← Back</a>

<h2>Worker Profile Settings</h2>

<img class="profile-img"
src="../uploads/<?= $worker['profile_pic'] ?>">

<form method="POST" enctype="multipart/form-data">

<input type="file" name="profile_pic" class="file-input">

<input type="text"
name="name"
value="<?= $worker['name'] ?>"
placeholder="Full Name"
required>

<input type="text"
name="phone"
value="<?= $worker['phone'] ?>"
placeholder="Phone Number"
required>

<input type="number"
name="service_charge"
value="<?= $worker['service_charge'] ?>"
placeholder="Service Charge"
required>

<input type="number"
name="visiting_charge"
value="<?= $worker['visiting_charge'] ?>"
placeholder="Visiting Charge"
required>

<textarea name="about_me"
placeholder="Write about your experience..."><?= $worker['about_me'] ?></textarea>

<button type="submit" name="update">
Update Profile
</button>

</form>

</div>

</body>
</html>
