<?php
session_start();
require_once '../layouts/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_SESSION["lori-loggedin"])) {
    $payslip_id = base64_decode($_GET['payslip_id']);
    $period_id = base64_decode($_GET['period_id']);

    if (isset($_GET['payslip_id']) && !empty($payslip_id)) {
        $sql = "SELECT * FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id INNER JOIN accounting_period_leave_balances AS lv ON slip.employee_id = lv.employee_id  WHERE slip.payslip_id = ? AND lv.period_id = ? AND codes.code_number NOT IN ('". NSSA_CODE."', '". AIDS_CODE."', '". PAYE_CODE."')";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ii", $payslip_id, $period_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $payslip = $result->fetch_all(MYSQLI_ASSOC);
        if ($payslip) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => $payslip], JSON_PRETTY_PRINT);
            exit();
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Payslip not found'], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
