<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $filename = $_FILES["attach_file"]["name"];
    $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
    $file_tmp = $_FILES['attach_file']['tmp_name'];
    $file_size = $_FILES["attach_file"]['size'];
    $employee_id = $_SESSION['employee_id'];
    $notice_title = Input::str($_POST['notice_title']);
    //  changing filename
    $temp = explode(".", $_FILES["attach_file"]["name"]);
    $newFileName = substr($filename, 0, strpos($filename, '.')) . round(microtime(true)) . '.' . end($temp);
    $destination = '../assets/uploads/notices/' . $newFileName;
    if ($file_size > 10240000) { //restricted to 10mb
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'File size exceeded the limit(10mb)'], JSON_PRETTY_PRINT);
        exit();
    } elseif (move_uploaded_file($file_tmp, $destination)) {
        // insert to notices table using prepared statement employee_id, notice_title, file_name, file_size
        $stmt = $link->prepare("INSERT INTO notices (employee_id, notice_title, file_name, file_size) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $employee_id, $notice_title, $newFileName, $file_size);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Notice uploaded successfully'], JSON_PRETTY_PRINT);
            exit();
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occured while uploading the notice'], JSON_PRETTY_PRINT);
        exit();
    }
    // save
}
