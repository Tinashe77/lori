<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/mixed-functions.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{
    private  $period_id;
    private $leaves;
    private $pay_run_date;

    public function __construct($period_id, $leaves, $pay_run_date)
    {
        parent::__construct('L');
        $this->period_id = $period_id;
        $this->leaves = $leaves;
        $this->pay_run_date = $pay_run_date;
    }

    function Header()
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
        $this->Cell(10, 5, "LEAVE MAX WARNING REPORT", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, 'All Records', 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
        $this->Ln(5);


        $this->Rect(5, 5, 287, 200);

        $colWidths = [30, 60, 30, 30, 80,];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Emp Code', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Name', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'Days', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'Max', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'Comments', 'B', 1, 'L');
    }


    function CreateBody()
    {
        $colWidths = [30, 60, 30, 30, 80,];

        $this->SetFont('Arial', '', 10);
        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Leave Type: Leave Due', '', 1, 'L');
        // Loop through the maximum count
        {
            foreach ($this->leaves as $lv) {
                $this->Cell(10);
                $this->Cell($colWidths[0], 5, system_id(CENTER_NAME, $lv['employee_id']), '', 0, 'L');
                $this->Cell($colWidths[1], 5, strtoupper($lv['surname'] . ',' . strtoupper(shortenToInitials($lv['firstname']))), '', 0, 'L');
                $this->Cell($colWidths[2], 5, $lv['balancecf'], '', 0, 'L');
                $this->Cell($colWidths[3], 5, '150', '', 0, 'L');
                $this->Cell($colWidths[4], 5, 'Approaching Max - ' . number_format(150 - $lv['balancecf'], 2) . ' days remaining', '', 1, 'L');
            }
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
if (!$period_id) {
    echo 'Error while fetching period id, please try again';
    exit();
}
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
// : leaves data
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT cc.center_id, cc.center_name, emp.employee_id, emp.firstname, emp.surname, emp.leave_entitlement, emp.leave_acrrued_rate, pl.period_id, pl.days_taken, pl.balancecf FROM accounting_period_leave_balances AS pl INNER JOIN employees AS emp ON emp.employee_id = pl.employee_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE pl.period_id = $period_id;";
} else {
    $sql = "SELECT cc.center_id, cc.center_name, emp.employee_id, emp.firstname, emp.surname, emp.leave_entitlement, emp.leave_acrrued_rate, pl.period_id, pl.days_taken, pl.balancecf FROM accounting_period_leave_balances AS pl INNER JOIN employees AS emp ON emp.employee_id = pl.employee_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE pl.period_id = $period_id AND emp.center_id = {$_SESSION['center_id']};";
}
$result = mysqli_query($link, $sql);
$leaves = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : 
$pdf = new PDF($period_id, $leaves, $pay_run_date);
$pdf->AddPage();
$pdf->CreateBody();
$filename = system_id(CENTER_NAME, $period_id) . '_Employee-Leave-Max-Warning-Report.pdf';
$pdf->Output($dest = '', $name = $filename);
