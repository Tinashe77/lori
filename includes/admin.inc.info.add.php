<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    // Get form data
    $firstname = Input::str($_POST['firstname']);
    $surname = Input::str($_POST['surname']);
    $emp_email = Input::email($_POST['emp_email']);
    $center_id = Input::int($_POST['center_id']);
    $department_id = 3;
    $position_id = 15;
    $password = $_POST['password'];

    // Validate input
    if (!$firstname || !$surname || !$emp_email || !$center_id || !$password) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All fields are required'], JSON_PRETTY_PRINT);
        exit();
    }

    // Check if email already exists
    $stmt = $link->prepare("SELECT emp_email FROM employees WHERE emp_email = ?");
    $stmt->bind_param("s", $emp_email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Admin with this email already exists'], JSON_PRETTY_PRINT);
        exit();
    }
    $stmt->close();

    // Hash password
    $password_hashed = password_hash($password, PASSWORD_BCRYPT);

    // Generate emp_system_id
    $emp_system_id = bin2hex(random_bytes(10));

    // Insert new admin
    $stmt = $link->prepare("INSERT INTO employees (emp_system_id, firstname, surname, emp_email, center_id, department_id, position_id, password, emp_role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'ADMIN')");
    $stmt->bind_param("ssssssss", $emp_system_id, $firstname, $surname, $emp_email, $center_id, $department_id, $position_id, $password_hashed);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Admin added successfully'], JSON_PRETTY_PRINT);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error while adding admin: ' . $link->error], JSON_PRETTY_PRINT);
    }

    $stmt->close();
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed'], JSON_PRETTY_PRINT);
}