<?php

function saveNewEmployeeTransactions($link, $payroll_id, $period_id, $exchange_rate, $period_currency, $basic_temp_hours)
{
    // Log that we're starting to search for new employees
    logPayrollOperation($link, $period_id, 'DEBUG', 'NEW_EMPLOYEE_SEARCH', "Searching for new employees in center {$_SESSION['center_id']} for period {$period_id}");

    // Use prepared statement to prevent SQL injection
    $stmt = $link->prepare("SELECT * FROM employees WHERE employee_id NOT IN (SELECT employee_id FROM payslips WHERE period_id = ?) AND center_id = ? AND is_ex = 0 AND emp_role = 'EMPLOYEE' AND joining_date <= CURDATE()");
    $stmt->bind_param("ii", $period_id, $_SESSION['center_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    // Log how many new employees were found
    $count = mysqli_num_rows($result);
    logPayrollOperation($link, $period_id, 'DEBUG', 'NEW_EMPLOYEE_COUNT', "Found {$count} new employees to process");

    // If no new employees, return early
    if ($count == 0) {
        $stmt->close();
        return;
    }

    // Check splits
    $split_basis = periodCurrencySplitBasis($link, $period_id);
    if (empty($split_basis)) {
        logPayrollOperation($link, $period_id, 'ERROR', 'NEW_EMPLOYEE_PROCESSING', "Currency splitting basis not set for period {$period_id}");
        $stmt->close();
        return;
    }

    $zwl_percentage = $split_basis['zwl_percentage'];
    $usd_percentage = $split_basis['usd_percentage'];
    $zwl_split_rate = $zwl_percentage / 100;
    $usd_split_rate = $usd_percentage / 100;

    // Process each new employee
    while ($employee = mysqli_fetch_assoc($result)) {
        try {
            $employee_id = $employee['employee_id'];
            $basic_salary_original = $employee['basic_salary'];
            $basic_salary_usd_original = $employee['basic_salary_usd'];

            // Get USD basis amount
            $usd_basis = $basic_salary_usd_original != 0 ? $basic_salary_usd_original : ($basic_salary_original / $exchange_rate);

            // Apply currency settings based on period_currency
            if ($period_currency == 'ZWL') {
                $basic_salary = $usd_basis * $exchange_rate;
                $basic_salary_usd = 0;
            } elseif ($period_currency == 'USD') {
                $basic_salary_usd = $usd_basis;
                $basic_salary = 0;
            } else {
                $basic_salary_usd = $usd_basis * $usd_split_rate;
                $basic_salary = ($usd_basis * $zwl_split_rate) * $exchange_rate;
            }

            // Log the salary calculation
            logPayrollOperation($link, $period_id, 'DEBUG', 'NEW_EMPLOYEE_SALARY', "Employee ID: {$employee_id}, ZWL: {$basic_salary}, USD: {$basic_salary_usd}");

            // : tax credits
            $tax_credits_usd = taxCreditsAmount($employee['is_blind'], $employee['is_disabled'], date('Y-m-d'), $employee['dob'], 'USD');
            $tax_credits_zwl = taxCreditsAmount($employee['is_blind'], $employee['is_disabled'], date('Y-m-d'), $employee['dob'], 'ZWL');

            // Initialize medical credits
            $current_medical_credits_usd = 0;
            $current_medical_credits_zwl = 0;

            // nssa amount
            $nssa_amount_zwl = noNSSAForEmployee($employee) ? 0 : calculateNssaAmount($basic_salary, 'ZWL', $exchange_rate);
            $nssa_amount_usd = noNSSAForEmployee($employee) ? 0 : calculateNssaAmount($basic_salary_usd, 'USD', $exchange_rate);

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

            // : save payslips and transactions
            savePayslipAndTransactions($link, $period_id, $employee_id, $basic_salary, $basic_salary_usd, $tax_due_usd, $tax_due_zwl, $exchange_rate, $period_currency, $basic_temp_hours);
           
            // Verify the payslip was saved
            $check_sql = "SELECT COUNT(*) as count FROM payslips WHERE employee_id = $employee_id AND period_id = $period_id";
            $check_result = mysqli_query($link, $check_sql);
            $check_data = mysqli_fetch_assoc($check_result);
            mysqli_free_result($check_result);

            if ($check_data['count'] == 0) {
                logPayrollOperation($link, $period_id, 'ERROR', 'NEW_EMPLOYEE_SAVE_FAILED', "Failed to save payslip for employee ID: {$employee_id}");
            } else {
                logPayrollOperation($link, $period_id, 'SUCCESS', 'NEW_EMPLOYEE_SAVED', "Successfully saved payslip for employee ID: {$employee_id}");
            }

        } catch (Exception $e) {
            logPayrollOperation($link, $period_id, 'ERROR', 'NEW_EMPLOYEE_PROCESSING', "Error processing employee ID: {$employee_id} - " . $e->getMessage());
        }
    }

    $stmt->close();
}

function oldTransactionsEarnings($old_transactions)
{
    $earnings_amount_usd = 0;
    $earnings_amount_zwl = 0;
    // : remove medical credits
    $old_transactions = removeMedicalAidCreditOnPayslip($old_transactions);
    // 
    if (!empty($old_transactions)) {
        foreach ($old_transactions as $trans) {
            $employee_amount = (float) $trans['employee_amount'];
            $transaction_effect = $trans['transaction_effect'];
            $transaction_currency = $trans['transaction_currency'] ?? 'ZWL';
            // : collect earnings
            if ($transaction_effect == '+') {
                if ($transaction_currency == 'USD') {
                    $earnings_amount_usd += $employee_amount;
                } elseif ($transaction_currency == 'ZWL') {
                    $earnings_amount_zwl += $employee_amount;
                }
            }
        }
    }
    $data = array("EARNING_ZWL_TOTAL" => $earnings_amount_zwl, "EARNING_USD_TOTAL" => $earnings_amount_usd);
    return $data;
}

function reSaveOldTransactions($link, $row, $payslip_id, $old_transactions, $period_id, $period_currency, $basic_salary, $basic_salary_usd, $exchange_rate)
{
    try {
        if (empty($old_transactions)) {
            return;
        }

        $employee = getEmployeeByPayslip($link, $payslip_id);

        $averageWorkingDays = $row['average_working_days'] ?? 22;
        $dayWorkingHours = $row['day_working_hours'] ?? 8;

        $earningsStmt = $link->prepare("
            INSERT INTO payslip_transactions (
                payslip_id, code_id, transaction_effect, employee_amount, employer_amount, hours_worked, days_worked, transaction_currency
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($old_transactions as $trans) {
            $code_id = $trans['code_id'];
            $employee_amount = (float) $trans['employee_amount'];
            $employer_amount = (float) $trans['employer_amount'] ?? NULL;
            $hours_worked = (float) $trans['hours_worked'] ?? NULL;
            $days_worked = (float) $trans['days_worked'] ?? NULL;
            $transaction_effect = $trans['transaction_effect'];
            $original_currency = $trans['transaction_currency'] ?? 'ZWL';

            // Determine the transaction currency based on period_currency
            $transaction_currency = $original_currency;
            if ($period_currency !== 'DEFAULT') {
                // Only convert if period_currency is explicitly ZWL or USD
                $transaction_currency = $period_currency;
                $employee_amount = convertCurrency($employee_amount, $original_currency, $period_currency, $exchange_rate);
                if ($employer_amount !== NULL) {
                    $employer_amount = convertCurrency($employer_amount, $original_currency, $period_currency, $exchange_rate);
                }
            }

            $rateOfPay = getRateOfPay($link, $period_id, $transaction_currency, $row, $basic_salary, $basic_salary_usd);

            handleSpecialTransactions($link, $trans, $rateOfPay, $hours_worked, $days_worked, $employee_amount, $employer_amount, $averageWorkingDays, $dayWorkingHours, $employee);

            $employee_amount = round($employee_amount, 2);
            if ($employer_amount !== NULL) {
                $employer_amount = round($employer_amount, 2);
            }

            // Save transaction with the appropriate currency
            $earningsStmt->bind_param(
                "iissssds",
                $payslip_id,
                $code_id,
                $transaction_effect,
                $employee_amount,
                $employer_amount,
                $hours_worked,
                $days_worked,
                $transaction_currency  // Use determined transaction currency instead of period_currency
            );

            if (!$earningsStmt->execute()) {
                throw new Exception("Failed to save transaction: " . $earningsStmt->error);
            }
        }

        $earningsStmt->close();
    } catch (Exception $e) {
        logPayrollOperation($link, $period_id, 'ERROR', 'TRANSACTION_PROCESSING_FAILED', $e->getMessage());
        throw $e;
    }
}

function getRateOfPay($link, $period_id, $period_currency, $row, $basic_salary, $basic_salary_usd)
{
    $currentPeriod = getCurrentAccountPeriod($link)['period_id'] ?? NULL;
    if ($period_id == $currentPeriod) {
        return ($period_currency == 'ZWL')
            ? ($row['basic_salary'] ?? $row['rate_of_pay_zwl'])
            : ($row['basic_salary_usd'] ?? $row['rate_of_pay_usd']);
    } else {
        return ($period_currency == 'ZWL')
            ? $basic_salary
            : $basic_salary_usd;
    }
}

function handleSpecialTransactions($link, $trans, $rateOfPay, $hours_worked, $days_worked, $employee_amount, $employer_amount, $averageWorkingDays, $dayWorkingHours, $employee)
{
    // CILL
    if (strtolower($trans['code_number']) == CILL_CODE) {
        $days_worked = ($days_worked > 0) ? $days_worked : ($hours_worked / $dayWorkingHours);
        $employee_amount = ($days_worked / $averageWorkingDays) * $rateOfPay;
    }

    // Pension
    if ($trans['code_number'] == PENSION_CODE) {
        $employee_amount = (float) PENSION_RATE * $rateOfPay;
        $employer_amount = $employee_amount;
    }

    // Overtime
    $overtimeRate = extractOvertimeRate($trans['code_id'], $link);
    if ($overtimeRate !== null) {
        $time_value = ($days_worked > 0) ? ($days_worked * $dayWorkingHours) : $hours_worked;
        $employee_amount = ($rateOfPay * $overtimeRate * $time_value) / ($averageWorkingDays * $dayWorkingHours);
    }

    // Vehicle Benefit
    if ($trans['code_number'] == VEHICLE_BENEFIT_CODE) {
        $engineCapacity = $employee['vehicle_engine_capacity'] ?? 0;
        $vehicleBenefit = determineEngineCapacityAmount($link, $engineCapacity);
        $employee_amount = $vehicleBenefit;
    }
}



