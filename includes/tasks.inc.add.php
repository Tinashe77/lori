<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
// save the task to user_tasks table using prepared statement is the requset method is post and the fields include employee id and task_name
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $employeeId = $_SESSION["employee_id"];
    $data = json_decode(file_get_contents('php://input'), true);
    $taskName = Input::str($data['task_name']);
    // Prepare the statement
    $stmt = $link->prepare("INSERT INTO user_tasks (employee_id, task_name) VALUES (?, ?)");
    // Bind the parameters
    $stmt->bind_param("is", $employeeId, $taskName);
    // Execute the statement
    if ($stmt->execute()) {
        // Task saved successfully
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Task saved successfully!'], JSON_PRETTY_PRINT);
    } else {
        // Error saving task
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error saving task'], JSON_PRETTY_PRINT);
    }
    // Close the statement
    $stmt->close();
    exit();
}
