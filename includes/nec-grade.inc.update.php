<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {
        $link->begin_transaction();
        $grade_id = intval($_POST['grade_id']);
        // 
        if($_POST['contribution'] == 'Amount') {
            $_POST['employee_contr_percentage'] = NULL;
            $_POST['employer_contr_percentage'] = NULL;
        }else{
            $_POST['employee_contr_amount'] = NULL;
            $_POST['employer_contr_amount'] = NULL;
        }

        // Update grade with new schema
        $sql = "UPDATE nec_grades SET 
                grade_name = ?,
                t_code_id = ?,
                contribution = ?,
                employee_contr_amount = ?,
                employer_contr_amount = ?,
                employee_contr_percentage = ?,
                employer_contr_percentage = ?,
                min_threshold = ?,
                max_threshold = ?,
                is_automatic = ?
                WHERE grade_id = ?";

        $stmt = $link->prepare($sql);
        $stmt->bind_param(
            "sisddddddii",
            $_POST['grade_name'],
            $_POST['t_code_id'],
            $_POST['contribution'],
            $_POST['employee_contr_amount'],
            $_POST['employer_contr_amount'],
            $_POST['employee_contr_percentage'],
            $_POST['employer_contr_percentage'],
            $_POST['min_threshold'],
            $_POST['max_threshold'],
            $_POST['is_automatic'],
            $grade_id
        );
        $stmt->execute();

        // Handle employee assignments (unchanged)
        $sql = "DELETE FROM nec_grades_employees WHERE grade_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $grade_id);
        $stmt->execute();

        if (in_array('all', $_POST['employees'])) {
            $sql = "INSERT INTO nec_grades_employees (grade_id, employee_id)
                    SELECT ?, employee_id FROM employees WHERE is_ex = 0 AND emp_role = 'EMPLOYEE' AND center_id = {$_SESSION['center_id']};";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("i", $grade_id);
            $stmt->execute();
        } else {
            $sql = "INSERT INTO nec_grades_employees (grade_id, employee_id) VALUES (?, ?)";
            $stmt = $link->prepare($sql);
            foreach ($_POST['employees'] as $employee_id) {
                $stmt->bind_param("ii", $grade_id, $employee_id);
                $stmt->execute();
            }
        }

        $link->commit();
        echo json_encode(['success' => true, 'message' => 'Grade updated successfully']);
    } catch (Exception $e) {
        $link->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}