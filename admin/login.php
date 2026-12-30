<?php
session_start();
include "../php/config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );

    $sql = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $admin = mysqli_fetch_assoc($result);
        if($password == $admin['password']){
            $_SESSION['admin'] = $admin['username'];
            header("Location: dashboard.php");
            exit();
        }else{
            $loginError = "Invalid credentials. Please try again.";
        }
    }else{
        $loginError = "Admin account not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Portal — Aapai</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --navy: #0f1f3d;
  --blue: #1a56db;
  --blue-mid: #1e40af;
  --accent: #3b82f6;
  --gold: #f59e0b;
  --light: #f8faff;
  --glass: rgba(255,255,255,0.06);
  --border: rgba(255,255,255,0.12);
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'DM Sans', sans-serif;
  min-height: 100vh;
  background: var(--navy);
  display: flex;
  overflow: hidden;
  position: relative;
}

/* Animated background */
.bg-mesh {
  position: fixed;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 20% 20%, rgba(26,86,219,0.35) 0%, transparent 60%),
    radial-gradient(ellipse 60% 50% at 80% 80%, rgba(59,130,246,0.2) 0%, transparent 55%),
    radial-gradient(ellipse 40% 40% at 50% 50%, rgba(245,158,11,0.06) 0%, transparent 60%),
    #0b1529;
  z-index: 0;
}

