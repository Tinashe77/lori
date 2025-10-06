<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';
include 'classes/mixed-functions.php';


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
        $this->period_id = $period_id;
        $this->currency = $currency;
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
        $this->Cell(10, 5, "LEAVE EVALUATION TOTALS ONLY", 0, 1, 'L');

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


        $this->Rect(5, 5, 287, 200);
    }


    function CreateBody()
    {
        $colWidths = [90, 55, 55, 55,];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Department', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Leave Due', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'Leave Value', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'Forex Value', 'B', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Ln(5);
        $this->SetFont('Arial', '', 10);
        $grandTotalLeaves = 0; {
            foreach ($this->departments as $dept) {

                $leave_data = departments_period_leave_data($this->link, $this->period_id, $dept['dept_id']);
                $totalleaves = 0;
                foreach ($leave_data as $data) {
                    $totalleaves += $data['balancecf'];
                }

                $this->Cell(10);
                $this->Cell($colWidths[0], 9, $dept['dept_name'], '', 0, 'L');
                $this->Cell($colWidths[1], 9, number_format($totalleaves, 2), '', 0, 'L');
                $this->Cell($colWidths[2], 9, number_format(0, 2), '', 0, 'L');
                $this->Cell($colWidths[3], 9,  number_format(0, 2), '', 1, 'L');

                $grandTotalLeaves += $totalleaves;
            }
            $this->Ln(5);
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, CENTER_NAME . " TOTALS", '', 0, 'L');
            $this->Cell($colWidths[1], 9, number_format($grandTotalLeaves, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format(0, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[3], 9,  number_format(0, 2), 'TB', 1, 'L');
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
$pdf->CreateBody();
$filename = system_id(CENTER_NAME, $period_id) . '-Leave-Evaluation-Report-Totals.pdf';
$pdf->Output($dest = '', $name = $filename);
