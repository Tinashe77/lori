<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $credit_key = Input::str($_POST['credit_key']);
    $credit_value = floatval($_POST['credit_value']);
    $currency = Input::str($_POST['currency']);
    $description = Input::str($_POST['description']);

    // Check if credit key already exists
    $sql = "SELECT * FROM tax_credits WHERE LOWER(credit_key) = LOWER(?)";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $credit_key);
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

    // Insert new tax credit
    $sql = "INSERT INTO tax_credits (credit_key, credit_value, currency, description) VALUES (?, ?, ?, ?)";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("sdss", $credit_key, $credit_value, $currency, $description);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Tax credit saved successfully!'
        ]);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Error saving tax credit'
        ]);
    }

    $stmt->close();
    exit();
}