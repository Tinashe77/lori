<?php
session_start();
require_once '../layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    // : delete bank details 
    $stmt = $link->prepare("DELETE FROM company_bank_details WHERE bank_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Bank details deleted successfully!'], JSON_PRETTY_PRINT);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error deleting bank details, it could be assigned to some payslips!'], JSON_PRETTY_PRINT);
    }
    $stmt->close();
    exit();
}
