<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Become a Partner – Aapai</title>

  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/responsive.css" />

  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>

    .page-hero{
      background: linear-gradient(135deg,#1a1a2e,#0f3460);
      padding: 80px 0;
      text-align: center;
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

    .partner-form-grid{
      display:grid;
      grid-template-columns:1fr 1.2fr;
      gap:56px;
      align-items:start;
    }

    @media(max-width:860px){
      .partner-form-grid{
        grid-template-columns:1fr;
      }
    }

    .benefit-item{
      display:flex;
      gap:16px;
      margin-bottom:24px;
    }

    .benefit-icon{
      width:52px;
      height:52px;
      background:var(--primary-light);
      color:var(--primary);
      border-radius:var(--radius-sm);
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:22px;
      flex-shrink:0;
    }

    .benefit-item h4{
      font-size:16px;
      margin-bottom:4px;
    }

    .benefit-item p{
      font-size:14px;
      color:var(--text-medium);
      line-height:1.6;
    }

    .form-card{
      background:var(--bg-white);
      border-radius:var(--radius-md);
      padding:36px;
      border:1px solid var(--border);
      box-shadow:var(--shadow-sm);
    }

    .form-card h3{
      font-size:22px;
      margin-bottom:24px;
    }

    .form-group{
      margin-bottom:18px;
    }

    .form-group label{
      display:block;
      font-size:14px;
      font-weight:600;
      margin-bottom:7px;
      color:var(--text-dark);
    }

    .form-group input,
    .form-group select,
    .form-group textarea{
      width:100%;
      padding:11px 15px;
      border:1px solid var(--border);
      border-radius:var(--radius-sm);
      font-size:15px;
      color:var(--text-dark);
      background:var(--bg-white);
      outline:none;
      transition:var(--transition);
    }

    .form-group input:focus,
    .form-group select:focus{
      border-color:var(--primary);
      box-shadow:0 0 0 3px rgba(26,115,232,0.12);
    }

    .form-row{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:14px;
    }

    @media(max-width:500px){
      .form-row{
        grid-template-columns:1fr;
      }
    }

    .success-msg{
      display:none;
      background:#e8f5e9;
      border:1px solid #a5d6a7;
      color:#2e7d32;
      padding:14px 18px;
      border-radius:var(--radius-sm);
      font-weight:600;
      margin-top:16px;
    }

  </style>
</head>

<body>

<header class="header" id="header">

  <nav class="navbar container">

    <a href="../index.php" class="logo">

      <span class="logo-icon">
        <img src="../images/loggggo.png" width="40">
      </span>

      <span class="logo-text">
        Aa<span class="logo-accent">pai</span>
      </span>

    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="../index.php">Home</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="become-partner.php" class="active">Become a Partner</a></li>
    </ul>

    <div class="nav-actions">
      <a href="login.php" class="btn btn-outline">Login</a>
      <a href="register.php" class="btn btn-primary">Sign Up</a>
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
      Join Our Network
    </span>

    <h1>
      Become a Service Partner
    </h1>

    <p>
      Earn great income, work flexible hours, and grow your business with Aapai.
    </p>

  </div>

</section>

<section class="section" style="background:var(--bg-light)">

  <div class="container partner-form-grid">

    <!-- LEFT -->

    <div>

      <span class="section-badge">
        Why Join Us
      </span>

      <h2 class="section-title" style="margin-bottom:32px">
        Partner Benefits
      </h2>

      <div class="benefit-item">

        <div class="benefit-icon">
          <i class="fa-solid fa-calendar-days"></i>
        </div>

        <div>
          <h4>Flexible Schedules</h4>
          <p>Work on days and hours that suit you.</p>
        </div>

      </div>

      <div class="benefit-item">

        <div class="benefit-icon">
          <i class="fa-solid fa-users"></i>
        </div>

        <div>
          <h4>Steady Customer Flow</h4>
          <p>Get regular customer bookings from our platform.</p>
        </div>

      </div>

      <div class="benefit-item">

        <div class="benefit-icon">
          <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>

        <div>
          <h4>Guaranteed Payouts</h4>
          <p>Weekly payouts directly to your bank account.</p>
        </div>

      </div>

      <div class="benefit-item">

        <div class="benefit-icon">
          <i class="fa-solid fa-headset"></i>
        </div>

        <div>
          <h4>Dedicated Support</h4>
          <p>Our support team helps you anytime you need.</p>
        </div>

      </div>

    </div>

    <!-- RIGHT -->

    <div class="form-card">

      <h3>
        Partner Registration
      </h3>

      <form>

        <div class="form-row">

          <div class="form-group">
            <label>First Name *</label>
            <input type="text" placeholder="First name" id="pfname">
          </div>

          <div class="form-group">
            <label>Last Name *</label>
            <input type="text" placeholder="Last name" id="plname">
          </div>

        </div>

        <div class="form-group">
          <label>Phone Number *</label>
          <input type="tel" placeholder="+91 XXXXX XXXXX" id="pphone">
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" placeholder="your@email.com" id="pemail">
        </div>

        <div class="form-group">

          <label>City *</label>

          <select id="pcity">
            <option value="">Select your city</option>
            <option>Bengaluru</option>
            <option>Hyderabad</option>
            <option>Chennai</option>
            <option>Mumbai</option>
            <option>Delhi</option>
          </select>

        </div>

        <div class="form-group">

          <label>Service Category *</label>

          <select id="pservice">
            <option value="">Select your skill</option>
            <option>Cleaning Services</option>
            <option>Electrician</option>
            <option>Plumber</option>
            <option>AC Repair</option>
            <option>Carpenter</option>
            <option>Beauty Services</option>
          </select>

        </div>

        <div class="form-group">

          <label>Years of Experience</label>

          <select id="pexp">
            <option value="">Select</option>
            <option>Less than 1 year</option>
            <option>1 – 2 years</option>
            <option>3 – 5 years</option>
            <option>5+ years</option>
          </select>

        </div>

        <button 
          type="button"
          class="btn btn-primary"
          style="width:100%;justify-content:center;margin-top:8px"
          onclick="submitPartnerForm()"
        >

          Submit Application

          <i class="fa-solid fa-arrow-right"></i>

        </button>

        <div class="success-msg" id="partnerSuccess">

          <i class="fa-solid fa-circle-check"></i>

          Application received successfully!

        </div>

      </form>

    </div>

  </div>

</section>

<footer class="footer">

  <div class="container footer-grid">

    <div class="footer-brand">

      <a href="../index.php" class="logo logo-white">

        <span class="logo-icon">
          <img src="../images/loggggo.png" width="40">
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
        <li><a href="../index.php">Home</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contact.php">Contact</a></li>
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
        © 2025 Aapai. All rights reserved.
      </p>

    </div>

  </div>

</footer>

<button 
  class="back-to-top"
  id="backToTop"
  onclick="window.scrollTo({top:0,behavior:'smooth'})"
>
  <i class="fa-solid fa-chevron-up"></i>
</button>

<script src="../js/main.js"></script>

<script>

  function submitPartnerForm(){

    const fname = document.getElementById('pfname').value.trim();
    const phone = document.getElementById('pphone').value.trim();
    const city  = document.getElementById('pcity').value;
    const svc   = document.getElementById('pservice').value;

    if(!fname || !phone || !city || !svc){
      alert('Please fill all required fields.');
      return;
    }

    document.getElementById('partnerSuccess').style.display = 'block';

  }

</script>

</body>
</html>