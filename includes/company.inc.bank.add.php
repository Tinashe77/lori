<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $company_id = Input::int($_POST['company_id']);
    $bank_name = Input::str($_POST['bank_name']);
    $account_number = Input::str($_POST['account_number']);
    $account_type = Input::str($_POST['account_type']);
    $account_currency = Input::str($_POST['account_currency']);
    $branch_name = Input::str($_POST['branch_name']);
    $branch_code = Input::str($_POST['branch_code']);
    $is_default = isset($_POST['is_default']) ? '1' : '0';
    // : encrypt bank account
    $account_number = encryptData($account_number, ENCRYPTION_KEY);

    if (!isset($company_id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please add your company details first, then come here'], JSON_PRETTY_PRINT);
        exit();
    } else {
        $stmt = $link->prepare("INSERT INTO company_bank_details (bank_name, account_number, account_type, account_currency, branch_name, branch_code, company_id, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?);");
        $stmt->bind_param("ssssssss", $bank_name, $account_number, $account_type, $account_currency, $branch_name, $branch_code, $company_id, $is_default);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Company bank details saved successfully'], JSON_PRETTY_PRINT);
            exit();
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error occurred while saving the bank details'], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
