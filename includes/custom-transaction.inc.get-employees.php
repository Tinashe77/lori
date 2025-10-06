<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $custom_id = intval($_POST['custom_id']);
    $sql = "SELECT e.employee_id, c.center_name, e.firstname, e.surname, e.emp_system_id
            FROM employees e
            INNER JOIN custom_transactions_employees_tbl cte ON e.employee_id = cte.employee_id
            INNER JOIN costcenters c ON e.center_id = c.center_id
            WHERE cte.custom_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $custom_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employees = $result->fetch_all(MYSQLI_ASSOC);

    foreach ($employees as &$employee) {
        $employee['modified_employee_id'] = shortenToInitials($employee['center_name']) .
            str_pad($employee['employee_id'], 4, '0', STR_PAD_LEFT);
    }

    echo json_encode([
        'success' => true,
        'data' => $employees
    ]);
}