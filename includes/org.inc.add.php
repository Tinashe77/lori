<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $value =  Input::str($data['data_value']);
    $table_name = Input::str($data['table_name']);
    $target_column = Input::str($data['target_column']);
    $target_name = Input::str($data['target_name']);
    // Prepare the statement
    $stmt = $link->prepare("INSERT INTO $table_name ($target_column) VALUES (?)");
    // Bind the parameters
    $stmt->bind_param("s", $value);
    // Execute the statement
    if ($stmt->execute()) {
        // Task saved successfully
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => "$target_name saved successfully!"], JSON_PRETTY_PRINT);
    } else {
        // Error saving task
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error while saving the ' . strtolower($target_name)], JSON_PRETTY_PRINT);
    }
    // Close the statement
    $stmt->close();
    exit();
}
