<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    // : extract variables
    $period_id = $_POST['period_id'] ?? '';
    $active_period = getCurrentAccountPeriod($link);
    $current_period = $active_period['period_id'] ?? NULL;
    $center_id = $_SESSION['center_id'];
    $skipped_transactions = 0;
    // check if period is active
    if (($period_id != $current_period) || empty(getPayrollPeriodStatus($link, $period_id))) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Sorry, you cannot add or save default transactions at this time'], JSON_PRETTY_PRINT);
        exit();
        // check if default user
    } elseif ($center_id == 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Sorry, the default user can not add or save default transactions'], JSON_PRETTY_PRINT);
        exit();
    } else {
        if ($period_id) {
            //   delete the transactions and resave them
            $sql = "DELETE FROM default_transactions WHERE center_id = {$_SESSION['center_id']} AND period_id = ?";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("i", $period_id);
            if ($stmt->execute()) {
                if (isset($_POST['code_id']) && count($_POST['code_id']) > 0) {
                    $smt = $link->prepare("INSERT INTO default_transactions (code_id, period_id, center_id, transaction_effect, employee_amount, employer_amount, hours_worked, transaction_currency) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    for ($i = 0; $i < count($_POST['code_id']); $i++) {
                        $code_id = $_POST['code_id'][$i];
                        $employee_amount = (float)$_POST['employee_amount'][$i];
                        $employer_amount = (float)$_POST['employer_amount'][$i] ?? NULL;
                        $hours_worked = (float)$_POST['hours_worked'][$i] ?? NULL;
                        $transaction_effect =  $_POST['transaction_effect'][$i];
                        $transaction_currency =  $_POST['transaction_currency'][$i];
                        // : check if transaction exits
                        $existing_transactions = checkTransactionExitsForDefaults($link, $code_id, $transaction_currency, $period_id);
                        if (count($existing_transactions) == 0) {
                            $smt->bind_param("iiisssss", $code_id, $period_id, $center_id, $transaction_effect, $employee_amount, $employer_amount, $hours_worked, $transaction_currency);
                            $smt->execute();
                        } else {
                            $skipped_transactions++;
                        }
                    }
                    $smt->close();
                    http_response_code(200);
                    echo json_encode(['success' => true, 'message' => 'Transactions added successfully, will be applied to all employees, skipped transactions count: ' . $skipped_transactions], JSON_PRETTY_PRINT);
                    exit();
                } else {
                    http_response_code(200);
                    echo json_encode(['success' => false, 'message' => 'Nothing to save here?!'], JSON_PRETTY_PRINT);
                    exit();
                }
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Payroll period not found'], JSON_PRETTY_PRINT);
                exit();
            }
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Payroll period not found'], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
