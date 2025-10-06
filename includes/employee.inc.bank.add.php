<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $employee_id = Input::int($_POST['employee_id']);
    $bank_name = Input::str($_POST['bank_name']);
    $account_number = Input::str($_POST['account_number']);
    $account_type = Input::str($_POST['account_type']);
    $account_currency = Input::str($_POST['account_currency']);
    $branch_name = Input::str($_POST['branch_name']);
    $branch_code = Input::str($_POST['branch_code']);
    $incoming_capacity = (int)$_POST['capacity'];
    $is_default = isset($_POST['is_default']) ? '1' : '0';
    // check if account exists with same details
    $max_capacity = 100;
    $capacity = 0;
    $is_saved = false;
    $stmt = $link->prepare("SELECT * FROM employee_bank_detail WHERE employee_id = ? AND account_type =? AND account_currency =?;");
    $stmt->bind_param("iss", $employee_id, $account_type, $account_currency);
    $stmt->execute();
    $result = $stmt->get_result();
    $existing_bank_details = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    // : shoot
    foreach ($existing_bank_details as $detail) {
        $capacity += $detail['capacity'];
    }
    if ($capacity == $max_capacity) {
        // full capacity
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error saving: Bank account already exists with full capacity'], JSON_PRETTY_PRINT);
        exit();
    } elseif ($capacity == 0) {
        // new account, save with incoming capacity
        $is_saved = saveEmployeeBankDetails($link, $bank_name, $account_number, $account_type, $account_currency, $branch_name, $branch_code, $employee_id, $incoming_capacity, $is_default);
    } else {
        // save remaining capacity
        $combined_capacity = $capacity + $incoming_capacity;
        if ($combined_capacity <= $max_capacity) {
            $is_saved = saveEmployeeBankDetails($link, $bank_name, $account_number, $account_type, $account_currency, $branch_name, $branch_code, $employee_id, $incoming_capacity, $is_default);
        } else {
            $remaining_capacity = $max_capacity - $capacity;
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error saving bank details remaining capacity for this account is : ' . $remaining_capacity . '%'], JSON_PRETTY_PRINT);
            exit();
        }
    }
    // check if saved
    if ($is_saved) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Employee bank details saved successfully'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occurred while saving the bank details'], JSON_PRETTY_PRINT);
        exit();
    }
}
