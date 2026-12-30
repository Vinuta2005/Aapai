<?php

function aapai_ai_analyze_complaint($message, $subject = '')
{
    $text = strtolower($subject . ' ' . $message);
    $negative = ['fraud', 'scam', 'cheat', 'worst', 'terrible', 'angry', 'refund', 'theft', 'unsafe', 'harass'];
    $urgent = ['emergency', 'urgent', 'immediately', 'danger', 'leak', 'fire', 'electric shock'];
    $positive = ['thank', 'great', 'excellent', 'happy', 'satisfied', 'good job'];

    $negScore = 0;
    foreach ($negative as $w) {
        if (strpos($text, $w) !== false) $negScore++;
    }
    foreach ($urgent as $w) {
        if (strpos($text, $w) !== false) $negScore += 2;
    }
    $posScore = 0;
    foreach ($positive as $w) {
        if (strpos($text, $w) !== false) $posScore++;
    }

    if ($negScore >= 3) {
        $sentiment = 'Critical';
        $priority = 'High';
    } elseif ($negScore >= 1) {
        $sentiment = 'Negative';
        $priority = 'Medium';
    } elseif ($posScore >= 1) {
        $sentiment = 'Positive';
        $priority = 'Low';
    } else {
        $sentiment = 'Neutral';
        $priority = 'Low';
    }

    $summary = 'AI detected ' . strtolower($sentiment) . ' tone';
    if ($negScore > 0) {
        $summary .= ' with concern keywords';
    }
    if (strlen($message) > 120) {
        $summary .= '. Summary: ' . substr(trim($message), 0, 120) . '…';
    } else {
        $summary .= '. Summary: ' . trim($message);
    }

    return [
        'sentiment' => $sentiment,
        'priority' => $priority,
        'summary' => $summary,
    ];
}

function aapai_ai_chat_reply($message)
{
    $m = strtolower(trim($message));

    if (strpos($m, 'book') !== false || strpos($m, 'booking') !== false) {
        return 'To book a service, choose your city on the home page, pick a service, then select a verified worker and confirm date & time on the booking form.';
    }
    if (strpos($m, 'payment') !== false || strpos($m, 'pay') !== false || strpos($m, 'upi') !== false) {
        return 'After work is done, you can pay via Cash or UPI. For UPI, enter the transaction ID shared by your payment app.';
    }
    if (strpos($m, 'otp') !== false) {
        return 'When status is Awaiting Payment, your completion OTP appears in My Bookings. Share it with the worker only after you are satisfied.';
    }
    if (strpos($m, 'cancel') !== false) {
        return 'If your booking is still Pending, contact support through Contact Us. Assigned workers may accept or reject from their dashboard.';
    }
    if (strpos($m, 'hello') !== false || strpos($m, 'hi') !== false) {
        return 'Hello! I am the Aapai AI Assistant. Ask me about bookings, payments, OTP, or services near you.';
    }

    return 'I can help with bookings, payments, OTP verification, and finding services. Try: "How do I book a plumber?" or "How does UPI payment work?"';
}

function aapai_ai_recommend_services($conn, $userName, $city = '')
{
    $city = mysqli_real_escape_string($conn, $city);
    $userName = mysqli_real_escape_string($conn, $userName);

    $history = mysqli_query($conn,
        "SELECT service_name, COUNT(*) AS cnt FROM bookings
         WHERE user_name='$userName'
         GROUP BY service_name ORDER BY cnt DESC LIMIT 3");

    $past = [];
    while ($h = mysqli_fetch_assoc($history)) {
        $past[] = $h['service_name'];
    }

    if ($city !== '') {
        $q = mysqli_query($conn, "SELECT * FROM services WHERE city='$city' ORDER BY id DESC LIMIT 6");
    } else {
        $q = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC LIMIT 6");
    }

    $items = [];
    while ($row = mysqli_fetch_assoc($q)) {
        $row['ai_reason'] = in_array($row['service_name'], $past, true)
            ? 'Based on your past bookings'
            : 'Popular in your area';
        $items[] = $row;
    }

    return $items;
}

function aapai_ai_fraud_scan($conn)
{
    $alerts = [];

    $dup = mysqli_query($conn,
        "SELECT user_name, date, COUNT(*) AS c FROM bookings
         WHERE date IS NOT NULL AND date != '0000-00-00'
         GROUP BY user_name, date HAVING c >= 4");
    while ($row = mysqli_fetch_assoc($dup)) {
        $alerts[] = [
            'level' => 'medium',
            'title' => 'Unusual booking volume',
            'detail' => $row['user_name'] . ' has ' . $row['c'] . ' bookings on ' . $row['date'],
        ];
    }

    $pendingPay = mysqli_query($conn,
        "SELECT id, user_name, worker_name, payment_status, status FROM bookings
         WHERE payment_status='Pending' AND status='Completed' LIMIT 10");
    while ($row = mysqli_fetch_assoc($pendingPay)) {
        $alerts[] = [
            'level' => 'high',
            'title' => 'Payment mismatch',
            'detail' => 'Booking #' . $row['id'] . ' marked completed but payment still pending.',
        ];
    }

    $sameWorker = mysqli_query($conn,
        "SELECT worker_id, user_name, COUNT(*) AS c FROM bookings
         WHERE worker_id IS NOT NULL AND worker_id > 0
         AND created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)
         GROUP BY worker_id, user_name HAVING c >= 3");
    while ($row = mysqli_fetch_assoc($sameWorker)) {
        $alerts[] = [
            'level' => 'low',
            'title' => 'Repeat same-day bookings',
            'detail' => 'User ' . $row['user_name'] . ' booked worker #' . $row['worker_id'] . ' ' . $row['c'] . ' times today.',
        ];
    }

    if (empty($alerts)) {
        $alerts[] = [
            'level' => 'ok',
            'title' => 'No fraud signals',
            'detail' => 'AI scan found no suspicious patterns in recent bookings.',
        ];
    }

    return $alerts;
}
