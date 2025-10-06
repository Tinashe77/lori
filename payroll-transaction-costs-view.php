<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $period_start;
    private $period_end;
    private $currency;
    private $periods;
    private $transaction_codes;
    private $extras;

    public function __construct($period_start, $period_end,  $currency, $periods, $transaction_codes, $extras)
    {
        parent::__construct('L');
        $this->period_start = $period_start;
        $this->period_end = $period_end;
        $this->periods = $periods;
        $this->currency = $currency;
        $this->transaction_codes = $transaction_codes;
        $this->extras = $extras;
    }

    function Header()
    {
        $this->Cell(90);
        $this->Image(LOGO, 130, 7, 60, 15);
        $this->Cell(140);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, $this->currency == 'ZWL' ? 'ZWG' : 'USD', 0, 1);


        $this->Ln(3);
        $this->Cell(10);
        $this->Cell(20, 5, strtoupper(CENTER_NAME), 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, "", 0, 1, 'L');
        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(20, 5, "DATE", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('Y/m/d'), 0, 0, 'L');
        $this->Cell(65);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "JOURNAL - TRANSACTION CODES", 0, 1, 'L');
        $this->SetFont('Arial', '', 10);


        $this->Cell(10);
        $this->Cell(20, 5, "TIME", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('H:i:s'), 0, 1, 'L');
        $this->Cell(10);
        $this->Cell(20, 5, "START PERIOD", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('Y/m/d', strtotime($this->period_start)), 0, 1, 'L');

        $this->Cell(10);
        $this->Cell(20, 5, "END PERIOD", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('Y/m/d', strtotime($this->period_end)), 0, 1, 'L');





        $this->Ln(5);
        $this->Rect(5, 5, 287, 200);
    }

    function CreateBody()
    {
        $colWidths = [20, 26, 50, 30, 30, 30, 30, 20, 30];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 7);

        $this->Cell(10);
        $this->Cell($colWidths[0], 5, '', 'T', 0, 'L');
        $this->Cell($colWidths[1], 5, '', 'T', 0, 'L');
        $this->Cell($colWidths[2], 5, '', 'T', 0, 'L');
        $this->Cell($colWidths[3], 7, 'DEBIT', 'T', 0, 'L');
        $this->Cell($colWidths[4], 5, 'CREDIT', 'T', 0, 'L');
        $this->Cell($colWidths[5], 5, 'DEBIT', 'T', 0, 'L');
        $this->Cell($colWidths[6], 5, 'CREDIT', 'T', 0, 'L');
        $this->Cell($colWidths[7], 5, 'DEBIT ', 'T', 0, 'L');
        $this->Cell($colWidths[8], 5, 'CREDIT ', 'T', 1, 'L');

        $this->Cell(10);
        $this->Cell($colWidths[0], 5, 'LEDGER', '', 0, 'L');
        $this->Cell($colWidths[1], 5, 'CODE', '', 0, 'L');
        $this->Cell($colWidths[2], 5, 'DESCRIPTION', '', 0, 'L');
        $this->Cell($colWidths[3], 5, 'EMPLOYEE', '', 0, 'L');
        $this->Cell($colWidths[4], 5, 'EMPLOYEE', '', 0, 'L');
        $this->Cell($colWidths[5], 5, 'BENEFITS', '', 0, 'L');
        $this->Cell($colWidths[6], 5, 'BENEFITS', '', 0, 'L');
        $this->Cell($colWidths[7], 5, 'EMPLOYER', '', 0, 'L');
        $this->Cell($colWidths[8], 5, 'EMPLOYER', '', 1, 'L');

        $this->Cell(10);
        $this->Cell($colWidths[0], 5, '', 'B', 0, 'L');
        $this->Cell($colWidths[1], 5, '', 'B', 0, 'L');
        $this->Cell($colWidths[2], 5, '', 'B', 0, 'L');
        $this->Cell($colWidths[3], 5, 'PAYMENTS', 'B', 0, 'L');
        $this->Cell($colWidths[4], 5, 'DEDUCTIONS', 'B', 0, 'L');
        $this->Cell($colWidths[5], 5, '', 'B', 0, 'L');
        $this->Cell($colWidths[6], 5, '', 'B', 0, 'L');
        $this->Cell($colWidths[7], 5, 'CONTR', 'B', 0, 'L');
        $this->Cell($colWidths[8], 5, 'CONTR', 'B', 1, 'L');
        $this->SetFont('Arial', '', 7);

        $netpaid = 0;
        $deductionGrandTotal = 0;
        $earningGrandTotal = 0;
        // : filter out net paid
        $filtered_transactions = array_filter($this->transaction_codes, function ($code) {
            return $code['code_name'] != 'Net Paid';
        });

        // dummy period_id, initailized later
        $period_id = 0;

        // Loop through transactions
        foreach ($filtered_transactions as $code) {

            $deductionTotal = 0;
            $earningTotal = 0;
            $employees_count = 0;

            foreach ($this->periods as $period) {
                $period_id = $period['period_id'];
                $code_id = $code['code_id'];
                $currency = $this->currency;

                $earnings = $this->extras->get_overall_employee_amounts_currency($period_id, '+', $code_id, $currency);
                $earnings_defaults = $this->extras->get_default_employee_amounts_currency($period_id, '+', $code_id, $currency);
                // 
                $deductions = $this->extras->get_overall_employee_amounts_currency($period_id, '-', $code_id, $currency);
                $deductions_defaults = $this->extras->get_default_employee_amounts_currency($period_id, '-', $code_id, $currency);
                //
                $employees_count = $this->extras->get_period_employee_count($period_id);
                // on default transactions multiply number of employees for each total amount
                $deductionTotal += ($deductions[$currency] + ($deductions_defaults[$currency] * $employees_count));
                $earningTotal += ($earnings[$currency] + ($earnings_defaults[$currency] * $employees_count));
                // 

            }

            // grand totals

            $deductionGrandTotal += $deductionTotal;
            $earningGrandTotal += $earningTotal;



            // 
            $this->Cell(10);
            $this->Cell($colWidths[0], 7, '', '', 0, 'L');
            $this->Cell($colWidths[1], 7, str_pad($code['code_number'], 3, '0', STR_PAD_LEFT), '', 0, 'L');
            $this->Cell($colWidths[2], 7, strtoupper($code['code_name']), '', 0, 'L');
            $this->Cell($colWidths[3], 7, number_format($earningTotal, 2), '', 0, 'L');
            $this->Cell($colWidths[4], 7, number_format($deductionTotal, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 7, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 7, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[7], 7, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[8], 7, number_format(0, 2), '', 1, 'L');
        }

        // net paid 
        $netpaid = $earningGrandTotal - $deductionGrandTotal;
        $this->Cell(10);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell($colWidths[1], 7, NET_PAID_CODE, '', 0, 'L');
        $this->Cell($colWidths[2], 7, 'NET PAID', '', 0, 'L');
        $this->Cell($colWidths[3], 7, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[4], 7, number_format($netpaid, 2), '', 0, 'L');
        $this->Cell($colWidths[5], 7, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[6], 7, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[7], 7, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[8], 7, number_format(0, 2), '', 1, 'L');
        // start of grand totals
        $this->Ln(2);
        $this->Cell(10);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell($colWidths[1], 7, '', '', 0, 'L');
        $this->Cell($colWidths[2], 7, '', '', 0, 'L');
        $this->Cell($colWidths[3], 7, number_format($earningGrandTotal, 2), 'TB', 0, 'L');
        $this->Cell($colWidths[4], 7, number_format(($deductionGrandTotal + $netpaid), 2), 'TB', 0, 'L');
        $this->Cell($colWidths[5], 7, number_format(0, 2), 'TB', 0, 'L');
        $this->Cell($colWidths[6], 7, number_format(0, 2), 'TB', 0, 'L');
        $this->Cell($colWidths[7], 7, number_format(0, 2), 'TB', 0, 'L');
        $this->Cell($colWidths[8], 7, number_format(0, 2), 'TB', 1, 'L');

        $this->Ln(10);
        $this->Cell(125);
        $emp_count = $this->extras->get_period_employee_count($period_id);
        $this->Cell(20, 7, "TOTAL EMPLOYEES: " . $emp_count, 0, 1, 'L');

        $this->Cell(131);
        $this->Cell(20, 7, "END OF REPORT", 0, 1, 'L');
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
// : read set go
if (!isset($_GET['payroll-id']) || empty($_GET['payroll-id'])) {
    header('Location:../payroll-cost-report.php');
    exit;
}

// : decode data
$payroll_id = base64_decode($_GET['payroll-id']);
$period_start = base64_decode($_GET['period-start']);
$period_end = base64_decode($_GET['period-end']);
$currency = $_GET['currency'];
// check currency
if (!in_array($currency, ["ZWL", "USD"])) {
    echo "Invalid currency, aborting...., close this window and try again";
    exit;
}
$sql = "SELECT * FROM payroll_accounting_periods WHERE ('$period_start' BETWEEN period_start AND period_end OR '$period_end' BETWEEN period_start AND period_end OR period_start BETWEEN'$period_start' AND '$period_end' OR period_end BETWEEN'$period_start' AND '$period_end' ) AND payroll_id = $payroll_id;";
$result = mysqli_query($link, $sql);
$periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// 
if (!$periods) {
    echo 'Error while fetching payroll period  details, please try again';
    exit();
}
//:
$extras = new PayrollExtras($link);
$pdf = new PDF($period_start, $period_end,  $currency, $periods, $transaction_codes_sort, $extras);
$pdf->AddPage();
$pdf->CreateBody();
$journal_name = shortenToInitials(CENTER_NAME) . str_pad($payroll_id, 4, '0', STR_PAD_LEFT) . '_TransactionJournal.pdf';
$pdf->Output($dest = '', $name = $journal_name);
