<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
require_once 'classes/zimdef.php';
require_once 'classes/sl.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $link;
    private $payslip;
    private $leave_data;
    private $zimdef;
    private $sl;
    private $pay_run_date;
    private $exchange_rate;
    private $previous_periods;
    private $period_status;

    public function __construct($link, $payslip, $leave_data, $zimdef, $sl, $pay_run_date, $exchange_rate, $previous_periods, $period_status)
    {
        parent::__construct('L');
        $this->link = $link;
        $this->payslip = $payslip;
        $this->leave_data = $leave_data;
        $this->zimdef = $zimdef;
        $this->sl = $sl;
        $this->pay_run_date = $pay_run_date;
        $this->exchange_rate = $exchange_rate;
        $this->previous_periods = $previous_periods;
        $this->period_status = $period_status;
    }


    function HeaderData()
    {
        $payslip = $this->payslip;
        $leave_data = $this->leave_data;
        $this->CreateHeader($payslip, $leave_data);
        $this->CreateBody($payslip);
    }

    function CreateHeader($payslip, $leave_data)
    {
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(60);
        $this->Image(LOGO, 70, 10, 60, 17);
        $this->Ln(23);
        $newRow = $payslip[0];
        // Check if the page number is within the range of EMP CODEs
        $this->Cell(60);
        $this->Cell(30, 1, 'EMP CODE: ' . shortenToInitials($newRow['center_name']) . str_pad($newRow['employee_id'], 4, '0', STR_PAD_LEFT) . ' ' . ucwords($newRow['firstname'][0] . ' ' . $newRow['surname']), 0, 1, 'L');
        $this->Ln(5);

        $this->SetFont('Arial', '', 8);
        $this->Cell(60);
        $this->Cell(30, 1, "DEPT: " . $newRow['dept_name'], 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(20, 1, "LEAVE DUE:  " . number_format($leave_data['balancecf'] ?? 0, 3), 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(10, 1, "TAKEN: " . number_format($leave_data['days_taken'] ?? 0, 2), 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(10, 1, "GRD: 0 ", 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(60);
        $this->Cell(30, 1, "TITLE: " . $newRow['position_name'], 0, 0, 'L');
        $this->Cell(30);
        $date_joined = (isset($newRow['joining_date']) && $newRow['joining_date'] != '0000-00-00') ? date('d/m/Y', strtotime($newRow['joining_date'])) : 'Not Available';
        $this->Cell(20, 1, "DATE JOINED:  " . $date_joined, 0, 0, 'L');
        $this->Cell(30);
        $dob = (isset($newRow['dob']) && $newRow['dob'] != '0000-00-00') ? date('d/m/Y', strtotime($newRow['dob'])) : 'Not Available';
        $this->Cell(10, 1, "DOB: " . $dob, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(60);
        $this->Cell(30, 1, "ID: " . $newRow['nat_id'], 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(20, 1, "PAY RATE: 0.00", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(10, 1, "NSSA: " . $newRow['nassa_number'] ?? '', 0, 1, 'L');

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

    function CreateBody($payslip)
    {
        $colWidths = [60, 20, 40, 20, 60, 20, 40, 20];
        $this->SetFillColor(135, 129, 189);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[0], 7, '      EARNINGS', 'TLR', 0, 'L', 1);
        $this->Cell($colWidths[1], 7, 'AMOUNT', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[2], 7, 'DETAILS', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[3], 7, 'CURRENCY', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[4], 7, '      DEDUCTIONS', 'TLR', 0, 'L', 1);
        $this->Cell($colWidths[5], 7, 'AMOUNT', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[6], 7, 'DETAILS', 'TR', 0, 'C', 1);
        $this->Cell($colWidths[7], 7, 'CURRENCY', 'TR', 1, 'C', 1);
        $this->SetFont('Arial', '', 7);
        $earningsArr = [];
        $deductionsArr = [];
        $deductions_zwl_total = 0;
        $deductions_usd_total = 0;
        $earnings_zwl_total = 0;
        $earnings_usd_total = 0;
        foreach ($payslip as $slip) {
            //  : check amount validity
            if ($slip['employee_amount'] > 0) {
                if ($slip['transaction_effect'] == "+") {
                    // add tp earning array
                    $earningsArr[] = $slip;
                }
                if ($slip['transaction_effect'] == "-") {
                    // add to deduction array
                    $deductionsArr[] = $slip;
                }
            }
        }

        $earningsItemCount = count($earningsArr);
        $deductionsItemCount = count($deductionsArr);
        // Determine the maximum count for both earnings and deductions 
        $maxItemCount = max($earningsItemCount, $deductionsItemCount);
        // Loop through the maximum count
        for ($i = 0; $i < $maxItemCount; $i++) {
            // Print earnings on the left side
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

            // Print deductions on the right side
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
                // Print empty cells for paslip items
                $this->Cell($colWidths[4], 10, '', '', 0, 'C');
                $this->Cell($colWidths[5], 10, '', '', 0, 'C');
                $this->Cell($colWidths[6], 10, '', '', 0, 'C');
                $this->Cell($colWidths[7], 10, '', 'R', 0, 'C');
                $this->Ln(5);
            }
        }
        // : fix periods
        $period_id = empty($payslip) ? 0 : $payslip[0]['period_id'];
        $employee_id = empty($payslip) ? 0 : $payslip[0]['employee_id'];
        $period_end = empty($payslip) ? NULL : $payslip[0]['period_end'];
        $period_start = ($period_end == NULL) ? NULL : $this->sl->qStartDate($period_end);

        // : ZIMDEF & SL Amounts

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

        //  Zimdef - ZWL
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
        $this->Cell(20, 7, number_format($this->exchange_rate, 2), 'B', 0, 'C', 1);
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
        // 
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
        foreach ($this->previous_periods as $period) {
            // :
            $period_id = $period['period_id'];
            // 
            $empEarnings = employeeEarningTotals($this->link, $period_id, $payslip[0]['employee_id']);
            $wages_acc_zwl += $empEarnings['ZWL'];
            $wages_acc_usd += $empEarnings['USD'];
            $nssa_acc = employeeCodeTotals($this->link, $period_id, $payslip[0]['employee_id'], NSSA_CODE);
            $nssa_acc_zwl += $nssa_acc['ZWL'];
            $nssa_acc_usd += $nssa_acc['USD'];
            $aids_acc = employeeCodeTotals($this->link, $period_id, $payslip[0]['employee_id'], AIDS_CODE);
            $aids_acc_zwl += $aids_acc['ZWL'];
            $aids_acc_usd += $aids_acc['USD'];
            $paye_acc = employeeCodeTotals($this->link, $period_id, $payslip[0]['employee_id'], PAYE_CODE);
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
        // : END ACCUMULATIVES SECTION
        // NOTE SECTION
        if ($this->payslip[0]['payslip_notes']) {
            $this->Ln(15);
            $this->SetFont('Arial', '', 7);
            $this->Cell(0, 10, 'Notes: - ' . $this->payslip[0]['payslip_notes'], 0, 0, 'C');
            $this->Ln(10);
        }

    }



    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(135, 129, 189);
        $this->Cell(0, 10, 'Produced by Lorimak Africa - Payroll & HR System v1.0', 0, 0, 'C');
        $this->SetTextColor(0, 0, 0);
    }
}
if (!isset($_GET['payslip-id']) || empty($_GET['payslip-id'])) {
    header('Location:../payroll-generate-payslip.php');
    exit;
}

//
$payslip_id = base64_decode($_GET['payslip-id']);
// : get payslip details
$payslip = getEmployeePayslipTransactions($link, $payslip_id);
if (!$payslip) {
    echo 'Error while fetching payslip details, please try again';
    exit();
}
// 
$period_id = !($payslip[0]['period_id']) ? 0 : $payslip[0]['period_id'];
$employee_id = !($payslip[0]['employee_id']) ? 0 : $payslip[0]['employee_id'];
$payroll_id = !($payslip[0]['payroll_id']) ? 0 : $payslip[0]['payroll_id'];
// : default transactions
$default_transactions = get_default_transactions_by_period($link, $period_id);
$merged_payslip = array_merge($payslip, $default_transactions);
// : remove medical aid credit
$merged_payslip = removeMedicalAidCreditOnPayslip($merged_payslip);

// : leave balances data
$sql = "SELECT bl.balancebf, bl.days_taken, bl.balancecf, emp.leave_entitlement, emp.leave_acrrued_rate FROM accounting_period_leave_balances AS bl INNER JOIN employees AS emp ON bl.employee_id = emp.employee_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = bl.period_id WHERE bl.period_id = $period_id AND emp.employee_id = $employee_id;";
$result = mysqli_query($link, $sql);
$leave_data = mysqli_fetch_assoc($result);
// : period status
$period_status = getPayrollPeriodStatus($link, $payslip[0]['period_id'] ?? 0);
$pay_run_date = (!empty($period_status['pay_run_date'])) ? date('d/m/Y', strtotime($period_status['pay_run_date'])) : date('d/m/Y', strtotime($period_status['period_run_date'])) . ' - UNCONFIRMED';
// 
$zimdef = new Zimdef($link);
$sl = new StandardLevy($link);
// : exchange rate
$exchangeData = periodExchangeRate($link, $period_id);
$exchange_rate = $exchangeData['exchange_amount'] ?? 0;

// : fetch previous periods using period id and payroll id
$previous_periods = previousPeriodsWithinPayrollFromCurrent($link, $period_id, $payroll_id);
// : instantiate PDF
$pdf = new PDF($link, $merged_payslip, $leave_data, $zimdef, $sl, $pay_run_date, $exchange_rate, $previous_periods, $period_status);
$pdf->AddPage();
$pdf->HeaderData();
$payslip_name = system_id($payslip[0]['center_name'], $employee_id) . '_' . ucwords($payslip[0]['firstname'][0] . $payslip[0]['surname']) . $period_id . '_Payslip.pdf';
$pdf->Output($dest = '', $name = $payslip_name);
