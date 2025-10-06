<?php
require 'vendor/autoload.php';
include 'layouts/session.php';
include 'classes/payroll-extras-itf36.php';


use Fpdf\Fpdf;

class PDF extends FPDF
{

    private $payroll_id;
    private $periods;
    private $employees;
    private $currency;
    private $extras;

    public function __construct($payroll_id, $periods, $employees, $currency, $extras)
    {
        parent::__construct('P');
        $this->payroll_id = $payroll_id;
        $this->periods = $periods;
        $this->employees = $employees;
        $this->currency = $currency;
        $this->extras = $extras;
    }

    function loopHeaderData()
    {
        $employees = $this->employees;
        $i = 0;
        foreach ($employees as $emp) {
            $this->AddPage();
            $this->CreateHeader($emp);
            $this->CreateBody($emp);
        }
    }
    function CreateHeader($emp)
    {
        $company = $this->extras->get_company_details();
        $payroll = $this->extras->get_payroll_details($this->payroll_id);
        $endOfYear = date("Y-12-31", strtotime($payroll['start_date']));
        //
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(60);
        $this->Cell(10, 1, 'EMPLOYEES ITF36 CERTIFICATE', 0, 0, 'L');
        $this->Cell(100);
        $this->SetFont('Arial', '', 5);
        $this->Cell(10, 1, 'ITF36', 0, 1);

        $this->Ln(5);
        // Check if the page number is within the range of EMP CODEs
        $this->Cell(50);
        $this->SetFont('Arial', '', 7);
        $this->Cell(40, 5, 'Earnings and Deductions For the Tax Ended ' . date('d F Y', strtotime($endOfYear)), 0, 0, 'L');
        $this->Cell(50);
        $this->Cell(10, 5, 'Serial No. ' . $this->PageNo(), 0, 1);

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(20, 1, "1. Surname: ", 0, 0, 'L');
        $this->Cell(10);
        $this->Cell(20, 1, strtoupper($emp['surname']), 0, 0, 'L');
        $this->Cell(70);
        $this->Cell(10, 1, "7. Employer's Name:  ", 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(20, 1, strtoupper(CENTER_NAME), 0, 1, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(20, 1, "2. First Name(s): ", 0, 0, 'L');
        $this->Cell(10);
        $this->Cell(20, 1, strtoupper($emp['firstname']), 0, 0, 'L');
        $this->Cell(70);
        $this->Cell(10, 1, "8. Employer's Address:  ", 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(20, 1, truncate_text($company['physical_address'] ?? '', 25), 0, 1, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(20, 1, "3. Employees Address: ", 0, 0, 'L');
        $this->Cell(10);
        $this->Cell(20, 1, $emp['home_address'], 0, 1, 'L');

        $this->Ln(10);

        $this->Cell(10);
        $this->Cell(20, 1, "4. Nat ID Number: ", 0, 0, 'L');
        $this->Cell(10);
        $this->Cell(20, 1, strtoupper($emp['nat_id']), 0, 0, 'L');
        $this->Cell(70);
        $this->Cell(10, 1, "9. Employer's Tin:  ", 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(20, 1, '', 0, 1, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(20, 1, "5. Marital Status: ", 0, 0, 'L');
        $this->Cell(10);
        $this->Cell(20, 1, strtoupper($emp['marital_status']), 0, 0, 'L');
        $this->Cell(70);
        $this->Cell(25, 1, "10. Employed From:  ", 0, 0, 'L');
        $this->Cell(25, 1, date('d/m/Y', strtotime($emp['joining_date'])) . '    TO:    31/12/' . date('Y'), 0, 0, 'L');

        $this->Ln(5);

        $this->Cell(10);
        $this->Cell(20, 1, "6. Spouse Name: ", 0, 0, 'L');
        $this->Cell(10);
        $this->Cell(20, 1, "", 0, 0, 'L');
        $this->Cell(70,);
        $this->Cell(10, 7, "EPZ (State Y/N):", 0, 0, 'L');
        $this->Cell(20);
        $this->Cell(20, 1, '', 0, 1, 'L');


        $this->Ln(5);
        $this->Rect(5, 5, 200, 287);
    }

    // 

    function CreateBody($emp)
    {
        $colWidths = [60, 25, 60, 45];
        $earningDefaultsTotal = 0;
        $grandTotalEarnings = 0;
        $grandTotalDeductions = 0;
        $currency = $this->currency;
        $payroll_id = $this->payroll_id;
        // 
        $employee_id =  $emp['employee_id'];
        $totalCredits = 0;
        //  
        $earningTotal = $this->extras->get_overall_payroll_employee_amounts($payroll_id, '+', $employee_id)[$currency];
        $payeeTotal = $this->extras->get_period_transactions_code_amts($payroll_id, PAYE_CODE, $employee_id)[$currency];
        $aidsTotal = $this->extras->get_period_transactions_code_amts($payroll_id, AIDS_CODE, $employee_id)[$currency];
        $nssaTotal = $this->extras->get_period_transactions_code_amts($payroll_id, NSSA_CODE, $employee_id)[$currency];
        $medicalCreditsTotal = $this->extras->get_period_transactions_code_amts($payroll_id, MEDICAL_CODE, $employee_id)[$currency];
        // 
        $year_start_date = date("Y-01-01", strtotime($this->periods[0]['period_start']));
        if ($currency === 'USD') {
            $elderly_tax_credit = age_calculator($emp['dob'], $year_start_date) > TAX_CREDIT_AGE ? TAX_CREDIT_USD : 0;
            $blind_tax_credit = $emp['is_blind'] == 1 ? TAX_CREDIT_USD : 0;
            $disabled_tax_credit = $emp['is_disabled'] == 1 ? TAX_CREDIT_USD : 0;
        } else {
            $elderly_tax_credit = age_calculator($emp['dob'], $year_start_date) > TAX_CREDIT_AGE ? TAX_CREDIT_ZWG : 0;
            $blind_tax_credit = $emp['is_blind'] == 1 ? TAX_CREDIT_ZWG : 0;
            $disabled_tax_credit = $emp['is_disabled'] == 1 ? TAX_CREDIT_ZWG : 0;
        }

        // : tax credits
        // : multiply credits by period count -- 12
        $pd_count = count($this->periods);
        $elderly_tax_credit *= $pd_count;
        $blind_tax_credit *= $pd_count;
        $disabled_tax_credit *= $pd_count;
        // : totalise
        $totalCredits = $elderly_tax_credit + $blind_tax_credit + $disabled_tax_credit + $medicalCreditsTotal;
        // 
        foreach ($this->periods as $period) {
            // 
            $period_id = $period['period_id'];
            $earnings_defaults = $this->extras->get_default_employee_amounts($period_id, '+');
            // add defaults
            $earningDefaultsTotal += $earnings_defaults[$currency];
            // 
        }
        // : remove medical credits from earnings
        $earningTotal -= $medicalCreditsTotal;
        //   
        $grandTotalEarnings = $earningTotal + $earningDefaultsTotal;
        $grandTotalDeductions = $payeeTotal + $aidsTotal + $nssaTotal;
        // 
        $this->SetFillColor(192, 192, 192);
        $this->SetFont('Arial', 'UB', 7);

        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '11. EARNINGS', '', 0, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell($colWidths[1], 10, '', '', 0, 'L');
        $this->SetFont('Arial', 'UB', 7);
        $this->Cell($colWidths[2], 10, '11. DEDUCTIONS', '', 0, 'L');
        $this->Cell($colWidths[3], 10, '', '', 1, 'L');
        $this->SetFont('Arial', '', 7);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Salary, wages, overtime', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format($grandTotalEarnings, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Pension contributions', '', 0, 'L');
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Bonus (Including non-taxable portion', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'N.S.S.A', '', 0, 'L');
        $this->Cell(15, 10, number_format($nssaTotal, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Cash In Lieu Of Leave', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Retirement Annuity Contributions', '', 0, 'L');
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Gratuity (Full)', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Professional Subscriptions', '', 0, 'L');
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Gvt Approved Retrenchment', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Medical Aid', '', 0, 'L');
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Lump Sum Payments', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Trade Union', '', 0, 'L');
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, '', '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'PAYE DEDUCTED', '', 0, 'L');
        $this->Cell(15, 10, number_format($payeeTotal, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, '', '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'AIDS LEVY', '', 0, 'L');
        $this->Cell(15, 10, number_format($aidsTotal, 2), '', 0, 'R');
        $this->Ln(9);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 5, number_format($grandTotalEarnings, 2), 'TB', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, '', '', 0, 'L');
        $this->Cell(15, 5, number_format($grandTotalDeductions, 2), 'TB', 0, 'R');
        $this->Ln(6);

        $this->SetFont('Arial', 'UB', 7);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '12. BENEFITS', '', 0, 'L');
        $this->SetFont('Arial', '', 7);
        $this->Cell(10);
        $this->Cell($colWidths[1], 10, '', '', 0, 'L');
        $this->SetFont('Arial', 'UB', 7);
        $this->Cell($colWidths[2], 10, '11. AMOUNTS CONSIDERED FOR CREDITS', '', 0, 'L');
        $this->Cell($colWidths[3], 10, '', '', 1, 'L');
        $this->SetFont('Arial', '', 7);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Vehicle Benefit', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Medical Expenses Allowed', '', 0, 'L');
        $this->Cell(15, 10, number_format($medicalCreditsTotal, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Housing Benefit', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Elderly person', '', 0, 'L');
        $this->Cell(15, 10, number_format($elderly_tax_credit, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Loan Benefit', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Blind person', '', 0, 'L');
        $this->Cell(15, 10, number_format($blind_tax_credit, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Educational Benefit', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Disabled person', '', 0, 'L');
        $this->Cell(15, 10, number_format($disabled_tax_credit, 2), '', 0, 'R');
        $this->Ln(6);
        // 
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, 'Other Benefit', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, 'Other (Credits)', '', 0, 'L');
        $this->Cell(15, 10, number_format(0, 2), '', 0, 'R');
        $this->Ln(9);
        $this->Cell(10);
        $this->Cell($colWidths[0], 10, '', '', 0, 'L');
        $this->Cell(5);
        $this->Cell(15, 5, number_format(0, 2), 'TB', 0, 'R');
        $this->Cell(15);
        $this->Cell($colWidths[2], 10, '', '', 0, 'L');
        $this->Cell(15, 5, number_format($totalCredits, 2), 'TB', 0, 'R');
        $this->Ln(6);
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
$currency = $_GET['currency'];
// check currency
if (!in_array($currency, ["ZWL", "USD"])) {
    echo "Invalid currency, aborting...., close this window and try again";
    exit;
}
// fetch payroll periods
$sql = "SELECT * FROM payroll_accounting_periods WHERE payroll_id = $payroll_id;";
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
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE emp.emp_role = 'EMPLOYEE' AND (emp.is_ex = 0 OR emp.is_ex_on IS NULL OR CURDATE() <= emp.is_ex_on) ORDER BY emp.surname ASC;";
} else {
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE emp.emp_role = 'EMPLOYEE' AND (emp.is_ex = 0 OR emp.is_ex_on IS NULL OR CURDATE() <= emp.is_ex_on) AND cc.center_id = {$_SESSION['center_id']} ORDER BY emp.surname ASC;";
}
$result = mysqli_query($link, $sql);
$employees_sort = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
//:
$extras = new PayrollITF36Extras($link);
$pdf = new PDF($payroll_id, $periods, $employees_sort, $currency, $extras);
$pdf->loopHeaderData();
$pdf->AliasNbPages();
$filename = shortenToInitials(CENTER_NAME) . str_pad($payroll_id, 4, '0', STR_PAD_LEFT) . '_ITF36Certificate.pdf';
$pdf->Output($dest = '', $name = $filename);
