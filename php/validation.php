<?php

function aapai_validate_name($name)
{
    $name = trim($name);
    if ($name === '' || strlen($name) < 2) {
        return 'Name must be at least 2 characters.';
    }
    if (preg_match('/[0-9]/', $name)) {
        return 'Name cannot contain numbers.';
    }
    if (!preg_match("/^[a-zA-Z\s.'-]+$/u", $name)) {
        return 'Name can only contain letters, spaces, and basic punctuation.';
    }
    return true;
}

function aapai_validate_email($email)
{
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address (e.g. you@example.com).';
    }
    return true;
}

function aapai_validate_phone($phone)
{
    $phone = preg_replace('/\s+/', '', trim($phone));
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        return 'Phone number must be exactly 10 digits.';
    }
    return true;
}

function aapai_validate_password($password, $confirm = null)
{
    if (strlen($password) < 6) {
        return 'Password must be at least 6 characters.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must include at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must include at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'Password must include at least one number.';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        return 'Password must include at least one special character (!@#$ etc.).';
    }
    if (preg_match('/(.)\1{2,}/', $password)) {
        return 'Password cannot contain three or more repeated characters in a row.';
    }
    if ($confirm !== null && $password !== $confirm) {
        return 'Password and confirm password do not match.';
    }
    return true;
}

function aapai_redirect_alert($message, $url)
{
    $message = json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
    $url = json_encode($url, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
    echo "<script>alert($message);window.location.href=$url;</script>";
    exit();
}

function aapai_service_media_html($icon, $basePath = '')
{
    $icon = trim((string) $icon);
    if ($icon === '') {
        return '<i class="fa-solid fa-screwdriver-wrench"></i>';
    }

    $isImage = (bool) preg_match('/\.(jpe?g|png|gif|webp)$/i', $icon)
        || strpos($icon, 'uploads/') === 0
        || strpos($icon, 'services/') !== false;

    if ($isImage) {
        if (strpos($icon, 'http') === 0) {
            $src = $icon;
        } elseif (strpos($icon, 'uploads/') === 0) {
            $src = $basePath . $icon;
        } else {
            $src = $basePath . 'uploads/services/' . ltrim($icon, '/');
        }
        return '<img src="' . htmlspecialchars($src) . '" alt="Service" class="service-img">';
    }

    $class = (strpos($icon, 'fa-') !== false)
        ? (strpos($icon, 'fa-solid') !== false || strpos($icon, 'fa-brands') !== false ? $icon : 'fa-solid ' . $icon)
        : 'fa-solid fa-' . $icon;

    return '<i class="' . htmlspecialchars($class) . '"></i>';
}
