<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/bank-file.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $period_id;
    private $data;
    private $payroll;
    private $currency;

    public function __construct($period_id, $data, $payroll, $currency)
    {
        parent::__construct('L');
        $this->period_id = $period_id;
        $this->data = $data;
        $this->payroll = $payroll;
        $this->currency = $currency;
    }

    function HeaderData()
    {
        $this->CreateBody();
    }
    function Header()
    {
        $this->SetFont('Arial', '', 12);
        $this->Cell(100);
        $this->Cell(10, 1, 'BANK DEPOSITS SCHEDULE REPORT', 0, 0, 'L');
        $this->Cell(140);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 1, 'Page ' . $this->PageNo() . ' of {nb}', 0, 1);


        $this->Ln(10);        // Check if the page number is within the range of EMP CODEs
        $this->SetFont('Arial', '', 10);

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Image('assets/images/favicon.png', 23, 7, 15, 15);

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, '', 0, 1, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s') . '- Confirmed', 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . date('d/m/Y', strtotime($this->payroll['datecreated'])), 0, 1, 'L');


        $this->Ln(10);

        $this->Cell(10);
        $this->Cell(20, 1, strtoupper(CENTER_NAME), 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(20, 1, '', 0, 0, 'L');
        $this->Cell(65);
        $this->Cell(20, 1, "BANK TRANSFER", 0, 0, 'L');
        $this->Cell(5);
        $this->Cell(30, 1, '', 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(20, 1, "", 0, 0, 'L');
        $this->Cell(5);
        $this->Cell(20, 1, '', 0, 0, 'L');



        $this->Ln(5);
        $this->Rect(5, 5, 287, 200);
    }

    function CreateBody()
    {
        $colWidths = [60, 50, 20, 60, 20, 40, 20];
        $this->SetFillColor(135, 129, 189);
        $this->SetFont('Arial', 'B', 10);

        $this->Cell(10);
        $this->Cell($colWidths[0], 8, 'Name', 'B', 0, 'L', 1);
        $this->Cell(40, 8, 'Bank', 'B', 0, 'L', 1);
        $this->Cell(30, 8, 'Branch Code', 'B', 0, 'L', 1);
        $this->Cell($colWidths[3], 8, 'Bank A/C', 'B', 0, 'L', 1);
        $this->Cell($colWidths[4], 8, 'Emp Code', 'B', 0, 'L', 1);
        $this->Cell($colWidths[5], 8, 'Net Pay', 'B', 0, 'L', 1);
        $this->Cell($colWidths[6], 8, 'Currency', 'B', 1, 'L', 1);

        $this->SetFont('Arial', '', 10);


        $currency = $this->currency;
        $period_id = $this->period_id;
        $employees = $this->data->getEmployees($period_id);
        $deductionTotal = 0;
        $earningTotal = 0;
        $periodNetPaid = 0;
        // employees
        foreach ($employees as $emp) {
            $empNetPaid = 0;
            $employee_id = $emp['employee_id'];
            $bank_details = $this->data->getEmployeeBankDetails($employee_id, $currency);
            // 
            $earnings = $this->data->get_emp_transactions($period_id, $employee_id, '+');
            $earnings_defaults = $this->data->get_default_employee_amounts($period_id, '+');
            // 
            $deductions = $this->data->get_emp_transactions($period_id, $employee_id, '-');
            $deductions_defaults = $this->data->get_default_employee_amounts($period_id, '-');
            // 
            $deductionTotal = ($deductions[$currency] + $deductions_defaults[$currency]);
            $earningTotal = ($earnings[$currency] + $earnings_defaults[$currency]);
            $empNetPaid = $earningTotal - $deductionTotal;
            $periodNetPaid += $empNetPaid;
            $this->Cell(10);
            $this->SetFont('Arial', '', 9);
            $this->Cell($colWidths[0], 8, strtoupper($emp['surname'] . ', ' . $emp['firstname'][0]), '', 0, 'L');
            $this->Cell(40, 8, strtoupper($bank_details['bank_name'] ?? '-'), '', 0, 'L');
            $this->Cell(30, 8,  $bank_details['branch_code'] ?? '-', '', 0, 'L');
            $this->Cell($colWidths[3], 8, decryptData($bank_details['account_number'] ?? '', ENCRYPTION_KEY) ?? '-', '', 0, 'L');
            $this->Cell($colWidths[4], 8, shortenToInitials($emp['center_name']) . str_pad($employee_id, 4, '0', STR_PAD_LEFT), '', 0, 'L');
            $this->Cell($colWidths[5], 8, number_format($empNetPaid, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 8, $currency, '', 1, 'L');
            $this->SetFont('Arial', '', 10);
        }

        $this->Ln(10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, 'Grand Total Employee Count:', '', 0, 'L');
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 7, count($employees), '', 0, 'C', 1);
        $this->SetFont('Arial', '', 10);
        $this->Cell($colWidths[3], 10, '', '', 0, 'L');
        $this->Cell(40, 10, 'Grand Total Net Pay:', '', 0, 'L');
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(40, 7, number_format($periodNetPaid, 2), '', 0, 'L', 1);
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
if (!isset($_GET['payroll-id']) || empty($_GET['payroll-id']) || !isset($_GET['period-id']) || empty($_GET['period-id'])) {
    header('Location:../payroll-bank-file.php');
    exit;
}

// : decode data
$payroll_id = base64_decode($_GET['payroll-id']);
$period_id = base64_decode($_GET['period-id']);
$currency = $_GET['currency'];
// check currency
if (!in_array($currency, ["ZWL", "USD"])) {
    echo "Invalid currency, aborting...., close this window and try again";
    exit;
}
// continue ...
$sql = "SELECT * FROM  payroll WHERE payroll_id =  ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("i", $payroll_id);
$stmt->execute();
$result = $stmt->get_result();
$payroll = $result->fetch_assoc();
if (!$payroll) {
    echo 'Error while fetching payroll details, please try again';
    exit();
}

$data = new BankFile($link);
$pdf = new PDF($period_id, $data, $payroll, $currency);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->AliasNbPages();
$file_name = shortenToInitials(CENTER_NAME) . str_pad($payroll['payroll_id'], 4, '0', STR_PAD_LEFT) . '_BankScheduleReport.pdf';
$pdf->Output($dest = '', $name = $file_name);
