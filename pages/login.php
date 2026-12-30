<?php
session_start();

if(isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Aapai</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'Inter', sans-serif;
  min-height: 100vh;
  background: #eef1f8;
  background-image: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.6) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(200,210,255,0.3) 0%, transparent 50%);
  display: flex;
  flex-direction: column;
}

/* ── Navbar ── */
.navbar {
  background: #fff;
  padding: 14px 32px;
  display: flex;
  align-items: center;
  gap: 10px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.07);
  position: sticky;
  top: 0;
  z-index: 100;
}

.navbar-logo-img {
  width: 32px;
  height: 32px;
  object-fit: contain;
}

.navbar-brand {
  font-size: 20px;
  font-weight: 800;
  color: #0f172a;
  letter-spacing: -0.5px;
}
.navbar-brand span { color: #2d4ef5; }

/* ── Page center ── */
.page-wrap {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 20px;
}

/* ── Main card ── */
.card {
  display: flex;
  width: 760px;
  min-height: 420px;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0,0,0,0.12), 0 4px 16px rgba(0,0,0,0.06);
}

/* ── Left blue panel ── */
.left {
  width: 300px;
  flex-shrink: 0;
  background: linear-gradient(160deg, #1e3bb3 0%, #2d4ef5 60%, #3b5bfc 100%);
  padding: 36px 30px;
  display: flex;
  flex-direction: column;
  position: relative;
  overflow: hidden;
}

/* decorative circles */
.left::before {
  content: '';
  position: absolute;
  width: 220px; height: 220px;
  border-radius: 50%;
  background: rgba(255,255,255,0.06);
  top: -60px; right: -60px;
}
.left::after {
  content: '';
  position: absolute;
  width: 160px; height: 160px;
  border-radius: 50%;
  background: rgba(255,255,255,0.05);
  bottom: -40px; left: -40px;
}

.left-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(255,255,255,0.15);
  border: 1px solid rgba(255,255,255,0.25);
  color: #fff;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 5px 12px;
  border-radius: 100px;
  margin-bottom: 22px;
  width: fit-content;
}

.left h2 {
  font-size: 26px;
  font-weight: 800;
  color: #fff;
  line-height: 1.25;
  letter-spacing: -0.5px;
  margin-bottom: 12px;
}

.left p {
  font-size: 13.5px;
  color: rgba(255,255,255,0.65);
  line-height: 1.65;
  margin-bottom: auto;
}

.services-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 28px;
  position: relative;
  z-index: 1;
}

.s-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: rgba(255,255,255,0.12);
  border: 1px solid rgba(255,255,255,0.2);
  color: rgba(255,255,255,0.9);
  font-size: 12px;
  font-weight: 500;
  padding: 6px 13px;
  border-radius: 100px;
}
.s-chip i { font-size: 10px; }

/* ── Right white panel ── */
.right {
  flex: 1;
  background: #fff;
  padding: 40px 38px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-title {
  font-size: 24px;
  font-weight: 800;
  color: #0f172a;
  letter-spacing: -0.3px;
  margin-bottom: 4px;
}

.form-sub {
  font-size: 13.5px;
  color: #94a3b8;
  margin-bottom: 28px;
}

.error-box {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #dc2626;
  padding: 11px 14px;
  border-radius: 10px;
  font-size: 13px;
  margin-bottom: 18px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.field { margin-bottom: 16px; }

.field label {
  display: block;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  color: #374151;
  margin-bottom: 7px;
}

.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}

.input-wrap i {
  position: absolute;
  left: 14px;
  color: #94a3b8;
  font-size: 13px;
  pointer-events: none;
}

.input-wrap input {
  width: 100%;
  padding: 13px 14px 13px 40px;
  border: 1.5px solid #e5e7eb;
  border-radius: 10px;
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #0f172a;
  background: #f9fafb;
  outline: none;
  transition: all 0.25s;
}
.input-wrap input::placeholder { color: #c9d0da; }
.input-wrap input:focus {
  border-color: #2d4ef5;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(45,78,245,0.1);
}

.btn-login {
  width: 100%;
  padding: 14px;
  background: #2d4ef5;
  color: #fff;
  border: none;
  border-radius: 10px;
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  margin-top: 6px;
  transition: all 0.25s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  letter-spacing: 0.1px;
}
.btn-login:hover {
  background: #1e3bb3;
  box-shadow: 0 8px 24px rgba(45,78,245,0.35);
  transform: translateY(-1px);
}

.form-footer {
  text-align: center;
  font-size: 13.5px;
  color: #6b7280;
  margin-top: 18px;
}
.form-footer a {
  color: #2d4ef5;
  font-weight: 600;
  text-decoration: none;
}
.form-footer a:hover { text-decoration: underline; }

@media (max-width: 680px) {
  .card { flex-direction: column; width: 100%; max-width: 440px; }
  .left { width: 100%; padding: 28px 24px; }
  .right { padding: 28px 24px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <img src="../images/loggggo.png" class="navbar-logo-img" alt="Aapai">
  <div class="navbar-brand">Aa<span>pai</span></div>
</nav>

<!-- Page -->
<div class="page-wrap">
  <div class="card">

    <!-- Left -->
    <div class="left">
      <div class="left-chip"><i class="fa-solid fa-location-dot"></i> Local Services</div>
      <h2>Find trusted workers near you</h2>
      <p>Connect with skilled professionals in your city for every home and personal service need.</p>

      <div class="services-grid">
        <div class="s-chip"><i class="fa-solid fa-wrench"></i> Plumbing</div>
        <div class="s-chip"><i class="fa-solid fa-bolt"></i> Electrical</div>
        <div class="s-chip"><i class="fa-solid fa-broom"></i> Cleaning</div>
        <div class="s-chip"><i class="fa-solid fa-scissors"></i> Salon</div>
        <div class="s-chip"><i class="fa-solid fa-paint-roller"></i> Painting</div>
        <div class="s-chip"><i class="fa-solid fa-hammer"></i> Carpentry</div>
      </div>
    </div>

    <!-- Right -->
    <div class="right">
      <div class="form-title">Welcome back 👋</div>
      <div class="form-sub">Login to your Aapai account</div>

      <form action="../php/login_process.php" method="POST">
        <div class="field">
          <label>Email Address</label>
          <div class="input-wrap">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="you@example.com" required>
          </div>
        </div>

        <div class="field">
          <label>Password</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Enter your password" required>
          </div>
        </div>

        <button type="submit" class="btn-login">
          <i class="fa-solid fa-arrow-right-to-bracket"></i> Login to Account
        </button>
      </form>

      <div class="form-footer">
        Don't have an account? <a href="register.php">Create one free</a>
      </div>
    </div>

  </div>
</div>

</body>
</html>