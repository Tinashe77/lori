<?php
session_start();
require_once '../layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] == 'DELETE' && isset($_SESSION["lori-loggedin"]) && isset($_GET['id'])) {
    // : delete leave form
    $leave_id = base64_decode($_GET['id']);
    $stmt = $link->prepare("DELETE FROM leave_applications WHERE leave_id = ?");
    $stmt->bind_param("i", $leave_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Leave application deleted successfully!'], JSON_PRETTY_PRINT);
        
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occured while deleting the leave form, it could have been assigned somewhere'], JSON_PRETTY_PRINT);
    }
    $stmt->close();
    exit();
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Session exipired has expired please login again or bad request'], JSON_PRETTY_PRINT);
    exit();
}
