<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
require_once 'classes/zimdef.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{
    private $data;

    public function __construct($data)
    {
        parent::__construct('P');
        $this->data = $data;
    }

    function loopHeaderData()
    {
        $this->CreateBody();
    }
    function Header()
    {
        $this->SetFont('Arial', '', 11);
        $this->Cell(50);
        $this->Cell(30, 1, "ZIMBABWE MANPOWER DEVELOPMENT FUND", 0, 0, 'L');
        $this->Image('assets/images/Zimdef.png', 70, 12, 70, 55);
        $this->Ln(55);
        // Check if the page number is within the range of EMP CODEs


    }

    function CreateBody()
    {
        // 
        $data = $this->data;
        $report_month = empty($data['period']['pay_run_date']) ? date('F Y', strtotime($data['period']['period_run_date'])) . ' - Unconfirmed' :  date('F Y', strtotime($data['period']['pay_run_date']));
        $this->SetFont('Arial', '', 8);
        $this->Cell(8);
        $currency = $data['currency'] == 'ZWL' ? 'ZWG' : 'USD';
        $this->Cell(30, 7, "Amount Paid:         $ " . number_format($data['zimdef_amount'], 2) . " " . $currency, 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(30, 7, "For The month of   " . $report_month, 0, 1, 'L');

        $this->Ln(2);
        $this->Cell(8);
        $this->Cell(10, 2, "Date Paid:", 0, 0, 'L');
        $this->Cell(10);
        $this->Cell(30, 2, "         /          /", "B", 1, 'L');

        $this->Ln(5);
        $this->Cell(35);
        $this->Cell(120, 2, "", "B", 1, 'L');

        $this->Ln(5);
        $this->Cell(8);
        $this->Cell(30, 7, "Name of Employer:           " . strtoupper(CENTER_NAME), 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(33, 7, "Address:", 0, 0, 'L');
        // $this->Ln(5);
        // $this->Cell(41);
        $this->Cell(75, 7, strtoupper($data['company']['physical_address'] ?? null), 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(8);
        $this->Cell(30, 7, "Tel No.:", 0, 0, 'L');
        $this->Cell(70);
        $this->Cell(30, 7, "Fax No.:", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(30, 7, "EC No.:", 0, 0, 'L');
        $this->Cell(70);
        $this->Cell(30, 7, "I.C No.:", 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(35);
        $this->Cell(120, 2, "", "B", 1, 'L');

        $this->Ln(10);
        $this->Cell(8);
        $this->Cell(60, 7, "I (Note 2) ...................................................................................................", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(15, 7, "REPRESENTING", 0, 0, 'L');
        $this->Cell(10);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(15, 7, strtoupper(CENTER_NAME), 0, 1, 'L');

        $this->SetFont('Arial', '', 8);
        $this->Cell(8);
        $this->Cell(15, 7, "DECLARE THAT THE WAGE BILL FOR ALL EMPLOYEES INCLUDING DIRECTORS (Note 3)", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(15, 7, "FOR THE MONTH OF", 0, 0, 'L');
        $this->Cell(15);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(25, 7, $report_month, 0, 0, 'L');
        $this->Cell(15);
        $this->SetFont('Arial', '', 8);
        $this->Cell(5, 7, "WAS", 0, 0, 'L');
        $this->Cell(10);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(15, 7, number_format($data['grand_total'], 2), 0, 1, 'L');

        $this->SetFont('Arial', '', 8);
        $this->Cell(8);
        $this->Cell(60, 7, "AND I ENCLOSED A CHEQUE/P.O./M.O. FOR (Note 4)", 0, 0, 'L');
        $this->Cell(20);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(30, 7, number_format($data['zimdef_amount'], 2), 0, 1, 'L');

        $this->SetFont('Arial', '', 8);
        $this->Cell(8);
        $this->Cell(60, 7, "PAYABLE TO MANPOWER DEVELOPMENT FUND", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(16, 7, "BEING", 0, 0, 'L');
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(15, 7, "1.000%", 0, 0, 'L');
        $this->SetFont('Arial', '', 8);
        $this->Cell(20, 7, "OF THAT WAGE BILL", 0, 1, 'L');

        $this->Ln(15);
        $this->Cell(8);
        $this->Cell(16, 7, "NATURE OF BUSINESS (Note 5) .....................................................................................................................", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(16, 7, "SIGNED ....................................................................................................................", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(16, 7, "DATED ......./......./............", 0, 1, 'L');
    }
}
// : read set go
if (!isset($_GET['period-id']) || empty($_GET['period-id'])) {
    header('Location:../payroll-third-party-reports-zimdef.php');
    exit;
}

// : decode data
$period_id = base64_decode($_GET['period-id']);
$currency = $_GET['currency'];
// check currency
if (!in_array($currency, ["ZWL", "USD"])) {
    echo "Invalid currency, aborting...., close this window and try again";
    exit;
}
$zimdef =  new Zimdef($link);
$data = $zimdef->zimdefCalculator($period_id, $currency);
$pdf = new PDF($data);
$pdf->AddPage();
$pdf->loopHeaderData();
$pdf->AliasNbPages();
$report_name = shortenToInitials(CENTER_NAME) . str_pad($period_id, 4, '0', STR_PAD_LEFT) . '_Zimdef_Report.pdf';
$pdf->Output($dest = '', $name = $report_name);
