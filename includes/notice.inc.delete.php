<?php
session_start();
require_once '../layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $notice_id = $data['notice_id'];
    $file_name = $data['file_name'];

    // Check if the notice file exists
    $filePath = '../assets/uploads/notices/' . $file_name;
    if (file_exists($filePath)) {
        unlink($filePath); // Delete the file
    }
    // : delete notice from notices table
    $stmt = $link->prepare("DELETE FROM notices WHERE notice_id = ?");
    $stmt->bind_param("i", $notice_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Notice deleted successfully!'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error deleting notice'], JSON_PRETTY_PRINT);
        exit();
    }
}
