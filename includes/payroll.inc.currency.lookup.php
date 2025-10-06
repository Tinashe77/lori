<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $payroll_id = base64_decode($_POST['payroll_id']);
    $currency = $_POST['currency'];
    // 
    $sql = "SELECT * FROM payroll WHERE payroll_id = $payroll_id;";
    $result = mysqli_query($link, $sql);
    $payroll = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    if (
        ($currency == 'ZWL' && in_array($payroll['payroll_currency'], ['ZWL', 'USD + ZWL'])) ||
        ($currency == 'USD' && in_array($payroll['payroll_currency'], ['USD', 'USD + ZWL']))
    ) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => array("payroll_id" => base64_encode($payroll_id), "currency" => $currency)], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        $message = 'Selected currencies did not match, selected payroll currency is ' . $payroll['payroll_currency'];
        echo json_encode(['success' => false, 'message' => $message], JSON_PRETTY_PRINT);
        exit();
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request or session expired, please refresh'], JSON_PRETTY_PRINT);
    exit();
}
