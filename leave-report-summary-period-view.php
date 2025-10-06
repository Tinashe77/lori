<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{
    private $link;
    private $currency;
    private $departments;
    private $pay_run_date;
    private $period_id;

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
        $this->SetFont('Arial', '', 12);
        $this->Cell(100);
        $this->Cell(10, 1, 'LEAVE REPORT', 0, 0, 'L');
        $this->Cell(140);
        $this->SetFont('Arial', 'B', 10);
        $this->Ln(10);        // Check if the page number is within the range of EMP CODEs
        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Image('assets/images/favicon.png', 23, 7, 15, 15);

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, '', 0, 1, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
        $this->Ln(7);
        $this->Cell(10);
        $this->Cell(20, 1, strtoupper(CENTER_NAME), 0, 0, 'L');
        $this->Ln(7);
    }


    function CreateBody()
    {
        $colWidths = [30, 50, 30, 30, 30, 30, 30, 30];
        $this->SetFillColor(192, 192, 192);
        $grandLeaveDueTotals = 0;
        $grandLeaveValueTotals = 0;
        // : departments
        foreach ($this->departments as $dept) {
            
             $this->Rect(5, 5, 287, 200);
            $leave_data = departments_period_leave_data($this->link, $this->period_id, $dept['dept_id']);
            $this->SetFont('Arial', 'B', 8);
            $this->Cell(10);
            $this->Cell(20, 5, 'Emp Code', 'B', 0, 'L');
            $this->Cell($colWidths[1], 5, 'Name', 'B', 0, 'L');
            $this->Cell($colWidths[2], 5, 'Bal B/F', 'B', 0, 'L');
            $this->Cell($colWidths[3], 5, 'Accrued', 'B', 0, 'L');
            $this->Cell($colWidths[4], 5, 'Taken', 'B', 0, 'L');
            $this->Cell($colWidths[5], 5, 'Bal C/F', 'B', 0, 'L');
            $this->Cell($colWidths[6], 5, 'Entitlement', 'B', 0, 'L');
            $this->Cell(20, 5, 'Local Value', 'B', 0, 'L');
            $this->Cell(20, 5, 'Forex Value', 'B', 1, 'L');
            $this->SetFont('Arial', '', 8);
            $this->Ln(2);
            $total_bf = 0;
            $total_cf = 0;
            $total_accrued = 0;
            $total_taken = 0;
            $total_leave_value = 0;
            // Loop through the maximum count
            foreach ($leave_data as $lv) {
                $balancebf = $lv['balancebf'];
                $accrued = $lv['leave_acrrued_rate'];
                $days_taken = $lv['days_taken'];
                $balancecf = $lv['balancecf'];
                $entitlement = $lv['leave_entitlement'];
                $leave_value = 0;
                $this->Cell(10);
                $this->Cell(20, 5, system_id($lv['center_name'], $lv['employee_id']), '', 0, 'L');
                $this->Cell($colWidths[1], 5, strtoupper($lv['surname'] . ', ' . $lv['firstname'][0]), 0, 'L');
                $this->Cell($colWidths[2], 5, number_format($balancebf, 2), '', 0, 'L');
                $this->Cell($colWidths[3], 5, number_format($accrued, 3), '', 0, 'L');
                $this->Cell($colWidths[4], 5, number_format($days_taken, 2), '', 0, 'L');
                $this->Cell($colWidths[5], 5, number_format($balancecf, 2), '', 0, 'L');
                $this->Cell($colWidths[6], 5, number_format($entitlement, 3), '', 0, 'L');
                $this->Cell(20, 5, number_format($leave_value, 2), '', 0, 'L');
                $this->Cell(20, 5, number_format(0, 2), '', 1, 'L');
                $total_bf += $balancebf;
                $total_cf += $balancecf;
                $total_accrued += $accrued;
                $total_taken += $days_taken;
            }
            $grandLeaveValueTotals += 0; // : TODO: addd actual leave value
            $grandLeaveDueTotals += $total_cf;
            $this->Ln(2);
            $this->Cell(10);
            $this->SetFont('Arial', 'B', 8);
            $this->Cell(70, 5, strtoupper($dept['dept_name']) . ' DEPARTMENT ' . count($leave_data) . ': TOTALS >>>', '', 0, 'L');
            $this->Cell($colWidths[2], 5, number_format($total_bf, 2), 'T', 0, 'L');
            $this->Cell($colWidths[3], 5, number_format($total_accrued, 2), 'T', 0, 'L');
            $this->Cell($colWidths[4], 5, number_format($total_taken, 2), 'T', 0, 'L');
            $this->Cell($colWidths[5], 5, number_format($total_cf, 2), 'T', 0, 'L');
            $this->Cell($colWidths[6], 5, '', '', 0, 'L');
            $this->Cell(20, 5, number_format($total_leave_value, 2), 'T', 0, 'L');
            $this->Cell(20, 5, number_format($total_leave_value, 2), 'T', 1, 'L');
            $this->SetFont('Arial', '', 10);
            $this->Ln(10);
        }
        // $this->Rect(5, 5, 287, 200);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(60, 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'DETAIL', 'B', 0, 'L');
        $this->Cell(40, 7, 'Grand Totals', 'B', 1, 'L');
        $this->Ln(5);
        $this->Cell(60, 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'Leave Due Days', '', 0, 'L');
        $this->Cell(40, 7,  number_format($grandLeaveDueTotals, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell(60, 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'Leave Value', '', 0, 'L');
        $this->Cell(40, 7,  number_format($grandLeaveValueTotals, 2), '', 1, 'L', 1);
        $this->Ln(5);
        $this->Cell(60, 7, '', '', 0, 'L');
        $this->Cell(40, 7, 'Forex Value', '', 0, 'L',);
        $this->Cell(40, 7,  number_format($grandLeaveValueTotals, 2), '', 1, 'L', 1);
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

// : decode data
$period_id = base64_decode($_GET['period-id']);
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
$pay_run_date = (!empty($period['pay_run_date'])) ? date('d/m/Y', strtotime($period['pay_run_date'])) : date('d/m/Y', strtotime($period['period_run_date'])) . ' - UNCONFIRMED';;
//:
$pdf = new PDF($link, $departments, $currency, $pay_run_date, $period_id);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '_Leave_PeriodSummary.pdf';
$pdf->Output($dest = '', $name = $filename);
