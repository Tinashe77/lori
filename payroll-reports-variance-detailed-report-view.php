<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-depts.php';
include 'classes/mixed-functions.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $currency;
    private $pay_run_date;
    private $current_variance;
    private $previous_period;
    private $current_period;
    private $variance;
    private $summary_variance;


    public function __construct($currency, $pay_run_date, $current_variance, $previous_period, $current_period, $variance, $summary_variance)
    {
        parent::__construct('L');
        $this->currency = $currency;
        $this->pay_run_date = $pay_run_date;
        $this->current_variance = $current_variance;
        $this->previous_period = $previous_period;
        $this->current_period = $current_period;
        $this->variance = $variance;
        $this->summary_variance = $summary_variance;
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
        $this->Cell(10, 5, "VARIANCE ANALYSIS - DETAILED", 0, 1, 'L');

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
        $this->SetFont('Arial', '', 7);
        $this->Ln(5);

        $colWidths = [25, 40, 30, 30, 30, 30, 30, 30, 20];
        $previous_dept_name = null;
        $previous_code_name = null;
        $currentLocal = 0;
        $previousLocal = 0;
        $currentForex = 0;
        $previousForex = 0;
        $forexVariance = 0;

        usort($this->current_variance, function ($a, $b) {
            return strcmp($a['code_name'], $b['code_name']);
        });
        foreach ($this->current_variance as $variance) {
            if ($previous_code_name !== $variance["code_name"]) {
                if ($previous_code_name !== null) {
                    $colWidths = [25, 40, 30, 30, 30, 30, 30, 30, 20];

                    $this->Cell(10);
                    $this->Cell($colWidths[0] + $colWidths[1], 10, 'TOTALS FOR <ALL> - ' . (strtoupper($variance['dept_name'])), '', 0, 'L');
                    $this->Cell($colWidths[3], 9, number_format($previousLocal, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[2], 9, number_format($previousForex, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[4], 9, number_format($currentLocal, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[5], 9, number_format($currentForex, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[6], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[7], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[8], 9, number_format($forexVariance, 2), 'TB', 1, 'L');
                    $this->Ln(10);
                    foreach ($this->summary_variance as $totals) {
                        if ($totals['code_name'] == $previous_code_name) {
                            $this->Cell(10);
                            $this->Cell($colWidths[0] + $colWidths[1], 10, '', '', 0, 'L');
                            $this->Cell($colWidths[3], 9, number_format($totals['previous_local'], 2), 'TB', 0, 'L');
                            $this->Cell($colWidths[2], 9, number_format($totals['previous_forex'], 2), 'TB', 0, 'L');
                            $this->Cell($colWidths[4], 9, number_format($totals['current_local'], 2), 'TB', 0, 'L');
                            $this->Cell($colWidths[5], 9,  number_format($totals['current_forex'], 2), 'TB', 0, 'L');
                            $this->Cell($colWidths[6], 9, '', '', 0, 'L');
                            $this->Cell($colWidths[7], 9, '', '', 0, 'L');
                            $this->Cell($colWidths[8], 9, number_format($totals['variance_forex'], 2), 'TB', 1, 'L');
                            $this->Ln(5);
                            break;
                        }
                    }
                    $this->Ln(5);
                    $currentLocal = 0;
                    $previousLocal = 0;
                    $currentForex = 0;
                    $previousForex = 0;
                    $forexVariance = 0;
                }

                $previous_code_name = $variance["code_name"];
                $this->Cell(110);
                $this->SetFont('Arial', 'B', 8);
                $this->Cell(18, 5, $variance['code_number'] . " - " . strtoupper($variance['code_name']), 0, 1, 'L');
                $this->Cell(70);
                $this->Cell(60, 9, $this->previous_period, '', 0, 'C');
                $this->Cell(60, 9, $this->current_period, '', 1, 'C');
                // Output column headers
                $this->SetFont('Arial', '', 7);
                $this->SetFillColor(192, 192, 192);
                $this->SetFont('Arial', 'B', 8);
                $this->Cell(10);
                $this->Cell($colWidths[0], 9, 'Emp Code', 'B', 0, 'L');
                $this->Cell($colWidths[1], 9, 'Employee Name', 'B', 0, 'L');
                $this->Cell($colWidths[2], 9, 'Previous Local', 'B', 0, 'L');
                $this->Cell($colWidths[3], 9, 'Previous Forex', 'B', 0, 'L');
                $this->Cell($colWidths[4], 9, 'Current Local', 'B', 0, 'L');
                $this->Cell($colWidths[5], 9, 'Current Forex', 'B', 0, 'L');
                $this->Cell($colWidths[6], 9, 'Variance (Local)', 'B', 0, 'L');
                $this->Cell($colWidths[7], 9, 'Variance (Forex)', 'B', 0, 'L');
                $this->Cell($colWidths[8], 9, '<All>', 'B', 1, 'L');
            }

            // Check for a new department within the same code name
            if ($previous_dept_name !== $variance["dept_name"]) {
                if ($previous_dept_name !== null) {
                    // Output totals for previous department
                    $colWidths = [25, 40, 30, 30, 30, 30, 30, 30, 20];
                    $this->Cell(10);
                    $this->Cell($colWidths[0] + $colWidths[1], 10, 'TOTALS FOR <ALL> - ' . (strtoupper($previous_dept_name)), '', 0, 'L');
                    $this->Cell($colWidths[3], 9, number_format($previousLocal, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[2], 9, number_format($previousForex, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[4], 9, number_format($currentLocal, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[5], 9, number_format($currentForex, 2), 'TB', 0, 'L');
                    $this->Cell($colWidths[6], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[7], 9, '', '', 0, 'L');
                    $this->Cell($colWidths[8], 9, number_format($forexVariance, 2), 'TB', 1, 'L');
                    $this->Ln(5);
                    $this->Ln(10);
                    $currentLocal = 0;
                    $previousLocal = 0;
                    $currentForex = 0;
                    $previousForex = 0;
                    $forexVariance = 0;
                }

                $previous_dept_name = $variance["dept_name"];
                $this->Cell(10);
                $this->SetFont('Arial', 'B', 7);
                $this->Cell(18, 5, "DEPARTMENT : " . strtoupper($variance['dept_name']), 0, 1, 'L');
                $this->Ln(5);
            }

            // Process each employee
            $centre_name = $this->variance->getCenterName($variance['center_id']);
            $emp_code = shortenToInitials($centre_name) . str_pad($variance['employee_id'], 4, '0', STR_PAD_LEFT);
            $this->Cell(10);
            $this->Cell($colWidths[0], 9, $emp_code, '', 0, 'L');
            $this->Cell($colWidths[1], 9, strtoupper($variance['surname'] . ',' . shortenToInitials($variance['firstname'])), '', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format($variance['previous_local'], 2), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format($variance['previous_forex'], 2), '', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format($variance['current_local'], 2), '', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format($variance['current_forex'], 2), '', 0, 'L');
            $this->Cell($colWidths[6], 9, number_format($variance['variance_local'], 2), '', 0, 'L');
            $this->Cell($colWidths[7], 9, number_format($variance['variance_forex'], 2), '', 0, 'L');
            $this->Cell($colWidths[8], 9, '', '', 1, 'L');

            // Accumulate totals
            $currentForex += $variance['current_forex'];
            $previousForex += $variance['previous_forex'];
            $forexVariance = $currentForex - $previousForex;
            $localVariance = $currentLocal - $previousLocal;
            $currentLocal += $variance['current_local'];
            $previousLocal += $variance['previous_local'];
        }

        if ($previous_dept_name !== null) {
            $colWidths = [25, 40, 30, 30, 30, 30, 30, 30, 20];
            $this->Cell(10);
            $this->Cell($colWidths[0] + $colWidths[1], 10, 'TOTALS FOR <ALL> - ' . (strtoupper($previous_dept_name)), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format($previousLocal, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format($previousForex, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format($currentLocal, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format($currentForex, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[6], 9, '', '', 0, 'L');
            $this->Cell($colWidths[7], 9, '', '', 0, 'L');
            $this->Cell($colWidths[8], 9, number_format($forexVariance, 2), 'TB', 1, 'L');
            $this->Ln(10);

            $currentLocal = 0;
            $previousLocal = 0;
            $localVariance = 0;
            $currentForex = 0;
            $previousForex = 0;
            $forexVariance = 0;
            $previous_dept_name = null;
        }
        if ($previous_code_name !== null) {
            $colWidths = [25, 40, 30, 30, 30, 30, 30, 30, 20];
            $this->Cell(10);
            $this->Cell($colWidths[0] + $colWidths[1], 10, 'TOTALS FOR <ALL> - ' . (strtoupper($variance['dept_name'])), '', 0, 'L');
            $this->Cell($colWidths[3], 9, number_format($previousLocal, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[2], 9, number_format($previousForex, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[4], 9, number_format($currentLocal, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[5], 9, number_format($currentForex, 2), 'TB', 0, 'L');
            $this->Cell($colWidths[6], 9, '', '', 0, 'L');
            $this->Cell($colWidths[7], 9, '', '', 0, 'L');
            $this->Cell($colWidths[8], 9, number_format($forexVariance, 2), 'TB', 1, 'L');
            $this->Ln(10);

            $currentLocal = 0;
            $previousLocal = 0;
            $currentForex = 0;
            $previousForex = 0;
            $forexVariance = 0;
            $previous_dept_name = null;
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

// 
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
// : split rate
$split_basis  = periodCurrencySplitBasis($link, $period_id);
if (empty($split_basis)) {
    echo 'Please set period currency splitting basis here: SETTING UP --> Currency and click the <a href="">here</a> once done';
    exit();
}

$variance = new LeaveAndReports($link);
$current_variance = $variance->getDetailedVariance($period_id);
$previous_period = $variance->getPeriodEndDate($period_id - 1);
$current_period = $variance->getPeriodEndDate($period_id);
$summary_variance = $variance->getVariance($period_id);
// splitting percentages here: 
$zwl_percentage = $split_basis['zwl_percentage'];
$usd_percentage = $split_basis['usd_percentage'];
// split
if ($zwl_percentage == 100) {
    $currency = 'ZWG';
} elseif ($usd_percentage == 100) {
    $currency = 'USD';
} else {
    $currency = 'USD/ZWG';
}
// : 
$pdf = new PDF($currency, $pay_run_date, $current_variance, $previous_period, $current_period, $variance, $summary_variance);
$pdf->AddPage();
$pdf->HeaderData();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '-Variance Analysis Detailed.pdf';
$pdf->Output($dest = '', $name = $filename);
