<?php
session_start();
include "php/config.php";

$providerStatusMsg = "";
$providerStatusType = "";

if(isset($_POST['check_provider_email'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $res = mysqli_query($conn, "SELECT status FROM workers WHERE email='$email'");

    if(mysqli_num_rows($res) > 0){
        $data = mysqli_fetch_assoc($res);
        if($data['status'] == "Approved"){
            $providerStatusMsg = "Your account is APPROVED. You can login now.";
            $providerStatusType = "approved";
        } elseif($data['status'] == "Rejected"){
            $providerStatusMsg = "Your application was REJECTED. Please contact admin.";
            $providerStatusType = "rejected";
        } else {
            $providerStatusMsg = "Your application is still PENDING review.";
            $providerStatusType = "pending";
        }
    } else {
        $providerStatusMsg = "No application found with this email. You can register as a service provider below.";
        $providerStatusType = "notfound";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aapai - Home Services</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --blue: #2563eb;
  --blue-dark: #1d4ed8;
  --blue-light: #dbeafe;
  --dark: #0b0f1a;
  --dark2: #111827;
  --gray: #6b7280;
  --light: #f8fafc;
  --white: #ffffff;
  --radius: 20px;
}

* { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--white);
  overflow-x: hidden;
  color: var(--dark2);
}

/* ── HEADER ── */
.header {
  position: fixed;
  top: 0; left: 0; width: 100%;
  z-index: 1000;
  padding: 0 5%;
  transition: all 0.4s;
}

.header.scrolled {
  background: rgba(255,255,255,0.96);
  backdrop-filter: blur(16px);
  box-shadow: 0 2px 30px rgba(0,0,0,0.08);
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  height: 76px;
}

.logo {
  font-family: 'Syne', sans-serif;
  font-size: 32px;
  font-weight: 800;
  text-decoration: none;
  color: var(--dark2);
  letter-spacing: -1px;
}
.logo span { color: var(--blue); }

.menu { display: flex; gap: 36px; align-items: center; }

.menu a {
  text-decoration: none;
  color: rgba(255,255,255,0.85);
  font-weight: 500;
  font-size: 15px;
  letter-spacing: 0.3px;
  transition: color 0.3s;
  position: relative;
}
.menu a::after {
  content: '';
  position: absolute;
  bottom: -4px; left: 0;
  width: 0; height: 2px;
  background: var(--blue);
  transition: width 0.3s;
  border-radius: 2px;
}
.menu a:hover::after { width: 100%; }
.menu a:hover { color: #fff; }

.header.scrolled .menu a { color: var(--dark2); }
.header.scrolled .menu a:hover { color: var(--blue); }
.header.scrolled .logo { color: var(--dark2); }

/* ── HERO SLIDER ── */
.hero-slider {
  position: relative;
  height: 100vh;
  overflow: hidden;
}

.slide {
  position: absolute;
  inset: 0;
  opacity: 0;
  transition: opacity 1.2s ease;
}
.slide.active { opacity: 1; z-index: 1; }

.slide img {
  width: 100%; height: 100%;
  object-fit: cover;
  transform: scale(1.05);
  transition: transform 8s ease;
}
.slide.active img { transform: scale(1); }

.overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    135deg,
    rgba(5,10,25,0.78) 0%,
    rgba(10,20,50,0.55) 60%,
    rgba(37,99,235,0.15) 100%
  );
}

/* slide badge */
.slide-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255,255,255,0.12);
  border: 1px solid rgba(255,255,255,0.25);
  backdrop-filter: blur(10px);
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  padding: 8px 18px;
  border-radius: 50px;
  letter-spacing: 1px;
  text-transform: uppercase;
  margin-bottom: 22px;
}
.slide-badge i { color: #60a5fa; font-size: 12px; }

.slide-content {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  width: 85%;
  max-width: 900px;
  z-index: 10;
  color: #fff;
}

.slide-content h1 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(44px, 7vw, 84px);
  font-weight: 800;
  line-height: 1.05;
  letter-spacing: -2px;
  margin-bottom: 18px;
}

.slide-content h1 .accent {
  color: #60a5fa;
}

.slide-content p {
  font-size: clamp(16px, 2vw, 20px);
  color: rgba(255,255,255,0.75);
  margin-bottom: 38px;
  font-weight: 400;
  max-width: 560px;
  margin-left: auto;
  margin-right: auto;
  line-height: 1.7;
}

