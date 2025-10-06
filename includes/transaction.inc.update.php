<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $code_id = $_POST['code_id'];
    $code_category = Input::str($_POST['code_category']);
    $code_name = Input::str($_POST['code_name']);
    $code_amount =  $_POST['code_amount'];
    $minimum_threshold =  $_POST['minimum_threshold'];
    $maximum_threshold =  $_POST['maximum_threshold'];
    $code_percentage =  $_POST['code_percentage'];
    $is_benefit =  isset($_POST['is_benefit']) ? ($code_category == 'Earning' ? 1 : 0) : 0;
    // Check if the new code name exists in the data
    $checkQuery = "SELECT COUNT(*) as count FROM transaction_codes WHERE code_name = ? AND code_id != ?";
    $checkStmt = $link->prepare($checkQuery);
    $checkStmt->bind_param("si", $code_name, $code_id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $row = $checkResult->fetch_assoc();
    $codeNameCount = $row['count'];

    if ($codeNameCount === 0 || $code_name === getCurrentCodeName($code_id, $link)) {
        // If the new code name does not exist in the data or if it remains unchanged, proceed with the update
        // Update dept details
        $updateQuery = "UPDATE transaction_codes SET code_category = ?, code_name = ?, is_benefit = ?, code_amount = ?, minimum_threshold = ?, maximum_threshold = ?, code_percentage = ? WHERE code_id = ?";
        $stmt = $link->prepare($updateQuery);
        $stmt->bind_param("ssiddddi", $code_category, $code_name, $is_benefit, $code_amount, $minimum_threshold, $maximum_threshold, $code_percentage, $code_id);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Transaction code updated successfully'], JSON_PRETTY_PRINT);
            exit();
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error occurred while updating the transaction code'], JSON_PRETTY_PRINT);
            exit();
        }
    } else {
        // If the new code name already exists, return an error
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'The provided transaction code name already exists'], JSON_PRETTY_PRINT);
        exit();
    }
}
