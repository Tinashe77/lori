<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $link;
    private $departments;
    private $currency;
    private $period_id;
    private $pay_run_date;

    public function __construct($link, $departments, $currency, $pay_run_date, $period_id)
    {
        parent::__construct('L');
        $this->link = $link;
        $this->departments = $departments;
        $this->currency = $currency;
        $this->period_id = $period_id;
        $this->pay_run_date = $pay_run_date;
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
        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(15);
        $this->Cell(95);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "LEAVE EVALUATION REPORT - DAYS ONLY", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, CENTER_NAME, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
        $this->Ln(5);
    }


    function CreateBody()
    {
        $colWidths = [40, 40, 40, 65, 70,];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, '', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Emp Code', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'Name', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, '', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'Leave Due', 'B', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Ln(5);
        $this->SetFont('Arial', '', 10);

        foreach ($this->departments as $dept) {
            $this->Rect(5, 5, 287, 200);
            $this->Cell(10);
            $this->SetFont('Arial', 'B', 10);
            $this->Cell($colWidths[0], 5, 'DEPARTMENT: ' . strtoupper($dept['dept_name']), '', 1, 'L');
            $this->SetFont('Arial', '', 10);
            $leave_data = departments_period_leave_data($this->link, $this->period_id, $dept['dept_id']);
            $grandTotalLeaveDue = 0;
            //   :
            foreach ($leave_data as $lv) {
                $balancebf = $lv['balancebf'];
                $accrued = $lv['leave_acrrued_rate'];
                $days_taken = $lv['days_taken'];
                $balancecf = $lv['balancecf'];
                $entitlement = $lv['leave_entitlement'];
                $leave_value = 0;
                $this->Cell(10);
                $this->Cell($colWidths[0], 5, '', '', 0, 'L');
                $this->Cell($colWidths[1], 5, system_id($lv['center_name'], $lv['employee_id']), '', 0, 'L');
                $this->Cell($colWidths[2], 5, strtoupper($lv['surname'] . ', ' . $lv['firstname'][0]), '', 0, 'L');
                $this->Cell($colWidths[3], 5, '', '', 0, 'R');
                $this->Cell($colWidths[4], 5, $balancecf, '', 1, 'L');
                $grandTotalLeaveDue += $balancecf;
            }
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, '', '', 0, 'L');
            $this->SetFont('Arial', 'B', 10);
            $this->Cell($colWidths[3], 5, strtoupper($dept['dept_name']) . ': TOTALS >>> ', '', 0, 'R');
            $this->Cell($colWidths[4], 5, $grandTotalLeaveDue, 'T', 1, 'L');
            $this->SetFont('Arial', '', 10);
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
// : period id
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
// check currency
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
    $currency = 'ZWG';
} elseif ($usd_percentage == 100) {
    $currency = 'USD';
} else {
    $currency = 'USD/ZWG';
}
// : 
$pdf = new PDF($link, $departments, $currency, $pay_run_date, $period_id);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '-Leave-Evaluation-Report-Days-Only.pdf';
$pdf->Output($dest = '', $name = $filename);