.bg-grid {
  position: fixed;
  inset: 0;
  background-image:
    linear-gradient(rgba(59,130,246,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(59,130,246,0.04) 1px, transparent 1px);
  background-size: 60px 60px;
  z-index: 0;
}

/* Floating orbs */
.orb {
  position: fixed;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.4;
  animation: float 8s ease-in-out infinite;
  z-index: 0;
}
.orb-1 { width: 400px; height: 400px; background: #1a56db; top: -100px; left: -100px; animation-delay: 0s; }
.orb-2 { width: 300px; height: 300px; background: #3b82f6; bottom: -80px; right: -80px; animation-delay: 3s; }
.orb-3 { width: 200px; height: 200px; background: #f59e0b; top: 50%; right: 20%; animation-delay: 5s; opacity: 0.15; }

@keyframes float {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-30px) scale(1.05); }
}

/* Left panel */
.left-panel {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: flex-start;
  padding: 60px 80px;
  position: relative;
  z-index: 1;
}

.brand {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 60px;
}

.brand-logo {
  width: 48px;
  height: 48px;
  background: linear-gradient(135deg, #1a56db, #3b82f6);
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -1px;
  box-shadow: 0 8px 24px rgba(26,86,219,0.4);
}

.brand-name {
  font-size: 26px;
  font-weight: 700;
  color: #fff;
}
.brand-name span { color: var(--accent); }

.panel-headline {
  font-family: 'Playfair Display', serif;
  font-size: 52px;
  line-height: 1.15;
  color: #fff;
  margin-bottom: 20px;
}
.panel-headline em { color: var(--gold); font-style: normal; }

.panel-sub {
  font-size: 17px;
  color: rgba(255,255,255,0.55);
  line-height: 1.7;
  max-width: 380px;
  margin-bottom: 50px;
}

.stat-row {
  display: flex;
  gap: 40px;
}
.stat { text-align: left; }
.stat-num { font-size: 28px; font-weight: 700; color: #fff; }
.stat-label { font-size: 13px; color: rgba(255,255,255,0.45); margin-top: 2px; }

/* Right panel - form */
.right-panel {
  width: 480px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;
  position: relative;
  z-index: 1;
}

.form-card {
  width: 100%;
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(30px);
  -webkit-backdrop-filter: blur(30px);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 28px;
  padding: 48px 44px;
  box-shadow: 0 40px 80px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.1);
}

.admin-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(245,158,11,0.15);
  border: 1px solid rgba(245,158,11,0.3);
  color: var(--gold);
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  padding: 6px 14px;
  border-radius: 100px;
  margin-bottom: 24px;
}
.admin-badge i { font-size: 10px; }

.form-title {
  font-family: 'Playfair Display', serif;
  font-size: 30px;
  color: #fff;
  margin-bottom: 8px;
}

.form-sub {
  font-size: 14px;
  color: rgba(255,255,255,0.45);
  margin-bottom: 36px;
}

.error-box {
  background: rgba(239,68,68,0.12);
  border: 1px solid rgba(239,68,68,0.3);
  color: #fca5a5;
  padding: 12px 16px;
  border-radius: 12px;
  font-size: 13.5px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.field {
  margin-bottom: 20px;
}

.field label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: rgba(255,255,255,0.65);
  letter-spacing: 0.5px;
  margin-bottom: 8px;
}

.input-wrap {
  position: relative;
}

.input-wrap i {
  position: absolute;
  left: 16px;
  top: 50%;
  transform: translateY(-50%);
  color: rgba(255,255,255,0.3);
  font-size: 14px;
  transition: color 0.3s;
}

.input-wrap input {
  width: 100%;
  padding: 15px 16px 15px 44px;
  background: rgba(255,255,255,0.07);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 14px;
  color: #fff;
  font-size: 15px;
  font-family: 'DM Sans', sans-serif;
  transition: all 0.3s;
  outline: none;
}

.input-wrap input::placeholder { color: rgba(255,255,255,0.25); }

.input-wrap input:focus {
  background: rgba(255,255,255,0.1);
  border-color: var(--accent);
  box-shadow: 0 0 0 4px rgba(59,130,246,0.12);
}

.input-wrap input:focus + i,
.input-wrap i:has(+ input:focus) { color: var(--accent); }

.input-wrap input:focus ~ i { color: var(--accent); }

.submit-btn {
  width: 100%;
  padding: 16px;
  background: linear-gradient(135deg, #1a56db, #2563eb);
  color: #fff;
  border: none;
  border-radius: 14px;
  font-size: 16px;
  font-weight: 600;
  font-family: 'DM Sans', sans-serif;
  cursor: pointer;
  margin-top: 8px;
  transition: all 0.3s;
  position: relative;
  overflow: hidden;
  letter-spacing: 0.3px;
}

.submit-btn::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
  opacity: 0;
  transition: opacity 0.3s;
}

.submit-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 32px rgba(26,86,219,0.5);
}
.submit-btn:hover::after { opacity: 1; }
.submit-btn:active { transform: translateY(0); }

.form-footer {
  text-align: center;
  margin-top: 24px;
  font-size: 13px;
  color: rgba(255,255,255,0.35);
}
.form-footer i { margin-right: 6px; }

@media (max-width: 900px) {
  .left-panel { display: none; }
  .right-panel { width: 100%; }
}
</style>
</head>
<body>

<div class="bg-mesh"></div>
<div class="bg-grid"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<!-- Left Panel -->
<div class="left-panel">
  <div class="brand">
    <div class="brand-logo">A</div>
    <div class="brand-name">Aa<span>pai</span></div>
  </div>

  <h1 class="panel-headline">Manage Your<br><em>Service</em><br>Platform</h1>
  <p class="panel-sub">Access the full admin dashboard to manage workers, bookings, and service categories across your local network.</p>

  <div class="stat-row">
    <div class="stat">
      <div class="stat-num">2,400+</div>
      <div class="stat-label">Verified Workers</div>
    </div>
    <div class="stat">
      <div class="stat-num">18K+</div>
      <div class="stat-label">Bookings Done</div>
    </div>
    <div class="stat">
      <div class="stat-num">50+</div>
      <div class="stat-label">Categories</div>
    </div>
  </div>
</div>

<!-- Right Panel -->
<div class="right-panel">
  <div class="form-card">
    <div class="admin-badge"><i class="fa-solid fa-shield-halved"></i> Admin Portal</div>
    <h2 class="form-title">Welcome Back</h2>
    <p class="form-sub">Sign in to your admin account</p>

    <?php if(isset($loginError)): ?>
    <div class="error-box"><i class="fa-solid fa-circle-exclamation"></i><?= $loginError ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="field">
        <label>USERNAME</label>
        <div class="input-wrap">
          <i class="fa-solid fa-user"></i>
          <input type="text" name="username" placeholder="Enter your username" required>
        </div>
      </div>
      <div class="field">
        <label>PASSWORD</label>
        <div class="input-wrap">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="password" placeholder="Enter your password" required>
        </div>
      </div>
      <button type="submit" class="submit-btn">Sign In to Dashboard &nbsp;→</button>
    </form>

    <div class="form-footer">
      <i class="fa-solid fa-lock"></i> Secured access — admin only
    </div>
  </div>
</div>

</body>
</html>