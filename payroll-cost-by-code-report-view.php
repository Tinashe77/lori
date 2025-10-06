<?php
require 'vendor/autoload.php';
// include 'layouts/session.php';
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
        $this->Cell(20, 5,'RHI', 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, "", 0, 1, 'L');
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell(15);
        $this->Cell(95);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "COST BY CODE REPORT", 0, 1, 'L');
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, '', 0, 1, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s') . '- Confirmed', 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . date('d/m/Y'), 0, 1, 'L');
        $this->Ln(7);
        $this->Cell(10);
        $this->Cell(100, 1, 'RHI', 0, 0, 'L');
        $this->Cell(100, 1, '010 BASIC PAY', 0, 0, 'L');
        $this->Ln(7);
        $this->Rect(5, 5, 287, 200);
    }


    function CreateBody(){
        $colWidths = [50, 100, 50, 60, 30, 30, 30, 30, 30];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Emp Code', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Name', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'Amount', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'Add.Info', 'B', 1, 'L');
        $this->Ln(5);
        $this->SetFont('Arial', '', 10);

        for($i = 0; $i <= 5; $i++){
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'EL004', '', 0, 'L');
            $this->Cell($colWidths[1], 9, 'GAMBURA, B', '', 0, 'L');
            $this->Cell($colWidths[2], 9, '4,302.91', '', 0, 'L');
            $this->Cell($colWidths[3], 9, '', '', 1, 'L');
           
        }
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, '', '', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Totals     ', '', 0, 'R');
        $this->Cell($colWidths[2], 9, '38,263.13', 'T', 0, 'L');
        $this->Cell($colWidths[3], 9, '', '', 1, 'L');

}

    // function CreateBody()
    // {
    //     $colWidths = [60, 50, 20, 60, 40, 40, 20];
    //     $this->SetFillColor(192, 192, 192);
    //     $this->SetFont('Arial', 'B', 10);
    //     $this->Cell(10);
    //     $this->Cell($colWidths[0], 9, 'Department Name', 'B', 0, 'L');
    //     $this->Cell(30, 9, 'Earnings', 'B', 0, 'L');
    //     $this->Cell(30, 9, 'Deductions', 'B', 0, 'L');
    //     $this->Cell($colWidths[3], 9, 'Net Paid', 'B', 0, 'L');
    //     $this->Cell($colWidths[4], 9, 'Co. Contrib', 'B', 0, 'L');
    //     $this->Cell($colWidths[5], 9, 'Additional Infor', 'B', 1, 'L');
    //     $this->SetFont('Arial', '', 10);
    //     $this->Ln(5);
    //     $this->SetFont('Arial', '', 10);
    //     $grandTotalEarnings = 0;
    //     $grandTotalDeductions = 0;
    //     $grandTotalNetPaid = 0;
    //     // Loop through the maximum count
    //     foreach ($this->departments as $dept) {

    //         $deductionTotal = 0;
    //         $earningTotal = 0;
    //         $employees_count = 0;
    //         $dept_id = $dept['dept_id'];
    //         $currency = $this->currency;
    //         foreach ($this->periods as $period) {
    //             // 
    //             $period_id = $period['period_id'];
    //             // 
    //             $earnings = $this->extras->get_dept_transactions($period_id, $dept_id, '+');
    //             $earnings_defaults = $this->extras->get_default_employee_amounts($period_id, '+');
    //             // 
    //             $deductions = $this->extras->get_dept_transactions($period_id, $dept_id, '-');
    //             $deductions_defaults = $this->extras->get_default_employee_amounts($period_id, '-');
    //             //
    //             $employees_count = $this->extras->get_period_dept_employee_count($period_id, $dept_id);
    //             // on default transactions multiply number of employees for each total amount
    //             $deductionTotal += ($deductions[$currency] + ($deductions_defaults[$currency] * $employees_count));
    //             $earningTotal += ($earnings[$currency] + ($earnings_defaults[$currency] * $employees_count));
    //             // 

    //         }

    //         $this->Cell(10);
    //         $this->Cell($colWidths[0], 5, str_replace('&amp;', '&', $dept['dept_name']), '', 0, 'L');
    //         $this->Cell(30, 5, number_format($earningTotal, 2), '', 0, 'L');
    //         $this->Cell(30, 5, number_format($deductionTotal, 2), '', 0, 'L');
    //         $this->Cell($colWidths[3], 5, number_format(($earningTotal - $deductionTotal), 2), '', 0, 'L');
    //         $this->Cell($colWidths[4], 5, number_format(0, 2), '', 0, 'L');
    //         $this->Cell($colWidths[5], 5, '', '', 1, 'L');

    //         $grandTotalEarnings += $earningTotal;
    //         $grandTotalDeductions += $deductionTotal;
    //     }
    //     $grandTotalNetPaid = $grandTotalEarnings - $grandTotalDeductions;
    //     $this->Ln(10);
    //     $this->Cell(10);
    //     $this->Cell($colWidths[0], 10, '', '', 0, 'L');
    //     $this->Cell($colWidths[1], 10, '', 'B', 0, 'L');
    //     $this->Cell($colWidths[2], 10, 'Totals', 'B', 1, 'L');

    //     $this->Cell(10);
    //     $this->Cell($colWidths[0], 10, '', '', 0, 'L');
    //     $this->Cell($colWidths[1], 10, 'EARNINGS', '', 0, 'L');
    //     $this->SetFont('Arial', 'B', 10);
    //     $this->Cell($colWidths[2], 10,  number_format($grandTotalEarnings, 2), '', 1, 'L');
    //     $this->SetFont('Arial', '', 10);
    //     $this->Cell(10);
    //     $this->Cell($colWidths[0], 10, '', '', 0, 'L');
    //     $this->Cell($colWidths[1], 10, 'DEDUCTIONS', '', 0, 'L');
    //     $this->SetFont('Arial', 'B', 10);
    //     $this->Cell($colWidths[2], 10,  number_format($grandTotalDeductions, 2), '', 1, 'L');
    //     $this->SetFont('Arial', '', 10);
    //     $this->Cell(10);
    //     $this->Cell($colWidths[0], 10, '', '', 0, 'L');
    //     $this->Cell($colWidths[1], 10, 'NET PAY', '', 0, 'L');
    //     $this->SetFont('Arial', 'B', 10);
    //     $this->Cell($colWidths[2], 10,  number_format($grandTotalNetPaid, 2), '', 1, 'L');
    //     $this->SetFont('Arial', '', 10);
    // }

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
// $sql = "SELECT * FROM payroll_accounting_periods WHERE ('$period_start' BETWEEN period_start AND period_end OR '$period_end' BETWEEN period_start AND period_end OR period_start BETWEEN'$period_start' AND '$period_end' OR period_end BETWEEN'$period_start' AND '$period_end' ) AND payroll_id = $payroll_id;";
// $result = mysqli_query($link, $sql);
// $periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
// mysqli_free_result($result);
// // 
// if (!$periods) {
//     echo 'Error while fetching payroll period  details, please try again';
//     exit();
// }
// //:
// $extras = new PayrollDepartmentExtras($link);
// // : check center
// if ($_SESSION['center_id'] == 0) {
//     $sql = "SELECT * FROM departments ORDER BY dept_name ASC;";
// } else {
//     $sql = "SELECT * FROM departments WHERE dept_id IN(SELECT department_id FROM employees WHERE center_id = {$_SESSION['center_id']}) ORDER BY dept_name ASC;";
// }
// $result = mysqli_query($link, $sql);
// $departments = mysqli_fetch_all($result, MYSQLI_ASSOC);
// mysqli_free_result($result);
// : 

$periods = 1;
$departments = 6;
$extras = 1;
$pdf = new PDF($period_start, $period_end,  $currency, $periods, $departments, $extras);
$pdf->AddPage();
$pdf->CreateBody();
$filename = 
'payroll-cost-by-code-report    .pdf';
$pdf->Output($dest = '', $name = $filename);
