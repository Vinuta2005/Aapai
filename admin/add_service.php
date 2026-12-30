<?php require_once __DIR__ . '/../php/upload_check.php'; ?><?php require_once __DIR__ . '/guard.php'; ?><?php

include "../php/config.php";

/* ADMIN LOGIN CHECK */

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* ADD SERVICE */

if($_POST){

    $name = mysqli_real_escape_string(
        $conn,
        $_POST['name']
    );

    $cat = mysqli_real_escape_string(
        $conn,
        $_POST['category']
    );

    $city = mysqli_real_escape_string(
        $conn,
        $_POST['city']
    );

    $desc = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $icon = '';

    if(isset($_FILES['service_image']) && $_FILES['service_image']['name'] != ''){

        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['service_image']['name'], PATHINFO_EXTENSION));

        if(in_array($ext, $allowed, true)){

            $dir = '../uploads/services/';
            if(!is_dir($dir)){
                mkdir($dir, 0755, true);
            }

            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/','', basename($_FILES['service_image']['name']));
            move_uploaded_file($_FILES['service_image']['tmp_name'], $dir.$filename);
            $icon = 'uploads/services/'.$filename;

        } else {

            echo "<script>alert('Please upload JPG, PNG, GIF or WEBP image only');history.back();</script>";
            exit();

        }

    } else {

        echo "<script>alert('Service image is required');history.back();</script>";
        exit();

    }

    $icon = mysqli_real_escape_string($conn, $icon);

    mysqli_query($conn,

    "INSERT INTO services
    (
        service_name,
        category,
        city,
        icon,
        description
    )

    VALUES
    (
        '$name',
        '$cat',
        '$city',
        '$icon',
        '$desc'
    )"

    );

    echo "

    <script>

    alert('Service Added Successfully');

    window.location.href='dashboard.php';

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

<title>Add Service</title>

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
background:
linear-gradient(
135deg,
#eff6ff,
#dbeafe
);
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
}

/* CONTAINER */

.wrapper{
width:100%;
max-width:700px;
}

/* CARD */

.card{
background:#fff;
border-radius:30px;
padding:40px;
box-shadow:
0 15px 40px rgba(0,0,0,0.1);
position:relative;
overflow:hidden;
}

/* TOP DESIGN */

.top-shape{
position:absolute;
top:-60px;
right:-60px;
width:180px;
height:180px;
background:#2563eb;
border-radius:50%;
opacity:0.08;
}

.top-shape2{
position:absolute;
bottom:-80px;
left:-80px;
width:220px;
height:220px;
background:#2563eb;
border-radius:50%;
opacity:0.06;
}

/* TITLE */

.title{
display:flex;
align-items:center;
gap:15px;
margin-bottom:35px;
position:relative;
z-index:2;
}

.title-icon{
width:65px;
height:65px;
background:#2563eb;
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
color:#fff;
}

.title h1{
font-size:34px;
font-weight:700;
color:#111827;
}

.title p{
font-size:15px;
color:#6b7280;
margin-top:5px;
}

/* FORM */

.form-grid{
display:grid;
grid-template-columns:
1fr 1fr;
gap:22px;
position:relative;
z-index:2;
}

.input-box{
display:flex;
flex-direction:column;
}

.full{
grid-column:1/-1;
}

label{
font-size:14px;
font-weight:600;
margin-bottom:10px;
color:#374151;
}

.input-group{
position:relative;
}

.input-group i{
position:absolute;
left:16px;
top:50%;
transform:translateY(-50%);
color:#2563eb;
font-size:15px;
}

input,
textarea{
width:100%;
padding:16px 16px 16px 48px;
border:1px solid #d1d5db;
border-radius:16px;
font-size:15px;
outline:none;
transition:0.3s;
background:#f9fafb;
}

textarea{
height:130px;
resize:none;
padding-top:18px;
}

input:focus,
textarea:focus{
border-color:#2563eb;
background:#fff;
box-shadow:
0 0 0 4px rgba(37,99,235,0.12);
}

/* BUTTON */

.btn{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:
linear-gradient(
135deg,
#2563eb,
#1d4ed8
);
color:#fff;
font-size:17px;
font-weight:600;
cursor:pointer;
transition:0.3s;
margin-top:10px;
}

.btn:hover{
transform:translateY(-3px);
box-shadow:
0 12px 25px rgba(37,99,235,0.3);
}

/* PREVIEW */

.preview{
margin-top:35px;
padding:25px;
background:#f9fafb;
border-radius:22px;
border:1px solid #e5e7eb;
position:relative;
z-index:2;
}

.preview h3{
margin-bottom:20px;
font-size:20px;
}

