<?php
session_start();
include "../php/config.php";
include "../php/ai_engine.php";
include "../php/validation.php";

$loggedIn = isset($_SESSION['user_name']);
$userName = $loggedIn ? $_SESSION['user_name'] : '';
$city = isset($_GET['city']) ? mysqli_real_escape_string($conn, $_GET['city']) : '';

$recommendations = [];
if ($loggedIn) {
    $recommendations = aapai_ai_recommend_services($conn, $userName, $city);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Assistant — Aapai</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../css/theme.css">
<style>
body { background: var(--bg-soft); }
.ai-hero {
  background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
  color: #fff;
  padding: 48px 5% 56px;
  text-align: center;
}
.ai-hero h1 { font-size: clamp(28px, 4vw, 42px); font-weight: 800; margin-bottom: 10px; }
.ai-grid {
  max-width: 1100px;
  margin: -32px auto 60px;
  padding: 0 20px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
}
.ai-card {
  background: #fff;
  border-radius: 20px;
  padding: 24px;
  box-shadow: var(--shadow-card);
  border: 1px solid var(--border);
}
.ai-card.full { grid-column: 1 / -1; }
.ai-card h2 { font-size: 18px; margin-bottom: 12px; display: flex; align-items: center; gap: 10px; }
.ai-card h2 i { color: var(--primary); }
.chat-box {
  height: 280px;
  overflow-y: auto;
  background: #f8fafc;
  border-radius: 14px;
  padding: 14px;
  margin-bottom: 12px;
  border: 1px solid var(--border);
}
.msg { margin-bottom: 10px; padding: 10px 14px; border-radius: 12px; max-width: 90%; font-size: 14px; line-height: 1.5; }
.msg.bot { background: #eff6ff; color: #1e3a8a; }
.msg.user { background: #2563eb; color: #fff; margin-left: auto; }
.chat-input { display: flex; gap: 10px; }
.chat-input input { flex: 1; padding: 12px 16px; border: 1px solid var(--border); border-radius: 12px; }
.chat-input button {
  padding: 12px 20px;
  background: var(--primary);
  color: #fff;
  border: none;
  border-radius: 12px;
  font-weight: 600;
  cursor: pointer;
}
.rec-item {
  display: flex;
  gap: 14px;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
}
.rec-item:last-child { border-bottom: none; }
.rec-thumb {
  width: 56px; height: 56px;
  border-radius: 12px;
  background: #dbeafe;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}
.rec-thumb img { width: 100%; height: 100%; object-fit: cover; }
.badge-ai {
  font-size: 11px;
  background: #ecfdf5;
  color: #047857;
  padding: 4px 10px;
  border-radius: 20px;
  font-weight: 600;
}
@media (max-width: 768px) { .ai-grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<header class="site-header scrolled" style="position:relative;background:#ffffff;">
  <div class="site-header-inner">
    <a href="../index.php" class="site-logo">Aa<span>pai</span></a>
    <nav class="site-nav">
      <a href="../index.php">Home</a>
      <a href="my_bookings.php">My Bookings</a>
      <a href="../contact.php">Contact</a>
    </nav>
  </div>
</header>

<section class="ai-hero">
  <p style="opacity:.85;margin-bottom:8px;font-size:13px;letter-spacing:2px;text-transform:uppercase;">Powered by Aapai AI</p>
  <h1><i class="fa-solid fa-robot"></i> Smart Help Center</h1>
  <p style="opacity:.9;max-width:520px;margin:0 auto;">Chat assistant, personalized service picks, and intelligent support — built into your experience.</p>
</section>

<div class="ai-grid">

  <div class="ai-card full">
    <h2><i class="fa-solid fa-comments"></i> AI Chat Assistant</h2>
    <div class="chat-box" id="chatBox">
      <div class="msg bot">Hi! Ask me about bookings, payments, OTP, or how to find a service near you.</div>
    </div>
    <div class="chat-input">
      <input type="text" id="chatInput" placeholder="Type your question…" autocomplete="off">
      <button type="button" id="chatSend"><i class="fa-solid fa-paper-plane"></i> Send</button>
    </div>
  </div>

  <div class="ai-card">
    <h2><i class="fa-solid fa-wand-magic-sparkles"></i> AI Service Recommendation</h2>
    <?php if (!$loggedIn): ?>
      <p style="color:var(--text-muted);">Please <a href="login.php">login</a> to get personalized service recommendations.</p>
    <?php elseif (empty($recommendations)): ?>
      <p style="color:var(--text-muted);">No services found for your area yet. Try setting your city on the home page.</p>
    <?php else: ?>
      <?php foreach ($recommendations as $rec): ?>
      <div class="rec-item">
        <div class="rec-thumb">
          <?php echo aapai_service_media_html($rec['icon'], '../'); ?>
        </div>
        <div>
          <strong><?= htmlspecialchars($rec['service_name']) ?></strong><br>
          <span class="badge-ai"><?= htmlspecialchars($rec['ai_reason']) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="ai-card">
    <h2><i class="fa-solid fa-shield-halved"></i> AI Fraud Detection</h2>
    <p style="color:var(--text-muted);font-size:14px;line-height:1.7;margin-bottom:12px;">
      Our system monitors booking patterns for unusual activity. Admins run full scans from the admin panel.
    </p>
    <ul style="font-size:14px;color:#334155;line-height:1.8;padding-left:18px;">
      <li>Duplicate same-day booking spikes</li>
      <li>Completed jobs with pending payment</li>
      <li>Repeat worker assignments in 24 hours</li>
    </ul>
    <p style="margin-top:14px;font-size:13px;color:var(--text-muted);">Your account is protected automatically.</p>
  </div>

  <div class="ai-card full">
    <h2><i class="fa-solid fa-file-lines"></i> AI Complaint Analysis</h2>
    <p style="color:var(--text-muted);font-size:14px;line-height:1.7;">
      When you submit a complaint on our <a href="../contact.php">Contact Us</a> page, AI analyzes tone and urgency so admins can prioritize responses faster.
    </p>
  </div>

</div>

<script>
const chatBox = document.getElementById('chatBox');
const chatInput = document.getElementById('chatInput');
const chatSend = document.getElementById('chatSend');

function addMsg(text, who) {
  const d = document.createElement('div');
  d.className = 'msg ' + who;
  d.textContent = text;
  chatBox.appendChild(d);
  chatBox.scrollTop = chatBox.scrollHeight;
}

async function sendChat() {
  const msg = chatInput.value.trim();
  if (!msg) return;
  addMsg(msg, 'user');
  chatInput.value = '';
  const fd = new FormData();
  fd.append('message', msg);
  const res = await fetch('../php/ai_api.php?action=chat', { method: 'POST', body: fd });
  const data = await res.json();
  addMsg(data.reply || 'Sorry, try again.', 'bot');
}

chatSend.addEventListener('click', sendChat);
chatInput.addEventListener('keydown', e => { if (e.key === 'Enter') sendChat(); });
</script>
</body>
</html>
