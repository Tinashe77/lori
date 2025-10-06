<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
include 'employee.info.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $new_password_confrim = $_POST['new_password_confirm'];
    // check new password length should be greater 8 characters
    if (strlen($new_password) < 8) {
        // : password length should be greater than 8 characters
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Password length should be greater than 8 characters'], JSON_PRETTY_PRINT);
        exit();
    } elseif (empty($old_password) || empty($new_password) || empty($new_password_confrim)) {
        // : empty field
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please fill all the fields'], JSON_PRETTY_PRINT);
        exit();
    } elseif ($new_password != $new_password_confrim) {
        // : passwords does not match
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Passwords does not match'], JSON_PRETTY_PRINT);
        exit();
    } else {
        if (password_verify($old_password, $my_info['password'])) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $result = mysqli_query($link, "UPDATE employees SET password = '$hashedPassword' WHERE employee_id = {$_SESSION['employee_id']}");
            if ($result) {
                // : password changed successfully
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Password changed successfully'], JSON_PRETTY_PRINT);
                exit();
            }
        } else {
            //    : incorrect old password
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Incorrect old password'], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
