<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {
        $link->begin_transaction();
        $custom_id = intval($_POST['custom_id']);

        // Update custom transaction
        $sql = "UPDATE custom_transactions_tbl 
        SET period_id = ?, 
            worked_hours = ?,
            base_hours = ?,
            base_amount = ?,
            use_basic = ?
        WHERE custom_id = ?";
        $stmt = $link->prepare($sql);
        $base_amount = $_POST['use_basic'] == '1' ? null : $_POST['base_amount'];
        $stmt->bind_param(
            "idddsi",
            $_POST['period_id'],
            $_POST['worked_hours'],
            $_POST['base_hours'],
            $base_amount,
            $_POST['use_basic'],
            $custom_id
        );
        $stmt->execute();

        // Update employee assignments
        $sql = "DELETE FROM custom_transactions_employees_tbl WHERE custom_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $custom_id);
        $stmt->execute();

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

        // Update transaction code assignments
        $sql = "DELETE FROM custom_transactions_tag_tbl WHERE custom_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $custom_id);
        $stmt->execute();

        $sql = "INSERT INTO custom_transactions_tag_tbl (custom_id, code_id) VALUES (?, ?)";
        $stmt = $link->prepare($sql);
        foreach ($_POST['transaction_codes'] as $code_id) {
            $stmt->bind_param("ii", $custom_id, $code_id);
            $stmt->execute();
        }

        $link->commit();
        echo json_encode(['success' => true, 'message' => 'Custom transaction updated successfully']);
    } catch (Exception $e) {
        $link->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}