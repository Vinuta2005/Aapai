<?php
session_start();
include "../php/config.php";

if(!isset($_SESSION['user_name'])){
    header("Location: register.php");
    exit();
}

$user_name = $_SESSION['user_name'];

$worker_id = $_GET['worker_id'] ?? 0;
$service_name = $_GET['service'] ?? '';



$worker = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM workers WHERE id='$worker_id'"
)
);
/* GET USER ADDRESS */
$user = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM users WHERE name='$user_name'")
);

$house = $user['house'];
$landmark = $user['landmark'];
$city = $user['city'];
$pincode = $user['pincode'];
$user_phone = $user['phone'] ?? '';

$service_charge = $worker['service_charge'] ?? 0;
$visiting_charge = $worker['visiting_charge'] ?? 0;

$total_price = $service_charge + $visiting_charge;

$q = mysqli_query($conn,"
SELECT 
COALESCE(AVG(worker_rating),0) AS avg_rating,
COUNT(worker_rating) AS total_reviews
FROM bookings
WHERE worker_id='$worker_id'
AND worker_rating IS NOT NULL
AND worker_rating > 0
");

$r = mysqli_fetch_assoc($q);

$avg_rating = round($r['avg_rating'],1);
$total_reviews = (int)$r['total_reviews'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Service</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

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

/* PAGE HEADER */

.page-header{
max-width:1200px;
margin:auto;
margin-bottom:30px;
}

.page-header h1{
font-size:42px;
font-weight:800;
color:#111827;
}

.page-header p{
color:#64748b;
margin-top:8px;
font-size:16px;
}

/* MAIN LAYOUT */

.main{
max-width:1200px;
margin:auto;
display:grid;
grid-template-columns:1.8fr 1fr;
gap:30px;
align-items:start;
}

/* LEFT FORM */

.form-box{
background:#fff;
padding:35px;
border-radius:24px;
box-shadow:0 15px 40px rgba(0,0,0,0.06);
}

.form-box h2{
font-size:30px;
font-weight:700;
margin-bottom:25px;
color:#111827;
}

.section-title{
font-size:20px;
font-weight:700;
margin:25px 0 15px;
color:#111827;
}

input,
textarea{
width:100%;
padding:15px;
border:1px solid #dbe2ea;
border-radius:14px;
font-size:15px;
transition:.3s;
background:#fff;
margin-top:12px;
}

input:focus,
textarea:focus{
border-color:#2563eb;
box-shadow:0 0 0 4px rgba(37,99,235,.12);
outline:none;
}

textarea{
height:130px;
resize:none;
}

.address-box{
background:#f8fafc;
padding:18px;
border-radius:16px;
margin-top:15px;
border:1px solid #e5e7eb;
}

.radio-box{
background:#f8fafc;
padding:15px;
border-radius:14px;
margin-bottom:12px;
border:1px solid #e5e7eb;
}

.radio-box label{
font-weight:600;
cursor:pointer;
}

button{
width:100%;
padding:16px;
margin-top:25px;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
border:none;
border-radius:14px;
color:#fff;
font-size:17px;
font-weight:700;
cursor:pointer;
transition:.3s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 10px 25px rgba(37,99,235,.25);
}

/* RIGHT PANEL */

.worker-box{
background:#fff;
border-radius:24px;
overflow:hidden;
box-shadow:0 15px 40px rgba(0,0,0,.06);
position:sticky;
top:20px;
}

/* TOP COVER */

.worker-top{
height:120px;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.worker-content{
padding:25px;
margin-top:-70px;
}

.worker-img{
width:140px;
height:140px;
border-radius:50%;
object-fit:cover;
border:6px solid #fff;
display:block;
margin:auto;
background:#fff;
}

.worker-name{
text-align:center;
font-size:28px;
font-weight:800;
margin-top:15px;
color:#111827;
}

.worker-role{
text-align:center;
color:#2563eb;
font-weight:600;
margin-top:5px;
}

.worker-info{
margin-top:25px;
}

.info-row{
display:flex;
justify-content:space-between;
padding:12px 0;
border-bottom:1px solid #eef2f7;
font-size:15px;
}

.info-row span:first-child{
color:#64748b;
}

.info-row span:last-child{
font-weight:600;
color:#111827;
}

.about{
margin-top:20px;
padding:18px;
background:#f8fafc;
border-radius:14px;
line-height:1.7;
font-size:14px;
color:#475569;
}

/* PRICE BOX */

.price-box{
margin-top:25px;
background:linear-gradient(135deg,#eff6ff,#dbeafe);
padding:25px;
border-radius:18px;
text-align:center;
}

.price-title{
font-size:15px;
color:#2563eb;
font-weight:700;
text-transform:uppercase;
letter-spacing:1px;
}

.price{
font-size:42px;
font-weight:800;
color:#111827;
margin-top:8px;
}

.price-sub{
font-size:13px;
color:#64748b;
}

/* TRUST BOX */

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

/* MOBILE */

@media(max-width:900px){

body{
padding:20px;
}

.page-header h1{
font-size:32px;
}

.main{
grid-template-columns:1fr;
}

.worker-box{
position:static;
order:-1;
}

}

.hidden{
display:none;
}

.rating{
display: block;
text-align: center;
margin: 10px auto;
padding: 6px 12px;
border-radius: 20px;
background: #fff7ed;
color: #f59e0b;
font-weight: 700;
font-size: 13px;
width: fit-content;
}

</style>
</head>

<body>

<div class="page-header">

<h1>Complete Your Booking</h1>

<p>
Choose date, time and describe your problem.
Your selected professional is shown on the right.
</p>

</div>


<div class="main">

    <!-- LEFT SIDE BOOKING FORM -->

    <div class="form-box">

        <h2>Book Service</h2>

        <form method="POST"
        action="../php/confirm_book.php"
        enctype="multipart/form-data">

            <input type="hidden"
                name="service_name"
                value="<?= $service_name ?>">

            <input type="hidden"
            name="worker_id"
            value="<?= $worker['id'] ?>">

            <input type="hidden"
            name="worker_name"
            value="<?= $worker['name'] ?>">

            <h3>Select Address</h3>

            <label>
                <input type="radio"
                name="address_type"
                value="existing"
                checked>
                Use Existing Address
            </label>

            <br><br>

            <label>
                <input type="radio"
                name="address_type"
                value="new">
                Enter New Address
            </label>

            <div
            id="existingBox"
            class="address-box">

                <b>Saved Address</b>

                <p>
                <?= $house ?>,
                <?= $landmark ?>,
                <?= $city ?>,
                <?= $pincode ?>
                </p>

            </div>

            <div
            id="newBox"
            class="hidden">

                <input type="text"
                name="house"
                placeholder="House">

                <input type="text"
                name="landmark"
                placeholder="Landmark">

                <input type="text"
                name="city"
                placeholder="City">

                <input type="text"
                name="pincode"
                placeholder="Pincode">

            </div>

            <input type="hidden"
            name="final_house"
            id="houseField">

            <input type="hidden"
            name="final_landmark"
            id="landmarkField">

            <input type="hidden"
            name="final_city"
            id="cityField">

            <input type="hidden"
            name="final_pincode"
            id="pincodeField">

            <h3>Booking Details</h3>

            <input
            type="date"
            name="date"
            required>

            <input
            type="time"
            name="time"
            required>

            <input
            type="text"
            name="phone"
            placeholder="Phone Number"
            value="<?= htmlspecialchars($user_phone) ?>"
            required>

            <textarea
            name="problem"
            placeholder="Describe your problem"
            required></textarea>

            <input
            type="file"
            name="image">

            <button type="submit">
                Confirm Booking
            </button>

        </form>

    </div>

    <!-- RIGHT SIDE WORKER PROFILE -->

    <div class="worker-box">

<div class="worker-top"></div>

<div class="worker-content">

<img
src="../uploads/<?= $worker['profile_pic'] ?>"
class="worker-img">

<div class="worker-name">
<?= $worker['name'] ?>
</div>

<div class="worker-role">
<?= $worker['category'] ?> Specialist
</div>
<div class="rating">
⭐ <?= $avg_rating ?>/5 (<?= $total_reviews ?> reviews)
</div>
<div class="worker-info">

<div class="info-row">
<span>Experience</span>
<span><?= $worker['experience'] ?></span>
</div>

<div class="info-row">
<span>City</span>
<span><?= $worker['city'] ?></span>
</div>

<div class="info-row">
<span>Status</span>
<span><?= $worker['status'] ?></span>
</div>

</div>

<div class="about">
<?= $worker['about_me'] ?>
</div>

<div class="price-box">

<div class="price-title">
Pricing Details
</div>

<div style="margin-top:15px; text-align:left; font-size:14px;">

<div style="display:flex; justify-content:space-between; margin-bottom:10px;">
<span>Service Charge</span>
<b>₹<?= $service_charge ?></b>
</div>

<div style="display:flex; justify-content:space-between; margin-bottom:10px;">
<span>Visiting Charge</span>
<b>₹<?= $visiting_charge ?></b>
</div>

<hr style="border:none; border-top:1px solid #dbeafe; margin:10px 0;">

<div style="display:flex; justify-content:space-between; font-size:16px; font-weight:800;">
<span>Total</span>
<span>₹<?= $total_price ?></span>
</div>

</div>

</div>

<div class="trust-box">

<p>✅ Verified Professional</p>

<p>✅ Background Checked</p>

<p>✅ Direct Booking</p>

<p>✅ Real Time Availability</p>

</div>

</div>

</div>

</div>

<script>

let radios = document.getElementsByName("address_type");
let newBox = document.getElementById("newBox");

function setExisting(){

    document.getElementById("houseField").value =
    "<?= $house ?>";

    document.getElementById("landmarkField").value =
    "<?= $landmark ?>";

    document.getElementById("cityField").value =
    "<?= $city ?>";

    document.getElementById("pincodeField").value =
    "<?= $pincode ?>";
}

function setNew(){

    document.getElementById("houseField").value =
    document.querySelector("input[name='house']").value;

    document.getElementById("landmarkField").value =
    document.querySelector("input[name='landmark']").value;

    document.getElementById("cityField").value =
    document.querySelector("input[name='city']").value;

    document.getElementById("pincodeField").value =
    document.querySelector("input[name='pincode']").value;
}

function toggleAddress(){

    if(radios[0].checked){

        newBox.classList.add("hidden");
        setExisting();

    }else{

        newBox.classList.remove("hidden");
        setNew();
    }
}

radios.forEach(radio => {
    radio.addEventListener("change", toggleAddress);
});

toggleAddress();

document.querySelector("form").addEventListener("submit", function(){

    if(radios[0].checked){
        setExisting();
    }else{
        setNew();
    }

});

</script>

</body>
</html>