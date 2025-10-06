<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
// : post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $code_name =  Input::str($_POST['code_name']);
    $code_category =  Input::str($_POST['code_category']);
    $code_amount =  $_POST['code_amount'];
    $minimum_threshold =  $_POST['minimum_threshold'];
    $maximum_threshold =  $_POST['maximum_threshold'];
    $code_percentage =  $_POST['code_percentage'];
    $is_benefit =  isset($_POST['is_benefit']) ? ($code_category == 'Earning' ? 1 : 0) : 0;
    // fetch code_numbers
    $sql = "SELECT CAST(code_number AS UNSIGNED) AS numeric_code FROM transaction_codes;";
    $result = $link->query($sql);
    if ($result->num_rows > 0) {
        $code_numbers = $result->fetch_all();
        mysqli_free_result($result);
        $code_number = generateUniqueCode($code_numbers);
        // check if the code already exists by code_name in lower case
        $sql = "SELECT * FROM transaction_codes WHERE LOWER(code_name) = LOWER(?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $code_name);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Transaction  with name: \'' . $code_name . '\' already exists!'], JSON_PRETTY_PRINT);
            exit();
        } else {
            $stmt->close();
            // Prepare the statement
            if ($is_benefit == 1) {
                $is_saved = saveTransactionCode($link, $code_number, $code_name, $code_category, $is_benefit, $code_amount, $minimum_threshold, $maximum_threshold, $code_percentage);
                // : add current to other code numbers
                $code_numbers[] = $code_name;
                $allowance_code = generateUniqueCode($code_numbers);
                $allowance_codename = ucwords($code_name . ' Allowance');
                $is_allowance_saved = saveTransactionImmutableCode($link, $allowance_code, $allowance_codename, $code_category);
                if ($is_saved && $is_allowance_saved) {
                    http_response_code(200);
                    echo json_encode(['success' => true, 'message' => 'Transaction code saved successfully!'], JSON_PRETTY_PRINT);
                    exit();
                } else {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Error saving transaction code'], JSON_PRETTY_PRINT);
                    exit();
                }
            } else {
                // : transctions without benefits
                $is_saved = saveTransactionCode($link, $code_number, $code_name, $code_category, $is_benefit, $code_amount, $minimum_threshold, $maximum_threshold, $code_percentage);
                if ($is_saved) {
                    http_response_code(200);
                    echo json_encode(['success' => true, 'message' => 'Transaction code saved successfully!'], JSON_PRETTY_PRINT);
                    exit();
                } else {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Error saving transaction code'], JSON_PRETTY_PRINT);
                    exit();
                }
            }
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error fetching existing transaction codes'], JSON_PRETTY_PRINT);
        exit();
    }
}
