<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"]) && isset($_POST['custom_id'])) {
    try {
        // Fetch custom transaction details
        $center_id = $_SESSION['center_id'];
        $sql = "SELECT * FROM custom_transactions_tbl WHERE custom_id = ? AND center_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ii", $_POST['custom_id'], $center_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $transaction = $result->fetch_assoc();

        if ($transaction) {
            // Fetch assigned employees
            $sql = "SELECT employee_id FROM custom_transactions_employees_tbl WHERE custom_id = ?";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("i", $_POST['custom_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $employees = [];
            while ($row = $result->fetch_assoc()) {
                $employees[] = $row['employee_id'];
            }

            // Fetch assigned transaction codes
            $sql = "SELECT code_id FROM custom_transactions_tag_tbl WHERE custom_id = ?";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("i", $_POST['custom_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $transaction_codes = [];
            while ($row = $result->fetch_assoc()) {
                $transaction_codes[] = $row['code_id'];
            }

            echo json_encode([
                'success' => true,
                'data' => $transaction,
                'employees' => $employees,
                'transaction_codes' => $transaction_codes
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Custom transaction not found'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}