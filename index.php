<?php
session_start();
include "php/config.php";
include "php/validation.php";

/* LOGIN CHECK */
if(!isset($_SESSION['user_name'])){
    header("Location: main.php");
    exit();
}

$userName = $_SESSION['user_name'];

/* GET CITY ONLY */
$location = "";

if(isset($_GET['city'])){
    $location = mysqli_real_escape_string($conn, $_GET['city']);
}

/* FETCH SERVICES USING CITY ONLY */
if($location != ""){
    $sql = "SELECT * FROM services WHERE city='$location'";
}else{
    $sql = "SELECT * FROM services";
}

$result = mysqli_query($conn, $sql);

$noti = mysqli_query($conn,
"SELECT * FROM notifications
ORDER BY id DESC LIMIT 5");

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Aapai - Home Services</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="css/theme.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
margin:0;
padding:0;
font-family:'Poppins',sans-serif;
background:#f0f4ff;
color:#0f172a;
}

.header{
background:#fff;
padding:16px 0;
box-shadow:0 4px 20px rgba(0,0,0,0.08);
position:sticky;
top:0;
z-index:1000;
}

.container{
width:90%;
margin:auto;
}

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:20px;
}

.logo{
font-size:34px;
font-weight:700;
text-decoration:none;
color:#111827;
}

.logo span{
color:#2563eb;
}

.right{
display:flex;
align-items:center;
gap:12px;
flex-wrap:wrap;
}

.location-box{
background:#eff6ff;
padding:12px 18px;
border-radius:12px;
font-weight:600;
color:#2563eb;
max-width:250px;
overflow:hidden;
text-overflow:ellipsis;
white-space:nowrap;
}

.btn{
padding:12px 18px;
border:none;
border-radius:12px;
font-weight:600;
cursor:pointer;
text-decoration:none;
transition:0.3s;
font-size:14px;
}

.change-btn{
background:#2563eb;
color:#fff;
}

.change-btn:hover{
background:#1d4ed8;
}

.logout-btn{
background:#ef4444;
color:#fff;
}

.logout-btn:hover{
background:#dc2626;
}

.search-section{
margin-top:0;
padding-top:30px;
position:relative;
z-index:50;
}

.search-wrapper{
background:#fff;
padding:25px;
border-radius:24px;
box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.search-box{
position:relative;
margin-bottom:20px;
}

.search-box i{
position:absolute;
left:18px;
top:50%;
transform:translateY(-50%);
color:#94a3b8;
font-size:18px;
}

.search-box input{
width:100%;
padding:18px 20px 18px 50px;
border:none;
outline:none;
background:#f1f5f9;
border-radius:16px;
font-size:15px;
transition:0.3s;
}

.search-box input:focus{
background:#e2e8f0;
}

.category-filter{
display:flex;
gap:12px;
overflow-x:auto;
padding-bottom:5px;
}

.category-btn{
padding:12px 22px;
border:none;
background:#eff6ff;
color:#2563eb;
border-radius:40px;
cursor:pointer;
font-weight:600;
white-space:nowrap;
transition:0.3s;
}

.category-btn:hover{
background:#2563eb;
color:#fff;
}

.active-category{
background:#2563eb !important;
color:#fff !important;
}

.services{
padding:70px 0;
}

.title{
text-align:center;
font-size:42px;
margin-bottom:10px;
font-weight:700;
}

.subtitle{
text-align:center;
color:#6b7280;
margin-bottom:50px;
font-size:16px;
}

.services-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:30px;
}

.card{
background:#fff;
border-radius:24px;
overflow:hidden;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
transition:0.3s;
}

.card:hover{
transform:translateY(-8px);
}

.icon-box{
height:200px;
display:flex;
align-items:center;
justify-content:center;
background:#e0e7ff;
overflow:hidden;
}

.icon-box img{
width:100%;
height:100%;
object-fit:cover;
}

