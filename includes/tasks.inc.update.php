<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
// save the task to user_tasks table using prepared statement is the requset method is post and the fields include employee id and task_name
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $is_completed = Input::str($data['is_completed']);
    $task_id = Input::int($data['task_id']);
    // : 
    $stmt = $link->prepare("UPDATE user_tasks SET is_completed = ? WHERE task_id = ?");
    $stmt->bind_param("si", $is_completed, $task_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Task updated successfully!'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error updating task'], JSON_PRETTY_PRINT);
        exit();
    }
}
