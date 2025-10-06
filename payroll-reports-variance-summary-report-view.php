<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';
include 'classes/mixed-functions.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $link;
    private $currency;
    private $pay_run_date;
    private $current_variance;
    private $previous_period;
    private $current_period;

    public function __construct($link, $pay_run_date, $period_id, $current_variance, $previous_period, $current_period)
    {
        parent::__construct('L');
        $this->link = $link;
        $this->pay_run_date = $pay_run_date;
        $this->period_id = $period_id;
        $this->current_variance = $current_variance;
        $this->previous_period = $previous_period;
        $this->current_period = $current_period;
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
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell(15);
        $this->Cell(90);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "VARIANCE ANALYSIS - SUMMARY", 0, 1, 'L');

        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, 'From ' . CENTER_NAME . ' To ' . CENTER_NAME, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, CENTER_NAME, 0, 1, 'L');
        $this->Ln(5);
    }

    function CreateBody()
    {

        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(60, 9, '', '', 0, 'L');
        $this->Cell(60, 9, $this->previous_period, '', 0, 'C');
        $this->Cell(60, 9, $this->current_period, '', 0, 'C');
        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(60, 9, 'Earning / Deduction Code', 'B', 0, 'L');
        $this->Cell(30, 9, 'Previous Local', 'B', 0, 'L');
        $this->Cell(30, 9, 'Previous Forex', 'B', 0, 'L');
        $this->Cell(30, 9, 'Current Local', 'B', 0, 'L');
        $this->Cell(30, 9, 'Current Forex', 'B', 0, 'L');
        $this->Cell(30, 9, 'Variance (Local)', 'B', 0, 'L');
        $this->Cell(30, 9, 'Variance (Forex)', 'B', 1, 'L');
        $this->Ln(10);
        $this->SetFont('Arial', '', 7);

        foreach ($this->current_variance as $code) {
            $this->Cell(10);
            $this->Cell(60, 9, (str_pad($code['code_number'], 3, '0', STR_PAD_LEFT) . "-" . strtoupper($code['code_name'])), '', 0, 'L');
            $this->Cell(30, 9, number_format($code['previous_local'], 2), '', 0, 'L');
            $this->Cell(30, 9, number_format($code['previous_forex'], 2), '', 0, 'L');
            $this->Cell(30, 9, number_format($code['current_local'], 2), '', 0, 'L');
            $this->Cell(30, 9, number_format($code['current_forex'], 2), '', 0, 'L');
            $this->Cell(30, 9,  number_format($code['variance_local'], 2), '', 0, 'L');
            $this->Cell(30, 9,  number_format($code['variance_forex'], 2), '', 1, 'L');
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
if (!isset($_GET['period-id']) || empty($_GET['period-id'])) {
    echo 'Error: Invalid period, please check your again';
    exit;
}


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

// : variance analysis
$variance = new LeaveAndReports($link);
$current_variance = $variance->getVariance($period_id);
$previous_period = $variance->getPeriodEndDate($period_id - 1);
$current_period = $variance->getPeriodEndDate($period_id);

if (!$period) {
    echo 'Error while fetching payroll period  details, please try again';
    exit();
}
$pay_run_date = (!empty($period['pay_run_date'])) ? date('d/m/Y', strtotime($period['pay_run_date'])) : date('d/m/Y', strtotime($period['period_run_date'])) . ' - UNCONFIRMED';

$pdf = new PDF($link, $pay_run_date, $period_id, $current_variance, $previous_period, $current_period);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '-Variance-Analysis-Summary.pdf';
$pdf->Output($dest = '', $name = $filename);