.icon-box i{
font-size:56px;
color:#2563eb;
}

.hero-slider-home{
position:relative;
height:400px;
overflow:hidden;
}

.hero-slider-home .slide{
position:absolute;
inset:0;
opacity:0;
transition:opacity 1s ease;
}

.hero-slider-home .slide.active{
opacity:1;
z-index:1;
}

.hero-slider-home .slide img{
width:100%;
height:100%;
object-fit:cover;
}

.hero-slider-home .overlay{
position:absolute;
inset:0;
background:linear-gradient(90deg,rgba(15,23,42,.82),rgba(37,99,235,.25));
z-index:2;
}

.hero-slider-home .caption{
position:absolute;
left:8%;
top:50%;
transform:translateY(-50%);
z-index:3;
color:#fff;
max-width:520px;
}

.hero-slider-home .caption h2{
font-size:clamp(26px,4vw,40px);
font-weight:800;
margin-bottom:8px;
}

.hero-slider-home .caption p{
font-size:15px;
opacity:.92;
}

.hero-dots{
position:absolute;
bottom:18px;
left:50%;
transform:translateX(-50%);
z-index:4;
display:flex;
gap:8px;
}

.hero-dots span{
width:8px;height:8px;border-radius:50%;
background:rgba(255,255,255,.4);
cursor:pointer;
}

.hero-dots span.active{
background:#fff;width:22px;border-radius:4px;
}

.services{
background:#f0f4ff;
}

.card-content{
padding:25px;
}

.category{
display:inline-block;
background:#eff6ff;
padding:7px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
color:#2563eb;
margin-bottom:15px;
}

.service-title{
font-size:26px;
margin-bottom:10px;
font-weight:700;
color:#111827;
}

.price{
font-size:30px;
font-weight:700;
color:#16a34a;
margin-bottom:15px;
}

.desc{
font-size:15px;
color:#6b7280;
line-height:1.7;
margin-bottom:20px;
}

