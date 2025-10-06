<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {

    $payroll_id = $_POST['payroll_id'];
    $module = $_POST['module'] ?? '';
    $currency = $_POST['currency'];
    $start_date = $_POST["outer-group"][0]["start"];
    $end_date = $_POST["outer-group"][0]["end"];
    // validate start date to start of the month
    $period_start = get_month_first_date($start_date);
    //  validate end date to end of the month
    $period_end = get_month_end_date($end_date);
    // 
    $sql = "SELECT * FROM payroll WHERE payroll_id = $payroll_id;";
    $result = mysqli_query($link, $sql);
    $payroll = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    if ((date('Y', strtotime($payroll['start_date'])) != date('Y', strtotime($period_end))) || (date('Y', strtotime($payroll['start_date'])) != date('Y', strtotime($period_start)))) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error, selected dates out of choosen payroll range, please select different dates'], JSON_PRETTY_PRINT);
        exit();
    } else {
        if (
            ($currency == 'ZWL' && in_array($payroll['payroll_currency'], ['ZWL', 'USD + ZWL'])) ||
            ($currency == 'USD' && in_array($payroll['payroll_currency'], ['USD', 'USD + ZWL']))
        ) {
            // choose all periods
            $sql = "SELECT * FROM payroll_accounting_periods WHERE ('$period_start' BETWEEN period_start AND period_end OR '$period_end' BETWEEN period_start AND period_end OR period_start BETWEEN'$period_start' AND '$period_end' OR period_end BETWEEN'$period_start' AND '$period_end' ) AND payroll_id = $payroll_id;";
            $result = mysqli_query($link, $sql);
            $periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
            mysqli_free_result($result);
            if (count($periods) > 0) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => array("payroll_id" => base64_encode($payroll_id), "module" => $module, "period_start" => base64_encode($period_start), "period_end" => base64_encode($period_end), "currency" => $currency)], JSON_PRETTY_PRINT);
                exit();
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Error fetching the requested period data, please select different dates'], JSON_PRETTY_PRINT);
                exit();
            }
        } else {
            http_response_code(400);
            $message = 'Selected currencies did not match, selected payroll currency is ' . $payroll['payroll_currency'];
            echo json_encode(['success' => false, 'message' => $message], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
