<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $leave_balance_id = Input::int($_POST['leaveBalanceId']);
    $new_balance = (double) $_POST['newBalance'];

    if ($new_balance < 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'New balance cannot be negative'], JSON_PRETTY_PRINT);
        exit();
    }

    // Update the balance in the database
    $stmt = $link->prepare("UPDATE accounting_period_leave_balances SET balancebf = ? WHERE leave_balance_id = ?");
    $stmt->bind_param("di", $new_balance, $leave_balance_id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Leave balance updated successfully!'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error encountered while updating the leave balance'], JSON_PRETTY_PRINT);
        exit();
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method or user not logged in'], JSON_PRETTY_PRINT);
    exit();
}