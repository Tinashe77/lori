<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';
include 'classes/payroll-extras.php';


use Fpdf\Fpdf;

class PDF extends FPDF
{


    private $transactions;
    private $pay_run_date;
    private $currency;

    public function __construct($transactions, $currency, $pay_run_date)
    {
        parent::__construct('L');
        $this->transactions = $transactions;
        $this->currency = $currency;
        $this->pay_run_date = $pay_run_date;
    }

    function Header()
    {
        $this->Cell(90);
        $this->Image(LOGO, 125, 7, 60, 15);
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
        $this->Cell(15);
        $this->Cell(95);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "COST BY CODE GRAND TOTAL", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, '', 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
        $this->Ln(5);

        $this->Rect(5, 5, 287, 200);
    }

    function CreateBody()
    {
        $colWidths = [50, 50, 20, 30, 30, 30, 30, 30];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Code-Earning', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Code-Deductions', 'B', 0, 'L');
        $this->Cell(10, 9, 'No', 'B', 0, 'L');
        $this->Cell(20, 9, 'Currency', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'Amount', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'Forex', 'B', 0, 'L');
        $this->Cell($colWidths[5], 9, 'Co.Contrib', 'B', 0, 'L');
        $this->Cell($colWidths[6], 9, 'Forex', 'B', 0, 'L');
        $this->Cell(20, 9, 'Add.Info', 'B', 1, 'L');

        $this->Ln(5);
        $this->SetFont('Arial', '', 7);
        // ZWL
        $grandTotalZWLEarnings = 0;
        $grandTotalZWLDeductions = 0;
        $grandTotalZWLNetPaid = 0;
        // USD
        $grandTotalUSDEarnings = 0;
        $grandTotalUSDDeductions = 0;
        $grandTotalUSDNetPaid = 0;
        // :
        foreach ($this->transactions as $trans) {
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, ($trans['code_category'] === 'Earning' ? $trans['code_number'] . "-" . strtoupper($trans['code_name']) : ''), '', 0, 'L');
            $this->Cell($colWidths[1], 9, ($trans['code_category'] !== 'Earning' ? $trans['code_number'] . "-" . strtoupper($trans['code_name']) : ''), '', 0, 'L');
            $this->Cell(10, 9, $trans['employee_count'], '', 0, 'L');
            $this->Cell(20, 9, $this->currency, '', 0, 'L');
            $this->Cell($colWidths[3], 9, ($trans['transaction_currency'] == 'ZWL') ? number_format($trans['total_zwl_employee_amount'], 2) : 0, '', 0, 'L');
            $this->Cell($colWidths[4], 9, ($trans['transaction_currency'] == 'USD') ? number_format($trans['total_usd_employee_amount'], 2) : 0, '', 0, 'L');
            $this->Cell($colWidths[5], 9, ($trans['transaction_currency'] == 'ZWL') ? number_format($trans['total_zwl_employer_amount'], 2) : 0, '', 0, 'L');
            $this->Cell($colWidths[6], 9, ($trans['transaction_currency'] == 'USD') ? number_format($trans['total_usd_employer_amount'], 2) : 0, '', 0, 'L');
            $hours_worked = ($trans['total_hours'] > 0) ? $trans['total_hours'] . ' Hrs' : '';
            $this->Cell(20, 9,  $hours_worked, '', 1, 'L');


            if ($trans['transaction_effect'] == '+') {
                if ($trans['transaction_currency'] == 'USD') {
                    $grandTotalUSDEarnings += $trans['total_usd_employee_amount'];
                }
                if ($trans['transaction_currency'] == 'ZWL') {
                    $grandTotalZWLEarnings += $trans['total_zwl_employee_amount'];
                }
            } else {
                if ($trans['transaction_currency'] == 'USD') {
                    $grandTotalUSDDeductions += $trans['total_usd_employee_amount'];
                }
                if ($trans['transaction_currency'] == 'ZWL') {
                    $grandTotalZWLDeductions += $trans['total_zwl_employee_amount'];
                }
            }
        }
        $grandTotalUSDNetPaid = $grandTotalUSDEarnings - $grandTotalUSDDeductions;
        $grandTotalZWLNetPaid = $grandTotalZWLEarnings - $grandTotalZWLDeductions;
        $colWidths = [25, 40, 20, 40, 40, 40, 30, 35];

        $this->Ln(10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, '', 'B', 0, 'L');
        $this->Cell($colWidths[2], 10, 'Totals', 'B', 0, 'L');
        $this->Cell($colWidths[3], 10, 'Equivalent', 'B', 0, 'L');
        $this->Cell($colWidths[4], 10, 'Paid in Local', 'B', 0, 'L');
        $this->Cell($colWidths[5], 10, 'Paid in Forex', 'B', 1, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, 'TOTAL EARNINGS', '', 0, 'L');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[2], 10,  number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[3], 10, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[4], 10, number_format($grandTotalZWLEarnings, 2), '', 0, 'L');
        $this->Cell($colWidths[5], 10, number_format($grandTotalUSDEarnings, 2), '', 1, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, 'TOTAL DEDUCTIONS', '', 0, 'L');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[2], 10,  number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[3], 10, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[4], 10, number_format($grandTotalZWLDeductions, 2), '', 0, 'L');
        $this->Cell($colWidths[5], 10, number_format($grandTotalUSDDeductions, 2), '', 1, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, 'TOTAL NET PAY', '', 0, 'L');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[2], 10,  number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[3], 10, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[4], 10, number_format($grandTotalZWLNetPaid, 2), '', 0, 'L');
        $this->Cell($colWidths[5], 10, number_format($grandTotalUSDNetPaid, 2), '', 1, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, 'TOTAL BENEFITS', '', 0, 'L');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[2], 10,  number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[3], 10, number_format(0, 2), '', 0, 'L');
        $this->Cell($colWidths[4], 10, number_format($grandTotalZWLNetPaid, 2), '', 0, 'L');
        $this->Cell($colWidths[5], 10, number_format($grandTotalUSDNetPaid, 2), '', 1, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, 'GROSS COSTS', 'B', 0, 'L');
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($colWidths[2], 10,  number_format(0, 2), 'B', 0, 'L');
        $this->Cell($colWidths[3], 10, number_format(0, 2), 'B', 0, 'L');
        $this->Cell($colWidths[4], 10, number_format($grandTotalZWLNetPaid, 2), 'B', 0, 'L');
        $this->Cell($colWidths[5], 10, number_format($grandTotalUSDNetPaid, 2), 'B', 1, 'L');
        $this->SetFont('Arial', '', 7);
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
if (!isset($_GET['payroll-id']) || empty($_GET['payroll-id'])) {
    header('Location:../payroll-reports-code-grand-total.php');
    exit;
}

