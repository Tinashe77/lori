<?php
require 'vendor/autoload.php';
include 'layouts/session.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $retirements;
    private $pay_run_date;

    public function __construct($retirements, $pay_run_date)
    {
        parent::__construct('L');
        $this->retirements = $retirements;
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
        $this->Cell(10, 5, "EMPLOYEE RETIREMENT WARNINGS REPORT", 0, 1, 'L');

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
        $colWidths = [50, 50, 50, 30, 30, 60, 60, 60];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Emp Code', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'First Name(s)', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'Surname', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'Date Hired', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'D.O.B', 'B', 0, 'L');
        $this->Cell($colWidths[5], 9, 'Payslip Message', 'B', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Ln(5);
        $this->SetFont('Arial', '', 10);
        foreach ($this->retirements as $emp) {
            //

            $this->Cell(10);
            $this->Cell($colWidths[0], 5, system_id($emp['center_name'], $emp['employee_id']), '', 0, 'L');
            $this->Cell($colWidths[1], 5, strtoupper($emp['firstname']), '', 0, 'L');
            $this->Cell($colWidths[2], 5,  strtoupper($emp['surname']), '', 0, 'L');
            $this->Cell($colWidths[3], 5, date("d/m/Y", strtotime($emp['joining_date'])), '', 0, 'L');
            $this->Cell($colWidths[4], 5, date("d/m/Y", strtotime($emp['dob'])), '', 0, 'L');
            $this->Cell($colWidths[5], 5, 'You are about to retire in ' . $emp['days_left'] . ' days', '', 1, 'L');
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
if (!isset($_GET['period-id']) || empty($_GET['period-id'])) {
    echo 'Error while fetching payroll period details, please try again - missing period id';
    exit();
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

// : retirements
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT e.employee_id, e.firstname, e.surname, e.dob, e.joining_date, c.center_id, c.center_name, DATE_ADD(e.dob, INTERVAL 65 YEAR) AS retirement_date, DATEDIFF(DATE_ADD(e.dob, INTERVAL 65 YEAR), CURDATE()) AS days_left FROM employees AS e INNER JOIN costcenters AS c ON c.center_id = e.center_id WHERE DATE_ADD(e.dob, INTERVAL 65 YEAR) > CURDATE() AND DATEDIFF(DATE_ADD(e.dob, INTERVAL 65 YEAR), CURDATE()) < 180 ORDER BY days_left;";
} else {
    $sql = "SELECT e.employee_id, e.firstname, e.surname, e.dob, e.joining_date, c.center_id, c.center_name, DATE_ADD(e.dob, INTERVAL 65 YEAR) AS retirement_date, DATEDIFF(DATE_ADD(e.dob, INTERVAL 65 YEAR), CURDATE()) AS days_left FROM employees AS e INNER JOIN costcenters AS c ON c.center_id = e.center_id WHERE e.center_id = {$_SESSION['center_id']} AND DATE_ADD(e.dob, INTERVAL 65 YEAR) > CURDATE() AND DATEDIFF(DATE_ADD(e.dob, INTERVAL 65 YEAR), CURDATE()) < 180 ORDER BY days_left;";
}
$result = mysqli_query($link, $sql);
$retirements = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : 
$pdf = new PDF($retirements, $pay_run_date);
$pdf->AddPage();
$pdf->CreateBody();
$filename = system_id(CENTER_NAME, $period_id) . '_Employee-Retirement-Warnings-Report.pdf';
$pdf->Output($dest = '', $name = $filename);
