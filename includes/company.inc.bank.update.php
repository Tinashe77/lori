<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $id = Input::int($_POST['id']);
    $bank_name = Input::str($_POST['bank_name']);
    $account_number = Input::str($_POST['account_number']);
    $account_type = Input::str($_POST['account_type']);
    $account_currency = Input::str($_POST['account_currency']);
    $branch_name = Input::str($_POST['branch_name']);
    $branch_code = Input::str($_POST['branch_code']);
    $is_default = isset($_POST['is_default']) ? '1' : '0';
    // : encrypt bank account
    $account_number = encryptData($account_number, ENCRYPTION_KEY);
    // : Update bank details
    $updateQuery = "UPDATE company_bank_details SET bank_name = ?, account_number = ?, account_type = ?, account_currency = ?, branch_name = ?, branch_code = ?, is_default = ? WHERE bank_id = ?;";
    $stmt = $link->prepare($updateQuery);
    $stmt->bind_param("ssssssss", $bank_name, $account_number, $account_type, $account_currency, $branch_name, $branch_code, $is_default, $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Bank details updated successfully'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occurred while updating the bank details'], JSON_PRETTY_PRINT);
        exit();
    }
}
