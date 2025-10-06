<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $notice_id = $_POST['notice_id'];
    $notice_title = Input::str($_POST['notice_title']);
    $existingFileName = $_POST['file_name'];

    // Check if a new file is uploaded
    if ($_FILES['attach_file']['size'] > 0) {
        // Unlink the existing file
        if (file_exists('../assets/uploads/notices/' . $existingFileName)) {
            unlink('../assets/uploads/notices/' . $existingFileName);
        }

        // Upload the new file
        $filename = $_FILES["attach_file"]["name"];
        $fileSize = $_FILES["attach_file"]["size"]; // Get the size of the new file

        $temp = explode(".", $filename);
        $newFileName = substr($filename, 0, strpos($filename, '.')) . round(microtime(true)) . '.' . end($temp);
        $destination = '../assets/uploads/notices/' . $newFileName;

        if (!move_uploaded_file($_FILES['attach_file']['tmp_name'], $destination)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error occurred while uploading the new file'], JSON_PRETTY_PRINT);
            exit();
        }
    } else {
        // No new file is uploaded, keep the existing file and file size
        $newFileName = $existingFileName;

        // Get the size of the existing file
        $fileSizeQuery = "SELECT file_size FROM notices WHERE notice_id = ?";
        $stmt = $link->prepare($fileSizeQuery);
        $stmt->bind_param("s", $notice_id);
        $stmt->execute();
        $stmt->bind_result($fileSize);
        $stmt->fetch();
        $stmt->close();
    }

    // Update the notice in the database including the file size
    $updateQuery = "UPDATE notices SET notice_title = ?, file_name = ?, file_size = ? WHERE notice_id = ?";
    $stmt = $link->prepare($updateQuery);
    $stmt->bind_param("ssss", $notice_title, $newFileName, $fileSize, $notice_id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Notice updated successfully'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occurred while updating the notice'], JSON_PRETTY_PRINT);
        exit();
    }
}
?>
