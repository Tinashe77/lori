<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
require_once 'payroll.inc.payslip.new.employee.save.php';
// PERIOD REFRESH
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    // Basic input validation
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['payroll_id']) || !isset($data['period_id']) || !isset($data['period_currency'])) {
        handleErrorResponse('Missing required fields');
    }

    $payroll_id = filter_var($data['payroll_id'], FILTER_VALIDATE_INT);
    $period_id = filter_var($data['period_id'], FILTER_VALIDATE_INT);
    $period_currency = $data['period_currency'];
    $current_account_period = getCurrentAccountPeriod($link);
    $current_period_id = $current_account_period['period_id'];
    $period_status = getPayrollPeriodStatus($link, $period_id);

    mysqli_begin_transaction($link);
    try {
        // Fetch payroll details using prepared statement
        $stmt = $link->prepare("SELECT * FROM payroll WHERE payroll_id = ?");
        $stmt->bind_param("i", $payroll_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $payroll = $result->fetch_assoc();
        $stmt->close();

        $active_state = 1;
        $is_ex = 0;
        $emp_role = 'EMPLOYEE';

        // Period helpers
        $period_stats = currentPeriodVsOverallPeriod($link, $period_id, $payroll_id);
        $current_month_count = count($period_stats['CURRENT']);
        $overall_month_count = count($period_stats['OVERALL']);

        // Validate exchange rate
        $exchange_data = periodExchangeRate($link, $period_id);
        $exchange_rate = $exchange_data['exchange_amount'] ?? 0;
        if ($exchange_rate == 0) {
            throw new Exception('Exchange rate not set for period ' . $period_id);
        }

        // Check splits
        $split_basis = periodCurrencySplitBasis($link, $period_id);
        if (empty($split_basis)) {
            throw new Exception('Currency splitting basis not set for period ' . $period_id);
        }

        $zwl_percentage = $split_basis['zwl_percentage'];
        $usd_percentage = $split_basis['usd_percentage'];
        $zwl_split_rate = $zwl_percentage / 100;
        $usd_split_rate = $usd_percentage / 100;

        // Prepare employee query based on center
        if ($_SESSION['center_id'] == 0) {
            $sql = "SELECT * FROM employees AS emp INNER JOIN payslips AS slip ON emp.employee_id = slip.employee_id WHERE emp.is_active = ? AND emp.is_ex = ? AND emp.emp_role = ? AND slip.period_id = ? AND emp.joining_date <= CURDATE()";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("sisi", $active_state, $is_ex, $emp_role, $period_id);
        } else {
            $sql = "SELECT * FROM employees AS emp INNER JOIN payslips AS slip ON emp.employee_id = slip.employee_id WHERE emp.center_id = ? AND emp.is_active = ? AND emp.is_ex = ? AND emp.emp_role = ? AND slip.period_id = ? AND emp.joining_date <= CURDATE()";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("isisi", $_SESSION['center_id'], $active_state, $is_ex, $emp_role, $period_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {

            $employee_id = $row['employee_id'];
            $payslip_id = $row['payslip_id'];

            // update basic salaries from custom transactions
            $is_custom_zwl = updateBasicCustomTransactions($link, $payslip_id, $period_id, $exchange_rate, 'ZWL');
            $is_custom_usd = updateBasicCustomTransactions($link, $payslip_id, $period_id, $exchange_rate, 'USD');

            // temp hours
            $basic_temp_hours = $row['temp_worked_hours'];

            if ($is_custom_zwl == true || $is_custom_usd == true) {
                // refresh salaries
                $refreshSalary = fetchEmployeeSalaries($employee_id);
                // 
                $row['basic_salary'] = $refreshSalary['basic_salary'];
                $row['basic_salary_usd'] = $refreshSalary['basic_salary_usd'];
                $basic_temp_hours = $refreshSalary['temp_worked_hours'];

            }
            // Get basic salary data
            $basicZWLData = fetchBasicTransactions($link, $payslip_id, 'ZWL') ?? [];
            $basicUSDData = fetchBasicTransactions($link, $payslip_id, 'USD') ?? [];

            // Determine basic salaries based on period
            if ($current_period_id != $period_id) {
                // Use historical basic salaries for past periods
                $basic_salary = empty($basicZWLData) ? $row['basic_salary'] : $basicZWLData[0]['employee_amount'];
                $basic_salary_usd = empty($basicUSDData) ? $row['basic_salary_usd'] : $basicUSDData[0]['employee_amount'];
            } else {
                // Use master file basic salaries for current period
                $basic_salary = $row['basic_salary'];
                $basic_salary_usd = $row['basic_salary_usd'];
            }
            // establish the USD basis amount
            $usd_basis = $basic_salary_usd != 0 ? $basic_salary_usd : ($basic_salary / $exchange_rate);

            if ($period_currency == 'ZWL') {
                // ZWL only: Convert USD basis to ZWL
                $basic_salary = $usd_basis * $exchange_rate;
                $basic_salary_usd = 0;
            } elseif ($period_currency == 'USD') {
                // USD only: Use USD basis directly
                $basic_salary_usd = $usd_basis;
                $basic_salary = 0;
            } else {
                // Multi-currency: Split the USD basis amount according to percentages
                $basic_salary_usd = $usd_basis * $usd_split_rate;
                $basic_salary = ($usd_basis * $zwl_split_rate) * $exchange_rate;
            }

            // Validate final amounts
            if ($basic_salary < 0 || $basic_salary_usd < 0) {
                throw new Exception("Invalid salary conversion result. ZWL: {$basic_salary}, USD: {$basic_salary_usd}");
            }
            // Initialize earnings amounts
            $earnings_amount_usd = 0;
            $earnings_amount_zwl = 0;

            // Calculate tax credits
            $tax_credits_usd = taxCreditsAmount($row['is_blind'], $row['is_disabled'], date('Y-m-d'), $row['dob'], 'USD');
            $tax_credits_zwl = taxCreditsAmount($row['is_blind'], $row['is_disabled'], date('Y-m-d'), $row['dob'], 'ZWL');

            // refresh NEC transactions
            $currencies = [
                'ZWL' => ['salary' => $basic_salary],
                'USD' => ['salary' => $basic_salary_usd]
            ];

            if ($period_currency == 'ZWL' || $period_currency == 'USD') {
                if ($currencies[$period_currency]['salary'] > 0) {
                    // referesh NEC transactions
                    refreshNECTransactions($link, $payslip_id, $employee_id, $currencies[$period_currency]['salary'], $period_currency, $exchange_rate);
                    // referesh custom transactions
                    refreshCustomTransactions($link, $payslip_id, $employee_id, $currencies[$period_currency]['salary'], $period_currency, $exchange_rate, $period_id);
                }
            } else {
                foreach ($currencies as $currency => $data) {
                    if ($data['salary'] > 0) {
                        // refresh NEC transactions
                        refreshNECTransactions($link, $payslip_id, $employee_id, $data['salary'], $currency, $exchange_rate);
                        // refresh custom transactions
                        refreshCustomTransactions($link, $payslip_id, $employee_id, $data['salary'], $currency, $exchange_rate, $period_id);
                    }
                }
            }
            // Fetch and process old transactions
            $old_transactions = fetchOldTransactions($link, $payslip_id);
            $current_medical_credits_usd = getMedicalTaxCreditAmountFromTransactions($old_transactions, 'USD');
            $current_medical_credits_zwl = getMedicalTaxCreditAmountFromTransactions($old_transactions, 'ZWL');

            // Delete existing payslip transactions
            $stmt_delete = $link->prepare("DELETE FROM payslip_transactions WHERE payslip_id = ?");
            $stmt_delete->bind_param("i", $payslip_id);

            if ($stmt_delete->execute()) {
                // Process earnings from old transactions
                $earningsData = oldTransactionsEarnings($old_transactions);
                $earnings_amount_usd = $earningsData['EARNING_USD_TOTAL'];
                $earnings_amount_zwl = $earningsData['EARNING_ZWL_TOTAL'];
                // Calculate taxable amounts
                // ZWL
                $total_zwl_earnings = ($basic_salary + $earnings_amount_zwl + default_earnings_totals($link, $period_id)["ZWL"]);
                $nssa_amount_zwl = noNSSAForEmployee($row) ? 0 : calculateNssaAmount($basic_salary, 'ZWL', $exchange_rate);
                $nec_amount_zwl = getNECAmountFromTransactions($old_transactions, 'ZWL');
                $total_zwl_deductions = $nssa_amount_zwl + $nec_amount_zwl;
                $current_taxable_zwl_amount = $total_zwl_earnings - $total_zwl_deductions;
                // USD
                $total_usd_earnings = ($basic_salary_usd + $earnings_amount_usd + default_earnings_totals($link, $period_id)["USD"]);
                $nssa_amount_usd = noNSSAForEmployee($row) ? 0 : calculateNssaAmount($basic_salary_usd, 'USD', $exchange_rate);
                $nec_amount_usd = getNECAmountFromTransactions($old_transactions, 'USD');
                $total_usd_deductions = $nssa_amount_usd + $nec_amount_usd;
                $current_taxable_usd_amount = $total_usd_earnings - $total_usd_deductions;

                // tax credits
                $tax_credits_usd += $current_medical_credits_usd;
                $tax_credits_zwl += $current_medical_credits_zwl;

                // : use PAYE method
                $tax_due_zwl = payee_calculator($link, 'tax_bands_monthly_zwl', $current_taxable_zwl_amount, $tax_credits_zwl);
                $tax_due_usd = payee_calculator($link, 'tax_bands_monthly_usd', $current_taxable_usd_amount, $tax_credits_usd);

                //  : save  transactions only
                saveTransactionsOnly($link, $payslip_id, $period_id, $basic_salary, $basic_salary_usd, $tax_due_usd, $tax_due_zwl, $exchange_rate, $period_currency, $basic_temp_hours);
                // :  re-save old transactions
                reSaveOldTransactions($link, $row, $payslip_id, $old_transactions, $period_id, $period_currency, $basic_salary, $basic_salary_usd, $exchange_rate);

            }

            logPayrollOperation($link, $period_id, 'DEBUG', 'EMPLOYEE_PROCESSED', "Employee ID: {$employee_id}, Method: PAYE");
        }

        // Process new employees and update leave data
        saveNewEmployeeTransactions($link, $payroll_id, $period_id, $exchange_rate, $period_currency, $basic_temp_hours);
        // refresh period data
        recalculate_period_leave_data($link, $period_id);

        // update splits based on period currency
        if ($period_currency == 'ZWL') {
            updateCurrencySplit($link, 100, 0, $period_id);
        } elseif ($period_currency == 'USD') {
            updateCurrencySplit($link, 0, 100, $period_id);
        }

        // update center status:
        savePayrollPeriodStatus($link, $period_id, $period_currency);

        mysqli_commit($link);
        handleSuccessResponse('Payslip period has been recalculated and refreshed successfully');

    } catch (Exception $e) {
        mysqli_rollback($link);
        logPayrollOperation($link, $period_id, 'ERROR', 'REFRESH_FAILED', $e->getMessage());
        handleErrorResponse('Period refresh failed: ' . $e->getMessage());
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($stmt_delete)) {
            $stmt_delete->close();
        }
    }
} else {
    handleErrorResponse('Invalid request or session expired, please refresh');
}
