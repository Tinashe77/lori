<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';
include 'classes/mixed-functions.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $link;
    private $currency;
    private $departments;
    private $period_id;
    private $pay_run_date;


    public function __construct($link, $departments, $currency, $pay_run_date, $period_id)
    {
        parent::__construct('L');
        $this->link = $link;
        $this->currency = $currency;
        $this->departments = $departments;
        $this->pay_run_date = $pay_run_date;
        $this->period_id = $period_id;
    }

    function HeaderData()
    {
        $this->Cell(90);
        $this->Image(LOGO, 125, 7, 60, 15);
        $this->Cell(140);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, $this->currency, 0, 1);


        $this->Ln(3);
        $this->Cell(10);
        $this->Cell(20, 5, strtoupper(CENTER_NAME), 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, "", 0, 1, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell(15);
        $this->Cell(95);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "COST BY DEPARTMENT REPORT", 0, 1, 'L');

        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, 'From ' . CENTER_NAME . ' To ' . CENTER_NAME, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, CENTER_NAME, 0, 1, 'L');
        $this->Ln(5);
    }

    function CreateBody()
    {
        $colWidths = [45, 45, 10, 20, 30, 30, 30, 30, 30];
        $this->SetFont('Arial', '', 7);
        $this->Ln(5);

        foreach ($this->departments as $dept) {

            $this->Cell(10);
            $this->SetFont('Arial', 'B', 7);
            $this->Cell(18, 5, "DEPARTMENT : " . strtoupper($dept['dept_name']), 0, 1, 'L');
            $this->Ln(5);
            $colWidthsH = [45, 45, 10, 20, 30, 30, 30, 30, 30];
            $this->SetFillColor(192, 192, 192);
            $this->SetFont('Arial', 'B', 8);
            $this->Cell(10);
            $this->Cell($colWidthsH[0], 9, 'Code-Earning', 'B', 0, 'L');
            $this->Cell($colWidthsH[1], 9, 'Code-Deductions', 'B', 0, 'L');
            $this->Cell($colWidthsH[2], 9, 'No', 'B', 0, 'L');
            $this->Cell($colWidthsH[3], 9, 'Currency', 'B', 0, 'L');
            $this->Cell($colWidthsH[4], 9, 'Amount', 'B', 0, 'L');
            $this->Cell($colWidthsH[5], 9, 'Forex', 'B', 0, 'L');
            $this->Cell($colWidthsH[6], 9, 'Co.Contrib', 'B', 0, 'L');
            $this->Cell($colWidthsH[7], 9, 'Forex', 'B', 0, 'L');
            $this->Cell($colWidthsH[8], 9, 'Add.Info', 'B', 1, 'L');
            $this->Ln(10);
            $this->SetFont('Arial', '', 7);
            $dept_id = $dept['dept_id'];
            $transactions = departments_code_report($this->link, $this->period_id, $dept_id);
            // Loop through the maximum count
            // ZWL
            $grandTotalZWLEarnings = 0;
            $grandTotalZWLDeductions = 0;
            $grandTotalZWLNetPaid = 0;
            // USD
            $grandTotalUSDEarnings = 0;
            $grandTotalUSDDeductions = 0;
            $grandTotalUSDNetPaid = 0;
            foreach ($transactions as $code) {
                $colWidths = [45, 45, 10, 20, 30, 30, 30, 30, 30];
                $this->Cell(10);
                $this->Cell($colWidths[0], 9, ($code['code_category'] === 'Earning' ? str_pad($code['code_number'], 3, '0', STR_PAD_LEFT) . "-" . strtoupper($code['code_name']) : ''), '', 0, 'L');
                $this->Cell($colWidths[1], 9, ($code['code_category'] !== 'Earning' ? str_pad($code['code_number'], 3, '0', STR_PAD_LEFT) . "-" . strtoupper($code['code_name']) : ''), '', 0, 'L');
                $this->Cell($colWidths[2], 9, $code['employee_count'], '', 0, 'L');
                $this->Cell($colWidths[3], 9, $this->currency, '', 0, 'L');
                $this->Cell($colWidths[4], 9, ($code['transaction_currency'] == 'ZWL') ? number_format($code['total_zwl_employee_amount'], 2) : 0, '', 0, 'L');
                $this->Cell($colWidths[5], 9, ($code['transaction_currency'] == 'USD') ? number_format($code['total_usd_employee_amount'], 2) : 0, '', 0, 'L');
                $this->Cell($colWidths[6], 9, ($code['transaction_currency'] == 'ZWL') ? number_format($code['total_zwl_employer_amount'], 2) : 0, '', 0, 'L');
                $this->Cell($colWidths[7], 9, ($code['transaction_currency'] == 'USD') ? number_format($code['total_zwl_employer_amount'], 2) : 0, '', 0, 'L');
                $hours_worked = ($code['total_hours'] > 0) ? $code['total_hours'] . ' Hrs' : '';
                $this->Cell($colWidths[8], 9, $hours_worked, '', 1, 'L');
                if ($code['transaction_effect'] == '+') {
                    if ($code['transaction_currency'] == 'USD') {
                        $grandTotalUSDEarnings += $code['total_usd_employee_amount'];
                    }
                    if ($code['transaction_currency'] == 'ZWL') {
                        $grandTotalZWLEarnings += $code['total_zwl_employee_amount'];
                    }
                } else {
                    if ($code['transaction_currency'] == 'USD') {
                        $grandTotalUSDDeductions += $code['total_usd_employee_amount'];
                    }
                    if ($code['transaction_currency'] == 'ZWL') {
                        $grandTotalZWLDeductions += $code['total_zwl_employee_amount'];
                    }
                }
            }
            $grandTotalUSDNetPaid = $grandTotalUSDEarnings - $grandTotalUSDDeductions;
            $grandTotalZWLNetPaid = $grandTotalZWLEarnings - $grandTotalZWLDeductions;
            $colWidths = [25, 40, 20, 40, 40, 40, 30, 35];
            $this->Cell(10);
            $this->SetFont('Arial', 'B', 7);
            $this->Cell($colWidths[0], 10, 'DEPARTMENT TOTALS FOR: ' .strtoupper($dept['dept_name']), '', 1, 'L');
            $this->SetFont('Arial', '', 7);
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
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}
// : read set go
if (!isset($_GET['period-id']) || empty($_GET['period-id'])) {
    echo 'Error: Invalid period, please check your again';
    exit;
}

$period_id = base64_decode($_GET['period-id']);

// : departments
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM departments WHERE dept_id IN(SELECT department_id FROM employees WHERE employee_id IN(SELECT employee_id FROM payslips WHERE period_id = $period_id)) ORDER BY dept_name ASC;";
} else {
    $sql = "SELECT * FROM departments WHERE dept_id IN(SELECT department_id FROM employees WHERE center_id = {$_SESSION['center_id']} AND employee_id IN(SELECT employee_id FROM payslips WHERE period_id = $period_id)) ORDER BY dept_name ASC;";
}
$result = mysqli_query($link, $sql);
$departments = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
// : 
$pdf = new PDF($link, $departments, $currency, $pay_run_date, $period_id);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '-Payroll-Cost-By-Department.pdf';
$pdf->Output($dest = '', $name = $filename);
