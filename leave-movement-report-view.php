<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $period_start;
    private $period_end;
    private $currency;
    private $periods;
    private $departments;
    private $extras;

    public function __construct($period_start, $period_end,  $currency, $periods, $departments, $extras)
    {
        parent::__construct('L');
        $this->period_start = $period_start;
        $this->period_end = $period_end;
        $this->periods = $periods;
        $this->currency = $currency;
        $this->departments = $departments;
        $this->extras = $extras;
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
        $this->Cell(10, 5, "LEAVE REPORT MOVEMENT", 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s') . '- Confirmed', 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . date('d/m/Y'), 0, 1, 'L');
        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "GRAND TOTALS", 0, 1, 'L');
        $this->Ln(5);


        $this->Rect(5, 5, 287, 200);
    }


    function CreateBody()
    {
        $colWidths = [20, 30, 17, 17, 17, 17, 17, 17, 17, 17, 17, 17, 17, 17, 17];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(10);
        $this->Cell($colWidths[0], 5, 'Emp', 'TL', 0, 'L');
        $this->Cell($colWidths[1], 5, '', 'TL', 0, 'L');
        $this->Cell($colWidths[2] + $colWidths[3], 5, 'Pay Rate', 'TL', 0, 'C');
        $this->Cell($colWidths[4], 5, '', 'TL', 0, 'L');
        $this->Cell($colWidths[5] + $colWidths[6], 5, 'Bal B/F', 'TL', 0, 'C');
        $this->Cell($colWidths[7] + $colWidths[8], 5, 'Accrued', 'TL', 0, 'C');
        $this->Cell($colWidths[9] + $colWidths[10], 5, 'Taken', 'TL', 0, 'C');
        $this->Cell($colWidths[11] + $colWidths[12], 5, 'CILL', 'TL', 0, 'C');
        $this->Cell($colWidths[13] + $colWidths[14], 5, 'CILL', 'TLR', 1, 'C');

        $this->Cell(10);
        $this->Cell($colWidths[0], 6, 'Code', 'LB', 0, 'L');
        $this->Cell($colWidths[1], 6, 'Name', 'LB', 0, 'L');
        $this->Cell($colWidths[2], 6, 'Current', 'LB', 0, 'L');
        $this->Cell($colWidths[3], 6, 'Old', 'B', 0, 'L');
        $this->Cell($colWidths[4], 6, 'Variance', 'LB', 0, 'L');
        $this->Cell($colWidths[5], 6, 'Days', 'LB', 0, 'L');
        $this->Cell($colWidths[6], 6, 'Values', 'B', 0, 'L');
        $this->Cell($colWidths[7], 6, 'Days', 'LB', 0, 'L');
        $this->Cell($colWidths[8], 6, 'Values', 'B', 0, 'L');
        $this->Cell($colWidths[9], 6, 'Days', 'LB', 0, 'L');
        $this->Cell($colWidths[10], 6, 'Values', 'B', 0, 'L');
        $this->Cell($colWidths[11], 6, 'Days', 'LB', 0, 'L');
        $this->Cell($colWidths[12], 6, 'Values', 'B', 0, 'L');
        $this->Cell($colWidths[13], 6, 'Days', 'LB', 0, 'L');
        $this->Cell($colWidths[14], 6, 'Values', 'RB', 1, 'L');





        $this->SetFont('Arial', '', 7);
        $grandTotalEarnings = 0;
        $grandTotalDeductions = 0;
        $grandTotalNetPaid = 0;  // Loop through the maximum count
        {
            foreach ($this->departments as $dept) {

                $deductionTotal = 0;
                $earningTotal = 0;
                $employees_count = 0;
                $dept_id = $dept['dept_id'];
                $currency = $this->currency;
                foreach ($this->periods as $period) {
                    // 
                    $period_id = $period['period_id'];
                    // 
                    $earnings = $this->extras->get_dept_transactions($period_id, $dept_id, '+');
                    $earnings_defaults = $this->extras->get_default_employee_amounts($period_id, '+');
                    // 
                    $deductions = $this->extras->get_dept_transactions($period_id, $dept_id, '-');
                    $deductions_defaults = $this->extras->get_default_employee_amounts($period_id, '-');
                    //
                    $employees_count = $this->extras->get_period_dept_employee_count($period_id, $dept_id);
                    // on default transactions multiply number of employees for each total amount
                    $deductionTotal += ($deductions[$currency] + ($deductions_defaults[$currency] * $employees_count));
                    $earningTotal += ($earnings[$currency] + ($earnings_defaults[$currency] * $employees_count));
                    // 

                }

                $this->Cell(10);
                $this->Cell($colWidths[0], 6, 'EL089', '', 0, 'L');
                $this->Cell($colWidths[1], 6, 'KAZINGUVU, P', '', 0, 'L');
                $this->Cell($colWidths[2], 6, '5,376.28', '', 0, 'L');
                $this->Cell($colWidths[3], 6, '8,683,930.00', '', 0, 'L');
                $this->Cell($colWidths[4], 6, '3,740,820.86', '', 0, 'L');
                $this->Cell($colWidths[5], 6, '41.17', '', 0, 'L');
                $this->Cell($colWidths[6], 6, '0.00', '', 0, 'L');
                $this->Cell($colWidths[7], 6, '2.170', '', 0, 'L');
                $this->Cell($colWidths[8], 6, '0.00', '', 0, 'L');
                $this->Cell($colWidths[9], 6, '0.00', '', 0, 'L');
                $this->Cell($colWidths[10], 6, '0.00', '', 0, 'L');
                $this->Cell($colWidths[11], 6, '0.00', '', 0, 'L');
                $this->Cell($colWidths[12], 6, '0.00', '', 0, 'L');
                $this->Cell($colWidths[13], 6, '43.33', '', 0, 'L');
                $this->Cell($colWidths[14], 6, '0.00', '', 1, 'L');

                $grandTotalEarnings += $earningTotal;
                $grandTotalDeductions += $deductionTotal;
            }
            $grandTotalNetPaid = $grandTotalEarnings - $grandTotalDeductions;

            $this->Cell(10);
            $this->Cell($colWidths[0] - 10, 6, '', '', 0, 'L');
            $this->Cell($colWidths[1] + 10, 6, 'ADMINISTRATION: TOTALS >>>', '', 0, 'L');
            $this->Cell($colWidths[2], 6, '', '', 0, 'L');
            $this->Cell($colWidths[3], 6, '', '', 0, 'L');
            $this->Cell($colWidths[4], 6, '3,740,820.86', 'T', 0, 'L');
            $this->Cell($colWidths[5], 6, '69.33', 'T', 0, 'L');
            $this->Cell($colWidths[6], 6, '0.00', 'T', 0, 'L');
            $this->Cell($colWidths[7], 6, '4.33', 'T', 0, 'L');
            $this->Cell($colWidths[8], 6, '0.00', 'T', 0, 'L');
            $this->Cell($colWidths[9], 6, '0.00', 'T', 0, 'L');
            $this->Cell($colWidths[10], 6, '0.00', 'T', 0, 'L');
            $this->Cell($colWidths[11], 6, '0.00', 'T', 0, 'L');
            $this->Cell($colWidths[12], 6, '0.00', 'T', 0, 'L');
            $this->Cell($colWidths[13], 6, '73.66', 'T', 0, 'L');
            $this->Cell($colWidths[14], 6, '0.00', 'T', 1, 'L');
        }
        $this->Ln(5);
        $this->Cell(10);
        $this->Cell($colWidths[0] - 10, 6, '', '', 0, 'L');
        $this->Cell($colWidths[1] + 10, 6, CENTER_NAME.' TOTALS >>>', '', 0, 'L');
        $this->Cell($colWidths[2], 6, '', '', 0, 'L');
        $this->Cell($colWidths[3], 6, '', '', 0, 'L');
        $this->Cell($colWidths[4], 6, '4,199,858.66', 'T', 0, 'L');
        $this->Cell($colWidths[5], 6, '359.23', 'T', 0, 'L');
        $this->Cell($colWidths[6], 6, '2,614,093.34', 'T', 0, 'L');
        $this->Cell($colWidths[7], 6, '24.25', 'T', 0, 'L');
        $this->Cell($colWidths[8], 6, '653,815.72', 'T', 0, 'L');
        $this->Cell($colWidths[9], 6, '15.00', 'T', 0, 'L');
        $this->Cell($colWidths[10], 6, '0.00', 'T', 0, 'L');
        $this->Cell($colWidths[11], 6, '0.00', 'T', 0, 'L');
        $this->Cell($colWidths[12], 6, '0.00', 'T', 0, 'L');
        $this->Cell($colWidths[13], 6, '368.48', 'T', 0, 'L');
        $this->Cell($colWidths[14], 6, '3,267,909.06', 'BT', 1, 'L');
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
$pdf = new PDF($period_start, $period_end,  $currency, $periods, $departments, $extras);
$pdf->AddPage();
$pdf->CreateBody();
$filename = 'leave-movement-report.pdf';
$pdf->Output($dest = '', $name = $filename);
