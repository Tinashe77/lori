<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';
include 'classes/mixed-functions.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{
    private $codes;
    private $currency;
    private $pay_run_date;
    private $link;

    public function __construct($codes, $currency, $pay_run_date, $link)
    {
        parent::__construct('L');
        $this->codes = $codes;
        $this->currency = $currency;
        $this->pay_run_date = $pay_run_date;
        $this->link = $link;
    }

    function HeaderData()
    {
        $this->Cell(90);
        $this->Image(LOGO, 125, 7, 60, 15);
        $this->Cell(140);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, $this->currency == 'ZWL' ? 'ZWG' : 'USD', 0, 1);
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
        $this->Cell(10, 5, "COST BY CODE REPORT", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, 'From ' . CENTER_NAME . ' To ' . CENTER_NAME, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
    }

    function CreateBody()
    {
        foreach ($this->codes as $code) {
             // $this->Rect(5, 5, 287, 200);
            $colWidths = [60, 55, 50, 70];
            $this->Ln(10);
            $this->SetFont('Arial', 'B', 10);
            $this->Cell(10);
            $this->Cell(18, 1, CENTER_NAME, 0, 0, 'L');
            $this->Cell(50, 1, '', 0, 0, 'L');
            $this->Cell(20);
            $this->Cell(30, 1, strtoupper($code['code_number'].' - '.$code['code_name']), '', 0, 'L');
            $this->Ln(5);
            $this->SetFillColor(192, 192, 192);
            
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, 'Emp Code', 'B', 0, 'L');
            $this->Cell($colWidths[1], 9, 'Name', 'B', 0, 'L');
            $this->Cell($colWidths[3], 9, 'Amount', 'B', 0, 'L');
            $this->Cell($colWidths[2], 9, 'Add Info', 'B', 1, 'L');
            // 
            $this->SetFont('Arial', '', 10);
            $this->Ln(5);
            $this->SetFont('Arial', '', 10);
            $employees = employees_code_report($this->link, $code['period_id'], $code['code_id'], $this->currency);
            $codeTotal = 0;
            foreach ($employees as $emp) {
                $emp_code = system_id(CENTER_NAME, $emp['employee_id']);
                $this->Cell(10);
                $this->Cell($colWidths[0], 5, $emp_code, '', 0, 'L');
                $this->Cell($colWidths[1], 5, strtoupper($emp['surname'] . ', ' . shortenToInitials($emp['firstname'])), '', 0, 'L');
                $this->Cell($colWidths[2], 5, number_format($emp['employee_amount'], 2), '', 0, 'L');
                $this->Cell($colWidths[3], 5, '', '', 1, 'L');
                $codeTotal += $emp['employee_amount'];
            }
            $this->SetFont('Arial', 'B', 10);
            $this->Ln(5);
            $this->Cell(10);
            $this->Cell($colWidths[0], 10, '', '', 0, 'L');
            $this->Cell($colWidths[1], 10, 'Totals', '', 0, 'L');
            $this->Cell($colWidths[2], 10, number_format($codeTotal, 2), 'T', 1, 'L');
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
// : read set go
if (!isset($_GET['payroll-id']) || empty($_GET['payroll-id'])) {
    header('Location:../payroll-reports-cost.php');
    exit;
}

$payroll_id = base64_decode($_GET['payroll-id']);
$period_id = base64_decode($_GET['period-id']);
// check currency
$currency = $_GET['currency'];
if (!$currency) {
    echo 'Error while fetching payroll period  details, please try again';
    exit();
}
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
// 
$codes = codes_code_report($link, $period_id);


// : 
$pdf = new PDF($codes, $currency, $pay_run_date, $link);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '- Payroll-Cost-By-Code.pdf';
$pdf->Output($dest = '', $name = $filename);
