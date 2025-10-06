<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
include 'employee.info.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $signed = $_POST['signed'];
    $folderPath = "../assets/signatures/users/";
    $image_parts = explode(";base64,", $signed);
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1];
    $image_base64 = base64_decode($image_parts[1]);
    $signature_name = uniqid() . '.' . $image_type;
    $file = $folderPath . $signature_name;

    // Write the signature to file
    file_put_contents($file, $image_base64);

    // Delete old signature if it exists
    $old_signature_path = $folderPath . $my_info['signature'];
    if (file_exists($old_signature_path)) {
        unlink($old_signature_path);
    }

    // Update the signature in the database
    $sql = "UPDATE employees SET signature = '$signature_name' WHERE employee_id = {$_SESSION['employee_id']};";
    if (mysqli_query($link, $sql)) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Employee signature updated successfully'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update signature'], JSON_PRETTY_PRINT);
        exit();
    }
}
