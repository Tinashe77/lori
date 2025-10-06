<?php
session_start();
require_once '../layouts/config.php';
include 'functions.inc.php';
header('Content-Type: application/json');

if (isset($_GET['payroll_id']) && isset($_SESSION["lori-loggedin"])) {
    $payroll_id = $_GET['payroll_id'];

    // Get accounting periods for the selected payroll
    $sql = "SELECT pd.*, roll.payroll_name FROM payroll_accounting_periods AS pd INNER JOIN payroll AS roll ON pd.payroll_id = roll.payroll_id WHERE pd.payroll_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $payroll_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    echo json_encode([
        'success' => true,
        'periods' => $periods
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Payroll ID not provided'
    ]);
}