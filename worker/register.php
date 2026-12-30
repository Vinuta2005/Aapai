<?php require_once __DIR__ . '/../php/upload_check.php'; ?><?php
include "../php/config.php";
include "../php/validation.php";

/* REGISTER */
if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $phone = mysqli_real_escape_string($conn, preg_replace('/\s+/', '', $_POST['phone']));
    $city = mysqli_real_escape_string($conn,$_POST['city']);
    $experience = mysqli_real_escape_string($conn,$_POST['experience']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $visiting_charge = mysqli_real_escape_string($conn,$_POST['visiting_charge']);
    $about_me = mysqli_real_escape_string($conn,$_POST['about_me']);
    $upi_id = mysqli_real_escape_string($conn,$_POST['upi_id']);
    $plainPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'] ?? '';

    foreach ([
        aapai_validate_name($name),
        aapai_validate_email($email),
        aapai_validate_phone($phone),
        aapai_validate_password($plainPassword, $confirmPassword),
    ] as $v) {
        if ($v !== true) {
            echo "<script>alert(" . json_encode($v) . ");history.back();</script>";
            exit();
        }
    }

    $password = password_hash($plainPassword, PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT id FROM workers WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already registered');</script>";
    }else{
        $profile = "";
        if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name']!=""){
            $profile = time()."_".$_FILES['profile_pic']['name'];
            move_uploaded_file($_FILES['profile_pic']['tmp_name'],"../uploads/".$profile);
        }
        $idProof = "";
        if(isset($_FILES['id_proof']) && $_FILES['id_proof']['name']!=""){
            $idProof = time()."_".$_FILES['id_proof']['name'];
            move_uploaded_file($_FILES['id_proof']['tmp_name'],"../uploads/".$idProof);
        }

        $qrCode = "";
        if(isset($_FILES['qr_code']) && $_FILES['qr_code']['name']!=""){
            $qrFileName = time()."_".basename($_FILES['qr_code']['name']);
            $qrDir = "../uploads/qr/";
            if(!is_dir($qrDir)){
                mkdir($qrDir, 0755, true);
            }
            move_uploaded_file($_FILES['qr_code']['tmp_name'], $qrDir.$qrFileName);
            $qrCode = "uploads/qr/".$qrFileName;
        }

        mysqli_query($conn,"INSERT INTO workers (name,email,phone,password,city,experience,category,visiting_charge,about_me,profile_pic,id_proof,upi_id,qr_code,status) VALUES ('$name','$email','$phone','$password','$city','$experience','$category','$visiting_charge','$about_me','$profile','$idProof','$upi_id','$qrCode','Pending')");

        echo "<script>alert('Registration Successful! Wait for Admin Approval');window.location='register.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Worker Registration — Aapai</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --teal: #0891b2;
  --teal-dark: #0e7490;
  --blue: #1a56db;
  --text: #0f172a;
  --muted: #64748b;
  --border: #e2e8f0;
  --off: #f0f9ff;
  --white: #fff;
  --green: #10b981;
  --amber: #f59e0b;
  --red: #ef4444;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'Plus Jakarta Sans', sans-serif;
  background: var(--off);
  min-height: 100vh;
  position: relative;
}

