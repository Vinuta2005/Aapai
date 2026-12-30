<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Our Services – Aapai</title>

  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/responsive.css" />

  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>

    .page-hero{
      background: linear-gradient(135deg,#1a1a2e,#0f3460);
      padding:80px 0;
      text-align:center;
    }

    .page-hero h1{
      color:#fff;
      font-size:42px;
      margin-bottom:12px;
    }

    .page-hero p{
      color:rgba(255,255,255,0.7);
      font-size:17px;
    }

    .filter-bar{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      justify-content:center;
      margin-bottom:48px;
    }

    .filter-btn{
      padding:10px 22px;
      border-radius:50px;
      font-size:14px;
      font-weight:600;
      border:2px solid #ddd;
      background:#fff;
      cursor:pointer;
    }

    .filter-btn.active,
    .filter-btn:hover{
      background:#6c63ff;
      color:#fff;
    }

    .services-full-grid{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:28px;
    }

    @media(max-width:860px){
      .services-full-grid{
        grid-template-columns:repeat(2,1fr);
      }
    }

    @media(max-width:500px){
      .services-full-grid{
        grid-template-columns:1fr;
      }
    }

    .service-full-card{
      background:#fff;
      border:1px solid #eee;
      border-radius:14px;
      overflow:hidden;
      transition:0.3s;
    }

    .service-full-card:hover{
      transform:translateY(-6px);
      box-shadow:0 8px 20px rgba(0,0,0,0.08);
    }

    .service-card-img{
      height:180px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:64px;
    }

    .service-card-body{
      padding:22px 20px;
    }

    .service-card-body h3{
      margin-bottom:10px;
    }

    .service-card-body p{
      font-size:14px;
      line-height:1.6;
      margin-bottom:16px;
      color:#666;
    }

    .price-tag{
      display:flex;
      align-items:center;
      justify-content:space-between;
    }

    .price{
      font-size:18px;
      font-weight:700;
      color:#6c63ff;
    }

  </style>

</head>

<body>

<header class="header">

  <nav class="navbar container">

    <a href="../index.php" class="logo">

      <span class="logo-icon">
        <img src="../images/loggggo.png" width="40">
      </span>

      <span class="logo-text">
        Aa<span class="logo-accent">pai</span>
      </span>

    </a>

    <ul class="nav-links">

      <li>
        <a href="../index.php">
          Home
        </a>
      </li>

      <li>
        <a href="services.php" class="active">
          Services
        </a>
      </li>

      <li>
        <a href="about.php">
          About Us
        </a>
      </li>

      <li>
        <a href="contact.php">
          Contact
        </a>
      </li>

      <li>
        <a href="become-partner.php">
          Become Partner
        </a>
      </li>

    </ul>

    <div class="nav-actions">

      <a href="login.php" class="btn btn-outline">
        Login
      </a>

      <a href="register.php" class="btn btn-primary">
        Sign Up
      </a>

    </div>

  </nav>

</header>

<section class="page-hero">

  <div class="container">

    <span class="section-badge">
      50+ Services
    </span>

    <h1>
      All Home Services
    </h1>

    <p>
      Verified professionals for every home need
    </p>

  </div>

</section>

<section class="section">

  <div class="container">

    <div class="filter-bar">

      <button class="filter-btn active" onclick="filterServices('all',this)">
        All
      </button>

      <button class="filter-btn" onclick="filterServices('cleaning',this)">
        Cleaning
      </button>

      <button class="filter-btn" onclick="filterServices('electrical',this)">
        Electrical
      </button>

      <button class="filter-btn" onclick="filterServices('plumbing',this)">
        Plumbing
      </button>

      <button class="filter-btn" onclick="filterServices('beauty',this)">
        Beauty
      </button>

    </div>

    <div class="services-full-grid">

      <div class="service-full-card" data-cat="cleaning">

        <div class="service-card-img" style="background:#e8f0fe">
          🧹
        </div>

        <div class="service-card-body">

          <h3>Deep Home Cleaning</h3>

          <p>
            Full house deep cleaning service with professional tools.
          </p>

          <div class="price-tag">

            <div class="price">
              ₹999
            </div>

            <a href="booking.php" class="btn btn-primary">
              Book Now
            </a>

          </div>

        </div>

      </div>

      <div class="service-full-card" data-cat="electrical">

        <div class="service-card-img" style="background:#fff9c4">
          ⚡
        </div>

        <div class="service-card-body">

          <h3>Electrical Repairs</h3>

          <p>
            Wiring, fan installation, switches and complete electrical work.
          </p>

          <div class="price-tag">

            <div class="price">
              ₹299
            </div>

            <a href="booking.php" class="btn btn-primary">
              Book Now
            </a>

          </div>

        </div>

      </div>

      <div class="service-full-card" data-cat="plumbing">

        <div class="service-card-img" style="background:#e0f2f1">
          🔧
        </div>

        <div class="service-card-body">

          <h3>Plumbing Services</h3>

          <p>
            Tap repairs, drainage cleaning and bathroom fittings.
          </p>

          <div class="price-tag">

            <div class="price">
              ₹299
            </div>

            <a href="booking.php" class="btn btn-primary">
              Book Now
            </a>

          </div>

        </div>

      </div>

      <div class="service-full-card" data-cat="beauty">

        <div class="service-card-img" style="background:#f3e5f5">
          💇
        </div>

        <div class="service-card-body">

          <h3>Beauty At Home</h3>

          <p>
            Facial, waxing, manicure and salon services at home.
          </p>

          <div class="price-tag">

            <div class="price">
              ₹499
            </div>

            <a href="booking.php" class="btn btn-primary">
              Book Now
            </a>

          </div>

        </div>

      </div>

      <div class="service-full-card" data-cat="cleaning">

        <div class="service-card-img" style="background:#e8f5e9">
          🛋️
        </div>

        <div class="service-card-body">

          <h3>Sofa Cleaning</h3>

          <p>
            Deep shampoo cleaning for sofa and carpets.
          </p>

          <div class="price-tag">

            <div class="price">
              ₹699
            </div>

            <a href="booking.php" class="btn btn-primary">
              Book Now
            </a>

          </div>

        </div>

      </div>

      <div class="service-full-card" data-cat="beauty">

        <div class="service-card-img" style="background:#e8eaf6">
          💈
        </div>

        <div class="service-card-body">

          <h3>Men Salon</h3>

          <p>
            Haircut, beard styling and facial services at home.
          </p>

          <div class="price-tag">

            <div class="price">
              ₹349
            </div>

            <a href="booking.php" class="btn btn-primary">
              Book Now
            </a>

          </div>

        </div>

      </div>

    </div>

  </div>

</section>

<footer class="footer">

  <div class="container footer-grid">

    <div class="footer-brand">

      <a href="../index.php" class="logo logo-white">

        <span class="logo-icon">
          <i class="fa-solid fa-house-chimney"></i>
        </span>

        <span class="logo-text">
          Aa<span class="logo-accent">pai</span>
        </span>

      </a>

      <p>
        Your trusted platform for all home service needs.
      </p>

    </div>

    <div class="footer-links">

      <h4>Quick Links</h4>

      <ul>

        <li>
          <a href="../index.php">Home</a>
        </li>

        <li>
          <a href="about.php">About</a>
        </li>

        <li>
          <a href="contact.php">Contact</a>
        </li>

      </ul>

    </div>

  </div>

</footer>

<script src="../js/main.js"></script>

<script>

function filterServices(cat,btn){

  document.querySelectorAll('.filter-btn').forEach(b=>{
    b.classList.remove('active');
  });

  btn.classList.add('active');

  document.querySelectorAll('.service-full-card').forEach(card=>{

    if(cat === 'all' || card.dataset.cat === cat){
      card.style.display='block';
    }else{
      card.style.display='none';
    }

  });

}

</script>

</body>
</html>