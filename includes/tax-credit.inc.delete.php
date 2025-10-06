<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    // Get JSON data
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);

    // Delete tax credit
    $sql = "DELETE FROM tax_credits WHERE id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Tax credit deleted successfully!'
        ]);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Error deleting tax credit'
        ]);
    }

    $stmt->close();
    exit();
}