<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $admin_id = $_SESSION["employee_id"];
    $employee_id = Input::int($_POST['employee_id']);
    $leave_type =  Input::str($_POST['leave_type']);
    $leave_source =  Input::str($_POST['leave_source']);
    $comments =  Input::str($_POST['comments']);
    $date_from = date('Y-m-d', strtotime($_POST["outer-group"][0]["start"]));
    $date_to = date('Y-m-d', strtotime($_POST["outer-group"][0]["end"]));
    if ($date_from > $date_to) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error encountered check your dates sequence'], JSON_PRETTY_PRINT);
        exit();
    } else {
        // Prepare the statement
        $stmt = $link->prepare("INSERT INTO leave_applications (employee_id, admin_id, leave_type, leave_source, date_from, date_to, comments) VALUES (?, ?, ?, ?, ?, ?, ?)");
        // Bind the parameters
        $stmt->bind_param("iisssss", $employee_id, $admin_id, $leave_type, $leave_source, $date_from, $date_to, $comments);
        // Execute the statement
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Leave application saved successfully!'], JSON_PRETTY_PRINT);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error encountered while saving the leave application'], JSON_PRETTY_PRINT);
           
        }
        // Close the statement
        $stmt->close();
        exit();
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Session exipired has expired please login again or bad request'], JSON_PRETTY_PRINT);
    exit();
}
