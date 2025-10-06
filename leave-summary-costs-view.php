<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-leave-summary.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $period_start;
    private $period_end;
    private $currency;
    private $extras;

    public function __construct($period_start, $period_end,  $currency, $extras)
    {
        parent::__construct('L');
        $this->period_start = $period_start;
        $this->period_end = $period_end;
        $this->currency = $currency;
        $this->extras = $extras;
    }

    function Header()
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
        $this->Cell(20, 5, "DATE", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('Y/m/d'), 0, 0, 'L');
        $this->Cell(65);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "Leave Summary - Report", 0, 1, 'L');
        $this->SetFont('Arial', '', 10);


        $this->Cell(10);
        $this->Cell(20, 5, "TIME", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('H:i:s'), 0, 1, 'L');
        $this->Cell(10);
        $this->Cell(20, 5, "START PERIOD", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('Y/m/d', strtotime($this->period_start)), 0, 1, 'L');

        $this->Cell(10);
        $this->Cell(20, 5, "END PERIOD", 0, 0, 'L');
        $this->Cell(15);
        $this->Cell(10, 5, ": " . date('Y/m/d', strtotime($this->period_end)), 0, 1, 'L');
        $this->Ln(5);
        $this->Rect(5, 5, 287, 200);
    }

    function CreateBody()
    {
        $colWidths = [30, 50, 30, 30, 30, 30, 30, 30];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 8);

        $this->Cell(10);
        $this->Cell($colWidths[0], 5, 'Emp Code', 'B', 0, 'L');
        $this->Cell($colWidths[1], 5, 'Name', 'B', 0, 'L');
        $this->Cell($colWidths[2], 5, 'Bal B/F', 'B', 0, 'L');
        $this->Cell($colWidths[3], 5, 'Accrued', 'B', 0, 'L');
        $this->Cell($colWidths[4], 5, 'Taken', 'B', 0, 'L');
        $this->Cell($colWidths[5], 5, 'Bal C/F', 'B', 0, 'L');
        $this->Cell($colWidths[6], 5, 'Entitlement', 'B', 0, 'L');
        $this->Cell($colWidths[7], 5, 'Leave Value', 'B', 1, 'L');
        $this->SetFont('Arial', '', 8);
        $this->Ln(2);
        $employees = $this->extras->getEmployees();

        $total_gross_bf = 0;
        $total_gross_cf = 0;
        $total_gross_accrued = 0;
        $total_gross_taken = 0;
        $total_gross_leave_value = 0;
        $period_start = $this->period_start;
        $period_end = $this->period_end;
        // Loop through the maximum count
        foreach ($employees as $emp) {
            $total_bf = 0;
            $total_cf = 0;
            $total_accrued = 0;
            $total_taken = 0;
            $total_leave_value = 0;
            $employee_id = $emp['employee_id'];
            $total_accrued = $emp['leave_acrrued_rate'];
            $period_leaves = $this->extras->get_selected_periods_balances($employee_id, $period_start, $period_end);
            foreach ($period_leaves as $lv) {
                $total_taken += $lv['days_taken'];
            }
            if ($period_leaves) {
                $total_bf =  $period_leaves[count($period_leaves) - 1]['balancebf'];
                $total_cf = $period_leaves[count($period_leaves) - 1]['balancecf'];
            }
            $this->Cell(10);
            $this->Cell($colWidths[0], 5, shortenToInitials($emp['center_name']) . str_pad($employee_id, 4, '0', STR_PAD_LEFT), '', 0, 'L');
            $this->Cell($colWidths[1], 5, strtoupper($emp['surname'] . ', ' . $emp['firstname'][0]), 0, 'L');
            $this->Cell($colWidths[2], 5, number_format($total_bf, 2), '', 0, 'L');
            $this->Cell($colWidths[3], 5, number_format($total_accrued, 3), '', 0, 'L');
            $this->Cell($colWidths[4], 5, number_format($total_taken, 2), '', 0, 'L');
            $this->Cell($colWidths[5], 5, number_format($total_cf, 2), '', 0, 'L');
            $this->Cell($colWidths[6], 5, number_format($emp['leave_entitlement'], 3), '', 0, 'L');
            $this->Cell($colWidths[7], 5, number_format($total_leave_value, 2), '', 1, 'L');
            $total_gross_bf += $total_bf;
            $total_gross_cf += $total_cf;
            $total_gross_accrued += $total_accrued;
            $total_gross_taken += $total_taken;
        }

        $this->Ln(2);
        $this->Cell(10);
        $this->SetFont('Arial', 'B', 8);
        $dept_count = ($_SESSION['center_id'] == 0) ?  $this->extras->getDataCount('departments') : $this->extras->getDeptCenterCount($_SESSION['center_id']);
        $this->Cell(80, 5, 'DEPARTMENTS ' . $dept_count . ': TOTALS >>>', '', 0, 'L');
        $this->Cell($colWidths[2], 5, number_format($total_gross_bf, 2), 'T', 0, 'L');
        $this->Cell($colWidths[3], 5, number_format($total_gross_accrued, 2), 'T', 0, 'L');
        $this->Cell($colWidths[4], 5, number_format($total_gross_taken, 2), 'T', 0, 'L');
        $this->Cell($colWidths[5], 5, number_format($total_gross_cf, 2), 'T', 0, 'L');
        $this->Cell($colWidths[6], 5, '', '', 0, 'L');
        $this->Cell($colWidths[7], 5, number_format($total_gross_leave_value, 2), 'T', 1, 'L');
        $this->SetFont('Arial', '', 10);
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
//:
$extras = new PayrollExtrasLeaveSummary($link);
// : 
$pdf = new PDF($period_start, $period_end,  $currency, $extras);
$pdf->AddPage();
$pdf->CreateBody();
$filename = shortenToInitials(CENTER_NAME) . str_pad($payroll_id, 4, '0', STR_PAD_LEFT) . '_LeaveSummaryReport.pdf';
$pdf->Output($dest = '', $name = $filename);
