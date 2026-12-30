<?php
session_start();
include "../php/config.php";

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM workers WHERE id='$id'"
);

$worker = mysqli_fetch_assoc($result);

if(!$worker){
die("Worker not found");
}

/* ---------------- RATING FROM BOOKINGS ---------------- */

$ratingQuery = mysqli_query(
$conn,
"SELECT
AVG(worker_rating) AS avg_rating,
COUNT(worker_rating) AS total_reviews
FROM bookings
WHERE worker_id='$id'
AND worker_rating IS NOT NULL
AND worker_rating > 0"
);

$ratingData = mysqli_fetch_assoc($ratingQuery);

$avgRating = round($ratingData['avg_rating'],1);
$totalReviews = $ratingData['total_reviews'];

if(empty($avgRating)){
    $avgRating = 0;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Worker Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f5f7fb;
padding:40px;
color:#1e293b;
}

.card{
max-width:900px;
margin:auto;
background:#fff;
border-radius:24px;
overflow:hidden;
box-shadow:0 15px 40px rgba(0,0,0,.06);
}

.cover{
height:180px;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.content{
padding:30px;
margin-top:-90px;
}

.photo{
width:180px;
height:180px;
border-radius:50%;
object-fit:cover;
display:block;
margin:auto;
border:6px solid #fff;
background:#fff;
}

.name{
text-align:center;
font-size:34px;
font-weight:800;
margin-top:15px;
color:#111827;
}

.role{
text-align:center;
color:#2563eb;
font-size:18px;
font-weight:600;
margin-top:6px;
}

/* RATING */

.rating{
text-align:center;
margin-top:12px;
padding:10px 18px;
background:#fff7ed;
border-radius:12px;
font-size:15px;
font-weight:700;
color:#ea580c;
display:table;
margin-left:auto;
margin-right:auto;
}

.info{
margin-top:30px;
}

.row{
display:flex;
justify-content:space-between;
padding:16px 0;
border-bottom:1px solid #eef2f7;
font-size:16px;
}

.row span:first-child{
color:#64748b;
font-weight:500;
}

.row span:last-child{
font-weight:700;
color:#111827;
}

.about-box{
margin-top:25px;
padding:20px;
background:#f8fafc;
border-radius:16px;
line-height:1.8;
color:#475569;
}

.about-title{
font-size:18px;
font-weight:700;
margin-bottom:10px;
color:#111827;
}

.price-box{
margin-top:25px;
background:linear-gradient(135deg,#eff6ff,#dbeafe);
padding:25px;
border-radius:18px;
text-align:center;
}

.price-title{
font-size:14px;
font-weight:700;
letter-spacing:1px;
text-transform:uppercase;
color:#2563eb;
}

.price{
font-size:48px;
font-weight:800;
color:#111827;
margin-top:10px;
}

.price-sub{
font-size:14px;
color:#64748b;
margin-top:5px;
}

.trust-box{
margin-top:20px;
background:#f8fafc;
padding:18px;
border-radius:14px;
}

.trust-box p{
margin:10px 0;
font-size:14px;
}

.btn{
display:block;
width:100%;
padding:18px;
margin-top:25px;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
color:#fff;
text-decoration:none;
text-align:center;
border-radius:16px;
font-size:18px;
font-weight:700;
transition:.3s;
}

.btn:hover{
transform:translateY(-2px);
box-shadow:0 10px 25px rgba(37,99,235,.25);
}

@media(max-width:768px){

body{
padding:20px;
}

.content{
padding:20px;
margin-top:-70px;
}

.photo{
width:140px;
height:140px;
}

.name{
font-size:28px;
}

.row{
flex-direction:column;
align-items:flex-start;
gap:5px;
}

.price{
font-size:38px;
}

}

</style>

</head>

<body>

<div class="card">

<div class="cover"></div>

<div class="content">

<img
class="photo"
src="../uploads/<?= $worker['profile_pic'] ?>">

<div class="name">
<?= $worker['name'] ?>
</div>

<div class="role">
<?= $worker['category'] ?> Specialist
</div>

<!-- RATING SECTION -->
<?php if($totalReviews > 0){ ?>

<div class="rating">
⭐ <?= $avgRating ?>/5 (<?= $totalReviews ?> Reviews)
</div>

<?php } else { ?>

<div class="rating">
⭐ New Professional
</div>

<?php } ?>

<div class="info">

<div class="row">
<span>Category</span>
<span><?= $worker['category'] ?></span>
</div>

<div class="row">
<span>Experience</span>
<span><?= $worker['experience'] ?></span>
</div>

<div class="row">
<span>City</span>
<span><?= $worker['city'] ?></span>
</div>

<div class="row">
<span>Status</span>
<span><?= $worker['status'] ?></span>
</div>

</div>

<div class="about-box">

<div class="about-title">
About Professional
</div>

<?= !empty($worker['about_me'])
? $worker['about_me']
: 'Experienced service professional ready to help you.' ?>

</div>

<div class="price-box">

<div class="price-title">
Visiting Charge
</div>

<div class="price">
₹<?= $worker['visiting_charge'] ?>
</div>

<div class="price-sub">
Pay after booking confirmation
</div>

</div>

<div class="trust-box">

<p>✅ Verified Professional</p>
<p>✅ Experienced Service Provider</p>
<p>✅ Fast Response</p>
<p>✅ Secure Booking</p>

</div>

<a
class="btn"
href="book_form.php?worker_id=<?= $worker['id'] ?>&service=<?= urlencode($worker['category']) ?>">
Book This Worker
</a>

</div>

</div>

</body>
</html>