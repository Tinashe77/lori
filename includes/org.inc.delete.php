<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $target_id = $data['target_id'];
    $table_name = Input::str($data['table_name']);
    $target_column = Input::str($data['target_column']);
    $target_name = Input::str($data['target_name']);
    // : delete department 
    $stmt = $link->prepare("DELETE FROM $table_name WHERE $target_column = ?");
    $stmt->bind_param("i", $target_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' =>  "$target_name deleted successfully!"], JSON_PRETTY_PRINT);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error deleting the '.strtolower($target_name).', could be in use in other places'], JSON_PRETTY_PRINT);
    }
    $stmt->close();
    exit();
}
