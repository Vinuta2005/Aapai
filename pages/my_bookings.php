<?php
session_start();
include "../php/config.php";

if(!isset($_SESSION['user_name'])){
    header("Location: register.php");
    exit();
}

$user = $_SESSION['user_name'];

$sql = "SELECT * FROM bookings
        WHERE user_name='$user'
        ORDER BY id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Bookings</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap"
rel="stylesheet">

<style>

:root {
  --blue-primary: #1a56db;
  --blue-dark: #1e3a8a;
  --blue-light: #dbeafe;
  --blue-mid: #2563eb;
  --accent-green: #16a34a;
  --accent-yellow: #f59e0b;
  --accent-red: #ef4444;
  --accent-purple: #9333ea;
  --bg: #f0f4ff;
  --card-bg: #ffffff;
  --text-dark: #0f172a;
  --text-muted: #64748b;
  --border: #e2e8f0;
  --shadow: 0 8px 32px rgba(26,86,219,0.10);
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Nunito', sans-serif;
}

body {
  background: var(--bg);
  min-height: 100vh;
  padding-bottom: 60px;
}

/* ── HEADER ── */
.app-header {
  background: linear-gradient(120deg, #1e3a8a 0%, #1a56db 60%, #2563eb 100%);
  padding: 0 40px;
  height: 70px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 4px 24px rgba(26,86,219,0.22);
  position: sticky;
  top: 0;
  z-index: 100;
}

.header-brand {
  display: flex;
  align-items: center;
  gap: 14px;
}

.header-logo {
  width: 46px;
  height: 46px;
  border-radius: 12px;
  object-fit: contain;
  background: #fff;
  padding: 3px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.18);
}

.header-name {
  font-size: 28px;
  font-weight: 900;
  color: #fff;
  letter-spacing: -0.5px;
}

.header-name span {
  color: #93c5fd;
}

.header-sub {
  font-size: 12px;
  color: #bfdbfe;
  font-weight: 600;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  margin-top: 1px;
}

.header-right {
  color: #bfdbfe;
  font-size: 14px;
  font-weight: 600;
}

/* ── PAGE BODY ── */
.page-wrap {
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 30px 0;
}

.title {
  font-size: 32px;
  font-weight: 900;
  margin-bottom: 8px;
  color: var(--text-dark);
  letter-spacing: -0.5px;
}

.title span {
  color: var(--blue-primary);
}

.subtitle {
  color: var(--text-muted);
  font-size: 15px;
  margin-bottom: 32px;
  font-weight: 600;
}

/* ── STATS ── */
.stats {
  display: flex;
  gap: 20px;
  margin-bottom: 36px;
  flex-wrap: wrap;
}

.stat-card {
  background: linear-gradient(135deg, #1a56db 0%, #1e3a8a 100%);
  padding: 22px 30px;
  border-radius: 20px;
  min-width: 200px;
  box-shadow: 0 8px 28px rgba(26,86,219,0.22);
  color: #fff;
}

.stat-card p {
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #bfdbfe;
}

.stat-card h2 {
  font-size: 40px;
  font-weight: 900;
  margin-top: 6px;
  color: #fff;
}

/* ── GRID ── */
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 26px;
}

/* ── CARD ── */
.card {
  background: var(--card-bg);
  border-radius: 24px;
  padding: 26px;
  box-shadow: var(--shadow);
  border: 1.5px solid var(--border);
  transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 40px rgba(26,86,219,0.14);
}

.top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18px;
}

.service {
  font-size: 20px;
  font-weight: 800;
  color: var(--text-dark);
}

.status {
  padding: 7px 16px;
  border-radius: 30px;
  font-size: 12px;
  font-weight: 800;
  color: #fff;
  letter-spacing: 0.5px;
  text-transform: uppercase;
}

