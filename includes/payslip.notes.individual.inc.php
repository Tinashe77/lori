<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
// Save the payslip notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    // 
    $payslip_id = $_POST['payslip_id'];
    $payslip_notes = isset($_POST['payslip_notes']) ? Input::str($_POST['payslip_notes']) : null;
    // Prepare the statement
    $stmt = $link->prepare("UPDATE payslips SET payslip_notes =? WHERE payslip_id =?");
    // Bind the parameters
    $stmt->bind_param("si", $payslip_notes, $payslip_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Payslip notes updated successfully'], JSON_PRETTY_PRINT);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occurred while adding payslip notes.'], JSON_PRETTY_PRINT);
    }
    // Close the statement
    $stmt->close();
    exit();
}