.book-btn{
width:100%;
padding:15px;
border:none;
border-radius:14px;
background:#2563eb;
color:#fff;
font-size:16px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.book-btn:hover{
background:#1d4ed8;
}

.popup{
position:fixed;
top:0;
left:0;
width:100%;
height:100vh;
background:rgba(0,0,0,0.65);
display:flex;
justify-content:center;
align-items:center;
z-index:9999;
}

.hidden{
display:none;
}

.popup-box{
background:#fff;
width:400px;
padding:35px;
border-radius:25px;
text-align:center;
animation:pop 0.3s ease;
}

@keyframes pop{
from{
transform:scale(0.8);
opacity:0;
}
to{
transform:scale(1);
opacity:1;
}
}

.popup-box h2{
font-size:28px;
margin-bottom:20px;
color:#111827;
}

.popup-box input{
width:100%;
padding:15px;
border-radius:14px;
border:1px solid #d1d5db;
font-size:15px;
margin-bottom:15px;
outline:none;
}

.popup-box button{
width:100%;
padding:15px;
border:none;
border-radius:14px;
font-size:16px;
font-weight:600;
cursor:pointer;
margin-top:10px;
transition:0.3s;
}

.save-btn{
background:#2563eb;
color:#fff;
}

.detect-btn{
background:#111827;
color:#fff;
}

.no-service{
grid-column:1/-1;
text-align:center;
padding:50px;
font-size:22px;
color:#6b7280;
background:#fff;
border-radius:20px;
}

@media(max-width:768px){

.hero h1{
font-size:42px;
}

.navbar{
flex-direction:column;
}

.right{
justify-content:center;
}

.popup-box{
width:90%;
}
/* ONLY UPDATE THIS */

.location-box{
background:#eff6ff;
padding:12px 18px;
border-radius:12px;
font-weight:600;
color:#2563eb;

/* UPDATED */
max-width:350px;
overflow:hidden;
text-overflow:ellipsis;
white-space:nowrap;
cursor:pointer;
}

/* SHOW FULL ADDRESS ON HOVER */
.location-box:hover{
white-space:normal;
overflow:visible;
word-break:break-word;
background:#dbeafe;
}

/* MOBILE ADDRESS FIX */
@media(max-width:768px){

.location-box{
max-width:250px;
font-size:13px;
padding:10px 14px;
}

}

}

</style>

</head>

<body>

<!-- LOCATION POPUP -->

<div class="popup hidden" id="popup">

<div class="popup-box">

<h2>Select Your Location</h2>

<input type="text"
id="house"
placeholder="House No / Street">

<input type="text"
id="landmark"
placeholder="Landmark / Area">

<input type="text"
id="city"
placeholder="City">

<input type="text"
id="pincode"
placeholder="Pincode">

<button class="save-btn"
onclick="saveManualLocation()">
Save Location
</button>

<button class="detect-btn"
onclick="detectLocation()">
Auto Detect Location
</button>

</div>

</div>

<!-- HEADER -->

<header class="header">

<div class="container navbar">

<a href="#" class="logo">
Aa<span>pai</span>
</a>

<div class="right">

<div class="location-box">

<i class="fa-solid fa-location-dot"></i>

<span id="showLocation">

Select Location

</span>

</div>

<button class="btn change-btn"
onclick="changeLocation()">
Set location
</button>

<a href="php/logout.php"
class="btn logout-btn">
Logout
</a>

<a href="pages/my_bookings.php"
class="btn change-btn">
My Bookings
</a>

</div>

<a href="pages/profile.php"
class="btn change-btn">
Profile
</a>

<a href="pages/ai.php"
class="btn change-btn">
AI Help
</a>

<a href="contact.php"
class="btn change-btn">
Contact
</a>

</div>

</header>

<!-- HERO SLIDER -->
<section class="hero-slider-home" id="homeHero">
  <div class="slide active">
    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80" alt="Home services">
    <div class="overlay"></div>
    <div class="caption">
      <h2>Welcome, <?= htmlspecialchars($userName) ?></h2>
      <p>Book trusted plumbers, electricians, cleaners and more near you.</p>
    </div>
  </div>
  <div class="slide">
    <img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1600&q=80" alt="AC repair">
    <div class="overlay"></div>
    <div class="caption">
      <h2>AC & appliance experts</h2>
      <p>Same-day repair and installation from verified professionals.</p>
    </div>
  </div>
  <div class="slide">
    <img src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=1600&q=80" alt="Electrician">
    <div class="overlay"></div>
    <div class="caption">
      <h2>Safe electrical work</h2>
      <p>Licensed electricians for wiring, fans, and power backup.</p>
    </div>
  </div>
  <div class="slide">
    <img src="https://images.unsplash.com/photo-1527515637462-cff94eecc1ac?auto=format&fit=crop&w=1600&q=80" alt="Cleaning">
    <div class="overlay"></div>
    <div class="caption">
      <h2>Sparkling home cleaning</h2>
      <p>Deep cleaning and sanitization for every room.</p>
    </div>
  </div>
  <div class="hero-dots" id="heroDots"></div>
</section>

<!-- SEARCH -->

<section class="search-section">

<div class="container">

<div class="search-wrapper">

<div class="search-box">

<i class="fa-solid fa-magnifying-glass"></i>

<input
type="text"
id="searchInput"
placeholder="Search services like plumber, electrician..."
onkeyup="filterServices()"
>

</div>
<div class="category-filter">

<button class="category-btn active-category"
onclick="filterCategory('all', this)">
All
</button>

<?php while($cat = mysqli_fetch_assoc($categories)) { ?>

<button class="category-btn"
onclick="filterCategory('<?= strtolower($cat['category_name']) ?>', this)">
<?= $cat['category_name'] ?>
</button>

<?php } ?>

</div>

</div>

</div>

</section>

<!-- SERVICES -->

<section class="services">

<div class="container">

<h2 class="title">
Services Near You
</h2>

<p class="subtitle">
Showing services based on your current city
</p>

<div class="services-grid">

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

<div class="card"
data-category="<?= strtolower($row['category']) ?>"
data-service="<?= strtolower($row['service_name']) ?>">

<div class="icon-box">
<?= aapai_service_media_html($row['icon'], '') ?>
</div>

<div class="card-content">

<div class="category">
<?= $row['category'] ?>
</div>

<h3 class="service-title">
<?= $row['service_name'] ?>
</h3>


<p class="desc">
<?= $row['description'] ?>
</p>

<form method="POST" action="php/book.php" class="bookingForm">

<input type="hidden"
name="service_name"
value="<?= $row['service_name'] ?>">

<input type="hidden"
name="city"
value="<?= $row['city'] ?>">

<input type="hidden"
name="house"
class="hiddenHouse">

<input type="hidden"
name="landmark"
class="hiddenLandmark">

<input type="hidden"
name="pincode"
class="hiddenPincode">

<input type="hidden"
name="full_address"
class="hiddenFullAddress">

<a
href="pages/workers.php?category=<?= urlencode($row['category']) ?>&city=<?= urlencode($row['city']) ?>"
class="book-btn">
View Workers
</a>
</form>
</div>

</div>

<?php
}

}else{
?>

<div class="no-service">
No services available in this city
</div>

<?php } ?>