$payroll_id = base64_decode($_GET['payroll-id']);
$period_id = base64_decode($_GET['period-id']);
// 
// : Grouped transactions
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT pt.code_id, tc.code_number, tc.code_name, tc.code_category, pt.transaction_effect, pt.transaction_currency, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employee_amount ELSE 0 END) AS total_zwl_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employee_amount ELSE 0 END) AS total_usd_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employer_amount ELSE 0 END) AS total_zwl_employer_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employer_amount ELSE 0 END) AS total_usd_employer_amount, COUNT(p.employee_id) AS employee_count, SUM(pt.hours_worked) AS total_hours FROM payslips p INNER JOIN payslip_transactions pt ON p.payslip_id = pt.payslip_id INNER JOIN transaction_codes tc ON pt.code_id = tc.code_id WHERE p.period_id = $period_id GROUP BY pt.code_id, tc.code_number";
} else {
    $sql = "SELECT pt.code_id, tc.code_number, tc.code_name, tc.code_category, pt.transaction_effect, pt.transaction_currency, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employee_amount ELSE 0 END) AS total_zwl_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employee_amount ELSE 0 END) AS total_usd_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employer_amount ELSE 0 END) AS total_zwl_employer_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employer_amount ELSE 0 END) AS total_usd_employer_amount, COUNT(p.employee_id) AS employee_count, SUM(pt.hours_worked) AS total_hours FROM payslips p INNER JOIN payslip_transactions pt ON p.payslip_id = pt.payslip_id INNER JOIN transaction_codes tc ON pt.code_id = tc.code_id WHERE p.period_id = $period_id AND p.employee_id IN (SELECT employee_id FROM employees WHERE center_id = {$_SESSION['center_id']}) GROUP BY pt.code_id, tc.code_number";
}
$result = mysqli_query($link, $sql);
$transactions = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
//
// : period statuses
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM center_period_status WHERE period_id = $period_id ORDER BY status_id DESC LIMIT 1;";
} else {
    $sql = "SELECT * FROM center_period_status WHERE period_id = $period_id AND center_id = {$_SESSION['center_id']};";
}
$result = mysqli_query($link, $sql);
$period = mysqli_fetch_assoc($result);
mysqli_free_result($result);
// 
if (!$period) {
    echo 'Error while fetching payroll period  details, please try again';
    exit();
}
$pay_run_date = (!empty($period['pay_run_date'])) ? date('d/m/Y', strtotime($period['pay_run_date'])) : date('d/m/Y', strtotime($period['period_run_date'])) . ' - UNCONFIRMED';
// : 
// : split rate
$split_basis  = periodCurrencySplitBasis($link, $period_id);
if (empty($split_basis)) {
    echo 'Please set period currency splitting basis here: SETTING UP --> Currency and click the <a href="">here</a> once done';
    exit();
}
// splitting percentages here: 
$zwl_percentage = $split_basis['zwl_percentage'];
$usd_percentage = $split_basis['usd_percentage'];
// split
if ($zwl_percentage == 100) {
    $currency = 'ZWL';
} elseif ($usd_percentage == 100) {
    $currency = 'USD';
} else {
    $currency = 'USD/ZWL';
}
// 
$pdf = new PDF($transactions, $currency, $pay_run_date);
$pdf->AddPage();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . ' - Cost By Code Grand Totals.pdf';
$pdf->Output($dest = '', $name = $filename);
