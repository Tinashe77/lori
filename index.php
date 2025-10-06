<?php
session_start();

// Ensure user is authenticated
if (!isset($_SESSION["lori-loggedin"]) || $_SESSION["lori-loggedin"] !== true || !isset($_SESSION["lori-role"])) {
    header("Location: auth-login.php");
    exit;
}

// Generate a nonce for inline styles
$styleNonce = bin2hex(random_bytes(16));

// Add security headers with the nonce for style-src
header("X-Frame-Options: SAMEORIGIN");
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'nonce-$styleNonce';");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");

// Output HTML with nonce applied to the style tag
echo '<!DOCTYPE html>
<html>
<head>
    <style nonce="' . $styleNonce . '">
        html { background-color: #28166F; }
    </style>
</head>
<body>';

// Determine the hostname and redirect based on its value
$hostname = $_SERVER['HTTP_HOST'];
if ($hostname === 'localhost' || $hostname === '127.0.0.1') {
    header("Location: http://localhost/lorimak-hr/dashboard.php");
    exit;
} elseif ($hostname === 'lsss.lorimakpayport.com') {
    header("Location: https://lsss.lorimakpayport.com/dashboard.php");
    exit;
} elseif ($hostname === 'sysmac.lorimakpayport.com') {
    header("Location: https://sysmac.lorimakpayport.com/dashboard.php");
    exit;
} elseif ($hostname === 'nakiso.lorimakpayport.com') {
    header("Location: https://nakiso.lorimakpayport.com/dashboard.php");
    exit;
} elseif ($hostname === 'clary.lorimakpayport.com') {
    header("Location: https://clary.lorimakpayport.com/dashboard.php");
    exit;
} elseif ($hostname === 'gmb.lorimakpayport.com') {
    header("Location: https://gmb.lorimakpayport.com/dashboard.php");
    exit;
} elseif ($hostname === 'stanbic.lorimakpayport.com') {
    header("Location: https://stanbic.lorimakpayport.com/dashboard.php");
    exit;
} elseif ($hostname === 'sandvik.lorimakpayport.com') {
    header("Location: https://sandvik.lorimakpayport.com/dashboard.php");
    exit;
} elseif ($hostname === 'nhaka.lorimakpayport.com') {
    header("Location: https://nhaka.lorimakpayport.com/dashboard.php");
    exit;
} else {
    header("Location: https://lorimakpayport.com/dashboard.php");
    exit;
}