<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $employees = $_POST['employees'] ?? array();
    if (count($employees) > 0) {
        $param = 'all';
        if(!in_array('all', $employees)){
          $param = implode(',', $employees);
        }
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => base64_encode($param)], JSON_PRETTY_PRINT);
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please select at lease one employee'], JSON_PRETTY_PRINT);
        exit();
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request or session expired, please refresh'], JSON_PRETTY_PRINT);
    exit();
}
