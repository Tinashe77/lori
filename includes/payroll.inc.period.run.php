<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

// PERIOD RUN

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);

    // Basic input validation
    if (!isset($data['payroll_id']) || !isset($data['period_id']) || !isset($data['period_currency'])) {
        handleErrorResponse('Missing required fields');
    }

    $payroll_id = filter_var($data['payroll_id'], FILTER_VALIDATE_INT);
    $period_id = filter_var($data['period_id'], FILTER_VALIDATE_INT);
    $period_currency = $data['period_currency'];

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

    // Check exchange rate
    $exchange_data = periodExchangeRate($link, $period_id);
    $exchange_rate = $exchange_data['exchange_amount'] ?? 0;

    if ($exchange_rate == 0) {
        handleErrorResponse('Exchange rate not set for period ' . $period_id . '. Please set it in UTILITIES --> Exchange Rate');
    }

    // set default currency splits for ZWL and USD
    if ($period_currency == 'ZWL') {
        updateCurrencySplit($link, 100, 0, $period_id);

    } elseif ($period_currency == 'USD') {
        updateCurrencySplit($link, 0, 100, $period_id);

    }

    // Check splits
    $split_basis = periodCurrencySplitBasis($link, $period_id);
    if (empty($split_basis)) {
        handleErrorResponse('Currency splitting basis not set for period ' . $period_id . '. Please set in SETTING UP --> Currency');
    }

    $zwl_percentage = $split_basis['zwl_percentage'];
    $usd_percentage = $split_basis['usd_percentage'];
    $zwl_split_rate = $zwl_percentage / 100;
    $usd_split_rate = $usd_percentage / 100;

    // Initialize basic salary from custom transactions
    intializeBasicSalaryFromCustomTransaction($period_id, $exchange_rate);
    // Check center and get employees
    $sql = $_SESSION['center_id'] == 0
        ? "SELECT * FROM employees WHERE is_active = ? AND is_ex = ? AND emp_role = ? AND joining_date <= CURDATE()"
        : "SELECT * FROM employees WHERE center_id = ? AND is_active = ? AND is_ex = ? AND emp_role = ? AND joining_date <= CURDATE()";

    $stmt = $link->prepare($sql);
    if ($_SESSION['center_id'] == 0) {
        $stmt->bind_param("sss", $active_state, $is_ex, $emp_role);
    } else {
        $stmt->bind_param("isss", $_SESSION['center_id'], $active_state, $is_ex, $emp_role);
    }

    mysqli_begin_transaction($link);
    try {
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $employee_id = $row['employee_id'];
            $basic_salary = $row['basic_salary'];
            $basic_salary_usd = $row['basic_salary_usd'];
            $basic_temp_hours = $row['temp_worked_hours'];
            // defensive programming
            if (!is_numeric($basic_salary) || !is_numeric($basic_salary_usd)) {
                throw new Exception('Invalid salary values for employee ' . $employee_id);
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

            // : tax credits
            $tax_credits_usd = taxCreditsAmount($row['is_blind'], $row['is_disabled'], date('Y-m-d'), $row['dob'], 'USD');
            $tax_credits_zwl = taxCreditsAmount($row['is_blind'], $row['is_disabled'], date('Y-m-d'), $row['dob'], 'ZWL');

            // Initialize medical credits
            $current_medical_credits_usd = 0;
            $current_medical_credits_zwl = 0;

            // nssa amount
            $nssa_amount_zwl = noNSSAForEmployee($row) ? 0 : calculateNssaAmount($basic_salary, 'ZWL', $exchange_rate);
            $nssa_amount_usd = noNSSAForEmployee($row) ? 0 : calculateNssaAmount($basic_salary_usd, 'USD', $exchange_rate);

            // : total earnings
            $total_earnings_zwl = ($basic_salary + default_earnings_totals($link, $period_id)["ZWL"]);
            $total_earnings_usd = ($basic_salary_usd + default_earnings_totals($link, $period_id)["USD"]);

            // : current taxable amounts
            $current_taxable_zwl_amount = $total_earnings_zwl - $nssa_amount_zwl;
            $current_taxable_usd_amount = $total_earnings_usd - $nssa_amount_usd;

            // : add medical credits to tax credits
            $tax_credits_usd += $current_medical_credits_usd;
            $tax_credits_zwl += $current_medical_credits_zwl;

            // : use PAYE method
            $tax_due_zwl = payee_calculator($link, 'tax_bands_monthly_zwl', $current_taxable_zwl_amount, $tax_credits_zwl);
            $tax_due_usd = payee_calculator($link, 'tax_bands_monthly_usd', $current_taxable_usd_amount, $tax_credits_usd);
            //  : save payslips and transactions
            savePayslipAndTransactions($link, $period_id, $employee_id, $basic_salary, $basic_salary_usd, $tax_due_usd, $tax_due_zwl, $exchange_rate, $period_currency, $basic_temp_hours);
            //  : log save attempts for debug purposes
            logPayrollOperation(
                $link,
                $period_id,
                'DEBUG',
                'SAVE_ATTEMPT',
                "Employee ID: {$employee_id}, Method: PAYE"
            );
        }

        // Save leave and period data
        recalculate_period_leave_data($link, $period_id);
        savePayrollPeriodStatus($link, $period_id, $period_currency);

        mysqli_commit($link);
        handleSuccessResponse('Payroll period run successfully');

    } catch (Exception $e) {
        mysqli_rollback($link);
        logPayrollOperation($link, $period_id, 'SAVE_PAYSLIP', 'ERROR', $e->getMessage());
        handleErrorResponse('Payroll processing failed: ' . $e->getMessage());
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
    }
} else {
    handleErrorResponse('Invalid request or session expired, please refresh');
}
