<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"]) && isset($_POST['grade_id'])) {
    try {
        // Fetch grade details with new schema
        $sql = "SELECT grade_id, grade_name, t_code_id, contribution, 
                employee_contr_amount, employer_contr_amount,
                employee_contr_percentage, employer_contr_percentage,
                min_threshold, max_threshold, is_automatic 
                FROM nec_grades 
                WHERE grade_id = ?";

        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $_POST['grade_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $grade = $result->fetch_assoc();

        if ($grade) {
            // Fetch assigned employees (unchanged)
            $sql = "SELECT employee_id 
                   FROM nec_grades_employees 
                   WHERE grade_id = ?";

            $stmt = $link->prepare($sql);
            $stmt->bind_param("i", $_POST['grade_id']);
            $stmt->execute();
            $result = $stmt->get_result();

            $employees = [];
            while ($row = $result->fetch_assoc()) {
                $employees[] = $row['employee_id'];
            }

            echo json_encode([
                'success' => true,
                'data' => $grade,
                'employees' => $employees
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Grade not found'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}