<?php
require 'vendor/autoload.php';
include 'layouts/session.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $link;
    private $period_id;
    private $departments;
    private $pay_run_date;

    public function __construct($link, $period_id, $departments, $pay_run_date)
    {
        parent::__construct('L');
        $this->link = $link;
        $this->period_id = $period_id;
        $this->departments = $departments;
        $this->pay_run_date = $pay_run_date;
    }

    function HeaderData()
    {
        $this->Cell(90);
        $this->Image(LOGO, 125, 7, 60, 15);
        $this->Cell(140);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, '', 0, 1);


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
        $this->Cell(10, 5, "EMPLOYMENT REQUISITION - WITH BUDGET", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, 'All', 0, 1, 'L');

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

        foreach ($this->departments as $dept) {
            $colWidths = [30, 30, 30, 30, 60, 30, 30];
            $this->SetFillColor(192, 192, 192);
            $this->SetFont('Arial', 'B', 10);
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'Department', 'B', 0, 'L');
            $this->Cell($colWidths[1], 9, 'Emp Code', 'B', 0, 'L');
            $this->Cell(40, 9, 'Name', 'B', 0, 'L');
            $this->Cell($colWidths[3], 9, 'Emp Status', 'B', 0, 'L');
            $this->Cell($colWidths[4], 9, 'Occupation', 'B', 0, 'L');
            $this->Cell($colWidths[5], 9, 'Date Hired', 'B', 0, 'L');
            $this->Cell($colWidths[6], 9, 'Cease Date', 'B', 1, 'L');
            $this->SetFont('Arial', '', 10);
            // : 
            $this->Ln(5);
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, strtoupper($dept['dept_name']), '', 1, 'L');
            $this->Cell(30);
            $this->Cell($colWidths[0], 5, 'Section: SECTION 1', '', 1, 'L');
            $employees = departments_requisition_report($this->link, $this->period_id, $dept['dept_id']);
            foreach ($employees as $emp) {
                $this->Cell(10);
                $this->Cell($colWidths[0], 5, '', '', 0, 'L');
                $this->Cell($colWidths[1], 5, system_id($emp['center_name'], $emp['employee_id']), '', 0, 'L');
                $this->Cell(40, 5, strtoupper($emp['surname']) . ', ' . shortenToInitials($emp['firstname']), '', 0, 'L');
                $this->Cell($colWidths[3], 5, strtoupper($emp['employment_status']), '', 0, 'L');
                $this->Cell($colWidths[4], 5, strtoupper($emp['position_name']), '', 0, 'L');
                $this->Cell($colWidths[5], 5, date('d/m/Y', strtotime($emp['joining_date'])), '', 0, 'L');
                $cease_date = isset($emp['is_ex_on']) ? date('d/m/Y', strtotime($emp['is_ex_on'])) : '';
                $this->Cell($colWidths[6], 5, $cease_date, '', 1, 'L');
            }
            $this->Ln(5);
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, '', '', 0, 'L');
            $this->Cell($colWidths[4], 5, 'Head Count: ' . count($employees), '', 1, 'L');

            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, '', '', 0, 'L');
            $this->Cell($colWidths[4], 5, 'Budget Head:', '', 1, 'L');

            $this->Ln(5);
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, 'Department Totals for: ' . strtoupper($dept['dept_name']), '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, '', '', 0, 'L');
            $this->Cell($colWidths[4], 5, 'Total Head Count: ' . count($employees), '', 1, 'L');
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, '', '', 0, 'L');
            $this->Cell($colWidths[4], 5, 'Budget Heads:', '', 0, 'L');
            $this->Cell($colWidths[5], 5, 'Variance', '', 1, 'L');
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
// departments
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM departments WHERE dept_id IN(SELECT department_id FROM employees WHERE employee_id IN(SELECT employee_id FROM payslips WHERE period_id = $period_id)) ORDER BY dept_name ASC;";
} else {
    $sql = "SELECT * FROM departments WHERE dept_id IN(SELECT department_id FROM employees WHERE center_id = {$_SESSION['center_id']} AND employee_id IN(SELECT employee_id FROM payslips WHERE period_id = $period_id)) ORDER BY dept_name ASC;";
}
$result = mysqli_query($link, $sql);
$departments = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : 
$pdf = new PDF($link, $period_id, $departments, $pay_run_date);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '_Employment-Requisition-With-Budget.pdf';
$pdf->Output($dest = '', $name = $filename);
