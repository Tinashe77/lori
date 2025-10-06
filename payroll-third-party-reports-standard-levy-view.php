<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
require_once 'classes/sl.php';


use Fpdf\Fpdf;

class PDF extends FPDF
{
    private $currentRowData;

    private $validate;
    private $rows;
    private $sl;

    public function __construct($sl)
    {
        parent::__construct('P');
        $this->sl = $sl;
    }

    function loopHeaderData()
    {
        $this->CreateBody();
    }
    function Header()
    {
        $this->Image('assets/images/Zim.jpeg', 65, 10, 70, 35);
        $this->Ln(40);
        // Check if the page number is within the range of EMP CODEs

        $this->SetFont('Arial', '', 7);
        $this->Ln(5);
        $this->Cell(8);
        $this->Cell(30, 1, "SDL No.:", 0, 0, 'L');
        $this->Cell(90);
        $this->Cell(30, 1, "Three Months End:   " . date('d/m/Y', strtotime($this->sl['period_end'])), 0, 1, 'L');

        $this->Ln(10);
        $this->Cell(8);
        $this->Cell(30, 1, "WAGE BILL:  " . number_format($this->sl['wage_bill'], 2, '.', ','), 0, 0, 'L');
        $this->Cell(90);
        $this->Cell(30, 1, "Levy Paid:                 " . number_format($this->sl['levy_paid'], 2, '.', ','), 0, 1, 'L');
        $this->Ln(10);
        $this->Rect(5, 5, 190, 70);
    }

    function CreateBody()
    {
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(70);
        $this->Cell(30, 5, "MINISTRY OF INDUSTRY AND COMMERCE", 0, 1, 'L');

        $this->Rect(15, 85, 170, 50);
        $this->Ln(10);
        $this->Cell(15);
        $this->Cell(30, 5, CENTER_NAME, 0, 1, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Ln(10);
        $this->Cell(15);
        $this->Cell(30, 5, "HARARE", 0, 1, 'L');

        $this->Ln(25);
        $this->Cell(8);
        $this->Cell(30, 5, "SDL No.:", 0, 0, 'L');
        $this->Cell(45);
        $this->Cell(20, 5, "I.C No.:", 0, 0, 'L');
        $this->Cell(35);
        $this->Cell(30, 5, "DATE OF ISSUE", 0, 1, 'L');

        $this->Ln(10);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(60);
        $this->Cell(30, 5, "STANDARDS DEVELOPMENT LEVY DECLARATION", 0, 1, 'L');

        $this->Ln(5);
        $this->SetFont('Arial', '', 7);
        $this->Cell(8);
        $this->Cell(30, 7, "I (Note 2) ..................................", 0, 1, 'L');
        $this->Cell(8);
        $this->Cell(30, 7, "DECLARE THAT THE WAGE BILL OF (Note2) .........................................", 0, 1, 'L');
        $this->Cell(8);
        $this->Cell(30, 7, "FOR ALL EMPLOYEES INCLUDING WORKING DIRECTORS", 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(8);
        $this->Cell(30, 7, "FOR THE THREE MONTHS ENDED", 0, 0, 'L');
        $this->Cell(50);
        $this->Cell(20, 7, "WAS:", 0, 0, 'L');
        $this->Cell(60, 6, number_format($this->sl['wage_bill'], 2, '.', ','), 1, 1, 'L');

        $this->Ln(2);
        $this->Cell(8);
        $this->Cell(10, 7, "ON", 0, 0, 'L');
        $this->Cell(35, 6, $this->sl['emp_total'], 1, 0, 'L');
        $this->Cell(10);
        $this->Cell(20, 7, "EMPLOYEES (Note 6)", 0, 1, 'L');

        $this->Ln(2);
        $this->Cell(8);
        $this->Cell(30, 7, "AND I ENCLOSE A CHEQUE / USD / RAND / FOR", 0, 0, 'L');
        $this->Cell(70);
        $this->Cell(60, 6, number_format($this->sl['levy_paid'], 2, '.', ','), 1, 1, 'L');

        $this->Ln(10);
        $this->Cell(8);
        $this->Cell(50, 7, "SIGNED ......................................................................", 0, 0, 'L');
        $this->Cell(40);
        $this->Cell(30, 7, "DATE.....................................................", 0, 0, 'L');
    }

    function Footer()
    {
        $this->SetY(-25);
        $this->Cell(8);
        $this->Cell(30, 4, "This form must be returned to the STANDARDS DEVELOPMENT FUND,", 0, 1, 'L');
        $this->Cell(8);
        $this->Cell(30, 4, "P.Bag 7708, CAUSEWAY, HARARE. N.B. THIS LEVY IS TO BE PAID PROMPTLY - See Note 5", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(30, 5, "PHYSICAL ADDRESSES:", 0, 1, 'L');

        $this->SetFont('Arial', '', 5);
        $this->Cell(8);
        $this->Cell(30, 3, "14th Floor Mukwati Building", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(30, 3, "3rd Floor Mhlamhlandlela Building", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(30, 3, "Trade Measures Building\\", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(30, 3, "Livingstone / Fourth Street", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(30, 3, "Basch st / 10th Ave", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(30, 3, "3rd Street / 4th Street.", 0, 1, 'L');

        $this->Cell(8);
        $this->Cell(30, 3, "Email: inspectors@sdf.gov.zw", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(30, 3, "P.O. 696, Bulawayo", 0, 0, 'L');
        $this->Cell(30);
        $this->Cell(30, 3, "P.O. Box 630, Mutare", 0, 1, 'L');
    }
}
// : read set go
if (!isset($_GET['payroll-id']) || empty($_GET['payroll-id'])) {
    header('Location:../payroll-third-party-reports-standard-levy.php');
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
$sl_ins = new StandardLevy($link);
$sl = $sl_ins->slCalculator($period_start, $period_end, $currency);
$pdf = new PDF($sl);
$pdf->AddPage();
$pdf->loopHeaderData();
$pdf->AliasNbPages();
$pdf->Output('', shortenToInitials(CENTER_NAME) . date('dmy', strtotime($period_end)) . '_Standard_Levy.pdf');
