<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-leave-annual-st.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{
    private $payroll_id;
    private $extras;

    public function __construct($payroll_id, $extras)
    {
        parent::__construct('L');
        $this->payroll_id = $payroll_id;
        $this->extras = $extras;
    }

    function HeaderData()
    {
        $employees = $this->extras->get_payroll_balances($this->payroll_id);
        $i = 0;
        foreach ($employees as $emp) {
            if ($i < (count($employees))) {
                $this->AddPage();
                $i++;
            }
            $this->CreateHeader($emp);
            $this->CreateBody($emp);
        }
    }
    function CreateHeader($emp)
    {
        $total_cf = $emp['balancecf'];
        $company = $this->extras->get_company_details();
        // 
        $this->SetFont('Arial', '', 12);
        $this->Cell(100);
        $this->Cell(10, 1, 'EMPLOYEE ANNUAL LEAVE STATEMENT', 0, 0, 'L');
        $this->Cell(150);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 1, $this->PageNo(), 0, 1);

        $this->Ln(5);
        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(20, 1, strtoupper($emp['center_name']), 0, 1, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(20, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $pay_run_date = (!empty($emp['pay_run_date'])) ? date('d/m/Y', strtotime($emp['pay_run_date'])) : date('d/m/Y', strtotime($emp['period_run_date'])) . ' - UNCONFIRMED';
        $this->Cell(30, 1, "As At: " . $pay_run_date, 0, 1, 'L');
        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(20, 1, "Emp Code:", 0, 0, 'L');
        $this->Cell(10, 1, system_id($emp['center_name'], $emp['employee_id']), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(20, 1, "Name:", 0, 0, 'L');
        $this->Cell(30, 1, strtoupper($emp['surname'] . ' ' . $emp['firstname'][0]), 0, 1, 'L');
        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(20, 1, "Leave Due", 0, 0, 'L');
        $this->Cell(10, 1, number_format($total_cf, 3), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(20, 1, "Max:", 0, 0, 'L');
        $this->Cell(30, 1, number_format(999, 2), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(40, 1, "Special Days Taken:", 0, 0, 'L');
        $this->Cell(30, 1, number_format(0, 2), 0, 0, 'L');
        $this->Cell(40, 1, "Sick Days Taken:", 0, 0, 'L');
        $this->Cell(30, 1, number_format(0, 2), 0, 1, 'L');
        $this->Ln(5);
        $this->Rect(5, 5, 287, 200);
    }

    function CreateBody($emp)
    {
        $payroll = $this->extras->get_payroll($this->payroll_id);
        $payroll_monthend = date('Y', strtotime($payroll['start_date'])) . '-12-31';
        $todate = (date('Y-m-d') > $payroll_monthend) ? $payroll_monthend : date('Y-m-d');
        $prev_payday = $this->extras->get_previous_payday($emp['period_id']);
        $total_days_taken = $this->extras->get_emp_payroll_days_taken($this->payroll_id, $emp['employee_id']);
        $balancebf_date = date('Y-m-d', strtotime($prev_payday['period_end'] ?? $emp['period_start']));
        $pay_date = (!empty($emp['pay_run_date'])) ? date('Y-m-d', strtotime($emp['pay_run_date'])) : 'Unconfirmed';
        $colWidths = [40, 30, 30, 40, 30, 30, 30, 20];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'UB', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Leave Type', '', 0, 'L');
        $this->Cell($colWidths[1], 10, 'From Date', '', 0, 'L');
        $this->Cell($colWidths[2], 10, 'To Date', '', 0, 'L');
        $this->Cell($colWidths[3], 10, 'Comment', '', 0, 'L');
        $this->Cell($colWidths[4], 10, 'Pay Date', '', 0, 'L');
        $this->Cell($colWidths[5], 10, 'Days Taken', '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[6], 10, 'Days Accrued', '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[7], 10, 'Balance', '', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Balance b/d', '', 0, 'L');
        $this->Cell($colWidths[1], 10, $balancebf_date, '', 0, 'L');
        $this->Cell($colWidths[2], 10, $todate, '', 0, 'L');
        $this->Cell($colWidths[3], 10, '', '', 0, 'L');
        $this->Cell($colWidths[4], 10, $pay_date, '', 0, 'L');
        $this->Cell($colWidths[5], 10, '', '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[6], 10, number_format($emp['balancebf'], 3), '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[7], 10, number_format($emp['balancebf'], 3), '', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'LEAVE ACCRUED', '', 0, 'L');
        $this->Cell($colWidths[1], 10, $pay_date, '', 0, 'L');
        $this->Cell($colWidths[2], 10, $pay_date, '', 0, 'L');
        $this->Cell($colWidths[3], 10, 'Leave Accrued', '', 0, 'L');
        $this->Cell($colWidths[4], 10, $pay_date, '', 0, 'L');
        $this->Cell($colWidths[5], 10, '', '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[6], 10, number_format($emp['leave_acrrued_rate'], 3), '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[7], 10, number_format($emp['balancecf'], 3), '', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, '', '', 0, 'L');
        $this->Cell($colWidths[2], 10, '', '', 0, 'L');
        $this->Cell($colWidths[3], 10, '', '', 0, 'L');
        $this->Cell($colWidths[4], 10, '', '', 0, 'L');
        $this->Cell($colWidths[5], 10, number_format($total_days_taken, 2), 'T', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[6], 10, number_format($emp['balancecf'], 3), 'T', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[7], 10, '', 'B', 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell($colWidths[1], 10, '', '', 0, 'L');
        $this->Cell($colWidths[2], 10, '', '', 0, 'L');
        $this->Cell($colWidths[3], 10, '', '', 0, 'L');
        $this->Cell($colWidths[4], 10, '', '', 0, 'L');
        $this->Cell($colWidths[5], 10, '', '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[6], 10, 'Balance c/d', '', 0, 'L');
        $this->Cell(10);
        $this->Cell($colWidths[7], 10, number_format($emp['balancecf'], 3), 'B', 0, 'L');
    }



    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(135, 129, 189);
        $this->Cell(0, 10, 'Produced by Lorimak Africa - Payroll & HR System v1.0---' . date('dmYHmis'), 0, 0, 'C');
        $this->SetTextColor(0, 0, 0);
    }
}

// : read set go
if (!isset($_GET['payroll-id']) || empty($_GET['payroll-id'])) {
    header('Location:../leave-annual-statement.php');
    exit;
}
// : decode data
$payroll_id = base64_decode($_GET['payroll-id']);
// 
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

$extras = new PayrollExtrasLeaveAnnualSt($link);
// : 
$pdf = new PDF($payroll_id, $extras);
$pdf->HeaderData();
$filename = system_id(CENTER_NAME, $payroll_id) . '_LeaveAnualStatementReport.pdf';
$pdf->Output($dest = '', $name = $filename);
