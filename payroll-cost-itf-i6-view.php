<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-itf16.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $period_start;
    private $period_end;
    private $currency;
    private $periods;
    private $employees;
    private $extras;

    public function __construct($period_start, $period_end,  $currency, $periods, $employees, $extras)
    {
        parent::__construct('L');
        $this->period_start = $period_start;
        $this->period_end = $period_end;
        $this->periods = $periods;
        $this->currency = $currency;
        $this->employees = $employees;
        $this->extras = $extras;
    }

    function HeaderData()
    {
        $this->CreateBody();
    }
    function Header()
    {
        $colWidths = [50, 26, 20, 30, 30, 30, 30, 20, 30];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(100);
        $this->Cell(10, 1, 'ITF/16  TAX  INFORMATION', 0, 0, 'L');
        $this->Cell(140);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 1, 'Page ' . $this->PageNo() . ' of {nb}', 0, 1);
        $this->Ln(10);        // Check if the page number is within the range of EMP CODEs
        $this->SetFont('Arial', 'B', 7);
        $this->Cell(10);
        $this->Cell(15, 1, "COMPANY", 0, 0, 'L');
        $this->Cell(30, 1, CENTER_NAME, 0, 1, 'L');
        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(25, 1, "For Tax Period", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y', strtotime($this->period_start)) . ' - ' . date('d/m/Y', strtotime($this->period_end)), 0, 1, 'L');
        $this->Ln(5);
        $this->Rect(5, 5, 287, 200);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'NAME', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'TAX CREDITS', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'P6 No.', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'GROSS INCOME', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'AIDS LEVY', 'B', 0, 'L');
        $this->Cell($colWidths[5], 9, 'PAYE', 'B', 0, 'L');
        $this->Cell($colWidths[6], 9, 'TOTAL TAX PAID', 'B', 0, 'L');
        $this->Cell($colWidths[7], 9, 'EMP CODE', 'B', 0, 'L');
        $this->Cell($colWidths[8], 9, 'ID NUMBER', 'B', 1, 'L');
        $this->SetFont('Arial', '', 8);
    }

    function CreateBody()
    {
        $colWidths = [50, 26, 20, 30, 30, 30, 30, 20, 30];
        $this->SetFillColor(192, 192, 192);
        $employees = $this->employees;
        $p6_number = 1000;
        $grandTotalEarnings = 0;
        $grandTotalPayee = 0;
        $grandTotalAids = 0;
        $grandTotalTaxCredits = 0;
        $grandTotalTaxPaid = 0;
        $currency = $this->currency;
        foreach ($employees as $emp) {
            $earningTotal = 0;
            $payeeTotal = 0;
            $aidsTotal = 0;
            $totalTaxPaid = 0;
            $totalMedicalCredits = 0;
            $totalTaxCredits = 0;
            foreach ($this->periods as $period) {
                // 
                $period_id = $period['period_id'];
                $employee_id =  $emp['employee_id'];
                //  
                $earnings = $this->extras->get_overall_employee_amounts($period_id, '+', $employee_id);
                // : remove medical credits
                $earnings_defaults = $this->extras->get_default_employee_amounts($period_id, '+');
                
                // add defaults
                $earningTotal += ($earnings[$currency] + ($earnings_defaults[$currency]));
                // : medical credits
                $totalMedicalCredits += $this->extras->get_period_medical_credits($period_id, MEDICAL_CODE, $employee_id)[$currency];
                // tax credits
                $totalTaxCredits += taxCreditsAmount($emp['is_blind'], $emp['is_disabled'], $this->period_start, $emp['dob'], $currency);
                // 
                $payeeTotal += $this->extras->get_period_transactions_code_amts($period_id, PAYE_CODE, $employee_id)[$currency];
                $aidsTotal += $this->extras->get_period_transactions_code_amts($period_id, AIDS_CODE, $employee_id)[$currency];
            }
            // : add all credits together
            $totalTaxCredits += $totalMedicalCredits;
            $totalTaxPaid = (($aidsTotal + $payeeTotal) - $totalTaxCredits) < 0 ? 0 : (($aidsTotal + $payeeTotal) - $totalTaxCredits);
            // : remove medical credits from earnings
            $earningTotal -= $totalMedicalCredits;
            // grand totals
            $grandTotalEarnings += $earningTotal;
            $grandTotalPayee += $payeeTotal;
            $grandTotalAids += $aidsTotal;
            $grandTotalTaxCredits += $totalTaxCredits;
            $grandTotalTaxPaid += $totalTaxPaid;

            // 
            $this->Cell(10);
            $this->Cell($colWidths[0], 6, strtoupper($emp['surname'] . ' ' . $emp['firstname'][0]), '', 0, 'L');
            $this->Cell($colWidths[1], 6, number_format($totalTaxCredits, 2), '', 0, 'L');
            $this->Cell($colWidths[2], 6,  $p6_number, '', 0, 'L');
            $this->Cell($colWidths[3], 6, number_format($earningTotal, 2), '', 0, 'L');
            $this->Cell($colWidths[4], 6, number_format($aidsTotal, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 6, number_format($payeeTotal, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 6, number_format($totalTaxPaid, 2), '', 0, 'L');
            $this->Cell($colWidths[7], 6, shortenToInitials($emp['center_name']) . str_pad($emp['employee_id'], 3, '0', STR_PAD_LEFT), '', 0, 'L');
            $this->Cell($colWidths[8], 6, $emp['nat_id'], '', 1, 'L');
            $p6_number++;
        }

        $this->Ln(2);
        $this->Cell(10);
        $this->Cell($colWidths[0], 7, '', '', 0, 'L');
        $this->Cell($colWidths[1], 7, number_format($grandTotalTaxCredits, 2), 'T', 0, 'L');
        $this->Cell($colWidths[2], 7, "", '', 0, 'L');
        $this->Cell($colWidths[3], 7, number_format($grandTotalEarnings, 2), 'T', 0, 'L');
        $this->Cell($colWidths[4], 7, number_format($grandTotalAids, 2), 'T', 0, 'L');
        $this->Cell($colWidths[5], 7, number_format($grandTotalPayee, 2), 'T', 0, 'L');
        $this->Cell($colWidths[6], 7, number_format($grandTotalTaxPaid, 2), 'T', 0, 'L');
        $this->Cell($colWidths[7], 7, '', '', 0, 'L');
        $this->Cell($colWidths[8], 7, '', '', 1, 'L');

        $this->Ln(10);
        $this->Cell(10);
        $this->Cell(20, 1, "I hereby certify that the foregoing particulars are in every respect fully and truly stated.", 0, 0, 'L');

        $this->Ln(10);
        $this->Cell(160);
        $this->Cell(20, 1, "Signature:....................................................................", 0, 0, 'L');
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
$sql = "SELECT * FROM payroll_accounting_periods WHERE ('$period_start' BETWEEN period_start AND period_end OR '$period_end' BETWEEN period_start AND period_end OR period_start BETWEEN '$period_start' AND '$period_end' OR period_end BETWEEN '$period_start' AND '$period_end') AND payroll_id = $payroll_id;";
$result = mysqli_query($link, $sql);
$periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// 
if (!$periods) {
    echo 'Error while fetching payroll period  details, please try again';
    exit();
}
// : employees sellection based on their availability
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE emp.emp_role = 'EMPLOYEE' AND (emp.is_ex = 0 OR emp.is_ex_on IS NULL OR '$period_start' <= emp.is_ex_on) ORDER BY emp.surname ASC;";
} else {
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE emp.emp_role = 'EMPLOYEE' AND (emp.is_ex = 0 OR emp.is_ex_on IS NULL OR '$period_start' <= emp.is_ex_on) AND cc.center_id = {$_SESSION['center_id']} ORDER BY emp.surname ASC;";
}
$result = mysqli_query($link, $sql);
$employees_sort = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
//:
$extras = new PayrollITF16Extras($link);
// : 
$pdf = new PDF($period_start, $period_end,  $currency, $periods, $employees_sort, $extras);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->AliasNbPages();
$filename = shortenToInitials(CENTER_NAME) . str_pad($payroll_id, 4, '0', STR_PAD_LEFT) . '_ITF16Form.pdf';
$pdf->Output($dest = '', $name = $filename);
