<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
require_once 'classes/payroll-extras.php';
require_once 'classes/zimdef.php';
require_once 'classes/sl.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $link;
    private $payroll_period;
    private $transactions;
    private $zimdef;
    private $sl;
    private $pay_run_date;
    private $exchange_rate;
    private $period_status;

    public function __construct($link, $payroll_period, $transactions, $zimdef, $sl, $pay_run_date, $exchange_rate, $period_status)
    {
        parent::__construct('L');
        $this->link = $link;
        $this->payroll_period = $payroll_period;
        $this->transactions = $transactions;
        $this->zimdef = $zimdef;
        $this->sl = $sl;
        $this->pay_run_date = $pay_run_date;
        $this->exchange_rate = $exchange_rate;
        $this->period_status = $period_status;
    }


    function HeaderData()
    {
        $payroll_period = $this->payroll_period;
        // : Loop through each payroll
        $i = 0;
        foreach ($payroll_period as $period) {
            $this->CreateHeader($period);
            $this->CreateBody($period);
            if ($i < (count($payroll_period))) {
                $this->AddPage();
                $i++;
            }
        }
    }

    function CreateHeader($period)
    {
        $period_id = $period['period_id'];
        $employee_id = $period['employee_id'];
        $leave_data = $this->transactions->period_leave_emp_data($period_id, $employee_id);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(60);
        $this->Image(LOGO, 70, 10, 60, 17);
        $this->Ln(25);
        // Check if the page number is within the range of EMP CODEs
        $this->Cell(60);
        $this->Cell(30, 1, 'EMP CODE: ' . shortenToInitials($period['center_name']) . str_pad($period['employee_id'], 4, '0', STR_PAD_LEFT) . ' ' . ucwords($period['firstname'][0] . ' ' . $period['surname']), 0, 1, 'L');
        $this->Ln(5);

        $this->SetFont('Arial', '', 8);
        $this->Cell(60);
        $this->Cell(30, 1, "DEPT: " . $period['dept_name'], 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(20, 1, "LEAVE DUE:  " . number_format($leave_data['balancecf'] ?? 0, 3), 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(10, 1, "TAKEN: " . number_format($leave_data['days_taken'] ?? 0, 2), 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(10, 1, "GRD: 0 ", 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(60);
        $this->Cell(30, 1, "TITLE: " . $period['position_name'], 0, 0, 'L');
        $this->Cell(30);
        $date_joined = (isset($period['joining_date']) && $period['joining_date'] != '0000-00-00') ? date('d/m/Y', strtotime($period['joining_date'])) : 'Not Available';
        $this->Cell(20, 1, "DATE JOINED:  " . $date_joined, 0, 0, 'L');
        $this->Cell(30);
        $dob = (isset($period['dob']) && $period['dob'] != '0000-00-00') ? date('d/m/Y', strtotime($period['dob'])) : 'Not Available';
        $this->Cell(10, 1, "DOB: " . $dob, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(60);
        $this->Cell(30, 1, "ID: " . $period['nat_id'], 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(20, 1, "PAY RATE: 0.00", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(10, 1, "NSSA: " . $period['nassa_number'] ?? '', 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(60);
        $this->Cell(30, 1, "PAY DATE: " . $this->pay_run_date, 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(20, 1, "ZWG RATE: " . number_format($this->exchange_rate, 2), 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(10, 1, "USD RATE: 0.00", 0, 1, 'L');

        $this->Ln(5);
        $this->Rect(5, 5, 287, 200);
    }

    function CreateBody($period)
    {
        $colWidths = [60, 20, 40, 20, 60, 20, 40, 20];
        $this->SetFillColor(135, 129, 189);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[0], 7, '      EARNINGS', 'TLR', 0, 'L', 1);
        $this->Cell($colWidths[1], 7, 'AMOUNT', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[2], 7, 'DETAIL', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[3], 7, 'CURRENCY', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[4], 7, '      DEDUCTIONS', 'TLR', 0, 'L', 1);
        $this->Cell($colWidths[5], 7, 'AMOUNT', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[6], 7, 'DETAIL', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[7], 7, 'CURRENCY', 'TR', 1, 'C', 1);
        $this->SetFont('Arial', '', 7);
        $earningsArr = [];
        $deductionsArr = [];
        $deductions_zwl_total = 0;
        $deductions_usd_total = 0;
        $earnings_zwl_total = 0;
        $earnings_usd_total = 0;
        $nssa_zwl_amount = 0;
        $nssa_usd_amount = 0;
        $aids_zwl_amount = 0;
        $aids_usd_amount = 0;
        $paye_zwl_amount = 0;
        $paye_usd_amount = 0;
        // : fetch payslip transactions
        $payslip = $this->transactions->get_payslip_transactions($period['payslip_id']);
        $defaults = $this->transactions->get_default_transactions($period['period_id']);
        $payslip = array_merge($payslip, $defaults);
        // : remove medical aid credits
        $payslip = removeMedicalAidCreditOnPayslip($payslip);
        $payslip = removeMedicalAidCreditOnPayslip($payslip);
        // 
        foreach ($payslip as $slip) {
            // : check amount validity only
            if ($slip['employee_amount'] > 0) {
                if ($slip['transaction_effect'] == "+") {
                    // add tp earning array
                    $earningsArr[] = $slip;
                }
                if ($slip['transaction_effect'] == "-") {
                    // add to deduction array
                    $deductionsArr[] = $slip;
                    if ($slip['code_number'] == NSSA_CODE) {
                        if ($slip['transaction_currency'] == 'ZWL') {
                            $nssa_zwl_amount = $slip['employee_amount'];
                        }

                        if ($slip['transaction_currency'] == 'USD') {
                            $nssa_usd_amount = $slip['employee_amount'];
                        }
                    } elseif ($slip['code_number'] == AIDS_CODE) {

                        if ($slip['transaction_currency'] == 'ZWL') {
                            $aids_zwl_amount = $slip['employee_amount'];
                        }
                        if ($slip['transaction_currency'] == 'USD') {
                            $aids_usd_amount = $slip['employee_amount'];
                        }
                    } elseif ($slip['code_number'] == PAYE_CODE) {
                        if ($slip['transaction_currency'] == 'ZWL') {
                            $paye_zwl_amount = $slip['employee_amount'];
                        }
                        if ($slip['transaction_currency'] == 'USD') {
                            $paye_usd_amount = $slip['employee_amount'];
                        }
                    }
                }
            }
        }
        $earningsItemCount = count($earningsArr);
        $deductionsItemCount = count($deductionsArr);
        // Determine the maximum count for both earnings and deductions 
        $maxItemCount = max($earningsItemCount, $deductionsItemCount);

        // Loop through the maximum count
        for ($i = 0; $i < $maxItemCount; $i++) {
            // Print deductions on the right side
            if ($i < $earningsItemCount) {
                $earning = $earningsArr[$i];
                // earnings details column
                $earnings_co = '';
                if ($earning['employer_amount'] > 0) {
                    $earnings_co = '(' . number_format($earning['employer_amount'], 2) . ') Co. Contr.';
                } elseif (isset($earning['hours_worked']) && $earning['hours_worked'] != 0) {
                    $earnings_co = '(' . $earning['hours_worked'] . ') Hours.';
                } elseif (isset($earning['days_worked']) && $earning['days_worked'] != 0) {
                    $earnings_co = '(' . $earning['days_worked'] . ') Days.';
                }
                $this->Cell($colWidths[4], 10, '      ' . str_pad($earning['code_number'], 3, '0', STR_PAD_LEFT) . ' ' . strtoupper($earning['code_name']), 'L', 0, 'L');
                $this->Cell($colWidths[5], 10, number_format($earning['employee_amount'], 2), '', 0, 'L');
                $this->Cell($colWidths[6], 10, $earnings_co, '', 0, 'C');
                $this->Cell($colWidths[7], 10, zwlToZWG($earning['transaction_currency']), 'R', 0, 'C');
                if ($earning['transaction_currency'] == 'ZWL') {
                    $earnings_zwl_total += $earning['employee_amount'];
                } elseif ($earning['transaction_currency'] == 'USD') {
                    $earnings_usd_total += $earning['employee_amount'];
                }
            } else {
                // Print empty cells for invoice items
                $this->Cell($colWidths[0], 10, '', 'L', 0, 'C');
                $this->Cell($colWidths[1], 10, '', '', 0, 'C');
                $this->Cell($colWidths[2], 10, '', '', 0, 'C');
                $this->Cell($colWidths[3], 10, '', 'R', 0, 'C');
            }

            // Print earnings on the left side
            if ($i < $deductionsItemCount) {
                $deduction = $deductionsArr[$i];
                // deductions details column
                $deductions_co = '';
                if ($deduction['employer_amount'] > 0) {
                    $deductions_co = '(' . number_format($deduction['employer_amount'], 2) . ') Co. Contr.';
                } elseif (isset($deduction['hours_worked']) && $deduction['hours_worked'] != 0) {
                    $deductions_co = '(' . $deduction['hours_worked'] . ') Hours.';
                } elseif (isset($deduction['days_worked']) && $deduction['days_worked'] != 0) {
                    $deductions_co = '(' . $deduction['days_worked'] . ') Days.';
                }
                $this->Cell($colWidths[0], 10, '      ' . str_pad($deduction['code_number'], 3, '0', STR_PAD_LEFT) . ' ' . strtoupper($deduction['code_name']), '', 0, 'L');
                $this->Cell($colWidths[1], 10, number_format($deduction['employee_amount'], 2), '', 0, 'L');
                $this->Cell($colWidths[2], 10, $deductions_co, '', 0, 'C');
                $this->Cell($colWidths[3], 10, zwlToZWG($deduction['transaction_currency']), 'R', 0, 'C');
                $this->Ln(6);
                if ($deduction['transaction_currency'] == 'ZWL') {
                    $deductions_zwl_total += $deduction['employee_amount'];
                } elseif ($deduction['transaction_currency'] == 'USD') {
                    $deductions_usd_total += $deduction['employee_amount'];
                }
            } else {
                // Print empty cells for payslip items
                $this->Cell($colWidths[4], 10, '', '', 0, 'C');
                $this->Cell($colWidths[5], 10, '', '', 0, 'C');
                $this->Cell($colWidths[6], 10, '', '', 0, 'C');
                $this->Cell($colWidths[7], 10, '', 'R', 0, 'C');
                $this->Ln(5);
            }
        }
        // : fix periods
        $period_id = $period['period_id'];
        $payroll_id = $period['payroll_id'];
        $employee_id = $period['employee_id'];
        $period_end = $period['period_end'];
        $period_start = ($period_end == NULL) ? NULL : $this->sl->qStartDate($period_end);
        // : ZIMDEF & SL Amounts
        // : Zimdef - ZWL
        $zimdef = $this->zimdef->empZimdefCalculator($period_id, 'ZWL', $employee_id);
        // : check amount validity
        if ($zimdef['zimdef_amount'] > 0) {
            $this->Cell(140, 10, '', 'L', 0, 'L');
            $this->Cell($colWidths[4], 10, '      ' . ZIMDEF_CODE . ' ZIMDEF', 'L', 0, 'L');
            $this->Cell($colWidths[5], 10, '', '', 0, 'L');
            $this->Cell($colWidths[6], 10, '(' . number_format($zimdef['zimdef_amount'], 2, '.', ',') . ') Co. Contr.', '', 0, 'C');
            $this->Cell($colWidths[7], 10, 'ZWG', 'R', 0, 'C');
            $this->Ln(6);
        }

        // : Zimdef - USD 
        $zimdef = $this->zimdef->empZimdefCalculator($period_id, 'USD', $employee_id);
        // : check amount validity
        if ($zimdef['zimdef_amount'] > 0) {
            $this->Cell(140, 10, '', 'L', 0, 'L');
            $this->Cell($colWidths[4], 10, '      ' . ZIMDEF_CODE . ' ZIMDEF', 'L', 0, 'L');
            $this->Cell($colWidths[5], 10, '', '', 0, 'L');
            $this->Cell($colWidths[6], 10, '(' . number_format($zimdef['zimdef_amount'], 2, '.', ',') . ') Co. Contr.', '', 0, 'C');
            $this->Cell($colWidths[7], 10, 'USD', 'R', 0, 'C');
            $this->Ln(6);
        }


        // : Standard Levy - ZWL
        $sl = $this->sl->empSLCalculator($period_start, $period_end, 'ZWL', $employee_id);
        // : check amount validity
        if ($sl['levy_paid'] > 0 && in_array($this->period_status['period_currency'], ['DEFAULT', 'ZWL'])) {
            $current_q = date('M', strtotime($sl['period_start'])) . ' - ' . date('M', strtotime($sl['period_end']));
            $this->Cell(140, 10, '', 'L', 0, 'L');
            $this->Cell($colWidths[4], 10, '      ' . SL_CODE . ' STANDARD LEVY', 'L', 0, 'L');
            $this->Cell($colWidths[5], 10, '', '', 0, 'L');
            $this->Cell($colWidths[6], 10, '(' . number_format($sl['levy_paid'], 2, '.', ',') . ') Co. Contr.', '', 0, 'C');
            $this->Cell($colWidths[7], 10, 'ZWG', 'R', 0, 'C');
            $this->Ln(6);
        }


        // : Standard Levy - USD
        $sl = $this->sl->empSLCalculator($period_start, $period_end, 'USD', $employee_id);
        // : check amount validity
        if ($sl['levy_paid'] > 0 && in_array($this->period_status['period_currency'], ['DEFAULT', 'USD'])) {
            $current_q = date('M', strtotime($sl['period_start'])) . ' - ' . date('M', strtotime($sl['period_end']));
            $this->Cell(140, 10, '', 'L', 0, 'L');
            $this->Cell($colWidths[4], 10, '      ' . SL_CODE . ' STANDARD LEVY', 'L', 0, 'L');
            $this->Cell($colWidths[5], 10, '', '', 0, 'L');
            $this->Cell($colWidths[6], 10, '(' . number_format($sl['levy_paid'], 2, '.', ',') . ') Co. Contr.', '', 0, 'C');
            $this->Cell($colWidths[7], 10, 'USD', 'R', 0, 'C');
            $this->Ln(6);
        }


        $net_pay_usd = $earnings_usd_total - $deductions_usd_total;
        $net_pay_zwl = $earnings_zwl_total - $deductions_zwl_total;

        $this->Cell($colWidths[0], 10, '', 'LB', 0, 'C');
        $this->Cell($colWidths[1], 10, '', 'B', 0, 'C');
        $this->Cell($colWidths[2], 10, '', 'B', 0, 'C');
        $this->Cell($colWidths[3], 10, '', 'RB', 0, 'C');
        $this->Cell($colWidths[4], 10, '', 'B', 0, 'C');
        $this->Cell($colWidths[5], 10, '', 'B', 0, 'C');
        $this->Cell($colWidths[6], 10, '', 'B', 0, 'C');
        $this->Cell($colWidths[7], 10, '', 'RB', 1, 'C');

        $this->SetFont('Arial', 'B', 7);
        $this->Cell(40, 7, 'Total Earnings', 'L', 0, 'C');
        $this->Cell(40, 7, number_format($earnings_zwl_total, 2) . ' (ZWG)', '', 0, 'C', 1);
        $this->Cell(30, 7, '-', '', 0, 'C', 1);
        $this->Cell(30, 7, number_format($earnings_usd_total, 2) . ' (USD)', '', 0, 'C', 1);
        //
        $this->Cell(40, 7, 'Total Deductions', '', 0, 'C');
        $this->Cell(40, 7, number_format($deductions_zwl_total, 2) . ' (ZWG)', '', 0, 'C', 1);
        $this->Cell(30, 7, '-', '', 0, 'C', 1);
        $this->Cell(30, 7, number_format($deductions_usd_total, 2) . ' (USD)', 'R', 1, 'C', 1);
        $this->SetFont('Arial', '', 7);
        $this->Cell(40, 10, 'BANK:', 'L', 0, 'C'); // Left and right borders
        $this->Cell(240, 10, '', 'R', 1, 'C');

        $this->Cell(40, 7, 'Exchange rate:', 'LB', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(20, 7, $this->exchange_rate, 'B', 0, 'C', 1);
        $this->SetFont('Arial', '', 7);
        $this->Cell(20, 7, 'Net Pay:', 'B', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(30, 7, number_format($net_pay_zwl, 2) . ' (ZWG)', 'B', 0, 'C', 1);
        $this->Cell(30, 7, number_format($net_pay_usd, 2) . ' (USD)', 'B', 0, 'C', 1);
        $this->SetFont('Arial', '', 7);
        $this->Cell(40, 7, 'USD Net Paid', 'B', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(20, 7, number_format($net_pay_usd, 2), 'B', 0, 'C', 1);
        $this->SetFont('Arial', '', 7);
        $this->Cell(40, 7, 'ZWG Net Paid:', 'B', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(40, 7, number_format($net_pay_zwl, 2), 'RB', 1, 'C', 1);
        $this->SetFont('Arial', '', 7);
        // : ACCUMULATIVES SECTION
        $previous_periods = previousPeriodsWithinPayrollFromCurrent($this->link, $period_id, $payroll_id);
        $empEarnings = 0;
        $wages_acc_zwl = 0;
        $wages_acc_usd = 0;
        $nssa_acc = 0;
        $nssa_acc_zwl = 0;
        $nssa_acc_usd = 0;
        $aids_acc = 0;
        $aids_acc_zwl = 0;
        $aids_acc_usd = 0;
        $paye_acc = 0;
        $paye_acc_zwl = 0;
        $paye_acc_usd = 0;
        // 
        foreach ($previous_periods as $period) {
            // :
            $period_id = $period['period_id'];
            // 
            $empEarnings = employeeEarningTotals($this->link, $period_id, $employee_id);
            $wages_acc_zwl += $empEarnings['ZWL'];
            $wages_acc_usd += $empEarnings['USD'];
            $nssa_acc = employeeCodeTotals($this->link, $period_id, $employee_id, NSSA_CODE);
            $nssa_acc_zwl += $nssa_acc['ZWL'];
            $nssa_acc_usd += $nssa_acc['USD'];
            $aids_acc = employeeCodeTotals($this->link, $period_id, $employee_id, AIDS_CODE);
            $aids_acc_zwl += $aids_acc['ZWL'];
            $aids_acc_usd += $aids_acc['USD'];
            $paye_acc = employeeCodeTotals($this->link, $period_id, $employee_id, PAYE_CODE);
            $paye_acc_zwl += $paye_acc['ZWL'];
            $paye_acc_usd += $paye_acc['USD'];
        }
        $this->Cell(40, 10, 'Salary, wages, overtime', 'LT', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(30, 10, number_format($wages_acc_zwl, 2) . ' (ZWG)', 'T', 0, 'C');
        $this->Cell(30, 10, number_format($wages_acc_usd, 2) . ' (USD)', 'T', 0, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell($colWidths[3], 10, 'Professional Subscriptions', 'T', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[4], 10, '0.00', 'T', 0, 'C');
        $this->SetFont('Arial', '', 7);
        $this->Cell($colWidths[5], 10, 'N.S.S.A', 'T', 0, 'C');
        $this->Cell($colWidths[5], 10, '', 'T', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(30, 10, number_format($nssa_acc_zwl, 2) . ' (ZWG)', 'T', 0, 'C');
        $this->Cell(30, 10, number_format($nssa_acc_usd, 2) . ' (USD)', 'RT', 1, 'C');
        $this->SetFont('Arial', '', 7);
        $this->Cell(40, 10, 'AIDS LEVY', 'LB', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(30, 10, number_format($aids_acc_zwl, 2) . ' (ZWG)', 'B', 0, 'L');
        $this->Cell(30, 10, number_format($aids_acc_usd, 2) . ' (USD)', 'B', 0, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell($colWidths[3], 10, 'PAYE DEDUCTED', 'B', 0, 'C');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(30, 10, number_format($paye_acc_zwl, 2) . ' (ZWG)', 'B', 0, 'C');
        $this->Cell(30, 10, number_format($paye_acc_usd, 2) . ' (USD)', 'B', 0, 'C');
        $this->SetFont('Arial', '', 7);
        $this->Cell(100, 10, '', 'RB', 0);
        // : END OF ACCUMULATIVES SECTION
        if (!empty($payslip[0]['payslip_notes'])) {
            $this->Ln(15);
            $this->SetFont('Arial', '', 7);
            $this->Cell(0, 10, 'Notes: - ' . $payslip[0]['payslip_notes'], 0, 0, 'C');
            $this->Ln(10);
        }
    }

    function CreateTotals()
    {
        $period_id = $this->payroll_period[0]['period_id'];
        $earnings = $this->transactions->get_overall_employee_amounts($period_id, '+');
        $earnings_defaults = $this->transactions->get_default_employee_amounts($period_id, '+');
        // 
        $deductions = $this->transactions->get_overall_employee_amounts($period_id, '-');
        $deductions_defaults = $this->transactions->get_default_employee_amounts($period_id, '-');
        //
        $employees_count = count($this->payroll_period);
        if ($_SESSION['center_id'] == 0) {
            $depts_count = $this->transactions->getDataCount('departments');
        } else {
            $depts_count = $this->transactions->getDeptCenterCount($this->payroll_period[0]['center_id']);
        }
        // on default transactions multiply number of employees for each total amount
        $deductions_zwl_total = $deductions['ZWL'] + ($deductions_defaults['ZWL'] * $employees_count);
        $deductions_usd_total = $deductions['USD'] + ($deductions_defaults['USD'] * $employees_count);
        $earnings_zwl_total = $earnings['ZWL'] + ($earnings_defaults['ZWL'] * $employees_count);
        $earnings_usd_total = $earnings['USD'] + ($earnings_defaults['USD'] * $employees_count);
        // 
        $netpaid_zwl = $earnings_zwl_total - $deductions_zwl_total;
        $netpaid_usd = $earnings_usd_total - $deductions_usd_total;

        $colWidths = [60, 20, 40, 20, 60, 20, 40, 20];
        $this->Rect(5, 5, 287, 200);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'DETAIL', 'B', 0, 'L');
        $this->Cell(40, 7, 'TOTALS', 'B', 1, 'L');
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'EARNINGS (ZWG)', '', 0, 'L');
        $this->Cell(40, 7, number_format($earnings_zwl_total, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'EARNINGS (USD)', '', 0, 'L');
        $this->Cell(40, 7, number_format($earnings_usd_total, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'DEDUCTIONS (ZWG)', '', 0, 'L');
        $this->Cell(40, 7, number_format($deductions_zwl_total, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'DEDUCTIONS (USD)', '', 0, 'L');
        $this->Cell(40, 7, number_format($deductions_usd_total, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'ZWG NET PAID', '', 0, 'L');
        $this->Cell(40, 7, number_format($netpaid_zwl, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'USD NET PAID', '', 0, 'L');
        $this->Cell(40, 7, number_format($netpaid_usd, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'DEPARTMENTS', '', 0, 'L');
        $this->Cell(40, 7, $depts_count, '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'EMPLOYEES', '', 0, 'L');
        $this->Cell(40, 7, $employees_count, '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell(80, 7, 'END', 'T', 1, 'R');
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(135, 129, 189);
        $this->Cell(0, 10, 'Produced by Lorimak Africa - Payroll & HR System v1.0', 0, 0, 'C');
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// : read set go
if (!isset($_GET['period-id']) || empty($_GET['period-id'])) {
    header('Location:../payroll-payslip-summary.php');
    exit;
}

// : decode data
$period_id = base64_decode($_GET['period-id']);
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE slip.period_id = ?";
} else {
    $sql = "SELECT * FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE slip.period_id = ? AND emp.center_id = {$_SESSION['center_id']};";
}
$stmt = $link->prepare($sql);
$stmt->bind_param("i", $period_id);
$stmt->execute();
$result = $stmt->get_result();
$payroll_period = $result->fetch_all(MYSQLI_ASSOC);
if (!$payroll_period) {
    echo 'Error while fetching payroll period details, please try again';
    exit();
}
// 
$period_status = getPayrollPeriodStatus($link, $period_id ?? 0);
$pay_run_date = (!empty($period_status['pay_run_date'])) ? date('d/m/Y', strtotime($period_status['pay_run_date'])) : date('d/m/Y', strtotime($period_status['period_run_date'])) . ' - UNCONFIRMED';
// : initialize payroll essentials
$transactions = new PayrollExtras($link);
$zimdef = new Zimdef($link);
$sl = new StandardLevy($link);
// : exchange rate
$exchangeData = periodExchangeRate($link, $period_id);
$exchange_rate = $exchangeData['exchange_amount'] ?? 0;

// 
$pdf = new PDF($link, $payroll_period, $transactions, $zimdef, $sl, $pay_run_date, $exchange_rate, $period_status);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateTotals();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '_PayslipSummary.pdf';
$pdf->Output($dest = '', $name = $filename);
