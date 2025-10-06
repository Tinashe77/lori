<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';
include 'classes/mixed-functions.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $period_start;
    private $period_end;
    private $currency;
    private $periods;
    private $departments;
    private $extras;
    private $leaves;
    private $month_name;
    private $payroll_id;

    public function __construct($period_start, $period_end,  $currency, $periods, $departments, $extras, $leaves, $month_name, $payroll_id)
    {
        parent::__construct('L');
        $this->period_start = $period_start;
        $this->period_end = $period_end;
        $this->periods = $periods;
        $this->currency = $currency;
        $this->departments = $departments;
        $this->extras = $extras;
        $this->leaves = $leaves;
        $this->month_name = $month_name;
        $this->payroll_id = $payroll_id;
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
        $this->Cell(10, 5, "LEAVE BY TYPE REPORT", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, 'From ' . CENTER_NAME . ' To ' . CENTER_NAME, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s') . '- Confirmed', 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . date('d/m/Y'), 0, 1, 'L');
        $this->Ln(5);


        $this->Rect(5, 5, 287, 200);
    }


    function CreateBody()
    {
        $colWidths = [20, 40, 30, 30, 60, 30, 30, 50];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Emp Code', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Name', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'Leave Due', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'Days Taken', 'B', 0, 'L');
        $this->Cell($colWidths[5], 9, 'From Date    ', 'B', 0, 'L');
        $this->Cell($colWidths[6], 9, 'To Date', 'B', 0, 'L');
        $this->Cell($colWidths[7], 9, 'Comments', 'B', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Ln(5);
        $this->SetFont('Arial', '', 10);
        $grandTotalEarnings = 0;
        $grandTotalDeductions = 0;
        $grandTotalNetPaid = 0;

        // Loop through the maximum count
        {
            $total_cill_days = 0;
            $total_annual_days = 0;
            $leaves = $this->leaves->getLeavesApplicationsByMonth($this->month_name, $this->payroll_id);
            $cill_leaves = array_filter($leaves, function ($leave) {
                return $leave['leave_type'] == 'C.I.L.L';
            });
            $annual_leaves = array_filter($leaves, function ($leave) {
                return $leave['leave_type'] == 'ANNUAL';
            }); {
                if (count($cill_leaves) > 0) {
                    $this->Cell(10);
                    $this->Cell($colWidths[0], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[1], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[2], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[4], 9, 'A - ' . $cill_leaves[0]['leave_type'], '', 0, 'C');
                    $this->Cell($colWidths[5], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[6], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[7], 9, '', '', 1, 'L');

                    foreach ($cill_leaves as $employee) {

                        $employee_id = $employee['employee_id'];

                        $leave_due = $this->leaves->getEmplogetLeaveOfEachEmployeeyeeLeaveDue($employee_id, $this->month_name, $this->payroll_id);
                        $centre_name = $this->leaves->getCenterName($employee['center_id']);
                        $emp_code = shortenToInitials($centre_name) . str_pad($employee_id, 4, '0', STR_PAD_LEFT);

                        $this->Cell(10);
                        $this->Cell($colWidths[0], 5, $emp_code, '', 0, 'L');
                        $this->Cell($colWidths[1], 5, strtoupper($employee['surname'] . ',' . shortenToInitials($employee['firstname'])), '', 0, 'L');
                        $this->Cell($colWidths[2], 5, $leave_due['balancecf'], '', 0, 'L');
                        $this->Cell($colWidths[4], 5, $leave_due['days_taken'], '', 0, 'L');
                        $this->Cell($colWidths[5], 5, $employee['date_from'], '', 0, 'L');
                        $this->Cell($colWidths[6], 5, $employee['date_to'], '', 0, 'L');
                        $this->Cell($colWidths[7], 5, '', '', 1, 'L');

                        $total_cill_days += $leave_due['balancecf'];
                    }
                } elseif (count($annual_leaves) > 0) {
                    $this->Cell(10);
                    $this->Cell($colWidths[0], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[1], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[2], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[4], 9, 'A - ' . $annual_leaves[0]['leave_type'], '', 0, 'C');
                    $this->Cell($colWidths[5], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[6], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[7], 9, '', '', 1, 'L');

                    foreach ($annual_leaves as $employee) {

                        $employee_id = $employee['employee_id'];

                        $leave_due = $this->leaves->getEmplogetLeaveOfEachEmployeeyeeLeaveDue($employee_id, $this->month_name, $this->payroll_id);
                        $centre_name = $this->leaves->getCenterName($employee['center_id']);
                        $emp_code = shortenToInitials($centre_name) . str_pad($employee_id, 4, '0', STR_PAD_LEFT);

                        $this->Cell(10);
                        $this->Cell($colWidths[0], 5, $emp_code, '', 0, 'L');
                        $this->Cell($colWidths[1], 5, strtoupper($employee['surname'] . ',' . shortenToInitials($employee['firstname'])), '', 0, 'L');
                        $this->Cell($colWidths[2], 5, $leave_due['balancecf'], '', 0, 'L');
                        $this->Cell($colWidths[4], 5, $leave_due['days_taken'], '', 0, 'L');
                        $this->Cell($colWidths[5], 5, $employee['date_from'], '', 0, 'L');
                        $this->Cell($colWidths[6], 5, $employee['date_to'], '', 0, 'L');
                        $this->Cell($colWidths[7], 5, '', '', 1, 'L');

                        $total_annual_days += $leave_due['balancecf'];
                    }
                }
            }
            $this->Ln(5);
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, '', '', 0, 'L');
            $this->Cell($colWidths[4], 5, '***SUMMARY***', '', 0, 'C');
            $this->Cell($colWidths[4], 5, '', '', 0, 'L');
            $this->Cell($colWidths[5], 5, '', '', 0, 'L');
            $this->Cell($colWidths[6], 5, '', '', 0, 'L');
            $this->Cell($colWidths[7], 5, '', '', 1, 'L');


            $this->Ln(5);
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, 'Description', 'B', 0, 'L');
            $this->Cell($colWidths[4], 5, '', 'B', 0, 'L');
            $this->Cell($colWidths[4], 5, 'Days', 'B', 0, 'R');
            $this->Cell($colWidths[5], 5, '', '', 0, 'L');
            $this->Cell($colWidths[6], 5, '', '', 0, 'L');
            $this->Cell($colWidths[7], 5, '', '', 1, 'L');

            $this->Ln(2);
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, 'A - C.I.L.L', '', 0, 'L');
            $this->Cell($colWidths[4], 5, '', '', 0, 'L');
            $this->Cell($colWidths[4], 5, $total_cill_days, '', 0, 'R');
            $this->Cell($colWidths[5], 5, '', '', 0, 'L');
            $this->Cell($colWidths[6], 5, '', '', 0, 'L');
            $this->Cell($colWidths[7], 5, '', '', 1, 'L');

            $this->Ln(2);
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, '', '', 0, 'L');
            $this->Cell($colWidths[1], 5, '', '', 0, 'L');
            $this->Cell($colWidths[2], 5, 'B - ANNUAL', 'B', 0, 'L');
            $this->Cell($colWidths[4], 5, '', 'B', 0, 'L');
            $this->Cell($colWidths[4], 5, $total_annual_days, 'B', 0, 'R');
            $this->Cell($colWidths[5], 5, '', '', 0, 'L');
            $this->Cell($colWidths[6], 5, '', '', 0, 'L');
            $this->Cell($colWidths[7], 5, '', '', 1, 'L');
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
// : read set go
// if (!isset($_GET['payroll-id']) || empty($_GET['payroll-id'])) {
//     header('Location:../payroll-cost-report.php');
//     exit;
// }

// : decode data
// echo base64_decode('MjAyNC0wNi0wMQ');
$payroll_id = base64_decode($_GET['payroll-id']);
$period_start = base64_decode($_GET['period-start']);
$period_end = base64_decode($_GET['period-end']);
$month_name = base64_decode($_GET['month-name']);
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

$extras = new PayrollDepartmentExtras($link);
$leaves = new LeaveAndReports($link);
// : check center
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM departments ORDER BY dept_name ASC;";
} else {
    $sql = "SELECT * FROM departments WHERE dept_id IN(SELECT department_id FROM employees WHERE center_id = {$_SESSION['center_id']}) ORDER BY dept_name ASC;";
}
$result = mysqli_query($link, $sql);
$departments = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : 
$pdf = new PDF($period_start, $period_end,  $currency, $periods, $departments, $extras, $leaves, $month_name, $payroll_id);
$pdf->AddPage();
$pdf->CreateBody();
$filename = 'leave-type-by-report.pdf';
$pdf->Output($dest = '', $name = $filename);