/* Top banner */
.top-banner {
  background: linear-gradient(135deg, #042f4b 0%, #0c4a6e 100%);
  padding: 0;
  position: relative;
  overflow: hidden;
}

.top-banner::after {
  content: '';
  position: absolute;
  bottom: -1px; left: 0; right: 0;
  height: 40px;
  background: var(--off);
  clip-path: ellipse(55% 100% at 50% 100%);
}

.banner-inner {
  max-width: 860px;
  margin: 0 auto;
  padding: 32px 24px 50px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
  position: relative;
  z-index: 1;
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
}
.brand-logo {
  width: 42px; height: 42px;
  background: linear-gradient(135deg, #0891b2, #38bdf8);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-weight: 800; font-size: 20px; color: #fff;
  box-shadow: 0 6px 20px rgba(8,145,178,0.4);
}
.brand-name { font-size: 24px; font-weight: 800; color: #fff; }
.brand-name span { color: #7dd3fc; }

.banner-text { text-align: right; }
.banner-text h1 {
  font-size: 30px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.5px;
}
.banner-text p { font-size: 14px; color: rgba(255,255,255,0.55); margin-top: 4px; }

/* Progress steps */
.progress-wrap {
  max-width: 860px;
  margin: 0 auto;
  padding: 20px 24px 0;
}

.progress-steps {
  display: flex;
  align-items: center;
  gap: 0;
  background: var(--white);
  border-radius: 16px;
  padding: 16px 24px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.06);
  border: 1px solid var(--border);
  overflow-x: auto;
}

.ps {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 13px;
  font-weight: 600;
  color: #94a3b8;
  white-space: nowrap;
}
.ps.active { color: var(--teal-dark); }
.ps-dot {
  width: 28px; height: 28px;
  border-radius: 50%;
  background: #f1f5f9;
  border: 2px solid #e2e8f0;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px;
  color: #94a3b8;
  font-weight: 700;
  flex-shrink: 0;
}
.ps.active .ps-dot {
  background: #e0f2fe;
  border-color: var(--teal);
  color: var(--teal-dark);
}
.ps-line {
  flex: 1;
  height: 2px;
  background: var(--border);
  margin: 0 16px;
  min-width: 30px;
}

/* Status box */
.status-section {
  max-width: 860px;
  margin: 24px auto 0;
  padding: 0 24px;
}

.status-card {
  background: var(--white);
  border-radius: 16px;
  padding: 20px 24px;
  border: 1px solid var(--border);
  box-shadow: 0 4px 16px rgba(0,0,0,0.05);
  margin-bottom: 20px;
}

.status-card h3 {
  font-size: 15px;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.status-card h3 i { color: var(--teal); }

.status-form {
  display: flex;
  gap: 10px;
}
.status-form input {
  flex: 1;
  padding: 12px 16px;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 14px;
  color: var(--text);
  background: var(--off);
  outline: none;
  transition: border-color 0.3s;
}
.status-form input:focus { border-color: var(--teal); }
.status-form button {
  padding: 12px 20px;
  background: var(--teal-dark);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.3s;
}
.status-form button:hover { background: #0c5e75; }

.status-result {
  margin-top: 14px;
  padding: 12px 16px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 10px;
}
.status-result.approved { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.status-result.rejected { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.status-result.pending { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.status-result.notfound { background: #f8fafc; color: var(--muted); border: 1px solid var(--border); }

/* Main form */
.main-section {
  max-width: 860px;
  margin: 0 auto;
  padding: 20px 24px 60px;
}

.form-card {
  background: var(--white);
  border-radius: 20px;
  padding: 40px 44px;
  border: 1px solid var(--border);
  box-shadow: 0 4px 24px rgba(0,0,0,0.06);
}

.form-heading {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 30px;
  padding-bottom: 20px;
  border-bottom: 1px solid var(--border);
}
.form-heading-icon {
  width: 48px; height: 48px;
  background: linear-gradient(135deg, #e0f2fe, #bae6fd);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  color: var(--teal-dark);
}
.form-heading h2 { font-size: 22px; font-weight: 800; color: var(--text); }
.form-heading p { font-size: 13px; color: var(--muted); margin-top: 2px; }

.section-label {
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--teal-dark);
  margin: 28px 0 14px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.section-label::after {
  content: '';
  flex: 1;
  height: 1px;
  background: linear-gradient(90deg, var(--border) 0%, transparent 100%);
}

.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

.field { margin-bottom: 4px; }
.field label {
  display: block;
  font-size: 12.5px;
  font-weight: 700;
  color: var(--text);
  letter-spacing: 0.3px;
  margin-bottom: 6px;
}

.input-wrap { position: relative; }
.input-wrap i {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  font-size: 13px;
  pointer-events: none;
  transition: color 0.3s;
}

.input-wrap input,
.input-wrap select,
.input-wrap textarea {
  width: 100%;
  padding: 13px 14px 13px 40px;
  border: 1.5px solid var(--border);
  border-radius: 12px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 14px;
  color: var(--text);
  background: var(--off);
  transition: all 0.3s;
  outline: none;
  appearance: none;
}
.input-wrap textarea {
  padding-top: 14px;
  height: 90px;
  resize: none;
}
.input-wrap input::placeholder,
.input-wrap textarea::placeholder { color: #c0c9d8; }
.input-wrap input:focus,
.input-wrap select:focus,
.input-wrap textarea:focus {
  border-color: var(--teal);
  background: #fff;
  box-shadow: 0 0 0 4px rgba(8,145,178,0.07);
}

/* File upload */
.file-field { margin-bottom: 4px; }
.file-field label {
  display: block;
  font-size: 12.5px;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 6px;
}
.file-upload-area {
  border: 2px dashed var(--border);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  background: #f8fafc;
  cursor: pointer;
  transition: all 0.3s;
  position: relative;
  overflow: hidden;
}
.file-upload-area:hover { border-color: var(--teal); background: #f0f9ff; }
.file-upload-area i { font-size: 24px; color: #94a3b8; margin-bottom: 6px; display: block; }
.file-upload-area p { font-size: 13px; color: var(--muted); }
.file-upload-area input[type="file"] {
  position: absolute;
  inset: 0;
  opacity: 0;
  cursor: pointer;
  width: 100%;
  height: 100%;
}

.submit-btn {
  width: 100%;
  padding: 16px;
  background: linear-gradient(135deg, #0891b2, #0e7490);
  color: #fff;
  border: none;
  border-radius: 14px;
  font-size: 16px;
  font-weight: 700;
  font-family: 'Plus Jakarta Sans', sans-serif;
  cursor: pointer;
  margin-top: 32px;
  transition: all 0.3s;
  letter-spacing: 0.2px;
}
.submit-btn:hover {
  background: linear-gradient(135deg, #0e7490, #0c5e75);
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(8,145,178,0.4);
}

.notice {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  background: #fffbeb;
  border: 1px solid #fde68a;
  border-radius: 12px;
  padding: 14px 16px;
  font-size: 13px;
  color: #92400e;
  margin-top: 20px;
}
.notice i { color: var(--amber); margin-top: 1px; flex-shrink: 0; }

.login-row {
  text-align: center;
  font-size: 14px;
  color: var(--muted);
  margin-top: 20px;
}
.login-row a { color: var(--teal-dark); font-weight: 700; text-decoration: none; }

@media (max-width: 700px) {
  .grid-2, .grid-3 { grid-template-columns: 1fr; }
  .form-card { padding: 28px 20px; }
  .banner-inner { flex-direction: column; text-align: center; }
  .banner-text { text-align: center; }
  .status-form { flex-direction: column; }
}
</style>
</head>
<body>

<!-- Top Banner -->
<div class="top-banner">
  <div class="banner-inner">
    <a href="../index.php" class="brand">
      <div class="brand-logo">A</div>
      <div class="brand-name">Aa<span>pai</span></div>
    </a>
    <div class="banner-text">
      <h1>Worker Registration</h1>
      <p>Join our network of certified professionals</p>
    </div>
  </div>
</div>

<!-- Progress Steps -->
<div class="progress-wrap">
  <div class="progress-steps">
    <div class="ps active"><div class="ps-dot">1</div> Fill Details</div>
    <div class="ps-line"></div>
    <div class="ps"><div class="ps-dot">2</div> Admin Review</div>
    <div class="ps-line"></div>
    <div class="ps"><div class="ps-dot">3</div> Get Approved</div>
    <div class="ps-line"></div>
    <div class="ps"><div class="ps-dot">4</div> Start Earning</div>
  </div>
</div>

<!-- Status check on homepage -->
<div class="status-section">
  <div class="status-card" style="text-align:center;">
    <h3><i class="fa-solid fa-magnifying-glass"></i> Already Applied?</h3>
    <p style="font-size:14px;color:var(--muted);margin-top:8px;line-height:1.6;">
      Check your application status on the homepage before registering again.
    </p>
    <a href="../main.php#provider-status" style="display:inline-flex;align-items:center;gap:8px;margin-top:16px;padding:12px 22px;background:#7c3aed;color:#fff;text-decoration:none;border-radius:12px;font-weight:600;font-size:14px;">
      <i class="fa-solid fa-search"></i> Check Status on Homepage
    </a>
  </div>
</div>

<!-- Registration Form -->
<div class="main-section">
  <div class="form-card">

    <div class="form-heading">
      <div class="form-heading-icon"><i class="fa-solid fa-helmet-safety"></i></div>
      <div>
        <h2>Worker Registration Form</h2>
        <p>All fields marked are required for approval</p>
      </div>
    </div>

    <form method="POST" enctype="multipart/form-data">

      <div class="section-label"><i class="fa-solid fa-user"></i> Personal Information</div>

      <div class="grid-2">
        <div class="field">
          <label>Full Name</label>
          <div class="input-wrap">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="name" placeholder="Your full name" required pattern="[A-Za-z\s.'-]{2,}" title="Letters only, no numbers">
          </div>
        </div>
        <div class="field">
          <label>Email Address</label>
          <div class="input-wrap">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="your@email.com" required>
          </div>
        </div>
        <div class="field">
          <label>Phone Number</label>
          <div class="input-wrap">
            <i class="fa-solid fa-phone"></i>
            <input type="text" name="phone" placeholder="+91 XXXXX XXXXX" required>
          </div>
        </div>
        <div class="field">
          <label>City</label>
          <div class="input-wrap">
            <i class="fa-solid fa-location-dot"></i>
            <input type="text" name="city" placeholder="Your city" required>
          </div>
        </div>
      </div>

      <div class="section-label"><i class="fa-solid fa-briefcase"></i> Professional Details</div>

      <div class="grid-3">
        <div class="field">
          <label>Experience</label>
          <div class="input-wrap">
            <i class="fa-solid fa-star"></i>
            <input type="text" name="experience" placeholder="e.g. 5 Years" required>
          </div>
        </div>
        <div class="field">
          <label>Service Category</label>
          <div class="input-wrap">
            <i class="fa-solid fa-list"></i>
            <select name="category" required>
              <option value="">Select category</option>
              <?php
                $cats = mysqli_query($conn,"SELECT * FROM categories");
                while($cat = mysqli_fetch_assoc($cats)){
                  echo '<option value="'.$cat['category_name'].'">'.$cat['category_name'].'</option>';
                }
              ?>
            </select>
          </div>
        </div>
        <div class="field">
          <label>Visiting Charge (₹)</label>
          <div class="input-wrap">
            <i class="fa-solid fa-indian-rupee-sign"></i>
            <input type="number" name="visiting_charge" placeholder="e.g. 200" required>
          </div>
        </div>
      </div>

      <div class="field" style="margin-top:16px;">
        <label>About Yourself</label>
        <div class="input-wrap">
          <i class="fa-solid fa-pen" style="top:18px;transform:none;"></i>
          <textarea name="about_me" placeholder="Describe your skills, experience, and what makes you stand out..."></textarea>
        </div>
      </div>

      <div class="grid-2" style="margin-top:16px;">
        <div class="field">
          <label>Password</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Min 6 chars, upper, lower, number, symbol" required minlength="6">
          </div>
          <small class="field-error" style="color:#ef4444;font-size:12px;display:block;margin-top:4px;"></small>
        </div>
        <div class="field">
          <label>Confirm Password</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="confirm_password" placeholder="Re-enter password" required minlength="6">
          </div>
        </div>
      </div>

      <div class="section-label"><i class="fa-solid fa-file-arrow-up"></i> Documents Upload</div>

      <div class="grid-2">
        <div class="file-field">
          <label>Profile Photo</label>
          <div class="file-upload-area">
            <i class="fa-solid fa-camera"></i>
            <p>Click to upload photo<br><small>JPG, PNG up to 5MB</small></p>
            <input type="file" name="profile_pic" accept="image/*" required>
          </div>
        </div>
        <p>Demo only. Please use sample details and images. Do not upload personal documents or real payment details.</p>
      </div>

      <div class="section-label"><i class="fa-solid fa-qrcode"></i> UPI Payment Details</div>

      <div class="grid-2">
        <div class="field">
          <label>UPI ID</label>
          <div class="input-wrap">
            <i class="fa-solid fa-at"></i>
            <input type="text" name="upi_id" placeholder="e.g. suresh@okaxis" required>
          </div>
        </div>
        <div class="file-field">
          <label>UPI QR Code Image</label>
          <div class="file-upload-area">
            <i class="fa-solid fa-qrcode"></i>
            <p>Click to upload QR code<br><small>JPG, PNG up to 5MB</small></p>
            <input type="file" name="qr_code" accept="image/*" required>
          </div>
        </div>
      </div>

      <div class="notice">
        <i class="fa-solid fa-triangle-exclamation"></i>
        Your application will be reviewed by our admin team. You'll be notified once approved — this usually takes 1-2 business days.
      </div>

      <button type="submit" name="register" class="submit-btn">
        <i class="fa-solid fa-paper-plane"></i> &nbsp;Submit Application
      </button>

      <div class="login-row">
        Already approved? <a href="login.php">Login to your dashboard</a>
      </div>

    </form>
  </div>
</div>

<script src="../js/form-validation.js"></script>
<script>
  AapaiValidation.attachRegistrationForm(document.querySelector('form'));
</script>
</body>
</html>
