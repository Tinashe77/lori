<?php
session_start();
require_once '../layouts/config.php';
require_once 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    $errors = array();
    $current_period = getCurrentAccountPeriod($link)['period_id'] ?? NULL;
    $data = json_decode(file_get_contents('php://input'), true);

    if (count($data) > 0) {
        foreach ($data as $index => $k) {
            $payslip_id = $k['payslip_id'];
            $employee_id = $k['employee_id'];
            $code_id = $k['code_id'];
            $currency = $k['currency'];
            $period_id = $k['period_id'];
            $employee_amount = $k['employee_amount'] ?? 0;
            $employer_amount = ($k['employer_amount'] === "") ? null : (float) $k['employer_amount'];
            ;
            $hours = $k['hours'] ?? 0;
            $days = $k['days'] ?? 0;

            $basic_zwl = getPayslipBasicSalaries($link, $payslip_id, 'ZWL');
            $basic_usd = getPayslipBasicSalaries($link, $payslip_id, 'USD');

            // exchange rate
            $exchange_data = periodExchangeRate($link, $period_id);
            $exchange_rate = $exchange_data['exchange_amount'] ?? 0;

            $delete_transaction = deleteExistingTransaction($link, $payslip_id, $code_id, $currency);

            if (!$delete_transaction) {
                $errors[] = "Failed to update transaction for employee ID: $employee_id";
                continue;
            }

            $employee = getEmployeeByIdOnCenter($link, $employee_id);
            if (empty($employee)) {
                $errors[] = "Employee not found: " . shortenToInitials(CENTER_NAME) . str_pad($employee_id, 4, '0', STR_PAD_LEFT);
                continue;
            }

            $codes = getTransCodeById($link, $code_id);
            if (empty($codes)) {
                $errors[] = "Transaction code not found id - #$code_id";
                continue;
            }

            $rateOfPay = ($period_id == $current_period)
                ? (($currency == 'ZWL') ? ($employee['basic_salary'] ?? $employee['rate_of_pay_zwl']) : ($employee['basic_salary_usd'] ?? $employee['rate_of_pay_usd']))
                : (($currency == 'ZWL') ? ($employee['basic_salary'] ?? $basic_zwl) : ($employee['basic_salary_usd'] ?? $basic_usd));

            $average_working_days = $employee['average_working_days'] ?? 22;
            $day_working_hours = $employee['day_working_hours'] ?? 8;

            $transaction_effect = ($codes['code_category'] == 'Earning') ? '+' : '-';
            $code_name = strtolower($codes['code_name']);

            if (strpos($code_name, 'overtime') !== false) {
                $overtimeRate = extractOvertimeRate($code_id, $link);
                if ($overtimeRate !== null) {
                    $employee_amount = ($rateOfPay * $overtimeRate * $hours) / ($average_working_days * $day_working_hours);
                }
            } elseif ($code_name == 'cill') {
                $days_worked = ((float) $days > 0) ? (float) $days : ((float) $hours / (float) $day_working_hours);
                $employee_amount = ($days_worked / $average_working_days) * $rateOfPay;
                removeCILLDaysFromBalanceByImport($link, $payslip_id, ['days_worked' => $days_worked, 'hours_worked' => $hours]);
            } elseif ($code_name == 'pension' || $code_name == 'pension @5%') {
                $employee_amount = (float) PENSION_RATE * $rateOfPay;
                $employer_amount = (float) PENSION_RATE * $rateOfPay; // Assuming employer matches employee contribution
            } elseif ($code_name == 'vehicle benefit' || $codes['code_number'] == '057') {
                $engine_capacity = $employee['vehicle_engine_capacity'] ?? 0;
                $vehicleBenefit = determineEngineCapacityAmount($link, $engine_capacity);
                $employee_amount = $currency == 'USD' ? $vehicleBenefit : ($vehicleBenefit * $exchange_rate);
            }

            $is_saved = savePayslipTransactionsViaImport($link, $payslip_id, $code_id, $transaction_effect, $hours, $days, $currency, $employee_amount, $employer_amount);
            if (!$is_saved) {
                $errors[] = "Failed to save transactions for employee ID: $employee_id";
            }
        }
    } else {
        $errors[] = "Error reading data from the file";
    }

    echo json_encode(['errors' => $errors]);
}

function removeCILLDaysFromBalanceByImport($link, $payslip_id, $data)
{
    $cill_id = getCILLCodeId($link);
    $employee = getEmployeeFromPayslip($link, $payslip_id);
    if (!$employee)
        return;

    $employee_id = $employee['employee_id'];
    $period_id = $employee['period_id'];
    $day_working_hours = $employee['day_working_hours'] ?? 8;

    $previous_transaction = getPreviousCILLTransaction($link, $payslip_id, $cill_id);

    $subtractDays = ((float) $data['days_worked'] > 0) ? (float) $data['days_worked'] : ((float) $data['hours_worked'] / (float) $day_working_hours);
    if ($previous_transaction) {
        $existing_days = ($previous_transaction['days_worked'] > 0)
            ? $previous_transaction['days_worked']
            : ($previous_transaction['hours_worked'] / $day_working_hours);
        $subtractDays -= $existing_days;
    }

    updateLeaveBalance($link, $employee_id, $period_id, $subtractDays);
}

function savePayslipTransactionsViaImport($link, $payslip_id, $code_id, $transaction_effect, $hours, $days, $currency, $employee_amount, $employer_amount = null)
{
    $sql = "INSERT INTO payslip_transactions (payslip_id, code_id, transaction_effect, hours_worked, days_worked, transaction_currency, employee_amount, employer_amount) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $link->prepare($sql);
    if (!$stmt) {
        error_log("Prepare error: " . $link->error);
        echo "Prepare error: " . $link->error;
        return false;
    }
    // Bind employer_amount as 's' to allow NULL
    $stmt->bind_param("iisddsds", $payslip_id, $code_id, $transaction_effect, $hours, $days, $currency, $employee_amount, $employer_amount);
    $result = $stmt->execute();
    if (!$result) {
        echo "Execute error: " . $stmt->error;
        error_log("Execute error: " . $stmt->error);
    }
    $stmt->close();
    return $result;
}