.hero-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 16px 38px;
  border-radius: 50px;
  background: var(--blue);
  color: #fff;
  text-decoration: none;
  font-size: 16px;
  font-weight: 600;
  letter-spacing: 0.3px;
  transition: all 0.3s;
  box-shadow: 0 8px 30px rgba(37,99,235,0.4);
}
.hero-btn i { font-size: 14px; transition: transform 0.3s; }
.hero-btn:hover {
  background: var(--blue-dark);
  transform: translateY(-3px);
  box-shadow: 0 14px 40px rgba(37,99,235,0.55);
}
.hero-btn:hover i { transform: translateX(4px); }

/* slide indicators */
.slide-dots {
  position: absolute;
  bottom: 38px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 10;
  display: flex;
  gap: 10px;
}
.dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: rgba(255,255,255,0.35);
  cursor: pointer;
  transition: all 0.4s;
}
.dot.active {
  background: #fff;
  width: 28px;
  border-radius: 4px;
}

/* scroll hint */
.scroll-hint {
  position: absolute;
  bottom: 38px; right: 5%;
  z-index: 10;
  color: rgba(255,255,255,0.5);
  font-size: 12px;
  letter-spacing: 2px;
  text-transform: uppercase;
  display: flex;
  align-items: center;
  gap: 8px;
}
.scroll-hint::before {
  content: '';
  width: 30px; height: 1px;
  background: rgba(255,255,255,0.35);
}

/* ── STATS STRIP ── */
.stats-strip {
  background: var(--dark2);
  padding: 28px 5%;
  display: flex;
  justify-content: center;
  gap: clamp(30px, 6vw, 100px);
  flex-wrap: wrap;
}
.stat-item {
  text-align: center;
}
.stat-item .num {
  font-family: 'Syne', sans-serif;
  font-size: 32px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -1px;
}
.stat-item .num span { color: var(--blue); }
.stat-item .label {
  font-size: 13px;
  color: #9ca3af;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-top: 2px;
}

/* ── SERVICES SECTION ── */
.services-section {
  padding: 100px 5%;
  background: var(--light);
}

.section-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--blue);
  background: var(--blue-light);
  padding: 6px 16px;
  border-radius: 50px;
  margin-bottom: 18px;
}

.section-title {
  font-family: 'Syne', sans-serif;
  font-size: clamp(36px, 5vw, 58px);
  font-weight: 800;
  letter-spacing: -1.5px;
  color: var(--dark2);
  line-height: 1.1;
  margin-bottom: 16px;
}

.section-sub {
  font-size: 17px;
  color: var(--gray);
  max-width: 520px;
  line-height: 1.7;
  margin-bottom: 60px;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 24px;
}

.service-card {
  background: #fff;
  border-radius: var(--radius);
  padding: 36px 30px;
  transition: all 0.35s;
  border: 1px solid rgba(0,0,0,0.06);
  position: relative;
  overflow: hidden;
  cursor: pointer;
}
.service-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, var(--blue) 0%, var(--blue-dark) 100%);
  opacity: 0;
  transition: opacity 0.35s;
  border-radius: var(--radius);
}
.service-card:hover::before { opacity: 1; }
.service-card:hover { transform: translateY(-8px); box-shadow: 0 24px 50px rgba(37,99,235,0.25); }

.service-card > * { position: relative; z-index: 1; }

