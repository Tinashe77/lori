<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $payroll_id = $data['payroll_id'];
    $period_id = $data['period_id'];
    $is_closed_confirmed = 1;
    // 
    $accounting_period = getAccountingPeriodById($link, $period_id);
    $current_period = getCurrentAccountPeriod($link);
    // 
    $pay_run_date = date('Y-m-d H:i:s');
    if ($accounting_period['period_id'] != $current_period['period_id']) {
        $pay_run_date = date('Y-m-d H:i:s', strtotime($accounting_period['period_end'] . ' ' . date('H:i:s')));
    }
    // : update center_period_status
    $stmt = $link->prepare("UPDATE center_period_status SET pay_run_date =?, is_closed_confirmed =? WHERE center_id =? AND period_id =?");
    $stmt->bind_param("siii", $pay_run_date, $is_closed_confirmed, $_SESSION['center_id'], $period_id);
    if ($stmt->execute()) {
        // : send payslips here
        // TODO: send encrypted payslips here
        http_response_code(200);
        echo json_encode(['success' => true, "message" => "The period has been successfully closed!"], JSON_PRETTY_PRINT);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, "message" => "Failed to close this period, try again!"], JSON_PRETTY_PRINT);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request or session expired, please refresh'], JSON_PRETTY_PRINT);
    exit();
}
