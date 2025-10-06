<?php
// Get employee info
$sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.employee_id = {$_SESSION["employee_id"]};";
$result = mysqli_query($link, $sql);
$my_info = mysqli_fetch_assoc($result);
mysqli_free_result($result);
// Get employees info
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.emp_role = 'EMPLOYEE' AND emp.is_ex = 0;";
} else {
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.emp_role = 'EMPLOYEE' AND emp.center_id = {$_SESSION['center_id']} AND emp.is_ex = 0;";
}
$result = mysqli_query($link, $sql);
$employees = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// Get ex employees info
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.emp_role = 'EMPLOYEE' AND emp.is_ex = 1;";
} else {
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.emp_role = 'EMPLOYEE' AND emp.center_id = {$_SESSION['center_id']} AND emp.is_ex = 1;";
}
$result = mysqli_query($link, $sql);
$ex_employees = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// Get admin info

if($_SESSION['center_id'] == 0){
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE emp.emp_role = 'ADMIN' AND emp.is_ex = 0;";
}else{
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE emp.emp_role = 'ADMIN' AND emp.center_id = {$_SESSION['center_id']} AND emp.is_ex = 0;";
}
$result = mysqli_query($link, $sql);
$admin_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);


$sql = "SELECT * FROM user_tasks WHERE employee_id = {$_SESSION['employee_id']} ORDER BY task_id DESC;";
$result = mysqli_query($link, $sql);
$emp_tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// notices
$sql = "SELECT * FROM notices ORDER BY notice_id DESC;";
$result = mysqli_query($link, $sql);
$emp_notices = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// cost centers
$sql = "SELECT * FROM costcenters ORDER BY center_id DESC;";
$result = mysqli_query($link, $sql);
$costcenters = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// departments
$sql = "SELECT * FROM departments ORDER BY dept_id DESC;";
$result = mysqli_query($link, $sql);
$departments = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// designation
$sql = "SELECT * FROM work_position ORDER BY position_id DESC;";
$result = mysqli_query($link, $sql);
$designations = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// industries
$sql = "SELECT * FROM industries ORDER BY industry_id DESC;";
$result = mysqli_query($link, $sql);
$industries = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// occupations
$sql = "SELECT * FROM occupation ORDER BY occupation_id DESC;";
$result = mysqli_query($link, $sql);
$occupations = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// paypoints
$sql = "SELECT * FROM paypoints ORDER BY paypoint_id  DESC;";
$result = mysqli_query($link, $sql);
$paypoints = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// transaction_codes
$sql = "SELECT * FROM transaction_codes ORDER BY code_id ASC;";
$result = mysqli_query($link, $sql);
$transaction_codes = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// transaction_codes
$sql = "SELECT * FROM transaction_codes ORDER BY code_name ASC;";
$result = mysqli_query($link, $sql);
$transaction_codes_sort = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// company details
$sql = "SELECT * FROM company_details ORDER BY company_id ASC LIMIT 1;";
$result = mysqli_query($link, $sql);
$company_details = mysqli_fetch_assoc($result);
mysqli_free_result($result);
// company bank details
$sql = "SELECT * FROM company_bank_details ORDER BY bank_id DESC;";
$result = mysqli_query($link, $sql);
$company_bank_details = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// employees bank details
$sql = "SELECT * FROM employee_bank_detail AS emp_bank INNER JOIN employees AS emp ON emp_bank.employee_id = emp.employee_id ORDER BY emp_bank.id DESC;";
$result = mysqli_query($link, $sql);
$emp_bank_details = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// my bank details
$sql = "SELECT * FROM employee_bank_detail AS emp_bank INNER JOIN employees AS emp ON emp_bank.employee_id = emp.employee_id WHERE emp.employee_id = {$_SESSION['employee_id']};";
$result = mysqli_query($link, $sql);
$my_bank_details = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : current payslips
// : check center
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT * FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE slip.period_id = (SELECT period_id FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end);";
} else {
    $sql = "SELECT * FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE slip.period_id = (SELECT period_id FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end) AND cc.center_id = {$_SESSION['center_id']};";
}
$result = mysqli_query($link, $sql);
$payslips = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : current period
$sql = "SELECT * FROM payroll_accounting_periods AS pd INNER JOIN payroll AS roll ON pd.payroll_id = roll.payroll_id WHERE pd.payroll_id = (SELECT payroll_id FROM payroll ORDER BY payroll_id DESC LIMIT 1);";
$result = mysqli_query($link, $sql);
$accounting_periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : latest payroll
$sql = "SELECT * FROM payroll ORDER BY payroll_id DESC;";
$result = mysqli_query($link, $sql);
$payrolls = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : current active period
$sql = "SELECT * FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end";
$result = mysqli_query($link, $sql);
$current_active_period = mysqli_fetch_assoc($result);
mysqli_free_result($result);
// : leave application
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT lv.leave_id, emp.firstname, emp.surname, dept.dept_name, lv.employee_id, lv.leave_type, lv.leave_source, lv.date_from, lv.date_to, lv.comments, lv.date_leave_applied FROM leave_applications AS lv INNER JOIN employees AS emp ON lv.employee_id = emp.employee_id INNER JOIN departments AS dept ON dept.dept_id = emp.department_id;";
} else {
    $sql = "SELECT lv.leave_id, emp.firstname, emp.surname, dept.dept_name, lv.employee_id, lv.leave_type, lv.leave_source, lv.date_from, lv.date_to, lv.comments, lv.date_leave_applied FROM leave_applications AS lv INNER JOIN employees AS emp ON lv.employee_id = emp.employee_id INNER JOIN departments AS dept ON dept.dept_id = emp.department_id WHERE emp.center_id = {$_SESSION['center_id']};";
}
$result = mysqli_query($link, $sql);
$leave_applications = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// : select latest period exchange rate
$sql = "SELECT * FROM exchange_rates WHERE center_id = {$_SESSION['center_id']} AND period_id = (SELECT period_id FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end)";
$result = mysqli_query($link, $sql);
$latest_exchange_rate = mysqli_fetch_assoc($result);
mysqli_free_result($result);
// : select latest currency splits
$sql = "SELECT * FROM currency_splits WHERE center_id = {$_SESSION['center_id']} AND period_id = (SELECT period_id FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end)";
$result = mysqli_query($link, $sql);
$latest_currency_split = mysqli_fetch_assoc($result);
mysqli_free_result($result);

// tax credits:
$sql = "SELECT * FROM tax_credits ORDER BY created_at DESC";
$result = mysqli_query($link, $sql);
$tax_credits = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);