.service-icon {
  width: 60px; height: 60px;
  background: var(--blue-light);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 22px;
  transition: all 0.35s;
}
.service-icon i {
  font-size: 26px;
  color: var(--blue);
  transition: color 0.35s;
}
.service-card:hover .service-icon { background: rgba(255,255,255,0.2); }
.service-card:hover .service-icon i { color: #fff; }

.service-card h3 {
  font-family: 'Syne', sans-serif;
  font-size: 20px;
  font-weight: 700;
  color: var(--dark2);
  margin-bottom: 10px;
  transition: color 0.35s;
}
.service-card:hover h3 { color: #fff; }

.service-card p {
  font-size: 14px;
  color: var(--gray);
  line-height: 1.7;
  transition: color 0.35s;
}
.service-card:hover p { color: rgba(255,255,255,0.8); }

.service-arrow {
  margin-top: 20px;
  color: var(--blue);
  font-size: 20px;
  transition: all 0.35s;
}
.service-card:hover .service-arrow { color: #fff; transform: translateX(6px); }

/* ── REGISTER SECTION ── */
.register-section {
  padding: 100px 5%;
  background: #fff;
}

.register-grid {
  display: flex;
  gap: 28px;
  justify-content: center;
  flex-wrap: wrap;
}

.option-card {
  flex: 1;
  min-width: 300px;
  max-width: 480px;
  background: var(--light);
  border-radius: 28px;
  padding: 50px 40px;
  transition: all 0.4s;
  border: 2px solid transparent;
  position: relative;
  overflow: hidden;
}

.option-card.user-card:hover {
  border-color: var(--blue);
  box-shadow: 0 20px 60px rgba(37,99,235,0.12);
  transform: translateY(-6px);
}
.option-card.provider-card:hover {
  border-color: #7c3aed;
  box-shadow: 0 20px 60px rgba(124,58,237,0.12);
  transform: translateY(-6px);
}

.card-num {
  position: absolute;
  top: 30px; right: 30px;
  font-family: 'Syne', sans-serif;
  font-size: 80px;
  font-weight: 800;
  color: rgba(0,0,0,0.04);
  line-height: 1;
  pointer-events: none;
}

.card-icon-wrap {
  width: 72px; height: 72px;
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 28px;
}
.user-card .card-icon-wrap { background: var(--blue-light); }
.provider-card .card-icon-wrap { background: #ede9fe; }

.card-icon-wrap i {
  font-size: 32px;
}
.user-card .card-icon-wrap i { color: var(--blue); }
.provider-card .card-icon-wrap i { color: #7c3aed; }

.option-card h2 {
  font-family: 'Syne', sans-serif;
  font-size: 34px;
  font-weight: 800;
  letter-spacing: -1px;
  color: var(--dark2);
  margin-bottom: 14px;
}

.option-card p {
  font-size: 15px;
  color: var(--gray);
  line-height: 1.75;
  margin-bottom: 16px;
}

.feature-list {
  list-style: none;
  margin-bottom: 36px;
}
.feature-list li {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  color: #374151;
  padding: 5px 0;
}
.feature-list li i {
  width: 20px; height: 20px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  flex-shrink: 0;
}
.user-card .feature-list li i {
  background: var(--blue-light);
  color: var(--blue);
}
.provider-card .feature-list li i {
  background: #ede9fe;
  color: #7c3aed;
}

.option-buttons {
  display: flex;
  gap: 14px;
}

.btn-login, .btn-register {
  flex: 1;
  padding: 15px;
  border-radius: 14px;
  text-decoration: none;
  font-size: 15px;
  font-weight: 600;
  text-align: center;
  transition: all 0.3s;
  letter-spacing: 0.2px;
}

.btn-login {
  background: #fff;
  color: var(--dark2);
  border: 2px solid #e5e7eb;
}
.btn-login:hover {
  border-color: var(--blue);
  color: var(--blue);
}

.user-card .btn-register {
  background: var(--blue);
  color: #fff;
  box-shadow: 0 6px 20px rgba(37,99,235,0.3);
}
.user-card .btn-register:hover {
  background: var(--blue-dark);
  transform: translateY(-2px);
}

.provider-card .btn-register {
  background: #7c3aed;
  color: #fff;
  box-shadow: 0 6px 20px rgba(124,58,237,0.3);
}
.provider-card .btn-register:hover {
  background: #6d28d9;
  transform: translateY(-2px);
}

/* Provider status check */
.provider-status-box {
  background: #fff;
  border: 1.5px solid #e9d5ff;
  border-radius: 16px;
  padding: 22px;
  margin-bottom: 24px;
}
.provider-status-box h4 {
  font-family: 'Syne', sans-serif;
  font-size: 16px;
  font-weight: 700;
  color: var(--dark2);
  margin-bottom: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.provider-status-box h4 i { color: #7c3aed; font-size: 14px; }
.provider-status-form {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.provider-status-form input {
  flex: 1;
  min-width: 180px;
  padding: 12px 16px;
  border: 1.5px solid #e5e7eb;
  border-radius: 12px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  outline: none;
  transition: border-color 0.3s;
}
.provider-status-form input:focus {
  border-color: #7c3aed;
  box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
}
.provider-status-form button {
  padding: 12px 18px;
  background: #7c3aed;
  color: #fff;
  border: none;
  border-radius: 12px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.3s;
}
.provider-status-form button:hover {
  background: #6d28d9;
}
.provider-status-result {
  margin-top: 14px;
  padding: 12px 16px;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 600;
  display: flex;
  align-items: flex-start;
  gap: 10px;
  line-height: 1.5;
}
.provider-status-result i { margin-top: 2px; flex-shrink: 0; }
.provider-status-result.approved { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.provider-status-result.rejected { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.provider-status-result.pending { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.provider-status-result.notfound { background: #f5f3ff; color: #5b21b6; border: 1px solid #ddd6fe; }
.provider-status-actions {
  margin-top: 12px;
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.provider-status-actions a {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 10px 16px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s;
}
.provider-status-actions .btn-go-register {
  background: #7c3aed;
  color: #fff;
}
.provider-status-actions .btn-go-register:hover { background: #6d28d9; }
.provider-status-actions .btn-go-login {
  background: #fff;
  color: #7c3aed;
  border: 1.5px solid #c4b5fd;
}
.provider-status-actions .btn-go-login:hover { background: #f5f3ff; }

/* ── HOW IT WORKS ── */
.how-section {
  padding: 100px 5%;
  background: var(--dark2);
}
.how-section .section-title,
.how-section .section-sub { color: #fff; }
.how-section .section-sub { color: #9ca3af; }
.how-section .section-tag { background: rgba(37,99,235,0.2); color: #60a5fa; }

.steps-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 0;
  margin-top: 60px;
  position: relative;
}
.steps-grid::after {
  content: '';
  position: absolute;
  top: 50px;
  left: 12%;
  right: 12%;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(37,99,235,0.4), transparent);
}

.step-item {
  text-align: center;
  padding: 20px 30px;
  position: relative;
  z-index: 1;
}

.step-num {
  width: 64px; height: 64px;
  border-radius: 50%;
  border: 2px solid rgba(37,99,235,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Syne', sans-serif;
  font-size: 22px;
  font-weight: 800;
  color: var(--blue);
  margin: 0 auto 24px;
  background: rgba(37,99,235,0.1);
  backdrop-filter: blur(4px);
}

.step-item h3 {
  font-family: 'Syne', sans-serif;
  font-size: 18px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 10px;
}
.step-item p {
  font-size: 14px;
  color: #9ca3af;
  line-height: 1.7;
}

/* ── ABOUT ── */
.about-section {
  padding: 100px 5%;
  background: var(--light);
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 80px;
  align-items: center;
}

.about-visual {
  position: relative;
}
.about-img-main {
  width: 100%;
  border-radius: 24px;
  object-fit: cover;
  height: 480px;
  display: block;
}
.about-badge-float {
  position: absolute;
  bottom: -20px;
  left: -20px;
  background: var(--blue);
  color: #fff;
  padding: 20px 28px;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(37,99,235,0.35);
}
.about-badge-float .big { font-family: 'Syne', sans-serif; font-size: 42px; font-weight: 800; line-height: 1; }
.about-badge-float .small { font-size: 13px; opacity: 0.85; margin-top: 4px; }

.about-text .section-title { margin-bottom: 20px; }
.about-text .section-sub { margin-bottom: 36px; }

.about-features {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
.about-feat {
  background: #fff;
  padding: 20px;
  border-radius: 16px;
  display: flex;
  align-items: flex-start;
  gap: 14px;
  border: 1px solid rgba(0,0,0,0.06);
}
.about-feat i {
  color: var(--blue);
  font-size: 20px;
  margin-top: 2px;
  flex-shrink: 0;
}
.about-feat h4 {
  font-size: 14px;
  font-weight: 700;
  color: var(--dark2);
  margin-bottom: 4px;
}
.about-feat p {
  font-size: 13px;
  color: var(--gray);
  line-height: 1.5;
}

/* ── TESTIMONIALS ── */
.testimonials-section {
  padding: 100px 5%;
  background: #fff;
}
.testi-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 24px;
  margin-top: 60px;
}
.testi-card {
  background: var(--light);
  border-radius: 20px;
  padding: 32px;
  border: 1px solid rgba(0,0,0,0.05);
  transition: all 0.3s;
}
.testi-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,0.07); }
.stars { color: #f59e0b; font-size: 14px; margin-bottom: 16px; letter-spacing: 2px; }
.testi-card p {
  font-size: 15px;
  color: #374151;
  line-height: 1.75;
  margin-bottom: 24px;
  font-style: italic;
}
.testi-author {
  display: flex;
  align-items: center;
  gap: 12px;
}
.author-avatar {
  width: 44px; height: 44px;
  border-radius: 50%;
  background: var(--blue);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Syne', sans-serif;
  font-size: 16px;
  font-weight: 700;
  flex-shrink: 0;
}
.author-info .name {
  font-weight: 700;
  font-size: 15px;
  color: var(--dark2);
}
.author-info .role {
  font-size: 13px;
  color: var(--gray);
}

/* ── CONTACT ── */
.contact-section {
  padding: 100px 5%;
  background: var(--light);
}
.contact-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 24px;
  margin-top: 60px;
}
.contact-card {
  background: #fff;
  border-radius: 20px;
  padding: 36px 30px;
  text-align: center;
  border: 1px solid rgba(0,0,0,0.06);
  transition: all 0.3s;
}
.contact-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,0.08); }
.contact-icon {
  width: 64px; height: 64px;
  border-radius: 18px;
  background: var(--blue-light);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
}
.contact-icon i { font-size: 26px; color: var(--blue); }
.contact-card h3 {
  font-family: 'Syne', sans-serif;
  font-size: 19px;
  font-weight: 700;
  color: var(--dark2);
  margin-bottom: 10px;
}
.contact-card p { font-size: 15px; color: var(--gray); line-height: 1.6; }

/* ── FOOTER ── */
.footer {
  background: var(--dark);
  padding: 60px 5% 36px;
}
.footer-top {
  display: grid;
  grid-template-columns: 1.5fr 1fr 1fr;
  gap: 60px;
  padding-bottom: 48px;
  border-bottom: 1px solid rgba(255,255,255,0.07);
  margin-bottom: 32px;
}
.footer-brand .logo { color: #fff; display: block; margin-bottom: 16px; }
.footer-brand p { font-size: 14px; color: #9ca3af; line-height: 1.75; max-width: 260px; }
.footer-col h4 {
  font-family: 'Syne', sans-serif;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.5);
  margin-bottom: 20px;
}
.footer-col a {
  display: block;
  color: #9ca3af;
  text-decoration: none;
  font-size: 14px;
  margin-bottom: 12px;
  transition: color 0.3s;
}
.footer-col a:hover { color: #fff; }
.footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 16px;
}
.footer-bottom p { font-size: 13px; color: #6b7280; }
.social-links { display: flex; gap: 12px; }
.social-link {
  width: 36px; height: 36px;
  border-radius: 10px;
  background: rgba(255,255,255,0.06);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #9ca3af;
  text-decoration: none;
  font-size: 15px;
  transition: all 0.3s;
}
.social-link:hover { background: var(--blue); color: #fff; }

/* ── MOBILE ── */
@media (max-width: 900px) {
  .about-section { grid-template-columns: 1fr; gap: 40px; }
  .footer-top { grid-template-columns: 1fr; gap: 36px; }
}
@media (max-width: 600px) {
  .navbar { padding: 0 4%; }
  .menu { gap: 18px; }
  .menu a { font-size: 14px; }
  .slide-content h1 { letter-spacing: -1px; }
  .stats-strip { gap: 24px; }
  .steps-grid::after { display: none; }
  .about-features { grid-template-columns: 1fr; }
  .about-badge-float { left: 10px; bottom: -10px; }
  .footer-bottom { flex-direction: column; text-align: center; }
}
</style>
</head>
<body>

<!-- HEADER -->
<header class="header" id="mainHeader">
  <div class="navbar">
    <a href="#" class="logo">Aa<span>pai</span></a>
    <nav class="menu">
      <a href="index.php">Home</a>
      <a href="about.php">About Us</a>
      <a href="contact.php">Contact Us</a>
      <a href="pages/ai.php">AI Help</a>
    </nav>
  </div>
</header>

<!-- HERO SLIDER -->
<section class="hero-slider">

  <!-- SLIDE 1 – Plumbing -->
  <div class="slide active">
    <div class="overlay"></div>
    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80" alt="Plumbing">
    <div class="slide-content">
      <div class="slide-badge"><i class="fa-solid fa-circle-check"></i> Verified Professionals</div>
      <h1>Professional<br><span class="accent">Plumbing</span> Services</h1>
      <p>Quick pipe repair and bathroom fitting solutions. Licensed plumbers at your doorstep.</p>
      <a href="#register-section" class="hero-btn">Get Started <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>

  <!-- SLIDE 2 – AC Repair -->
  <div class="slide">
    <div class="overlay"></div>
    <img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1600&q=80" alt="AC Repair">
    <div class="slide-content">
      <div class="slide-badge"><i class="fa-solid fa-circle-check"></i> Same Day Service</div>
      <h1>Expert <span class="accent">AC Repair</span><br>& Installation</h1>
      <p>Fast AC installation and cooling repair. Stay comfortable all year round.</p>
      <a href="#register-section" class="hero-btn">Book Now <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>

  <!-- SLIDE 3 – Electricians -->
  <div class="slide">
    <div class="overlay"></div>
    <img src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=1600&q=80" alt="Electricians">
    <div class="slide-content">
      <div class="slide-badge"><i class="fa-solid fa-circle-check"></i> Safety Certified</div>
      <h1>Trusted <span class="accent">Electricians</span><br>On Demand</h1>
      <p>Reliable wiring and electrical maintenance. Safety-certified and background-checked.</p>
      <a href="#register-section" class="hero-btn">Get Started <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>

  <!-- SLIDE 4 – Cleaning -->
  <div class="slide">
    <div class="overlay"></div>
    <img src="https://images.unsplash.com/photo-1527515637462-cff94eecc1ac?auto=format&fit=crop&w=1600&q=80" alt="Cleaning">
    <div class="slide-content">
      <div class="slide-badge"><i class="fa-solid fa-circle-check"></i> 5-Star Rated</div>
      <h1>Home <span class="accent">Cleaning</span><br>Experts</h1>
      <p>Professional home and office deep cleaning. Sparkling results, every time.</p>
      <a href="#register-section" class="hero-btn">Book a Clean <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>

  <div class="slide-dots" id="slideDots">
    <div class="dot active"></div>
    <div class="dot"></div>
    <div class="dot"></div>
    <div class="dot"></div>
  </div>
  <div class="scroll-hint">Scroll Down</div>
</section>

<!-- STATS STRIP -->
<div class="stats-strip">
  <div class="stat-item">
    <div class="num">12<span>K+</span></div>
    <div class="label">Happy Customers</div>
  </div>
  <div class="stat-item">
    <div class="num">850<span>+</span></div>
    <div class="label">Expert Providers</div>
  </div>
  <div class="stat-item">
    <div class="num">4.9<span>★</span></div>
    <div class="label">Average Rating</div>
  </div>
  <div class="stat-item">
    <div class="num">15<span>+</span></div>
    <div class="label">Service Categories</div>
  </div>
</div>

<!-- SERVICES -->
<section class="services-section">
  <div class="section-tag"><i class="fa-solid fa-bolt"></i> What We Offer</div>
  <h2 class="section-title">Services Built<br>for Your Home</h2>
  <p class="section-sub">From quick fixes to complete renovations — find skilled professionals for every home need.</p>

  <div class="services-grid">
    <div class="service-card">
      <div class="service-icon"><i class="fa-solid fa-wrench"></i></div>
      <h3>Plumbing</h3>
      <p>Pipe repairs, fixture installation, drain cleaning and emergency leak fixes.</p>
      <div class="service-arrow"><i class="fa-solid fa-arrow-right"></i></div>
    </div>
    <div class="service-card">
      <div class="service-icon"><i class="fa-solid fa-snowflake"></i></div>
      <h3>AC Repair</h3>
      <p>Installation, servicing, gas refilling and complete AC maintenance packages.</p>
      <div class="service-arrow"><i class="fa-solid fa-arrow-right"></i></div>
    </div>
    <div class="service-card">
      <div class="service-icon"><i class="fa-solid fa-bolt"></i></div>
      <h3>Electrical</h3>
      <p>Safe wiring, switchboard repairs, fan installation and power backup setup.</p>
      <div class="service-arrow"><i class="fa-solid fa-arrow-right"></i></div>
    </div>
    <div class="service-card">
      <div class="service-icon"><i class="fa-solid fa-broom"></i></div>
      <h3>Cleaning</h3>
      <p>Deep home cleaning, sofa cleaning, carpet shampooing and pest control.</p>
      <div class="service-arrow"><i class="fa-solid fa-arrow-right"></i></div>
    </div>
    <div class="service-card">
      <div class="service-icon"><i class="fa-solid fa-paint-roller"></i></div>
      <h3>Painting</h3>
      <p>Interior & exterior painting, waterproofing and texture design services.</p>
      <div class="service-arrow"><i class="fa-solid fa-arrow-right"></i></div>
    </div>
    <div class="service-card">
      <div class="service-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
      <h3>Carpentry</h3>
      <p>Furniture assembly, door repairs, custom woodwork and cabinet fitting.</p>
      <div class="service-arrow"><i class="fa-solid fa-arrow-right"></i></div>
    </div>
  </div>
</section>

<!-- REGISTER / LOGIN SECTION -->
<section id="register-section" class="register-section">
  <div style="text-align:center; margin-bottom:60px;">
    <div class="section-tag" style="display:inline-flex;"><i class="fa-solid fa-user-plus"></i> Join Aapai</div>
    <h2 class="section-title">Choose Your<br>Account Type</h2>
    <p class="section-sub" style="margin: 16px auto 0; text-align:center;">Whether you need a service or want to provide one — Aapai has you covered.</p>
  </div>

  <div class="register-grid">

    <!-- USER CARD -->
    <div class="option-card user-card">
      <div class="card-num">01</div>
      <div class="card-icon-wrap"><i class="fa-solid fa-user"></i></div>
      <h2>User</h2>
      <p>Book trusted home services instantly with transparent pricing and real reviews.</p>
      <ul class="feature-list">
        <li><i class="fa-solid fa-check"></i> Browse verified professionals</li>
        <li><i class="fa-solid fa-check"></i> Real-time booking & tracking</li>
        <li><i class="fa-solid fa-check"></i> Secure payment options</li>
        <li><i class="fa-solid fa-check"></i> Rate and review providers</li>
      </ul>
      <div class="option-buttons">
        <a href="pages/login.php" class="btn-login">Login</a>
        <a href="pages/register.php" class="btn-register">Create Account</a>
      </div>
    </div>

    <!-- PROVIDER CARD -->
    <div class="option-card provider-card" id="provider-status">
      <div class="card-num">02</div>
      <div class="card-icon-wrap"><i class="fa-solid fa-briefcase"></i></div>
      <h2>Provider</h2>
      <p>Join thousands of professionals growing their business on the Aapai platform.</p>
      <ul class="feature-list">
        <li><i class="fa-solid fa-check"></i> Receive customer bookings</li>
        <li><i class="fa-solid fa-check"></i> Set your own schedule</li>
        <li><i class="fa-solid fa-check"></i> Grow your client base</li>
        <li><i class="fa-solid fa-check"></i> Get paid directly & fast</li>
      </ul>

      <div class="provider-status-box">
        <h4><i class="fa-solid fa-magnifying-glass"></i> Already Applied? Check Your Status</h4>
        <form method="POST" action="main.php#provider-status" class="provider-status-form">
          <input type="email" name="email" placeholder="Enter your registered email address" required
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          <button type="submit" name="check_provider_email"><i class="fa-solid fa-search"></i> Check Status</button>
        </form>

        <?php if($providerStatusMsg != ""): ?>
        <div class="provider-status-result <?php echo htmlspecialchars($providerStatusType); ?>">
          <?php
            $statusIcons = [
              'approved' => 'fa-circle-check',
              'rejected' => 'fa-circle-xmark',
              'pending' => 'fa-clock',
              'notfound' => 'fa-circle-question'
            ];
          ?>
          <i class="fa-solid <?php echo $statusIcons[$providerStatusType]; ?>"></i>
          <span><?php echo htmlspecialchars($providerStatusMsg); ?></span>
        </div>
        <div class="provider-status-actions">
          <?php if($providerStatusType == 'approved'): ?>
          <a href="worker/login.php" class="btn-go-login"><i class="fa-solid fa-right-to-bracket"></i> Login to Dashboard</a>
          <?php elseif($providerStatusType == 'notfound'): ?>
          <a href="worker/register.php" class="btn-go-register"><i class="fa-solid fa-user-plus"></i> Register as Provider</a>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="option-buttons">
        <a href="worker/login.php" class="btn-login">Login</a>
        <a href="worker/register.php" class="btn-register">Join as Provider</a>
      </div>
    </div>

  </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-section">
  <div class="section-tag"><i class="fa-solid fa-list-ol"></i> How It Works</div>
  <h2 class="section-title">Simple Steps,<br>Expert Results</h2>
  <p class="section-sub">Getting help for your home has never been this easy.</p>

  <div class="steps-grid">
    <div class="step-item">
      <div class="step-num">01</div>
      <h3>Choose a Service</h3>
      <p>Browse our wide range of home services and pick what you need.</p>
    </div>
    <div class="step-item">
      <div class="step-num">02</div>
      <h3>Book a Provider</h3>
      <p>Pick from verified professionals near you with real ratings.</p>
    </div>
    <div class="step-item">
      <div class="step-num">03</div>
      <h3>Get It Done</h3>
      <p>Your provider arrives on time and completes the job professionally.</p>
    </div>
    <div class="step-item">
      <div class="step-num">04</div>
      <h3>Rate & Pay</h3>
      <p>Pay securely in-app and leave a review to help others.</p>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="about-section">
  <div class="about-visual">
    <img class="about-img-main" src="https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?auto=format&fit=crop&w=900&q=80" alt="About Aapai">
    <div class="about-badge-float">
      <div class="big">5★</div>
      <div class="small">Avg. Customer Rating</div>
    </div>
  </div>
  <div class="about-text">
    <div class="section-tag"><i class="fa-solid fa-house"></i> About Aapai</div>
    <h2 class="section-title">Your Home,<br>Our Priority</h2>
    <p class="section-sub">Aapai connects you with skilled, background-verified home service professionals. We make booking fast, transparent, and stress-free so you can focus on what matters most.</p>
    <div class="about-features">
      <div class="about-feat">
        <i class="fa-solid fa-shield-halved"></i>
        <div>
          <h4>Verified Pros</h4>
          <p>All providers are background-checked and skill-verified.</p>
        </div>
      </div>
      <div class="about-feat">
        <i class="fa-solid fa-clock"></i>
        <div>
          <h4>On-Time Guarantee</h4>
          <p>Punctual service or your next booking is discounted.</p>
        </div>
      </div>
      <div class="about-feat">
        <i class="fa-solid fa-indian-rupee-sign"></i>
        <div>
          <h4>Fair Pricing</h4>
          <p>Clear rates with no hidden charges, ever.</p>
        </div>
      </div>
      <div class="about-feat">
        <i class="fa-solid fa-headset"></i>
        <div>
          <h4>24/7 Support</h4>
          <p>Our team is always here when you need help.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <div class="section-tag"><i class="fa-solid fa-star"></i> Testimonials</div>
  <h2 class="section-title">Loved by Thousands<br>Across India</h2>

  <div class="testi-grid">
    <div class="testi-card">
      <div class="stars">★★★★★</div>
      <p>"Booked a plumber through Aapai and he arrived within 2 hours. Fixed everything perfectly. Highly recommend!"</p>
      <div class="testi-author">
        <div class="author-avatar">RK</div>
        <div class="author-info">
          <div class="name">Rahul Khanna</div>
          <div class="role">Mumbai, Maharashtra</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="stars">★★★★★</div>
      <p>"The AC technician was super professional. Diagnosed and fixed the issue in under an hour. Great platform!"</p>
      <div class="testi-author">
        <div class="author-avatar" style="background:#7c3aed;">PS</div>
        <div class="author-info">
          <div class="name">Priya Sharma</div>
          <div class="role">Pune, Maharashtra</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="stars">★★★★★</div>
      <p>"As a provider, Aapai has doubled my monthly income. The booking system is smooth and payments are instant."</p>
      <div class="testi-author">
        <div class="author-avatar" style="background:#059669;">AM</div>
        <div class="author-info">
          <div class="name">Anil Mestri</div>
          <div class="role">Electrician, Thane</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section class="contact-section" id="contact-section">
  <div style="text-align:center;">
    <div class="section-tag" style="display:inline-flex;"><i class="fa-solid fa-phone"></i> Contact Us</div>
    <h2 class="section-title">Get In Touch</h2>
    <p class="section-sub" style="margin: 16px auto 0; text-align:center;">Have questions? We're always here to help you.</p>
  </div>
  <div class="contact-grid">
    <div class="contact-card">
      <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
      <h3>Call Us</h3>
      <p>0000000000<br>Mon – Sat, 9am – 8pm</p>
    </div>
    <div class="contact-card">
      <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
      <h3>Email Us</h3>
      <p>support@example.com<br>Reply within 24 hours</p>
    </div>
    <div class="contact-card">
      <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
      <h3>Our Office</h3>
      <p>Kodibag, Karwar<br>Karnataka – 581301</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-top">
    <div class="footer-brand">
      <a href="#" class="logo">Aa<span>pai</span></a>
      <p>Your trusted platform for professional home services across India. Verified, reliable, and affordable.</p>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <a href="index.php">Home</a>
      <a href="about.php">About Us</a>
      <a href="contact.php">Contact</a>
      <a href="#register-section">Join as Provider</a>
    </div>
    <div class="footer-col">
      <h4>Services</h4>
      <a href="#">Plumbing</a>
      <a href="#">Electrical</a>
      <a href="#">AC Repair</a>
      <a href="#">Home Cleaning</a>
      <a href="#">Painting</a>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 Aapai. All Rights Reserved.</p>
    <div class="social-links">
      <a href="#" class="social-link"><i class="fa-brands fa-instagram"></i></a>
      <a href="#" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="#" class="social-link"><i class="fa-brands fa-whatsapp"></i></a>
      <a href="#" class="social-link"><i class="fa-brands fa-twitter"></i></a>
    </div>
  </div>
</footer>

<script>
/* ── HEADER scroll effect ── */
const header = document.getElementById('mainHeader');
window.addEventListener('scroll', () => {
  if (window.scrollY > 60) {
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
});

/* ── AUTO SLIDER ── */
const slides = document.querySelectorAll('.slide');
const dots   = document.querySelectorAll('.dot');
let current  = 0;
let timer;

function goTo(n) {
  slides[current].classList.remove('active');
  dots[current].classList.remove('active');
  current = (n + slides.length) % slides.length;
  slides[current].classList.add('active');
  dots[current].classList.add('active');
}

function next() {
  goTo(current + 1);
}

function startTimer() {
  clearInterval(timer);
  timer = setInterval(next, 5000);
}

dots.forEach((dot, i) => {
  dot.addEventListener('click', () => { goTo(i); startTimer(); });
});

startTimer();
</script>
<?php if($providerStatusMsg != ""): ?>
<script>
document.getElementById('provider-status')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
</script>
<?php endif; ?>
</body>
</html>
