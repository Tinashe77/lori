<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $grade_id = intval($_POST['grade_id']);
    $sql = "SELECT e.employee_id, c.center_name, e.firstname, e.surname, e.emp_system_id
            FROM employees e
            INNER JOIN nec_grades_employees ge ON e.employee_id = ge.employee_id
            INNER JOIN costcenters c ON e.center_id = c.center_id
            WHERE ge.grade_id = ?";

    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $grade_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employees = $result->fetch_all(MYSQLI_ASSOC);

    // Modify the employee data to include the shortened center_name
    foreach ($employees as &$employee) {
        $employee['modified_employee_id'] = shortenToInitials($employee['center_name']) .
            str_pad($employee['employee_id'], 4, '0', STR_PAD_LEFT);
        unset($employee['center_name']); // Remove the original center_name if you don't need it
    }

    echo json_encode([
        'success' => true,
        'data' => $employees
    ]);
}