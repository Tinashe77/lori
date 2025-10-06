<?php
session_start();
require_once '../layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION["lori-loggedin"])) {
    $sql = "SELECT * FROM payroll ORDER BY payroll_id DESC LIMIT 1;";
    $result = mysqli_query($link, $sql);
    $payroll = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => $payroll['payroll_currency']], JSON_PRETTY_PRINT);
    exit();
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Error accessing resource'], JSON_PRETTY_PRINT);
    exit();
}
