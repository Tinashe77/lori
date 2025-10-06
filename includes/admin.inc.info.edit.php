<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    // Get form data
    $employee_id = Input::int($_POST['employee_id']);
    $firstname = Input::str($_POST['firstname']);
    $surname = Input::str($_POST['surname']);
    $emp_email = Input::email($_POST['emp_email']);
    $center_id = Input::int($_POST['center_id']);

    // Validate input
    if (!$employee_id || !$firstname || !$surname || !$emp_email || !$center_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All fields are required'], JSON_PRETTY_PRINT);
        exit();
    }

    // Check if email already exists for another admin
    $stmt = $link->prepare("SELECT emp_email FROM employees WHERE emp_email = ? AND employee_id != ?");
    $stmt->bind_param("si", $emp_email, $employee_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Another admin with this email already exists'], JSON_PRETTY_PRINT);
        exit();
    }
    $stmt->close();

    // Update admin
    $stmt = $link->prepare("UPDATE employees SET firstname = ?, surname = ?, emp_email = ?, center_id = ? WHERE employee_id = ?");
    $stmt->bind_param("sssii", $firstname, $surname, $emp_email, $center_id, $employee_id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Admin updated successfully'], JSON_PRETTY_PRINT);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error while updating admin: ' . $link->error], JSON_PRETTY_PRINT);
    }

    $stmt->close();
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed'], JSON_PRETTY_PRINT);
}
