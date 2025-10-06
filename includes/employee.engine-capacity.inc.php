<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    // Get form data
    $data = json_decode(file_get_contents('php://input'), true);
    $capacity = $data['capacity'];
    $amount = determineEngineCapacityAmount($link, $capacity);
    $output = [
        'capacity' => $capacity,
        'amount' => $amount
    ];
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => $output], JSON_PRETTY_PRINT);
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed'], JSON_PRETTY_PRINT);
}
