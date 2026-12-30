<?php require_once __DIR__ . '/guard.php'; ?><?php

include "../php/config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'Open',
    ai_sentiment VARCHAR(30) DEFAULT NULL,
    ai_priority VARCHAR(20) DEFAULT NULL,
    ai_summary TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if (isset($_GET['resolve'])) {
    $id = (int) $_GET['resolve'];
    mysqli_query($conn, "UPDATE complaints SET status='Resolved' WHERE id=$id");
    header("Location: complaints.php");
    exit();
}

$list = mysqli_query($conn, "SELECT * FROM complaints ORDER BY
    FIELD(ai_priority,'High','Medium','Low'), id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Complaints — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { font-family: Poppins, sans-serif; background: #f4f7fb; margin: 0; padding: 30px; }
.wrap { max-width: 1100px; margin: 0 auto; background: #fff; border-radius: 20px; padding: 28px; box-shadow: 0 10px 30px rgba(0,0,0,.08); }
h1 { margin-bottom: 8px; }
.back { display: inline-block; margin-bottom: 20px; color: #2563eb; text-decoration: none; font-weight: 600; }
table { width: 100%; border-collapse: collapse; margin-top: 16px; }
th { background: #2563eb; color: #fff; padding: 12px; text-align: left; font-size: 13px; }
td { padding: 14px 12px; border-bottom: 1px solid #eee; vertical-align: top; font-size: 14px; }
.tag { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.tag.High { background: #fef2f2; color: #b91c1c; }
.tag.Medium { background: #fffbeb; color: #b45309; }
.tag.Low { background: #ecfdf5; color: #047857; }
.ai-note { font-size: 12px; color: #64748b; margin-top: 6px; }
.btn { padding: 8px 14px; background: #16a34a; color: #fff; border-radius: 8px; text-decoration: none; font-size: 13px; }
</style>
</head>
<body>
<div class="wrap">
<a href="dashboard.php" class="back"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
<h1><i class="fa-solid fa-inbox"></i> User Complaints</h1>
<p style="color:#64748b;margin-bottom:8px;">AI-sorted by priority. Newest complaints appear first within each priority.</p>

<table>
<tr>
<th>ID</th>
<th>From</th>
<th>Subject</th>
<th>Message</th>
<th>AI Analysis</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php while ($row = mysqli_fetch_assoc($list)): ?>
<tr>
<td>#<?= (int)$row['id'] ?></td>
<td>
<strong><?= htmlspecialchars($row['name']) ?></strong><br>
<?= htmlspecialchars($row['email']) ?><br>
<?= htmlspecialchars($row['phone'] ?: '-') ?>
</td>
<td><?= htmlspecialchars($row['subject']) ?></td>
<td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
<td>
<span class="tag <?= htmlspecialchars($row['ai_priority'] ?: 'Low') ?>"><?= htmlspecialchars($row['ai_priority'] ?: 'Low') ?> priority</span><br>
<span class="tag" style="background:#eff6ff;color:#1d4ed8;margin-top:4px;"><?= htmlspecialchars($row['ai_sentiment'] ?: 'Neutral') ?></span>
<div class="ai-note"><?= htmlspecialchars($row['ai_summary'] ?: '') ?></div>
</td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td>
<?php if ($row['status'] !== 'Resolved'): ?>
<a class="btn" href="complaints.php?resolve=<?= (int)$row['id'] ?>">Resolve</a>
<?php else: ?>—<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>

