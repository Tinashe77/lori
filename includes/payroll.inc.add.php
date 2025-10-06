<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $data = $_POST;
    $payroll_name = Input::str($data['payroll_name']);
    $payroll_type = Input::str($data['payroll_type']);
    $payroll_period = Input::str($data['payroll_period']);
    $start_date = Input::str($data['start_date']);
    $tax_method = Input::str($data['tax_method']);
    $payroll_currency = Input::str($data['payroll_currency']);
    // check of the payroll already exists using the start date
    $sql = "SELECT * FROM payroll WHERE start_date = ? OR YEAR(start_date) = YEAR(CURDATE()) ";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $start_date);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Payroll already exists or there is an existng payroll for the current year'], JSON_PRETTY_PRINT);
        exit();
    } else {
        // Prepare the statement
        $stmt = $link->prepare("INSERT INTO payroll (payroll_name, payroll_type, payroll_period, start_date, tax_method, payroll_currency) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $payroll_name, $payroll_type, $payroll_period, $start_date, $tax_method, $payroll_currency);
        // Execute the statement
        if ($stmt->execute()) {
            $payroll_id = $stmt->insert_id;
            // : get accounting periods
            $periods = get_accounting_periods($start_date);
            foreach ($periods as $period) {
                $month_name = $period['month_name'];
                $period_start = $period['start_date'];
                $period_end = $period['end_date'];
                // : save account periods
                $stmt = $link->prepare("INSERT INTO payroll_accounting_periods (payroll_id, month_name, period_start, period_end) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isss", $payroll_id, $month_name, $period_start, $period_end);
                if (!$stmt->execute()) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Error creating accounting periods'], JSON_PRETTY_PRINT);
                    exit();
                }
            }
            // : sucessfully created the payroll
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Payroll created successfully'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error creating the payroll'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        }
        
    }
}