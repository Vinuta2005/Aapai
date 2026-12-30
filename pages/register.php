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
  <title>Register — Aapai</title>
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
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0,0,0,0.12), 0 4px 16px rgba(0,0,0,0.06);
}

/* ── Left blue panel ── */
.left {
  width: 290px;
  flex-shrink: 0;
  background: linear-gradient(160deg, #1e3bb3 0%, #2d4ef5 60%, #3b5bfc 100%);
  padding: 40px 30px;
  display: flex;
  flex-direction: column;
  position: relative;
  overflow: hidden;
}

.left::before {
  content: '';
  position: absolute;
  width: 240px; height: 240px;
  border-radius: 50%;
  background: rgba(255,255,255,0.06);
  top: -70px; right: -70px;
}
.left::after {
  content: '';
  position: absolute;
  width: 180px; height: 180px;
  border-radius: 50%;
  background: rgba(255,255,255,0.05);
  bottom: -50px; left: -50px;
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
  font-size: 24px;
  font-weight: 800;
  color: #fff;
  line-height: 1.3;
  letter-spacing: -0.5px;
  margin-bottom: 10px;
}

.left > p {
  font-size: 13px;
  color: rgba(255,255,255,0.62);
  line-height: 1.65;
  margin-bottom: 36px;
}

.left-features {
  display: flex;
  flex-direction: column;
  gap: 14px;
  position: relative;
  z-index: 1;
  margin-top: auto;
}

.feat {
  display: flex;
  align-items: center;
  gap: 12px;
  color: rgba(255,255,255,0.85);
  font-size: 13px;
  font-weight: 500;
}

.feat-icon {
  width: 32px; height: 32px;
  background: rgba(255,255,255,0.12);
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 13px;
  color: rgba(255,255,255,0.9);
  flex-shrink: 0;
}

/* ── Right white panel ── */
.right {
  flex: 1;
  background: #fff;
  padding: 48px 42px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-title {
  font-size: 22px;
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

.field { margin-bottom: 16px; }

.field label {
  display: block;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  color: #374151;
  margin-bottom: 6px;
}

.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}

.input-wrap i {
  position: absolute;
  left: 13px;
  color: #94a3b8;
  font-size: 13px;
  pointer-events: none;
}

.input-wrap input {
  width: 100%;
  padding: 13px 13px 13px 38px;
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

.btn-register {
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
}
.btn-register:hover {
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
  .right { padding: 32px 24px; }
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
      <div class="left-chip"><i class="fa-solid fa-star"></i> Trusted Platform</div>
      <h2>Join Aapai today</h2>
      <p>Create your free account and start finding reliable local service professionals in minutes.</p>

      <div class="left-features">
        <div class="feat">
          <div class="feat-icon"><i class="fa-solid fa-shield-halved"></i></div>
          Verified workers, safe bookings
        </div>
        <div class="feat">
          <div class="feat-icon"><i class="fa-solid fa-location-dot"></i></div>
          Hyperlocal results near you
        </div>
        <div class="feat">
          <div class="feat-icon"><i class="fa-solid fa-comments"></i></div>
          Real reviews from real customers
        </div>
        <div class="feat">
          <div class="feat-icon"><i class="fa-solid fa-clock"></i></div>
          Book instantly, any time
        </div>
      </div>
    </div>

    <!-- Right -->
    <div class="right">
      <div class="form-title">Create your account ✨</div>
      <div class="form-sub">Fill in your details to get started for free</div>

      <form action="../php/register_process.php" method="POST">

        <div class="field">
          <label>Full Name</label>
          <div class="input-wrap">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="name" placeholder="Your full name" required pattern="[A-Za-z\s.'-]{2,}" title="Letters only, no numbers">
            <small class="field-error" style="color:#ef4444;font-size:12px;display:block;margin-top:4px;"></small>
          </div>
        </div>

        <div class="field">
          <label>Email</label>
          <div class="input-wrap">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="you@example.com" required>
          </div>
        </div>

        <div class="field">
          <label>Phone Number</label>
          <div class="input-wrap">
            <i class="fa-solid fa-phone"></i>
            <input type="tel" name="phone" placeholder="10 digit mobile" required pattern="[0-9]{10}" maxlength="10">
          </div>
        </div>

        <div class="field">
          <label>Address</label>
          <div class="input-wrap">
            <i class="fa-solid fa-location-dot"></i>
            <input type="text" name="address" placeholder="Your full address" required>
          </div>
        </div>

        <div class="field">
          <label>Password</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Upper, lower, number, symbol" required minlength="6">
          </div>
        </div>

        <div class="field">
          <label>Confirm Password</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="confirm_password" placeholder="Re-enter password" required>
          </div>
        </div>

        <button type="submit" class="btn-register">
          <i class="fa-solid fa-user-plus"></i> Create Free Account
        </button>

      </form>

      <div class="form-footer">
        Already have an account? <a href="login.php">Login here</a>
      </div>
    </div>

  </div>
</div>

<script src="../js/form-validation.js"></script>
<script>
  AapaiValidation.attachRegistrationForm(document.querySelector('form'));
</script>
</body>
</html>