</div>

</div>

</section>

<script>

const popup = document.getElementById("popup");
const showLocation = document.getElementById("showLocation");

let currentCategory = "all";

/* REPLACE COMPLETE window.onload WITH THIS */

window.onload = () => {

    let savedCity =
    localStorage.getItem("user_city");

    let savedFullAddress =
    localStorage.getItem("user_full_address");

    if (!savedCity) {

        popup.classList.remove("hidden");

    } else {

        // SHOW FULL ADDRESS
        showLocation.innerText =
        savedFullAddress;

        // UPDATE ALL BOOKING FORMS
        updateBookingForms();

        const params =
        new URLSearchParams(window.location.search);

        if (!params.get("city")) {

            window.location.href =
            "?city=" +
            encodeURIComponent(savedCity);
        }
    }
};


/* ADD THIS FUNCTION BELOW window.onload */

function updateBookingForms(){

    let house =
    localStorage.getItem("user_house") || "";

    let landmark =
    localStorage.getItem("user_landmark") || "";

    let pincode =
    localStorage.getItem("user_pincode") || "";

    let fullAddress =
    localStorage.getItem("user_full_address") || "";

    document.querySelectorAll(".bookingForm")
    .forEach(form => {

        form.querySelector(".hiddenHouse").value =
        house;

        form.querySelector(".hiddenLandmark").value =
        landmark;

        form.querySelector(".hiddenPincode").value =
        pincode;

        form.querySelector(".hiddenFullAddress").value =
        fullAddress;

    });
}

/* SAVE MANUAL LOCATION */
function saveManualLocation() {

    let house =
    document.getElementById("house").value.trim();

    let landmark =
    document.getElementById("landmark").value.trim();

    let city =
    document.getElementById("city").value.trim();

    let pincode =
    document.getElementById("pincode").value.trim();

    if (!city) {
        alert("Please enter city");
        return;
    }

    // CREATE FULL ADDRESS CLEANLY
    let addressParts = [];

    if(house !== ""){
        addressParts.push(house);
    }

    if(landmark !== ""){
        addressParts.push(landmark);
    }

    if(city !== ""){
        addressParts.push(city);
    }

    if(pincode !== ""){
        addressParts.push(pincode);
    }

    let fullAddress = addressParts.join(", ");

    // SAVE DATA
    localStorage.setItem("user_full_address", fullAddress);
    localStorage.setItem("user_house", house);
    localStorage.setItem("user_landmark", landmark);
    localStorage.setItem("user_city", city);
    localStorage.setItem("user_pincode", pincode);

    // SHOW FULL ADDRESS IN HEADER
    showLocation.innerText = fullAddress;
    updateBookingForms();

    // SERVICES FILTER USING CITY ONLY
    window.location.href =
    "?city=" + encodeURIComponent(city);
}

