<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $period_id = base64_decode($_POST['period_id']);
    $period_status = getPayrollPeriodStatus($link, $period_id);
    $employees = $_POST['employees'] ?? array();
    $transactions = $_POST['transactions'] ?? array();
    // : fetch period payslips
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT * FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE slip.period_id = $period_id;";
    } else {
        $sql = "SELECT * FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE slip.period_id = $period_id AND emp.center_id = {$_SESSION['center_id']};";
    }
    $result = mysqli_query($link, $sql);
    $payslips = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    // :
    if (empty($payslips)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Payslips not found'], JSON_PRETTY_PRINT);
        exit();
    } elseif (empty($period_status)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Can not delete any transactions, accounting period is not found'], JSON_PRETTY_PRINT);
        exit();
    } elseif (!empty($period_status['pay_run_date'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Can not delete any transaction, accounting period is closed'], JSON_PRETTY_PRINT);
        exit();
    } else {
        if (count($employees) > 0 && count($transactions) > 0) {
            $emp_param = 'all';
            if (!in_array('all', $employees)) {
                $emp_param = implode(',', $employees);
            }
            // 
            $new_trans = array();
            if (!in_array('all', $transactions)) {
                for ($i = 0; $i < count($transactions); $i++) {
                    $new_trans[] = explode('-', $transactions[$i]);
                }
            } else {
                $new_trans[] = 'all';
            }
            // if all and all
            if ($emp_param == 'all' && $new_trans[0] == 'all') {
                foreach ($payslips as $slip) {
                    $sql = "DELETE FROM payslip_transactions WHERE payslip_id = ? AND code_id NOT IN (SELECT code_id FROM transaction_codes WHERE code_number = '" . BASIC_SALARY_CODE . "' OR code_number = '" . PAYE_CODE . "' OR code_number = '" . AIDS_CODE . "' OR code_number = '" . NSSA_CODE . "' OR code_number = '" . NET_PAID_CODE . "');";
                    $stmt = $link->prepare($sql);
                    $stmt->bind_param("i", $slip['payslip_id']);
                    $stmt->execute();
                }
            } elseif ($emp_param == 'all' && $new_trans[0] != 'all') {
                // if all and not all
                foreach ($payslips as $slip) {
                    for ($i = 0; $i < count($new_trans); $i++) {
                        $sql = "DELETE FROM payslip_transactions WHERE payslip_id = ? AND code_id = ?;";
                        $stmt = $link->prepare($sql);
                        $stmt->bind_param("ii", $slip['payslip_id'], $new_trans[$i][1]);
                        $stmt->execute();
                    }
                }
            } elseif ($emp_param != 'all' && $new_trans[0] == 'all') {
                // not all and all
                for ($i = 0; $i < count($new_trans); $i++) {
                    $sql = "DELETE FROM payslip_transactions WHERE payslip_id IN (SELECT payslip_id FROM payslips WHERE employee_id IN($emp_param)) AND code_id NOT IN (SELECT code_id FROM transaction_codes WHERE code_number = '" . BASIC_SALARY_CODE . "' OR code_number = '" . PAYE_CODE . "' OR code_number = '" . AIDS_CODE . "' OR code_number = '" . NSSA_CODE . "' OR code_number = '" . NET_PAID_CODE . "');";
                    $stmt = $link->prepare($sql);
                    $stmt->execute();
                }
            } elseif ($emp_param != 'all' && $new_trans[0] != 'all') {
                // if not all and not all
                for ($i = 0; $i < count($new_trans); $i++) {
                    $sql = "DELETE FROM payslip_transactions WHERE payslip_id IN (SELECT payslip_id FROM payslips WHERE employee_id IN($emp_param)) AND code_id = ?;";
                    $stmt = $link->prepare($sql);
                    $stmt->bind_param("i", $new_trans[$i][1]);
                    $stmt->execute();
                }
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Hmmmm, can not determine what to do remove at this point, try again sometime.'], JSON_PRETTY_PRINT);
                exit();
            }
            // : check errors
            if (!mysqli_error($link)) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Your request has been executed, transactions have been deleted'], JSON_PRETTY_PRINT);
                exit();
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Please select at lease one employee and at least one transaction'], JSON_PRETTY_PRINT);
                exit();
            }
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please select at lease one employee and at least one transaction'], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
