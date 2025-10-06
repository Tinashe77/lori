<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {
        // validate inpout
        $payslip_id = filter_var($_POST['payslip_id'] ?? '', FILTER_VALIDATE_INT);
        $period_id = filter_var($_POST['period_id'] ?? '', FILTER_VALIDATE_INT);
        $payroll_currency = $_POST['payroll_currency'] ?? '';

        if (!$payslip_id || !$period_id) {
            handleErrorResponse('Invalid payslip or period ID');
        }
        $earnings_amount_usd = 0;
        $earnings_amount_zwl = 0;
        $skipped_transactions = 0;
        
        // ensure code number exits
        for ($i = 0; $i < count($_POST['code_id']); $i++) {
            if (!empty($_POST['code_id'][$i])) {  // Only process if code_id exists and is not empty
                $code = getTransCodeById($link, $_POST['code_id'][$i]);
                $_POST['code_number'][$i] = $code['code_number'];
            } else {
                $_POST['code_number'][$i] = '';  // Set empty value if no code_id
            }
        }

        // Filter data
        $filteredZWLData = filterBasicTransactions($_POST, 'ZWL') ?? [];
        $filteredUSDData = filterBasicTransactions($_POST, 'USD') ?? [];
        $basic_salary = empty($filteredZWLData) ? 0 : (float) $filteredZWLData[0]['employee_amount'];
        $basic_salary_usd = empty($filteredUSDData) ? 0 : (float) $filteredUSDData[0]['employee_amount'];

        // Validate exchange rate
        $exchange_data = periodExchangeRate($link, $period_id);
        $exchange_rate = $exchange_data['exchange_amount'] ?? 0;
        if ($exchange_rate == 0) {
            handleErrorResponse('Please set the exchange rate for the period first.');
        }

        // Validate period status and basic salary
        if (!empty($period_status) && $period_status['is_closed_confirmed'] == 1) {
            handleErrorResponse("Changes are not allowed at this point, the period is closed on this cost center");
        }

        if ($basic_salary == 0 && $basic_salary_usd == 0) {
            // log this case
            logPayrollOperation($link, $period_id, 'BASIC_SALARY', 'ERROR', "Missing basic salary for payslip: $payslip_id");
            handleErrorResponse("Basic salary is missing from the transactions");
        }

        mysqli_begin_transaction($link);

        if ($payslip_id) {

            // Remove existing transactions
            $data = removeBasicTransactions($_POST);
            removeCILLDaysFromBalance($link, $payslip_id, $data);

            $stmt = $link->prepare("DELETE FROM payslip_transactions WHERE payslip_id = ?");
            $stmt->bind_param("i", $payslip_id);

            if (!$stmt->execute()) {
                logPayrollOperation($link, $period_id, 'DELETE_TRANSACTIONS', 'ERROR', "Failed to delete transactions for payslip: $payslip_id. Error: " . mysqli_error($link));
                throw new Exception("Failed to delete existing transactions");
            }
            $stmt->close();

            // Save basic salary transactions
            if ($basic_salary > 0) {
                try {
                    save_nssa_and_basic_payslip_transactions($link, $payslip_id, $basic_salary, 'ZWL', $exchange_rate, $period_id, NULL);
                } catch (Exception $e) {
                    logPayrollOperation($link, $period_id, 'SAVE_BASIC_ZWL', 'ERROR', "Failed to save ZWL basic salary. Error: " . $e->getMessage());
                    throw $e;
                }
            }
            if ($basic_salary_usd > 0) {
                try {
                    save_nssa_and_basic_payslip_transactions($link, $payslip_id, $basic_salary_usd, 'USD', $exchange_rate, $period_id, NULL);
                } catch (Exception $e) {
                    logPayrollOperation($link, $period_id, 'SAVE_BASIC_USD', 'ERROR', "Failed to save USD basic salary. Error: " . $e->getMessage());
                    throw $e;
                }
            }

            // Save earnings and deductions
            if (!empty($_POST)) {
                $earningsStmt = $link->prepare("
                    INSERT INTO payslip_transactions 
                    (payslip_id, code_id, transaction_effect, employee_amount, employer_amount, 
                     hours_worked, days_worked, transaction_currency) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");

                foreach ($data as $dt) {
                    $code_id = filter_var($dt['code_id'] ?? '', FILTER_VALIDATE_INT);
                    if (!$code_id) {
                        logPayrollOperation($link, $period_id, 'VALIDATE_CODE', 'ERROR', "Invalid code_id for payslip: $payslip_id");
                        continue;
                    }

                    $employee_amount = isset($dt['employee_amount']) ? (float) $dt['employee_amount'] : 0;
                    $employer_amount = isset($dt['employer_amount']) ? (float) $dt['employer_amount'] : NULL;
                    $hours_worked = isset($dt['hours_worked']) ? (float) $dt['hours_worked'] : NULL;
                    $days_worked = isset($dt['days_worked']) ? (float) $dt['days_worked'] : NULL;
                    $transaction_effect = in_array($dt['transaction_effect'] ?? '', ['+', '-']) ? $dt['transaction_effect'] : '+';
                    $transaction_currency = in_array($dt['transaction_currency'] ?? '', ['USD', 'ZWL']) ? $dt['transaction_currency'] : 'USD';

                    $existing_transactions = checkTransactionExits($link, $payslip_id, $code_id, $transaction_currency, $period_id);

                    if (empty($existing_transactions)) {
                        if ($transaction_effect == '+') {
                            if ($transaction_currency == 'USD') {
                                $earnings_amount_usd += $employee_amount;
                            } else {
                                $earnings_amount_zwl += $employee_amount;
                            }
                        }

                        $earningsStmt->bind_param(
                            "iissssss",
                            $payslip_id,
                            $code_id,
                            $transaction_effect,
                            $employee_amount,
                            $employer_amount,
                            $hours_worked,
                            $days_worked,
                            $transaction_currency
                        );

                        if (!$earningsStmt->execute()) {
                            logPayrollOperation(
                                $link,
                                $period_id,
                                'SAVE_TRANSACTION',
                                'ERROR',
                                "Failed to save transaction. Code: $code_id, Amount: $employee_amount, Currency: $transaction_currency. Error: " . mysqli_error($link)
                            );
                            throw new Exception("Failed to save transaction for code: " . $code_id);
                        }

                    } else {
                        $skipped_transactions++;
                        logPayrollOperation(
                            $link,
                            $period_id,
                            'SKIP_TRANSACTION',
                            'INFO',
                            "Skipped existing transaction. Code: $code_id, Currency: $transaction_currency"
                        );
                    }
                }
                $earningsStmt->close();
            }

            // Calculate NSSA and PAYE
            $nssa_amount_zwl = calculateNssaAmount($basic_salary, 'ZWL', $exchange_rate);
            $nssa_amount_usd = calculateNssaAmount($basic_salary_usd, 'USD', $exchange_rate);

            $total_earnings_zwl = $basic_salary + $earnings_amount_zwl + default_earnings_totals($link, $period_id)["ZWL"];
            $total_earnings_usd = $basic_salary_usd + $earnings_amount_usd + default_earnings_totals($link, $period_id)["USD"];

            $amount_for_payee_zwl = $total_earnings_zwl - $nssa_amount_zwl;
            $amount_for_payee_usd = $total_earnings_usd - $nssa_amount_usd;

            $payee_amount_zwl = payee_calculator($link, 'tax_bands_monthly_zwl', $amount_for_payee_zwl);
            $payee_amount_usd = payee_calculator($link, 'tax_bands_monthly_usd', $amount_for_payee_usd);

            // Save PAYE and AIDS transactions
            if ($payee_amount_zwl > 0) {
                try {
                    save_payee_and_aids_payslip_transactions($link, $payslip_id, $payee_amount_zwl, 'ZWL');
                } catch (Exception $e) {
                    logPayrollOperation($link, $period_id, 'SAVE_PAYE_ZWL', 'ERROR', "Failed to save ZWL PAYE. Error: " . $e->getMessage());
                    throw $e;
                }
            }
            if ($payee_amount_usd > 0) {
                try {
                    save_payee_and_aids_payslip_transactions($link, $payslip_id, $payee_amount_usd, 'USD');
                } catch (Exception $e) {
                    logPayrollOperation($link, $period_id, 'SAVE_PAYE_USD', 'ERROR', "Failed to save USD PAYE. Error: " . $e->getMessage());
                    throw $e;
                }
            }
            mysqli_commit($link);
            logPayrollOperation($link, $period_id, 'PROCESS_PAYSLIP', 'SUCCESS', "Completed payslip processing for ID: $payslip_id");
            handleSuccessResponse('Payslip saved successfully, skipped transactions count: ' . $skipped_transactions);
        } else {
            logPayrollOperation($link, $period_id, 'VALIDATE_PAYSLIP', 'ERROR', "Payslip not found");
            handleErrorResponse('Payslip not found');
        }
    } catch (Exception $e) {
        mysqli_rollback($link);
        logPayrollOperation($link, $period_id, 'PROCESS_PAYSLIP', 'ERROR', "Processing failed: " . $e->getMessage());
        handleErrorResponse('Error processing payslip: ' . $e->getMessage());
    }
} else {
    logPayrollOperation($link, $period_id ?? 0, 'REQUEST_VALIDATION', 'ERROR', "Invalid request or expired session");
    handleErrorResponse('Invalid request or session expired');
}