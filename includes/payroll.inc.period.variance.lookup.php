<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {

    $payroll_id = $_POST['payroll_id'];
    $month_name = $_POST['period'] ?? '';

    // payroll
    $sql = "SELECT * FROM payroll WHERE payroll_id = $payroll_id;";
    $result = mysqli_query($link, $sql);
    $payroll = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    if ($_SESSION['center_id'] == 0) {
        $sql = "WITH current_period AS (SELECT pd.*, ps.status_id, ps.center_id, ps.is_closed_confirmed, ps.pay_run_date, ps.period_run_date FROM payroll_accounting_periods AS pd INNER JOIN center_period_status AS ps ON pd.period_id = ps.period_id WHERE pd.payroll_id = $payroll_id AND pd.month_name = '$month_name' ORDER BY ps.status_id DESC LIMIT 1 ) SELECT cp.*, CASE WHEN prev.period_id IS NOT NULL THEN 'Yes' ELSE 'No' END AS previous_period_exists FROM current_period cp LEFT JOIN payroll_accounting_periods prev ON prev.payroll_id = cp.payroll_id AND prev.period_id < cp.period_id ORDER BY prev.period_id DESC LIMIT 1;";
    } else {
        $sql = "WITH current_period AS (SELECT pd.*, ps.status_id, ps.center_id, ps.is_closed_confirmed, ps.pay_run_date, ps.period_run_date FROM payroll_accounting_periods AS pd INNER JOIN center_period_status AS ps ON pd.period_id = ps.period_id WHERE pd.payroll_id = $payroll_id AND pd.month_name = '$month_name' AND ps.center_id = {$_SESSION['center_id']}) SELECT cp.*, CASE WHEN prev.period_id IS NOT NULL THEN 'Yes' ELSE 'No' END AS previous_period_exists FROM current_period cp LEFT JOIN payroll_accounting_periods prev ON prev.payroll_id = cp.payroll_id AND prev.period_id < cp.period_id WHERE cp.center_id = {$_SESSION['center_id']};";
    }
    $result = mysqli_query($link, $sql);
    $period = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    // validate
    if (!$period) {
        handleErrorResponse("Sorry, no payslips found for the requested period");
    } elseif ($period['previous_period_exists'] == 'No') {
        handleErrorResponse("Sorry, no previous period found for the requested period, choose next period");
    } else {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => array("payroll_id" => base64_encode($payroll_id), "period_id" => base64_encode($period['period_id']))], JSON_PRETTY_PRINT);
        exit();
    }
}
