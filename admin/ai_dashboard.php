<?php require_once __DIR__ . '/guard.php'; ?><?php

include "../php/config.php";
include "../php/ai_engine.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$alerts = aapai_ai_fraud_scan($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Dashboard — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { font-family: Poppins, sans-serif; background: #0f172a; color: #e2e8f0; margin: 0; padding: 30px; }
.wrap { max-width: 900px; margin: 0 auto; }
.back { color: #93c5fd; text-decoration: none; font-weight: 600; }
h1 { margin: 16px 0 24px; }
.alert {
  background: #1e293b;
  border-radius: 16px;
  padding: 18px 20px;
  margin-bottom: 14px;
  border-left: 4px solid #64748b;
}
.alert.high { border-left-color: #ef4444; }
.alert.medium { border-left-color: #f59e0b; }
.alert.low { border-left-color: #3b82f6; }
.alert.ok { border-left-color: #22c55e; }
.alert h3 { font-size: 16px; margin-bottom: 6px; color: #fff; }
.alert p { font-size: 14px; color: #94a3b8; }
</style>
</head>
<body>
<div class="wrap">
<a href="dashboard.php" class="back"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
<h1><i class="fa-solid fa-robot"></i> AI Fraud Detection</h1>
<p style="color:#94a3b8;margin-bottom:24px;">Automated scan of recent booking patterns.</p>
<?php foreach ($alerts as $a): ?>
<div class="alert <?= htmlspecialchars($a['level']) ?>">
  <h3><?= htmlspecialchars($a['title']) ?></h3>
  <p><?= htmlspecialchars($a['detail']) ?></p>
</div>
<?php endforeach; ?>
<p style="margin-top:24px;"><a href="complaints.php" style="color:#93c5fd;">View AI-analyzed complaints →</a></p>
</div>
</body>
</html>

