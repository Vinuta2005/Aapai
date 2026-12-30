<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us – HomeNeedsPro</title>

  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/responsive.css" />

  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>

    .page-hero{
      background:linear-gradient(135deg,#1a1a2e,#0f3460);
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

    .about-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      align-items:center;
      gap:56px;
    }

    @media(max-width:860px){
      .about-grid{
        grid-template-columns:1fr;
      }
    }

    .about-img-placeholder{
      aspect-ratio:1;
      background:linear-gradient(135deg,var(--primary),var(--primary-dark));
      border-radius:var(--radius-lg);
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:100px;
      color:rgba(255,255,255,0.15);
    }

    .value-cards{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:24px;
      margin-top:56px;
    }

    @media(max-width:680px){
      .value-cards{
        grid-template-columns:1fr;
      }
    }

    .value-card{
      background:var(--bg-white);
      border:1px solid var(--border);
      border-radius:var(--radius-md);
      padding:28px 24px;
      text-align:center;
      transition:var(--transition);
    }

    .value-card:hover{
      transform:translateY(-4px);
      box-shadow:var(--shadow-md);
    }

    .value-card i{
      font-size:36px;
      color:var(--primary);
      margin-bottom:14px;
      display:block;
    }

    .value-card h4{
      font-size:16px;
      margin-bottom:8px;
    }

    .value-card p{
      font-size:14px;
      color:var(--text-medium);
      line-height:1.65;
    }

    .team-grid{
      display:grid;
      grid-template-columns:repeat(4,1fr);
      gap:24px;
    }

    @media(max-width:860px){
      .team-grid{
        grid-template-columns:repeat(2,1fr);
      }
    }

    @media(max-width:480px){
      .team-grid{
        grid-template-columns:1fr;
      }
    }

    .team-card{
      text-align:center;
      background:var(--bg-white);
      border-radius:var(--radius-md);
      padding:28px 20px;
      border:1px solid var(--border);
    }

    .team-avatar{
      width:72px;
      height:72px;
      border-radius:50%;
      background:var(--primary);
      color:#fff;
      font-size:22px;
      font-weight:700;
      display:flex;
      align-items:center;
      justify-content:center;
      margin:0 auto 14px;
      font-family:var(--font-display);
    }

    .team-card h4{
      font-size:15px;
      margin-bottom:4px;
    }

    .team-card span{
      font-size:13px;
      color:var(--text-medium);
    }

  </style>
</head>

<body>

<header class="header" id="header">

  <nav class="navbar container">

    <a href="../index.php" class="logo">

      <span class="logo-icon">
        <i class="fa-solid fa-house-chimney"></i>
      </span>

      <span class="logo-text">
        HomeNeeds<span class="logo-accent">Pro</span>
      </span>

    </a>

    <ul class="nav-links" id="navLinks">

      <li><a href="../index.php">Home</a></li>

      <li><a href="services.php">Services</a></li>

      <li><a href="about.php" class="active">About Us</a></li>

      <li><a href="contact.php">Contact</a></li>

      <li><a href="become-partner.php">Become a Partner</a></li>

    </ul>

    <div class="nav-actions">

      <?php if(isset($_SESSION['user'])) { ?>

        <a href="../php/logout.php" class="btn btn-outline">
          Logout
        </a>

      <?php } else { ?>

        <a href="login.php" class="btn btn-outline">
          Login
        </a>

        <a href="register.php" class="btn btn-primary">
          Sign Up
        </a>

      <?php } ?>

    </div>

    <button class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </button>

  </nav>

</header>

<section class="page-hero">

  <div class="container">

    <span class="section-badge">
      Our Story
    </span>

    <h1>
      About HomeNeedsPro
    </h1>

    <p>
      Making home services accessible, affordable, and trustworthy across India.
    </p>

  </div>

</section>

<section class="section">

  <div class="container about-grid">

    <div class="about-img-placeholder">
      <i class="fa-solid fa-house-chimney-user"></i>
    </div>

    <div>

      <span class="section-badge">
        Who We Are
      </span>

      <h2 class="section-title">
        Built for Every Indian Home
      </h2>

      <p style="color:var(--text-medium);font-size:16px;line-height:1.8;margin-bottom:18px">

        HomeNeedsPro is a product of
        <strong>Grownext Technologies Pvt. Ltd.</strong>,
        based in Secunderabad, Telangana.

      </p>

      <p style="color:var(--text-medium);font-size:16px;line-height:1.8;margin-bottom:18px">

        We connect customers with trusted and verified professionals for all home services.

      </p>

      <p style="color:var(--text-medium);font-size:16px;line-height:1.8;margin-bottom:28px">

        Our mission is to make home services easy, affordable, and reliable.

      </p>

      <div style="display:flex;gap:32px;flex-wrap:wrap">

        <div>
          <strong style="font-size:28px;font-family:var(--font-display);color:var(--primary)">
            50,000+
          </strong>
          <br>
          <span style="color:var(--text-medium);font-size:14px">
            Happy Customers
          </span>
        </div>

        <div>
          <strong style="font-size:28px;font-family:var(--font-display);color:var(--primary)">
            2,000+
          </strong>
          <br>
          <span style="color:var(--text-medium);font-size:14px">
            Verified Professionals
          </span>
        </div>

        <div>
          <strong style="font-size:28px;font-family:var(--font-display);color:var(--primary)">
            20+
          </strong>
          <br>
          <span style="color:var(--text-medium);font-size:14px">
            Cities Served
          </span>
        </div>

      </div>

    </div>

  </div>

  <div class="container">

    <div class="value-cards">

      <div class="value-card">

        <i class="fa-solid fa-shield-halved"></i>

        <h4>
          Trust & Safety
        </h4>

        <p>
          Every professional is background verified before joining our platform.
        </p>

      </div>

      <div class="value-card">

        <i class="fa-solid fa-tags"></i>

        <h4>
          Transparent Pricing
        </h4>

        <p>
          No hidden charges. Customers always know what they are paying for.
        </p>

      </div>

      <div class="value-card">

        <i class="fa-solid fa-headset"></i>

        <h4>
          Customer First
        </h4>

        <p>
          Dedicated support team available to help customers anytime.
        </p>

      </div>

    </div>

  </div>

</section>

<section class="section" style="background:var(--bg-light)">

  <div class="container">

    <div class="section-header">

      <span class="section-badge">
        Our People
      </span>

      <h2 class="section-title">
        Meet the Leadership Team
      </h2>

    </div>

    <div class="team-grid">

      <div class="team-card">
        <div class="team-avatar" style="background:#1a73e8">RK</div>
        <h4>Rajesh Kumar</h4>
        <span>Founder & CEO</span>
      </div>

      <div class="team-card">
        <div class="team-avatar" style="background:#e84c88">PM</div>
        <h4>Priya Mehta</h4>
        <span>COO</span>
      </div>

      <div class="team-card">
        <div class="team-avatar" style="background:#34a853">AS</div>
        <h4>Arjun Sharma</h4>
        <span>CTO</span>
      </div>

      <div class="team-card">
        <div class="team-avatar" style="background:#f57c00">NR</div>
        <h4>Nisha Reddy</h4>
        <span>Head of Operations</span>
      </div>

    </div>

  </div>

</section>

<footer class="footer">

  <div class="container footer-grid">

    <div class="footer-brand">

      <a href="../index.php" class="logo">

        <span class="logo-icon">
          <i class="fa-solid fa-house-chimney"></i>
        </span>

        <span class="logo-text" style="color:#fff">
          HomeNeeds<span class="logo-accent">Pro</span>
        </span>

      </a>

      <p>
        Your trusted platform for all home service needs.
      </p>

    </div>

    <div class="footer-links">

      <h4>Quick Links</h4>

      <ul>
        <li><a href="../index.php">Home</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>

    </div>

    <div class="footer-links">

      <h4>Legal</h4>

      <ul>
        <li><a href="privacy.php">Privacy Policy</a></li>
        <li><a href="terms.php">Terms</a></li>
      </ul>

    </div>

    <div class="footer-links">

      <h4>Contact</h4>

      <ul>

        <li>
          <a href="tel:0000000000">
            <i class="fa-solid fa-phone"></i>
            0000000000
          </a>
        </li>

        <li>
          <a href="mailto:support@example.com">
            <i class="fa-solid fa-envelope"></i>
            support@example.com
          </a>
        </li>

      </ul>

    </div>

  </div>

  <div class="footer-bottom">

    <div class="container">

      <p>
        &copy; 2025 Grownext Technologies Pvt. Ltd.
      </p>

      <p>
        Made with
        <i class="fa-solid fa-heart" style="color:#e84c88"></i>
        in India
      </p>

    </div>

  </div>

</footer>

<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">

  <i class="fa-solid fa-chevron-up"></i>

</button>

<script src="../js/main.js"></script>

</body>
</html>