.preview-card{
background:#fff;
border-radius:20px;
padding:20px;
box-shadow:
0 5px 18px rgba(0,0,0,0.06);
}

.preview-icon{
width:70px;
height:70px;
background:#dbeafe;
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
color:#2563eb;
margin-bottom:15px;
}

.preview-title{
font-size:24px;
font-weight:700;
margin-bottom:10px;
}

.preview-price{
font-size:26px;
font-weight:700;
color:#16a34a;
margin-bottom:10px;
}

.preview-city{
display:inline-block;
background:#eff6ff;
padding:8px 15px;
border-radius:30px;
font-size:13px;
font-weight:600;
color:#2563eb;
margin-bottom:15px;
}

.preview-desc{
color:#6b7280;
line-height:1.7;
}

/* MOBILE */

@media(max-width:768px){

.form-grid{
grid-template-columns:1fr;
}

.title{
flex-direction:column;
text-align:center;
}

.card{
padding:30px 20px;
}

}

</style>

</head>

<body>

<div class="wrapper">

<div class="card">

<div class="top-shape"></div>
<div class="top-shape2"></div>

<!-- TITLE -->

<div class="title">

<div class="title-icon">
<i class="fa-solid fa-screwdriver-wrench"></i>
</div>

<div>

<h1>
Add New Service
</h1>

<p>
Create and publish services for users
</p>

</div>

</div>

<!-- FORM -->

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<!-- SERVICE NAME -->

<div class="input-box">

<label>
Service Name
</label>

<div class="input-group">

<i class="fa-solid fa-briefcase"></i>

<input
type="text"
name="name"
id="serviceName"
placeholder="AC Repair"
required>

</div>

</div>

<!-- CATEGORY -->

<div class="input-box">

<label>
Category
</label>

<div class="input-group">

<i class="fa-solid fa-layer-group"></i>

<input
type="text"
name="category"
id="category"
placeholder="Home Repair"
required>

</div>

</div>

<!-- CITY -->

<div class="input-box">

<label>
City
</label>

<div class="input-group">

<i class="fa-solid fa-location-dot"></i>

<input
type="text"
name="city"
id="city"
placeholder="Bengaluru"
required>

</div>

</div>

<!-- SERVICE IMAGE -->

<div class="input-box full">

<label>
Service Image
</label>

<div class="input-group">

<i class="fa-solid fa-image"></i>

<input
type="file"
name="service_image"
id="serviceImage"
accept="image/*"
required>

</div>

<p style="font-size:12px;color:#6b7280;margin-top:8px;">
Upload a clear photo representing this service (JPG, PNG, WEBP).
</p>

</div>

<!-- DESCRIPTION -->

<div class="input-box full">

<label>
Description
</label>

<div class="input-group">

<i class="fa-solid fa-align-left"></i>

<textarea
name="description"
id="description"
placeholder="Write detailed service description..."
required></textarea>

</div>

</div>

<div class="input-box full">

<button
type="submit"
class="btn">

<i class="fa-solid fa-plus"></i>

Add Service

</button>

</div>

</div>

</form>

<!-- LIVE PREVIEW -->

<div class="preview">

<h3>
Live Preview
</h3>

<div class="preview-card">

<div class="preview-icon" id="previewIconWrap">

<i class="fa-solid fa-image" id="previewIcon"></i>

</div>

<div class="preview-title"
id="previewTitle">
Service Name
</div>


<div class="preview-city"
id="previewCity">
City
</div>

<div class="preview-desc"
id="previewDesc">
Service description preview
</div>

</div>

</div>

</div>

</div>

<script>

/* LIVE PREVIEW */

const serviceName =
document.getElementById("serviceName");

const category =
document.getElementById("category");

const city =
document.getElementById("city");

const serviceImage =
document.getElementById("serviceImage");

const description =
document.getElementById("description");

serviceName.addEventListener(
"input",
function(){

document.getElementById(
"previewTitle"
).innerText =
serviceName.value || "Service Name";

}
);

city.addEventListener(
"input",
function(){

document.getElementById(
"previewCity"
).innerText =
city.value || "City";

}
);

description.addEventListener(
"input",
function(){

document.getElementById(
"previewDesc"
).innerText =
description.value ||
"Service description preview";

}
);

serviceImage.addEventListener("change", function(){

const wrap = document.getElementById("previewIconWrap");

if(this.files && this.files[0]){

const reader = new FileReader();

reader.onload = function(e){

wrap.innerHTML = '<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover;border-radius:18px;">';

};

reader.readAsDataURL(this.files[0]);

}

});

</script>

</body>
</html>

