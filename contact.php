<?php
session_start();
include "php/config.php";
$userName = $_SESSION['user_name'] ?? '';
$userEmail = '';
if ($userName) {
    $u = mysqli_query($conn, "SELECT email FROM users WHERE name='" . mysqli_real_escape_string($conn, $userName) . "' LIMIT 1");
    if ($u && mysqli_num_rows($u)) {
        $userEmail = mysqli_fetch_assoc($u)['email'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us — Aapai</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="css/theme.css">
<style>
body { background: var(--bg-soft); margin: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
.contact-hero {
  height: 320px;
  background: linear-gradient(rgba(15,23,42,.75), rgba(37,99,235,.45)),
    url('https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80') center/cover;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: #fff;
  padding: 20px;
}
.contact-hero h1 { font-size: clamp(32px, 5vw, 48px); font-weight: 800; margin-bottom: 10px; }
.page { max-width: 1100px; margin: -50px auto 60px; padding: 0 20px; }
.grid {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 28px;
}
.panel {
  background: #fff;
  border-radius: 24px;
  padding: 32px;
  box-shadow: var(--shadow-card);
  border: 1px solid var(--border);
}
.panel h2 { font-size: 22px; margin-bottom: 16px; color: var(--dark); }
.panel p, .panel li { color: var(--text-muted); line-height: 1.8; font-size: 15px; }
.info-row {
  display: flex;
  gap: 14px;
  align-items: flex-start;
  margin-bottom: 20px;
}
.info-row i {
  width: 44px; height: 44px;
  background: #eff6ff;
  color: var(--primary);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.field { margin-bottom: 16px; }
.field label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: #334155; }
.field input, .field textarea {
  width: 100%;
  padding: 14px 16px;
  border: 1px solid var(--border);
  border-radius: 12px;
  font-family: inherit;
  font-size: 14px;
}
.field textarea { min-height: 120px; resize: vertical; }
.btn-submit {
  width: 100%;
  padding: 16px;
  border: none;
  border-radius: 14px;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  color: #fff;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
}
.ai-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #ecfdf5;
  color: #047857;
  font-size: 12px;
  font-weight: 600;
  padding: 8px 14px;
  border-radius: 30px;
  margin-bottom: 16px;
}
.footer {
  background: #0f172a;
  color: #94a3b8;
  text-align: center;
  padding: 24px;
  font-size: 14px;
}
@media (max-width: 768px) { .grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<header class="site-header">
  <div class="site-header-inner">
    <a href="<?= isset($_SESSION['user_name']) ? 'index.php' : 'main.php' ?>" class="site-logo">Aa<span>pai</span></a>
    <nav class="site-nav">
      <a href="<?= isset($_SESSION['user_name']) ? 'index.php' : 'main.php' ?>">Home</a>
      <a href="pages/ai.php">AI Help</a>
      <a href="about.php">About</a>
    </nav>
  </div>
</header>

<section class="contact-hero">
  <div>
    <h1>Contact & Support</h1>
    <p>We're here 24/7 — reach out or file a complaint for quick admin review</p>
  </div>
</section>

<div class="page">
  <div class="grid">

    <div class="panel">
      <h2>Get in touch</h2>
      <p>Need help with bookings, payments, or service quality? Use the details below or submit the complaint form.</p>

      <div class="info-row">
        <i class="fa-solid fa-phone"></i>
        <div><strong>Phone</strong><br>0000000000</div>
      </div>
      <div class="info-row">
        <i class="fa-solid fa-envelope"></i>
        <div><strong>Email</strong><br>support@example.com</div>
      </div>
      <div class="info-row">
        <i class="fa-solid fa-location-dot"></i>
        <div><strong>Address</strong><br>Karwar, Karnataka, India</div>
      </div>
      <div class="info-row">
        <i class="fa-solid fa-clock"></i>
        <div><strong>Support</strong><br>24/7 Customer Support</div>
      </div>
    </div>

    <div class="panel">
      <span class="ai-tag"><i class="fa-solid fa-robot"></i> AI Complaint Analysis enabled</span>
      <h2>Submit a complaint</h2>
      <p style="margin-bottom:20px;font-size:14px;color:var(--text-muted);">Your message is analyzed by AI and sent to the admin dashboard for priority handling.</p>

      <form action="php/submit_complaint.php" method="POST">
        <div class="field">
          <label>Full Name</label>
          <input type="text" name="name" required pattern="[A-Za-z\s.'-]{2,}" value="<?= htmlspecialchars($userName) ?>" placeholder="Your name">
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" required value="<?= htmlspecialchars($userEmail) ?>" placeholder="you@example.com">
        </div>
        <div class="field">
          <label>Phone (optional)</label>
          <input type="tel" name="phone" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit mobile">
        </div>
        <div class="field">
          <label>Subject</label>
          <input type="text" name="subject" required placeholder="Brief subject">
        </div>
        <div class="field">
          <label>Complaint / Message</label>
          <textarea name="message" required placeholder="Describe your issue in detail (min 10 characters)"></textarea>
        </div>
        <button type="submit" class="btn-submit"><i class="fa-solid fa-paper-plane"></i> Submit Complaint</button>
      </form>
    </div>

  </div>
</div>

<footer class="footer">© 2026 Aapai | Trusted Home Services Platform</footer>
</body>
</html>
