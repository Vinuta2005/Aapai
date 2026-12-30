<?php
session_start();
include "../php/config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM workers WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) > 0){

        $worker = mysqli_fetch_assoc($result);

        if(password_verify($password, $worker['password'])){

            if($worker['status'] != "Approved"){
                $error = "Your account is pending admin approval.";
            }else{
                $_SESSION['worker_id'] = $worker['id'];
                $_SESSION['worker_name'] = $worker['name'];
                header("Location: dashboard.php");
                exit();
            }
        }else{
            $error = "Incorrect password. Please try again.";
        }
    }else{
        $error = "No worker account found with this email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Worker Login — Aapai</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --teal: #0891b2;
  --teal-dark: #0e7490;
  --blue: #1a56db;
  --orange: #f97316;
  --text: #0f172a;
  --muted: #64748b;
  --border: #e2e8f0;
  --off: #f0f9ff;
  --white: #fff;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'Plus Jakarta Sans', sans-serif;
  min-height: 100vh;
  display: grid;
  grid-template-columns: 1fr 520px;
  background: var(--white);
}

/* Left side */
.left {
  background: linear-gradient(160deg, #042f4b 0%, #083d5e 40%, #0c4a6e 100%);
  display: flex;
  flex-direction: column;
  padding: 48px 56px;
  position: relative;
  overflow: hidden;
}

.left-bg-circle {
  position: absolute;
  border-radius: 50%;
  opacity: 0.07;
}
.lbc1 { width: 600px; height: 600px; background: #38bdf8; top: -200px; right: -200px; }
.lbc2 { width: 400px; height: 400px; background: #0891b2; bottom: -100px; left: -100px; }

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: auto;
  position: relative;
  z-index: 1;
}
.brand-logo {
  width: 44px; height: 44px;
  background: linear-gradient(135deg, #0891b2, #38bdf8);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 20px;
  color: #fff;
  box-shadow: 0 8px 24px rgba(8,145,178,0.4);
}
.brand-name { font-size: 24px; font-weight: 800; color: #fff; }
.brand-name span { color: #7dd3fc; }

.left-body {
  position: relative;
  z-index: 1;
  padding: 60px 0;
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.worker-chip {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(56,189,248,0.12);
  border: 1px solid rgba(56,189,248,0.25);
  color: #7dd3fc;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  padding: 6px 14px;
  border-radius: 100px;
  margin-bottom: 24px;
}

.left-body h2 {
  font-size: 46px;
  font-weight: 800;
  color: #fff;
  line-height: 1.15;
  letter-spacing: -1px;
  margin-bottom: 18px;
}
.left-body h2 span { color: #38bdf8; }

.left-body p {
  font-size: 16px;
  color: rgba(255,255,255,0.5);
  line-height: 1.7;
  max-width: 360px;
  margin-bottom: 48px;
}

.benefits {
  display: flex;
  flex-direction: column;
  gap: 14px;
}
.benefit {
  display: flex;
  align-items: center;
  gap: 14px;
  color: rgba(255,255,255,0.75);
  font-size: 15px;
  font-weight: 500;
}
.benefit-icon {
  width: 38px; height: 38px;
  background: rgba(56,189,248,0.12);
  border: 1px solid rgba(56,189,248,0.2);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  color: #38bdf8;
  font-size: 14px;
  flex-shrink: 0;
}

/* Right side */
.right {
  background: var(--off);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;
  border-left: 1px solid var(--border);
}

.form-card {
  width: 100%;
  max-width: 400px;
  background: var(--white);
  border-radius: 24px;
  padding: 44px 40px;
  box-shadow: 0 8px 40px rgba(0,0,0,0.08);
  border: 1px solid var(--border);
}

.form-tag {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: #e0f2fe;
  color: var(--teal-dark);
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 5px 13px;
  border-radius: 100px;
  margin-bottom: 22px;
}

.form-title {
  font-size: 26px;
  font-weight: 800;
  color: var(--text);
  margin-bottom: 6px;
}
.form-sub { font-size: 14px; color: var(--muted); margin-bottom: 30px; }

.error-box {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #dc2626;
  padding: 12px 16px;
  border-radius: 12px;
  font-size: 13.5px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.field { margin-bottom: 18px; }
.field label {
  display: block;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  color: var(--text);
  margin-bottom: 7px;
}

.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.input-wrap i {
  position: absolute;
  left: 15px;
  color: #94a3b8;
  font-size: 14px;
  pointer-events: none;
  transition: color 0.3s;
}
.input-wrap input {
  width: 100%;
  padding: 14px 15px 14px 42px;
  border: 1.5px solid var(--border);
  border-radius: 12px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 14.5px;
  color: var(--text);
  background: var(--off);
  transition: all 0.3s;
  outline: none;
}
.input-wrap input::placeholder { color: #c0c9d8; }
.input-wrap input:focus {
  border-color: var(--teal);
  background: #fff;
  box-shadow: 0 0 0 4px rgba(8,145,178,0.08);
}

.submit-btn {
  width: 100%;
  padding: 15px;
  background: linear-gradient(135deg, #0891b2, #0e7490);
  color: #fff;
  border: none;
  border-radius: 12px;
  font-size: 15.5px;
  font-weight: 700;
  font-family: 'Plus Jakarta Sans', sans-serif;
  cursor: pointer;
  margin-top: 6px;
  transition: all 0.3s;
}
.submit-btn:hover {
  background: linear-gradient(135deg, #0e7490, #0c5e75);
  transform: translateY(-2px);
  box-shadow: 0 10px 28px rgba(8,145,178,0.35);
}

.form-links {
  display: flex;
  justify-content: center;
  margin-top: 22px;
  font-size: 14px;
  color: var(--muted);
  gap: 4px;
}
.form-links a { color: var(--teal-dark); font-weight: 600; text-decoration: none; }
.form-links a:hover { text-decoration: underline; }

@media (max-width: 900px) {
  body { grid-template-columns: 1fr; }
  .left { display: none; }
  .right { border-left: none; }
}
</style>
</head>
<body>

<!-- Left Panel -->
<div class="left">
  <div class="left-bg-circle lbc1"></div>
  <div class="left-bg-circle lbc2"></div>

  <div class="brand">
    <div class="brand-logo">A</div>
    <div class="brand-name">Aa<span>pai</span></div>
  </div>

  <div class="left-body">
    <div class="worker-chip"><i class="fa-solid fa-helmet-safety"></i> Worker Portal</div>
    <h2>Grow Your<br><span>Business</span><br>With Us</h2>
    <p>Join thousands of skilled professionals earning more through the Aapai platform. Get verified customers, flexible hours, and secure payments.</p>

    <div class="benefits">
      <div class="benefit">
        <div class="benefit-icon"><i class="fa-solid fa-calendar-check"></i></div>
        Flexible scheduling — work when you want
      </div>
      <div class="benefit">
        <div class="benefit-icon"><i class="fa-solid fa-shield-halved"></i></div>
        Secure payments & customer protection
      </div>
      <div class="benefit">
        <div class="benefit-icon"><i class="fa-solid fa-chart-line"></i></div>
        Track your earnings in real-time
      </div>
    </div>
  </div>
</div>

<!-- Right Panel -->
<div class="right">
  <div class="form-card">
    <div class="form-tag"><i class="fa-solid fa-helmet-safety"></i> Worker Login</div>
    <h2 class="form-title">Welcome Back!</h2>
    <p class="form-sub">Sign in to access your worker dashboard</p>

    <?php if($error != ""): ?>
    <div class="error-box"><i class="fa-solid fa-circle-exclamation"></i><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="field">
        <label>Email Address</label>
        <div class="input-wrap">
          <i class="fa-solid fa-envelope"></i>
          <input type="email" name="email" placeholder="your@email.com" required>
        </div>
      </div>
      <div class="field">
        <label>Password</label>
        <div class="input-wrap">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="password" placeholder="Enter your password" required>
        </div>
      </div>
      <button type="submit" class="submit-btn">Login to Dashboard →</button>
    </form>

    <div class="form-links">
      Not registered yet? <a href="register.php">Register here</a>
    </div>
  </div>
</div>

</body>
</html>