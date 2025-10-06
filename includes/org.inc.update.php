<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $target_id = $_POST['target_id'];
    $target_id_colname = $_POST['target_id_colname'];
    $value =  Input::str($_POST['data_value']);
    $table_name = Input::str($_POST['table_name']);
    $target_column = Input::str($_POST['target_column']);
    $target_name = Input::str($_POST['target_name']);
    // : Update dept details
    $sql = "UPDATE $table_name SET $target_column = ? WHERE $target_id_colname = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("si", $value, $target_id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => "$target_name updated successfully"], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occurred while updating the ' + strtolower($target_name)], JSON_PRETTY_PRINT);
        exit();
    }
}
