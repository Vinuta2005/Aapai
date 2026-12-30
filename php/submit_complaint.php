<?php
session_start();
include "config.php";
include "validation.php";
include "ai_engine.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php');
    exit();
}

$name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$phone = mysqli_real_escape_string($conn, preg_replace('/\s+/', '', $_POST['phone'] ?? ''));
$subject = mysqli_real_escape_string($conn, $_POST['subject'] ?? '');
$message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');

$userName = isset($_SESSION['user_name'])
    ? mysqli_real_escape_string($conn, $_SESSION['user_name'])
    : '';

foreach ([
    aapai_validate_name($name),
    aapai_validate_email($email),
] as $check) {
    if ($check !== true) {
        aapai_redirect_alert($check, '../contact.php');
    }
}

if ($phone !== '') {
    $ph = aapai_validate_phone($phone);
    if ($ph !== true) {
        aapai_redirect_alert($ph, '../contact.php');
    }
}

if (strlen(trim($subject)) < 3 || strlen(trim($message)) < 10) {
    aapai_redirect_alert('Please enter a subject and a detailed message (10+ characters).', '../contact.php');
}

$ai = aapai_ai_analyze_complaint($message, $subject);
$sentiment = mysqli_real_escape_string($conn, $ai['sentiment']);
$priority = mysqli_real_escape_string($conn, $ai['priority']);
$summary = mysqli_real_escape_string($conn, $ai['summary']);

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

$sql = "INSERT INTO complaints (user_name, name, email, phone, subject, message, ai_sentiment, ai_priority, ai_summary)
        VALUES ('$userName', '$name', '$email', '$phone', '$subject', '$message', '$sentiment', '$priority', '$summary')";

if (mysqli_query($conn, $sql)) {
    aapai_redirect_alert('Your complaint has been submitted. Our admin team will review it shortly.', '../contact.php');
}

aapai_redirect_alert('Could not submit complaint. Please try again.', '../contact.php');
