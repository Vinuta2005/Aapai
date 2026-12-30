<?php
session_start();
include "config.php";
include "validation.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, preg_replace('/\s+/', '', $_POST['phone']));
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    foreach ([
        aapai_validate_name($name),
        aapai_validate_email($email),
        aapai_validate_phone($phone),
        aapai_validate_password($password, $confirm_password),
    ] as $check) {
        if ($check !== true) {
            aapai_redirect_alert($check, '../pages/register.php');
        }
    }

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        aapai_redirect_alert('This email is already registered. Please login or use another email.', '../pages/register.php');
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $insert = mysqli_query($conn,
        "INSERT INTO users(name,email,phone,address,password)
        VALUES('$name','$email','$phone','$address','$hashedPassword')");

    if ($insert) {
        aapai_redirect_alert('Registration Successful', '../pages/login.php');
    }

    aapai_redirect_alert('Registration Failed', '../pages/register.php');
}