.Pending   { background: var(--accent-yellow); }
.Accepted  { background: var(--blue-mid); }
.Completed { background: var(--accent-green); }
.Rejected  { background: var(--accent-red); }
.WorkDone  { background: var(--accent-purple); }
.AwaitingPayment { background: #7c3aed; }

.info {
  margin: 10px 0;
  color: var(--text-muted);
  font-size: 14px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 7px;
}

/* ── RATE BOX ── */
.rate-box {
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1.5px solid var(--border);
}

.rate-box label {
  font-size: 13px;
  font-weight: 700;
  color: var(--text-dark);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

textarea {
  width: 100%;
  height: 100px;
  border: 1.5px solid var(--border);
  background: #f8faff;
  padding: 14px;
  border-radius: 14px;
  outline: none;
  resize: none;
  margin-top: 10px;
  font-family: 'Nunito', sans-serif;
  font-size: 14px;
  color: var(--text-dark);
  transition: border 0.2s;
}

textarea:focus {
  border-color: var(--blue-primary);
}

input[type="number"] {
  font-family: 'Nunito', sans-serif !important;
}

button {
  margin-top: 15px;
  width: 100%;
  padding: 14px;
  border: none;
  border-radius: 14px;
  background: linear-gradient(90deg, #1a56db, #2563eb);
  color: #fff;
  font-size: 15px;
  font-weight: 800;
  cursor: pointer;
  transition: opacity 0.2s, transform 0.2s;
  letter-spacing: 0.3px;
}

button:hover {
  opacity: 0.92;
  transform: translateY(-1px);
}

/* ── REVIEW BOX ── */
.review-box {
  margin-top: 20px;
  padding: 18px;
  background: linear-gradient(135deg, #ecfdf5, #d1fae5);
  border-radius: 18px;
  border: 1.5px solid #a7f3d0;
}

.review-box h3 {
  color: #065f46;
  font-weight: 800;
  margin-bottom: 8px;
}

.review-box p {
  margin: 8px 0;
  color: #374151;
  line-height: 1.7;
  font-size: 14px;
}

/* ── CONFIRM BOX ── */
.confirm-box {
  margin-top: 20px;
  padding: 20px;
  background: linear-gradient(135deg, #fef9c3, #fde68a);
  border-radius: 18px;
  border: 1.5px solid #fcd34d;
}

.confirm-box h3 {
  margin-bottom: 10px;
  color: #92400e;
  font-weight: 800;
}

.confirm-box p {
  color: #78350f;
  line-height: 1.7;
  margin-bottom: 14px;
  font-size: 14px;
}

.confirm-btn {
  background: linear-gradient(90deg, #16a34a, #15803d) !important;
}

/* ── PAYMENT BOX ── */
.payment-box {
  margin-top: 20px;
  padding: 20px;
  background: linear-gradient(135deg, #eff6ff, #dbeafe);
  border-radius: 18px;
  border: 1.5px solid #93c5fd;
}

.payment-box h3 {
  margin-bottom: 10px;
  color: #1e40af;
  font-weight: 800;
}

.payment-box p {
  color: #1e3a8a;
  line-height: 1.7;
  margin-bottom: 14px;
  font-size: 14px;
}

.otp-display {
  background: #fff;
  border: 2px dashed #2563eb;
  border-radius: 14px;
  padding: 16px;
  text-align: center;
  margin: 14px 0;
}

.otp-display .otp-code {
  font-size: 32px;
  font-weight: 900;
  letter-spacing: 8px;
  color: #1d4ed8;
}

.payment-method label {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 16px;
  background: #fff;
  border: 1.5px solid var(--border);
  border-radius: 12px;
  margin-bottom: 10px;
  cursor: pointer;
  font-weight: 700;
  color: var(--text-dark);
}

.payment-method label:hover {
  border-color: var(--blue-primary);
}

.upi-box {
  margin-top: 16px;
  padding: 18px;
  background: #fff;
  border-radius: 14px;
  text-align: center;
  border: 1px solid #bfdbfe;
}

.upi-box img {
  max-width: 220px;
  border-radius: 10px;
  margin: 12px auto;
  display: block;
}

.upi-id-text {
  font-size: 18px;
  font-weight: 800;
  color: #1e40af;
  margin-top: 10px;
}

.step-hint {
  background: #fff;
  border-radius: 12px;
  padding: 14px 16px;
  margin: 12px 0;
  font-size: 14px;
  color: #475569;
  line-height: 1.6;
  border: 1px solid #e2e8f0;
}

.txn-input {
  width: 100%;
  padding: 14px;
  border: 1.5px solid var(--border);
  border-radius: 12px;
  font-family: 'Nunito', sans-serif;
  font-size: 14px;
  margin-top: 10px;
}

</style>

</head>
<body>

<!-- ── HEADER ── -->
<header class="app-header">
  <div class="header-brand">
    <img src="data:image/png;base64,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" alt="Aapai Logo" class="header-logo">
    <div>
      <div class="header-name">Aa<span>pai</span></div>
      <div class="header-sub">Home Services</div>
    </div>
  </div>
  <div class="header-right">My Bookings</div>
</header>

<div class="page-wrap">

<?php

$total =
mysqli_num_rows($result);

mysqli_data_seek($result,0);

?>

<h1 class="title">My Services <span>&amp; Ratings</span></h1>
<p class="subtitle">Track your bookings, confirm completed work, and leave reviews.</p>

<div class="stats">

<div class="stat-card">
<p>Total Services Taken</p>
<h2><?= $total ?></h2>
</div>

</div>

<div class="grid">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card">

<div class="top">

<div class="service">
<?= $row['service_name'] ?>
</div>

<div class="status <?= str_replace(' ','',$row['status']) ?>">
<?= $row['status'] == 'Work Done' ? 'Awaiting Payment' : $row['status'] ?>
</div>

</div>

<div class="info">
📍 <?= $row['city'] ?>
</div>

<?php
$displayDate = !empty($row['booking_date']) ? $row['booking_date'] : ($row['date'] ?? '');
$displayTime = !empty($row['booking_time']) ? $row['booking_time'] : ($row['time'] ?? '');
if ($displayDate) {
    $displayDate = date('d M Y', strtotime($displayDate));
}
if ($displayTime) {
    $displayTime = date('h:i A', strtotime($displayTime));
}
?>
<div class="info">
📅 <?= $displayDate ? htmlspecialchars($displayDate) : 'Date not set' ?>
<?= $displayTime ? ' · ' . htmlspecialchars($displayTime) : '' ?>
</div>

<?php

$workerData = null;

if($row['worker_id']){

$wid = $row['worker_id'];

$workerQuery =
mysqli_query($conn,
"SELECT * FROM workers
WHERE id='$wid'");

$workerData =
mysqli_fetch_assoc($workerQuery);

}

?>

<div class="info">

👷 Worker:
<?= $workerData ? $workerData['name'] : "Not Assigned" ?>

</div>

<div class="info">

📞 Phone:
<?= $workerData ? $workerData['phone'] : "-" ?>

</div>
<!-- PAYMENT FLOW (Awaiting Payment) -->

<?php
$awaitingPayment = ($row['status'] == 'Awaiting Payment' || $row['status'] == 'Work Done');
?>

<?php if($awaitingPayment): ?>

<div class="confirm-box">

<h3>✅ Work completed — payment pending</h3>

<p>
Your worker has finished the job. Please complete payment using your chosen method below.
</p>

</div>

<div class="payment-box">

<?php if(empty($row['payment_method'])): ?>

<h3>Select Payment Method</h3>

<form method="POST" action="../php/select_payment.php" class="payment-method">

<input type="hidden" name="booking_id" value="<?php echo (int)$row['id']; ?>">

<label>
<input type="radio" name="payment_method" value="Cash" required>
💵 Cash Payment
</label>

<label>
<input type="radio" name="payment_method" value="UPI" required>
📱 UPI Payment
</label>

<button type="submit" style="margin-top:12px;">
Continue
</button>

</form>

<?php elseif($row['payment_method'] == 'Cash'): ?>

<h3>💵 Cash Payment</h3>

<div class="step-hint">
<b>Step 1:</b> Pay the worker in cash at your location.<br>
<b>Step 2:</b> Worker will click <b>Request OTP</b> after receiving payment.<br>
<b>Step 3:</b> Your OTP will appear here — share it with the worker to complete the booking.
</div>

<?php if(!empty($row['completion_otp']) && $row['otp_verified'] != 1): ?>

<div class="otp-display">
<div style="font-size:12px;color:#64748b;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Your OTP — Share With Worker</div>
<div class="otp-code"><?php echo htmlspecialchars($row['completion_otp']); ?></div>
</div>

<p style="font-size:14px;color:#1e40af;font-weight:700;">
Give this OTP to your worker so they can verify and complete the booking.
</p>

<?php else: ?>

<p style="color:#64748b;font-weight:600;">
Waiting for worker to confirm cash received and request OTP...
</p>

<?php endif; ?>

<?php elseif($row['payment_method'] == 'UPI' && $workerData): ?>

<h3>📱 UPI Payment</h3>

<div class="upi-box">

<p><b>Step 1:</b> Scan QR or pay using UPI ID below</p>

<?php if(!empty($workerData['qr_code'])): ?>
<img src="../<?php echo htmlspecialchars($workerData['qr_code']); ?>" alt="Worker UPI QR Code">
<?php endif; ?>

<?php if(!empty($workerData['upi_id'])): ?>
<div class="upi-id-text"><?php echo htmlspecialchars($workerData['upi_id']); ?></div>
<?php endif; ?>

</div>

<?php if(empty($row['transaction_id'])): ?>

<div class="step-hint" style="margin-top:16px;">
<b>Step 2:</b> After paying, enter your UPI transaction ID below.
</div>

<form method="POST" action="../php/submit_upi_transaction.php">
<input type="hidden" name="booking_id" value="<?php echo (int)$row['id']; ?>">
<input type="text" name="transaction_id" class="txn-input" placeholder="Enter UPI Transaction ID (e.g. 123456789012)" required>
<button type="submit" style="margin-top:12px;">
Submit Transaction ID
</button>
</form>

<?php elseif(empty($row['completion_otp'])): ?>

<div class="step-hint" style="margin-top:16px;">
<b>Step 3:</b> Transaction ID submitted: <b><?php echo htmlspecialchars($row['transaction_id']); ?></b><br>
Waiting for worker to verify payment on their phone and confirm receipt...
</div>

<?php else: ?>

<div class="step-hint" style="margin-top:16px;">
<b>Step 4:</b> Payment confirmed by worker. Share this OTP to complete the booking.
</div>

<div class="otp-display">
<div style="font-size:12px;color:#64748b;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Your OTP — Share With Worker</div>
<div class="otp-code"><?php echo htmlspecialchars($row['completion_otp']); ?></div>
</div>

<?php endif; ?>

<?php endif; ?>

</div>

<?php endif; ?>

<!-- REVIEW SECTION -->

<?php if(
$row['status'] == 'Completed'
&&
empty($row['review'])
){ ?>

<div class="rate-box">

<form method="POST"
action="../php/save_review.php">

<input type="hidden"
name="booking_id"
value="<?= $row['id'] ?>">

<label>
Rate Service
</label>

<input type="number"
name="service_rating"
min="1"
max="5"
required
style="
width:100%;
padding:12px;
border-radius:10px;
border:1.5px solid #e2e8f0;
background:#f8faff;
margin-top:10px;
font-family:Nunito,sans-serif;
">

<br><br>

<label>
Rate Worker
</label>

<input type="number"
name="worker_rating"
min="1"
max="5"
required
style="
width:100%;
padding:12px;
border-radius:10px;
border:1.5px solid #e2e8f0;
background:#f8faff;
margin-top:10px;
font-family:Nunito,sans-serif;
">

<textarea
name="review"
placeholder="Write your experience..."
required></textarea>

<button type="submit">
Submit Review
</button>

</form>

</div>

<?php } ?>

<!-- ALREADY REVIEWED -->

<?php if(!empty($row['review'])){ ?>

<div class="review-box">

<h3>
⭐ Your Review
</h3>

<p>
<?= $row['review'] ?>
</p>

<div>
Service Rating:
⭐ <?= $row['service_rating'] ?>/5
</div>

<div style="margin-top:8px;">
Worker Rating:
⭐ <?= $row['worker_rating'] ?>/5
</div>

</div>

<?php } ?>

</div>

<?php } ?>

</div>

</div><!-- end page-wrap -->

</body>
</html>