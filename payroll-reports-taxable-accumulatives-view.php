<?php
require 'vendor/autoload.php';
include 'layouts/session.php';

use Fpdf\Fpdf;

class PDF extends FPDF
{
    private $currency;
    private $pay_run_date;
    private $data;

    public function __construct($currency, $data, $pay_run_date)
    {
        parent::__construct('L');
        $this->currency = $currency;
        $this->pay_run_date = $pay_run_date;
        $this->data = $data;
    }

    function Header()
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
        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(15);
        $this->Cell(95);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 5, "TAXABLE ACCUMULATIVES SUMMARY", 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->Cell(10);
        $this->Cell(18, 1, "Selection: ", 0, 0, 'L');
        $this->Cell(50, 1, CENTER_NAME, 0, 1, 'L');

        $this->Ln(5);
        $this->Cell(10);
        $this->Cell(18, 1, "Printed On", 0, 0, 'L');
        $this->Cell(50, 1, date('d/m/Y') . ' at ' . date('H:i:s'), 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(30, 1, "Pay Date: " . $this->pay_run_date, 0, 1, 'L');
        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(20, 5, '', 0, 1, 'L');


        $this->Rect(5, 5, 287, 200);
    }


    function CreateBody()
    {
        $colWidths = [60, 30, 30, 30, 30, 30, 30, 30];
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10);
        $this->Cell($colWidths[0], 9, 'Tax Code & Description', 'B', 0, 'L');
        $this->Cell($colWidths[1], 9, 'Fiscal', 'B', 0, 'L');
        $this->Cell($colWidths[2], 9, 'USD', 'B', 0, 'L');
        $this->Cell($colWidths[3], 9, 'Company', 'B', 0, 'L');
        $this->Cell($colWidths[4], 9, 'USD', 'B', 0, 'L');
        $this->Cell($colWidths[5], 9, 'Pension', 'B', 0, 'L');
        $this->Cell($colWidths[6], 9, 'Financial', 'B', 0, 'L');
        $this->Cell($colWidths[7], 9, 'To Date', 'B', 1, 'L');
        $this->SetFont('Arial', '', 10);
        $this->Ln(5);
        // :
        foreach ($this->data as $row) {
            $i = 0;
            $this->Cell(10);
            foreach ($row as $col) {
                $this->Cell($colWidths[$i], 9, $col, 0);
                $i++;
            }
            $this->Ln();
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
$payroll_id = base64_decode($_GET['payroll-id']);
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
// splitting percentages here: 
$zwl_percentage = $split_basis['zwl_percentage'];
$usd_percentage = $split_basis['usd_percentage'];
// split
if ($zwl_percentage == 100) {
    $currency = 'ZWL';
} elseif ($usd_percentage == 100) {
    $currency = 'USD';
} else {
    $currency = 'USD/ZWL';
}
// :
$previous_periods = previousPeriodsWithinPayrollFromCurrent($link, $period_id, $payroll_id);
// 
$header = ['Tax Code & Description', 'Fiscal', 'USD', 'Company', 'USD', 'Pension', 'Financial', 'To Date'];
$non_taxable_zwl = 0.00;
$non_taxable_usd = 0.00;
$one_zwl = 0.00;
$one_usd = 0.00;
$two_zwl = 0.00;
$two_usd = 0.00;
$three_zwl = 0.00;
$three_usd = 0.00;
$maintenance_zwl = 0.00;
$maintenance_usd = 0.00;
$shortages_zwl = 0.00;
$shortages_usd = 0.00;
$disabled_person_zwl = 0.00;
$disabled_person_usd = 0.00;
$blind_person_zwl = 0.00;
$blind_person_usd = 0.00;
$elderly_person_zwl = 0.00;
$elderly_person_usd = 0.00;
$medical_expenses_allowed_zwl = 0.00;
$medical_expenses_allowed_usd = 0.00;
$a_zwl = 0;
$a_usd = 0;
$b_zwl = 0.00;
$b_usd = 0.00;
$c = 0;
$c_zwl = 0;
$c_usd = 0;
$d_zwl = 0.00;
$d_usd = 0.00;
$e_zwl = 0.00;
$e_usd = 0.00;
$f_zwl = 0.00;
$f_usd = 0.00;
$g_zwl = 0.00;
$g_usd = 0.00;
$h_zwl = 0.00;
$h_usd = 0.00;
$i_zwl = 0.00;
$i_usd = 0.00;
$j_zwl = 0.00;
$j_usd = 0.00;
$k_zwl = 0.00;
$k_usd = 0.00;
$l_zwl = 0.00;
$l_usd = 0.00;
$m_zwl = 0.00;
$m_usd = 0.00;
$n_zwl = 0.00;
$n_usd = 0.00;
$o_zwl = 0.00;
$o_usd = 0.00;
$p = 0;
$p_zwl = 0;
$p_usd = 0;
$q_zwl = 0.00;
$q_usd = 0.00;
$r_zwl = 0.00;
$r_usd = 0.00;
$s_zwl = 0.00;
$s_usd = 0.00;
$t_zwl = 0.00;
$t_usd = 0.00;
$u_zwl = 0.00;
$u_usd = 0.00;
$v_zwl = 0.00;
$v_usd = 0.00;
$w = 0;
$w_zwl = 0;
$w_usd = 0;
$x = 0;
$x_zwl = 0;
$x_usd = 0;
$y = 0;
$y_zwl = 0;
$y_usd = 0;
// accumulatives
unset($period_id);
foreach ($previous_periods as $period) {
    // 
    $period_id = $period['period_id'];
    $exchangeData = periodExchangeRate($link, $period_id);
    $exchange_rate = $exchangeData['exchange_amount'] ?? 0;
    $periodEarnings = periodEarningTotals($link, $period_id);
    // 
    $a_zwl +=  $periodEarnings['ZWL'];
    $a_usd +=  $periodEarnings['USD'];
    $c = periodCodeTotals($link, $period_id, CILL_CODE);
    $c_zwl += $c['ZWL'];
    $c_usd +=  $c['USD'];
    $p = periodCodeTotals($link, $period_id, PENSION_CODE);
    $p_zwl += $p['ZWL'];
    $p_usd +=  $p['USD'];
    $w = periodCodeTotals($link, $period_id, NSSA_CODE);
    $w_zwl +=  $w['ZWL'];
    $w_usd +=  $w['USD'];
    $x = periodCodeTotals($link, $period_id, AIDS_CODE);
    $x_zwl +=  $x['ZWL'];
    $x_usd += $x['USD'];
    $y = periodCodeTotals($link, $period_id, PAYE_CODE);
    $y_zwl +=  $y['ZWL'];
    $y_usd +=  $y['USD'];
}
$z_zwl = $p_zwl;
// 
$data = [
    ['0-NON TAXABLE CUMULATIVES', number_format($non_taxable_zwl, 2), number_format($non_taxable_usd, 2), '0.00', '0.00', number_format($non_taxable_zwl, 2), number_format($non_taxable_zwl, 2), number_format($non_taxable_zwl, 2)],
    ['1-', number_format($one_zwl, 2), number_format($one_usd, 2), '0.00', '0.00', number_format($one_zwl, 2), number_format($one_zwl, 2), number_format($one_zwl, 2)],
    ['2-', number_format($two_zwl, 2), number_format($two_usd, 2), '0.00', '0.00', number_format($two_zwl, 2), number_format($two_zwl, 2), number_format($two_zwl, 2)],
    ['3-', number_format($three_zwl, 2), number_format($three_usd, 2), '0.00', '0.00', number_format($three_zwl, 2), number_format($three_zwl, 2), number_format($three_zwl, 2)],
    ['4-Maintenance', number_format($maintenance_zwl, 2), number_format($maintenance_usd, 2), '0.00', '0.00', number_format($maintenance_zwl, 2), number_format($maintenance_zwl, 2), number_format($maintenance_zwl, 2)],
    ['5-Shortages', number_format($shortages_zwl, 2), number_format($shortages_usd, 2), '0.00', '0.00', number_format($shortages_zwl, 2), number_format($shortages_zwl, 2), number_format($shortages_zwl, 2)],
    ['6-Disabled person', number_format($disabled_person_zwl, 2), number_format($disabled_person_usd, 2), '0.00', '0.00', number_format($disabled_person_zwl, 2), number_format($disabled_person_zwl, 2), number_format($disabled_person_zwl, 2)],
    ['7-Blind person', number_format($blind_person_zwl, 2), number_format($blind_person_usd, 2), '0.00', '0.00', number_format($blind_person_zwl, 2), number_format($blind_person_zwl, 2), number_format($blind_person_zwl, 2)],
    ['8-Elderly person', number_format($elderly_person_zwl, 2), number_format($elderly_person_usd, 2), '0.00', '0.00', number_format($elderly_person_zwl, 2), number_format($elderly_person_zwl, 2), number_format($elderly_person_zwl, 2)],
    ['9-Medical Expenses Allowed', number_format($medical_expenses_allowed_zwl, 2), number_format($medical_expenses_allowed_usd, 2), '0.00', '0.00', number_format($medical_expenses_allowed_zwl, 2), number_format($medical_expenses_allowed_zwl, 2), number_format($medical_expenses_allowed_zwl, 2)],
    ['A-Salary, wages, overtime', number_format($a_zwl, 2), number_format($a_usd, 2), '0.00', '0.00', number_format($a_zwl, 2), number_format($a_zwl, 2), number_format($a_zwl, 2)],
    ['B-Bonus (Including non-taxable)', number_format($b_zwl, 2), number_format($b_usd, 2), '0.00', '0.00', number_format($b_zwl, 2), number_format($b_zwl, 2), number_format($b_zwl, 2)],
    ['C-Cash In Lieu Of Leave', number_format($c_zwl, 2), number_format($c_usd, 2), '0.00', '0.00', number_format($c_zwl, 2), number_format($c_zwl, 2), number_format($c_zwl, 2)],
    ['D-Other (Earnings)', number_format($d_zwl, 2), number_format($d_usd, 2), '0.00', '0.00', number_format($d_zwl, 2), number_format($d_zwl, 2), number_format($d_zwl, 2)],
    ['E-Gratuity (Full)', number_format($e_zwl, 2), number_format($e_usd, 2), '0.00', '0.00', number_format($e_zwl, 2), number_format($e_zwl, 2), number_format($e_zwl, 2)],
    ['F-Other (Earnings)', number_format($f_zwl, 2), number_format($f_usd, 2), '0.00', '0.00', number_format($f_zwl, 2), number_format($f_zwl, 2), number_format($f_zwl, 2)],
    ['G-Gvt Approved Retrenchment', number_format($g_zwl, 2), number_format($g_usd, 2), '0.00', '0.00', number_format($g_zwl, 2), number_format($g_zwl, 2), number_format($g_zwl, 2)],
    ['H-Lump Sum Payments', number_format($h_zwl, 2), number_format($h_usd, 2), '0.00', '0.00', number_format($h_zwl, 2), number_format($h_zwl, 2), number_format($h_zwl, 2)],
    ['I-Severance Pay', number_format($i_zwl, 2), number_format($i_usd, 2), '0.00', '0.00', number_format($i_zwl, 2), number_format($i_zwl, 2), number_format($i_zwl, 2)],
    ['J-Housing Benefit', number_format($j_zwl, 2), number_format($j_usd, 2), '0.00', '0.00', number_format($j_zwl, 2), number_format($j_zwl, 2), number_format($j_zwl, 2)],
    ['K-Vehicle Benefit', number_format($k_zwl, 2), number_format($k_usd, 2), '0.00', '0.00', number_format($k_zwl, 2), number_format($k_zwl, 2), number_format($k_zwl, 2)],
    ['L-Loan Benefit', number_format($l_zwl, 2), number_format($l_usd, 2), '0.00', '0.00', number_format($l_zwl, 2), number_format($l_zwl, 2), number_format($l_zwl, 2)],
    ['M-Educational Benefit', number_format($m_zwl, 2), number_format($m_usd, 2), '0.00', '0.00', number_format($m_zwl, 2), number_format($m_zwl, 2), number_format($m_zwl, 2)],
    ['N-Other Benefit', number_format($n_zwl, 2), number_format($n_usd, 2), '0.00', '0.00', number_format($n_zwl, 2), number_format($n_zwl, 2), number_format($n_zwl, 2)],
    ['O-Other Benefit', number_format($o_zwl, 2), number_format($o_usd, 2), '0.00', '0.00', number_format($o_zwl, 2), number_format($o_zwl, 2), number_format($o_zwl, 2)],
    ['P-Pension contributions', number_format($p_zwl, 2), number_format($p_usd, 2), number_format($p_zwl, 2), number_format($p_usd, 2), number_format($p_zwl, 2), number_format($p_zwl, 2), number_format($p_zwl, 2)],
    ['Q-Retirement Annuity Contributions', number_format($q_zwl, 2), number_format($q_usd, 2), '0.00', '0.00', number_format($q_zwl, 2), number_format($q_zwl, 2), number_format($q_zwl, 2)],
    ['R-Professional Subscriptions', number_format($r_zwl, 2), number_format($r_usd, 2), '0.00', '0.00', number_format($r_zwl, 2), number_format($r_zwl, 2), number_format($r_zwl, 2)],
    ['S-Education Benefit', number_format($s_zwl, 2), number_format($s_usd, 2), '0.00', '0.00', number_format($s_zwl, 2), number_format($s_zwl, 2), number_format($s_zwl, 2)],
    ['T-Phone Benefit', number_format($t_zwl, 2), number_format($t_usd, 2), '0.00', '0.00', number_format($t_zwl, 2), number_format($t_zwl, 2), number_format($t_zwl, 2)],
    ['U-Home Allowance', number_format($u_zwl, 2), number_format($u_usd, 2), '0.00', '0.00', number_format($u_zwl, 2), number_format($u_zwl, 2), number_format($u_zwl, 2)],
    ['V-Entertainment Allowance', number_format($v_zwl, 2), number_format($v_usd, 2), '0.00', '0.00', number_format($v_zwl, 2), number_format($v_zwl, 2), number_format($v_zwl, 2)],
    ['W-Utility Allowance', number_format($w_zwl, 2), number_format($w_usd, 2), '0.00', '0.00', number_format($w_zwl, 2), number_format($w_zwl, 2), number_format($w_zwl, 2)],
    ['X-AIDS LEVY', number_format($x_zwl, 2), number_format($x_usd, 2), '0.00', '0.00', number_format($x_zwl, 2), number_format($x_zwl, 2), number_format($x_zwl, 2)],
    ['Y-PAYE DEDUCTED', number_format($y_zwl, 2), number_format($y_usd, 2), '0.00', '0.00', number_format($y_zwl, 2), number_format($y_zwl, 2), number_format($y_zwl, 2)],
    ['Z-PENSION TO DATE', number_format($z_zwl, 2), '0.00', '0.00', '0.00', number_format($z_zwl, 2), number_format($z_zwl, 2), number_format($z_zwl, 2)],
];

// : 
$pdf = new PDF($currency, $data, $pay_run_date);
$pdf->AddPage();
$pdf->CreateBody();
$pdf->AliasNbPages();
$filename = system_id(CENTER_NAME, $period_id) . '_Employee-Tax-Cell-Accumulatives-Summary.pdf';
$pdf->Output($dest = '', $name = $filename);
