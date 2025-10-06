<?php
session_start();
require_once '../layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $code_id = $data['code_id'];
    // : delete department 
    $stmt = $link->prepare("DELETE FROM transaction_codes WHERE code_id = ?");
    $stmt->bind_param("i", $code_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Transaction code deleted successfully!'], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error deleting transaction, it could be assigned to some payslips!'], JSON_PRETTY_PRINT);
        exit();
    }
}
