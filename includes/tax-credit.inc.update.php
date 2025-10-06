<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $id = intval($_POST['id']);
    $credit_key = Input::str($_POST['credit_key']);
    $credit_value = floatval($_POST['credit_value']);
    $currency = Input::str($_POST['currency']);
    $description = Input::str($_POST['description']);

    // Check if credit key exists for other records
    $sql = "SELECT * FROM tax_credits WHERE LOWER(credit_key) = LOWER(?) AND id != ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("si", $credit_key, $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Tax credit with key: \'' . $credit_key . '\' already exists!'
        ]);
        exit();
    }

    $stmt->close();

    // Update tax credit
    $sql = "UPDATE tax_credits SET credit_key = ?, credit_value = ?, currency = ?, description = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("sdssi", $credit_key, $credit_value, $currency, $description, $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Tax credit updated successfully!'
        ]);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Error updating tax credit'
        ]);
    }

    $stmt->close();
    exit();
}