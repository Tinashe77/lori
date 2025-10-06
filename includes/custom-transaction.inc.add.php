<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {
        $link->begin_transaction();

        // Insert custom transaction
        if($_SESSION['center_id'] == 0){
            handleErrorResponse('Super Admin cannot add custom transactions');
        }
        $sql = "INSERT INTO custom_transactions_tbl (center_id, period_id, worked_hours, base_hours, base_amount, use_basic) 
        VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $link->prepare($sql);
        $base_amount = $_POST['use_basic'] == '1' ? null : $_POST['base_amount'];
        $stmt->bind_param(
            "iiddds",
            $_SESSION['center_id'],  // Center ID is required for non-super admin users
            $_POST['period_id'],
            $_POST['worked_hours'],
            $_POST['base_hours'],
            $base_amount,
            $_POST['use_basic']
        );
        $stmt->execute();
        $custom_id = $link->insert_id;

        // Handle employee assignments
        if (in_array('all', $_POST['employees'])) {
            $sql = "INSERT INTO custom_transactions_employees_tbl (custom_id, employee_id)
                    SELECT ?, employee_id FROM employees 
                    WHERE is_ex = 0 AND emp_role = 'EMPLOYEE' 
                    AND center_id = {$_SESSION['center_id']}";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("i", $custom_id);
            $stmt->execute();
        } else {
            $sql = "INSERT INTO custom_transactions_employees_tbl (custom_id, employee_id) VALUES (?, ?)";
            $stmt = $link->prepare($sql);
            foreach ($_POST['employees'] as $employee_id) {
                $stmt->bind_param("ii", $custom_id, $employee_id);
                $stmt->execute();
            }
        }

        // Handle transaction code assignments
        $sql = "INSERT INTO custom_transactions_tag_tbl (custom_id, code_id) VALUES (?, ?)";
        $stmt = $link->prepare($sql);
        foreach ($_POST['transaction_codes'] as $code_id) {
            $stmt->bind_param("ii", $custom_id, $code_id);
            $stmt->execute();
        }

        $link->commit();
        echo json_encode(['success' => true, 'message' => 'Custom transaction added successfully']);
    } catch (Exception $e) {
        $link->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}