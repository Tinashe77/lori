<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {

    $payroll_id = base64_decode($_POST['payroll_id']);
    $currency = $_POST['currency'] ?? '';
    // 2024 - 01 - 01_2024 - 03 - 31
    $period_arr = explode('_', $_POST['period'] ?? '');
    $period_start = $period_arr[0];
    $period_end = $period_arr[1];
    // 
    // payroll
    $sql = "SELECT * FROM payroll WHERE payroll_id = $payroll_id;";
    $result = mysqli_query($link, $sql);
    $payroll = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    // period
    $sql = "SELECT * FROM payroll_accounting_periods WHERE period_start >= '$period_start' AND period_end <= '$period_end' AND payroll_id = $payroll_id;";
    $result = mysqli_query($link, $sql);
    $periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    // validate
    if (!$periods) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Sorry, no data found for the selected quarter'], JSON_PRETTY_PRINT);
        exit();
    } else {
        if (
            ($currency == 'ZWL' && in_array($payroll['payroll_currency'], ['ZWL', 'USD + ZWL'])) ||
            ($currency == 'USD' && in_array($payroll['payroll_currency'], ['USD', 'USD + ZWL']))
        ) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => array("payroll_id" => base64_encode($payroll_id), "period_start" => base64_encode($period_start), "period_end"=>base64_encode($period_end), "currency" => $currency)], JSON_PRETTY_PRINT);
            exit();
        } else {
            http_response_code(400);
            $message = 'Selected currencies did not match, selected payroll currency is ' . $payroll['payroll_currency'];
            echo json_encode(['success' => false, 'message' => $message], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
