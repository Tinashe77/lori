<?php
session_start();
require_once '../layouts/config.php';
require_once 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    $errors = array();
    $data = json_decode(file_get_contents('php://input'), true);

    try {
        if (empty($data)) {
            throw new Exception("No data provided");
        }

        $period_id = $data[0]['period_id'] ?? null;
        if (!$period_id) {
            throw new Exception("Invalid period ID");
        }

        // Get period details
        $period_status = getPayrollPeriodStatus($link, $period_id);
        if (!$period_status) {
            throw new Exception("Invalid payroll period");
        }

        $current_period_id = $period_status['period_id'];
        $period_currency = $period_status['period_currency'];

        // Get exchange rate
        $exchange_data = periodExchangeRate($link, $period_id);
        if (!$exchange_data || !isset($exchange_data['exchange_amount'])) {
            throw new Exception("Exchange rate not configured");
        }
        $exchange_rate = $exchange_data['exchange_amount'];

        // Start transaction
        mysqli_begin_transaction($link);

        foreach ($data as $k) {
            $employee_id = $k['employee_id'] ?? null;
            if (!$employee_id) {
                throw new Exception("Invalid employee ID");
            }

            $basic_salary = floatval($k['basic_salary'] ?? 0);        // ZWL
            $basic_salary_usd = floatval($k['basic_salary_usd'] ?? 0); // USD
            $rate_of_pay_zwl = floatval($k['rate_of_pay_zwl'] ?? $basic_salary);
            $rate_of_pay_usd = floatval($k['rate_of_pay_usd'] ?? $basic_salary_usd);
            $temp_hours_worked = floatval($k['hours_worked'] ?? 0);

            if ($period_id == $current_period_id) {
                // Update master file for current period
                if (!updateEmployeeSalaries($link, $employee_id, $basic_salary, $rate_of_pay_zwl, $basic_salary_usd, $rate_of_pay_usd, $temp_hours_worked)) {
                    throw new Exception("Failed to update employee salaries for ID: $employee_id");
                }
            } else {
                // Process historical periods based on period currency
                switch ($period_currency) {
                    case 'ZWL':
                        // If ZWL is zero, convert from USD
                        $final_salary = $basic_salary == 0 ?
                            ($basic_salary_usd * $exchange_rate) :
                            $basic_salary;

                        if (!updatePastBasicSalaryTransactions($link, $final_salary, 'ZWL', $period_id, $employee_id, $temp_hours_worked)) {
                            throw new Exception("Failed to update ZWL transactions for employee: $employee_id");
                        }
                        break;

                    case 'USD':
                        // If USD is zero, convert from ZWL
                        $final_salary = $basic_salary_usd == 0 ?
                            ($basic_salary / $exchange_rate) :
                            $basic_salary_usd;

                        if (!updatePastBasicSalaryTransactions($link, $final_salary, 'USD', $period_id, $employee_id, $temp_hours_worked)) {
                            throw new Exception("Failed to update USD transactions for employee: $employee_id");
                        }
                        break;

                    default:
                        throw new Exception("Invalid period currency configuration");
                }
            }
        }

        // Commit transaction if everything succeeded
        mysqli_commit($link);
        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($link);

        // Log the error
        logPayrollOperation($link, $period_id, 'ERROR', 'SALARY_IMPORT', $e->getMessage());

        $errors[] = $e->getMessage();
        echo json_encode(['success' => false, 'errors' => $errors]);
    }
} else {
    echo json_encode(['success' => false, 'errors' => ['Invalid request method']]);
}