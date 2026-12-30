<?php
session_start();
header('Content-Type: application/json');
include "config.php";
include "ai_engine.php";

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'chat') {
    $msg = trim($_POST['message'] ?? '');
    if ($msg === '') {
        echo json_encode(['reply' => 'Please type a message.']);
        exit();
    }
    $reply = aapai_ai_chat_reply($msg);
    $user = isset($_SESSION['user_name']) ? mysqli_real_escape_string($conn, $_SESSION['user_name']) : '';
    $safeMsg = mysqli_real_escape_string($conn, $msg);
    $safeReply = mysqli_real_escape_string($conn, $reply);
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS ai_chat_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_name VARCHAR(100) DEFAULT NULL,
        user_message TEXT NOT NULL,
        bot_reply TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    mysqli_query($conn, "INSERT INTO ai_chat_logs (user_name, user_message, bot_reply) VALUES ('$user', '$safeMsg', '$safeReply')");
    echo json_encode(['reply' => $reply]);
    exit();
}

if ($action === 'recommend') {
    if (!isset($_SESSION['user_name'])) {
        echo json_encode(['error' => 'login_required']);
        exit();
    }
    $city = mysqli_real_escape_string($conn, $_GET['city'] ?? '');
    $items = aapai_ai_recommend_services($conn, $_SESSION['user_name'], $city);
    echo json_encode(['services' => $items]);
    exit();
}

if ($action === 'fraud' && isset($_SESSION['admin'])) {
    echo json_encode(['alerts' => aapai_ai_fraud_scan($conn)]);
    exit();
}

echo json_encode(['error' => 'invalid_action']);
