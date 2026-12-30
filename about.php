<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Us - Aapai</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f8fafc;
overflow-x:hidden;
}

/* HEADER */

.header{
position:fixed;
top:0;
left:0;
width:100%;
background:#fff;
box-shadow:0 4px 20px rgba(0,0,0,0.08);
z-index:1000;
}

.container{
width:90%;
max-width:1300px;
margin:auto;
}

.navbar{
height:80px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-size:42px;
font-weight:800;
text-decoration:none;
color:#111827;
}

.logo span{
color:#2563eb;
}

.menu{
display:flex;
gap:35px;
}

.menu a{
text-decoration:none;
color:#111827;
font-weight:600;
transition:.3s;
}

.menu a:hover,
.menu .active{
color:#2563eb;
}

/* HERO */

.hero{
height:500px;
background:
linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
url('https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80');
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
text-align:center;
color:white;
margin-top:80px;
}

.hero h1{
font-size:72px;
font-weight:800;
margin-bottom:15px;
}

.hero p{
font-size:22px;
}

/* ABOUT */

.about{
padding:100px 0;
}

.about-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:center;
}

.about-image img{
width:100%;
border-radius:25px;
box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.about-content h2{
font-size:52px;
color:#111827;
margin-bottom:25px;
}

.about-content p{
font-size:18px;
line-height:1.9;
color:#6b7280;
margin-bottom:15px;
}

/* STATS */

.stats{
padding-bottom:100px;
}

.stats-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
}

.stat-card{
background:#fff;
padding:35px;
border-radius:20px;
text-align:center;
box-shadow:0 8px 25px rgba(0,0,0,.08);
transition:.3s;
}

.stat-card:hover{
transform:translateY(-8px);
}

.stat-card h3{
font-size:40px;
color:#2563eb;
margin-bottom:10px;
}

.stat-card p{
color:#6b7280;
}

/* FEATURES */

.features{
padding:100px 0;
background:white;
}

.section-title{
text-align:center;
font-size:52px;
font-weight:800;
margin-bottom:60px;
color:#111827;
}

.feature-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:30px;
}

.feature-card{
background:#f8fafc;
padding:40px;
border-radius:25px;
text-align:center;
transition:.3s;
}

.feature-card:hover{
transform:translateY(-8px);
}

.feature-card i{
font-size:55px;
color:#2563eb;
margin-bottom:20px;
}

.feature-card h3{
margin-bottom:15px;
}

/* FOOTER */

.footer{
background:#111827;
color:white;
text-align:center;
padding:30px;
}

/* MOBILE */

@media(max-width:900px){

.hero h1{
font-size:45px;
}

.about-grid{
grid-template-columns:1fr;
}

.stats-grid{
grid-template-columns:1fr 1fr;
}

.feature-grid{
grid-template-columns:1fr;
}

.navbar{
flex-direction:column;
height:auto;
padding:20px 0;
}

.menu{
margin-top:15px;
}
}

</style>

</head>

<body>

<header class="header">

<div class="container navbar">

<a href="index.php" class="logo">
Aa<span>pai</span>
</a>

<div class="menu">
<a href="index.php">Home</a>
<a href="about.php" class="active">About Us</a>
<a href="contact.php">Contact Us</a>
</div>

</div>

</header>

<section class="hero">

<div>

<h1>About Aapai</h1>

<p>
Trusted Home Services At Your Doorstep
</p>

</div>

</section>

<section class="about">

<div class="container">

<div class="about-grid">

<div class="about-image">

<img src="images/loggggo.png" alt="About Aapai">

</div>

<div class="about-content">

<h2>Who We Are</h2>

<p>
Aapai is a trusted home service platform that connects customers with skilled professionals including electricians, plumbers, AC technicians, cleaners, painters and many more.
</p>

<p>
We aim to provide fast, reliable and affordable services while ensuring customer satisfaction through verified and experienced workers.
</p>

<p>
Whether it is a small repair or complete home maintenance, Aapai helps you get the job done quickly and professionally.
</p>

</div>

</div>

</div>

</section>

<section class="stats">

<div class="container">

<div class="stats-grid">

<div class="stat-card">
<h3>1000+</h3>
<p>Happy Customers</p>
</div>

<div class="stat-card">
<h3>500+</h3>
<p>Verified Workers</p>
</div>

<div class="stat-card">
<h3>50+</h3>
<p>Service Categories</p>
</div>

<div class="stat-card">
<h3>4.9★</h3>
<p>Customer Rating</p>
</div>

</div>

</div>

</section>

<section class="features">

<div class="container">

<h2 class="section-title">
Why Choose Aapai
</h2>

<div class="feature-grid">

<div class="feature-card">

<i class="fa-solid fa-user-check"></i>

<h3>Verified Professionals</h3>

<p>
All workers are carefully verified before joining the platform.
</p>

</div>

<div class="feature-card">

<i class="fa-solid fa-clock"></i>

<h3>Quick Service</h3>

<p>
Book services instantly and get support without delays.
</p>

</div>

<div class="feature-card">

<i class="fa-solid fa-shield-heart"></i>

<h3>Trusted Support</h3>

<p>
Customer satisfaction and safety are our top priorities.
</p>

</div>

</div>

</div>

</section>

<footer class="footer">

<p>
© 2026 Aapai. All Rights Reserved.
</p>

</footer>

</body>
</html>     