<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $link;
    private $previous_periods;
    private $employees;
    private $currency;
    private $pay_run_date;

    public function __construct($link, $previous_periods, $employees, $currency, $pay_run_date)
    {
        parent::__construct('L');
        $this->link = $link;
        $this->previous_periods = $previous_periods;
        $this->currency = $currency;
        $this->employees = $employees;
        $this->pay_run_date = $pay_run_date;
    }

    function Header()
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
        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(15);
        $this->Cell(95);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "EMPLOYEE TAX CELL ACCUMULATIVES", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1,  CENTER_NAME, 0, 1, 'L');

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
        $colWidths = [60, 30, 30, 30, 30, 30, 30, 30];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Tax Code & Description', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Fiscal', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'USD', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'Company', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'USD', 'B', 0, 'L');
        $this->Cell($colWidths[5], 9, 'Pension', 'B', 0, 'L');
        $this->Cell($colWidths[6], 9, 'Financial', 'B', 0, 'L');
        $this->Cell($colWidths[7], 9, 'To Date', 'B', 1, 'L');
        $this->SetFont('Arial', '', 10);
        $this->Ln(5);

        foreach ($this->employees as $emp) {
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, 'Emp Code: ' . system_id($emp['center_name'], $emp['employee_id']) . '  Name: ' . strtoupper($emp['surname']) . ', ' . strtoupper($emp['firstname']) . '', '', 1, 'L');
            $this->Ln(2);
            // 
            $empEarnings = 0;
            $a_zwl = 0;
            $a_usd = 0;
            $w = 0;
            $w_zwl = 0;
            $w_usd = 0;
            $x = 0;
            $x_zwl = 0;
            $x_usd = 0;
            $y = 0;
            $y_zwl = 0;
            $y_usd = 0;
            // 
            foreach ($this->previous_periods as $period) {
                // :
                $period_id = $period['period_id'];
                // 
                $empEarnings = employeeEarningTotals($this->link, $period_id, $emp['employee_id']);
                $a_zwl +=  $empEarnings['ZWL'];
                $a_usd +=  $empEarnings['USD'];
                $w = employeeCodeTotals($this->link, $period_id, $emp['employee_id'], NSSA_CODE);
                $w_zwl +=  $w['ZWL'];
                $w_usd +=  $w['USD'];
                $x = employeeCodeTotals($this->link, $period_id, $emp['employee_id'], AIDS_CODE);
                $x_zwl +=  $x['ZWL'];
                $x_usd +=  $x['USD'];
                $y = employeeCodeTotals($this->link, $period_id, $emp['employee_id'], PAYE_CODE);
                $y_zwl += $y['ZWL'];
                $y_usd +=  $y['USD'];
            }
            
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'A-Salary, wages, overtime', '', 0, 'L');
            $this->Cell($colWidths[1], 9, number_format($a_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format($a_usd, 2), '', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format($a_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 9, number_format($a_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[7], 9, number_format($a_zwl, 2), '', 1, 'L');
            //
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'R-Professional Subscriptions', '', 0, 'L');
            $this->Cell($colWidths[1], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[7], 9, number_format(0, 2), '', 1, 'L');
            //
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'W-N.S.S.A', '', 0, 'L');
            $this->Cell($colWidths[1], 9, number_format($w_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format($w_usd, 2), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format($w_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format($w_usd, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format($w_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 9, number_format($w_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[7], 9, number_format($w_zwl, 2), '', 1, 'L');
            //
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'X-AIDS LEVY', '', 0, 'L');
            $this->Cell($colWidths[1], 9, number_format($x_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format($x_usd, 2), '', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format($x_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 9, number_format($x_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[7], 9, number_format($x_zwl, 2), '', 1, 'L');
            //
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'Y-PAYE DEDUCTED', '', 0, 'L');
            $this->Cell($colWidths[1], 9, number_format($y_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format($y_usd, 2), '', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format(0, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format($y_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 9, number_format($y_zwl, 2), '', 0, 'L');
            $this->Cell($colWidths[7], 9, number_format($y_zwl, 2), '', 1, 'L');
            //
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
// 
$period_id = base64_decode($_GET['period-id']);
$payroll_id = base64_decode($_GET['payroll-id']);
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
// : fetch previous periods using period id and payroll id
$previous_periods = previousPeriodsWithinPayrollFromCurrent($link, $period_id, $payroll_id);
// : employees
$employees = employeesAtPeriod($link, $period_id);
// : 
$pdf = new PDF($link, $previous_periods, $employees, $currency, $pay_run_date);
$pdf->AddPage();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '_Employee-Tax-Cell-Accumulatives.pdf';
$pdf->Output($dest = '', $name = $filename);
