<?php
session_start();
require_once '../layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION["lori-loggedin"])) {
    $sql = "SELECT * FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end";
    $result = mysqli_query($link, $sql);
    $current_active_period = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => $current_active_period['period_id']], JSON_PRETTY_PRINT);
    exit();
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Error accessing resource'], JSON_PRETTY_PRINT);
    exit();
}