/* AUTO DETECT LOCATION */
function detectLocation() {

navigator.geolocation.getCurrentPosition(async (pos) => {

    let lat = pos.coords.latitude;
    let lon = pos.coords.longitude;

    let res = await fetch(
    `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`
    );

    let data = await res.json();

    let house =
    (data.address.house_number || "") + " " +
    (data.address.road || "");

    let landmark =
    data.address.suburb ||
    data.address.neighbourhood ||
    "";

    let city =
    data.address.city ||
    data.address.town ||
    data.address.village ||
    data.address.state ||
    "";

    let pincode =
    data.address.postcode || "";

    document.getElementById("house").value = house;
    document.getElementById("landmark").value = landmark;
    document.getElementById("city").value = city;
    document.getElementById("pincode").value = pincode;

    let fullAddress =
    house + ", " +
    landmark + ", " +
    city + ", " +
    pincode;

    localStorage.setItem("user_full_address", fullAddress);
    localStorage.setItem("user_house", house);
    localStorage.setItem("user_landmark", landmark);
    localStorage.setItem("user_city", city);
    localStorage.setItem("user_pincode", pincode);

    showLocation.innerText = fullAddress;

/* UPDATE FORMS */
updateBookingForms();

window.location.href =
"?city=" + encodeURIComponent(city);
});
}

/* CHANGE LOCATION */
function changeLocation() {

popup.classList.remove("hidden");

document.getElementById("house").value =
localStorage.getItem("user_house") || "";

document.getElementById("landmark").value =
localStorage.getItem("user_landmark") || "";

document.getElementById("city").value =
localStorage.getItem("user_city") || "";

document.getElementById("pincode").value =
localStorage.getItem("user_pincode") || "";

}

/* MAIN FILTER FUNCTION */
function filterServices() {

let search =
document.getElementById("searchInput")
.value.toLowerCase();

let cards =
document.querySelectorAll(".card");

cards.forEach(card => {

    let service =
    card.dataset.service || "";

    let category =
    card.dataset.category || "";

    service = service.toLowerCase();
    category = category.toLowerCase();

    let matchSearch =
    service.includes(search) ||
    category.includes(search);

    let matchCategory =
    currentCategory === "all" ||
    category === currentCategory;

    if (matchSearch && matchCategory) {

        card.style.display = "block";

    } else {

        card.style.display = "none";
    }

});
}

/* CATEGORY FILTER */
function filterCategory(category, btn) {

currentCategory =
category.toLowerCase();

let buttons =
document.querySelectorAll(".category-btn");

buttons.forEach(b =>
b.classList.remove("active-category")
);

btn.classList.add("active-category");

filterServices();

}

/* HERO SLIDER */
(function(){
  const slides = document.querySelectorAll('#homeHero .slide');
  const dotsWrap = document.getElementById('heroDots');
  if(!slides.length) return;
  let idx = 0;
  slides.forEach((_, i) => {
    const d = document.createElement('span');
    if(i===0) d.classList.add('active');
    d.addEventListener('click', () => go(i));
    dotsWrap.appendChild(d);
  });
  const dots = dotsWrap.querySelectorAll('span');
  function go(n){
    slides[idx].classList.remove('active');
    dots[idx].classList.remove('active');
    idx = n;
    slides[idx].classList.add('active');
    dots[idx].classList.add('active');
  }
  setInterval(() => go((idx + 1) % slides.length), 5000);
})();

</script>

</body>
</html>