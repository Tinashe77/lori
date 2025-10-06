<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {
        $link->begin_transaction();
        // Insert grade with new schema
        $sql = "INSERT INTO nec_grades (grade_name, t_code_id, contribution, 
                employee_contr_amount, employer_contr_amount, 
                employee_contr_percentage, employer_contr_percentage, 
                min_threshold, max_threshold, is_automatic) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param(
            "sisddddddi",
            $_POST['grade_name'],
            $_POST['t_code_id'],
            $_POST['contribution'],
            $_POST['employee_contr_amount'],
            $_POST['employer_contr_amount'],
            $_POST['employee_contr_percentage'],
            $_POST['employer_contr_percentage'],
            $_POST['min_threshold'],
            $_POST['max_threshold'],
            $_POST['is_automatic']
        );
        $stmt->execute();
        $grade_id = $link->insert_id;

        // Handle employee assignments (unchanged)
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
        echo json_encode(['success' => true, 'message' => 'Grade added successfully']);
    } catch (Exception $e) {
        $link->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}