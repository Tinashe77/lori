<?php
session_start();
require_once '../layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION["lori-loggedin"])) {
    $earnings = [];
    $deductions = [];
    $sql = "SELECT * FROM transaction_codes WHERE is_editable = '1' AND (code_category = 'Earning' OR code_category = 'Deduction') ORDER BY code_id ASC;";
    $result = mysqli_query($link, $sql);
    if (mysqli_num_rows($result) > 0) {
        // Loop through each row
        while ($row = mysqli_fetch_assoc($result)) {
            // Add the row to the corresponding category array
            if ($row['code_category'] === 'Earning') {
                $earnings[] = $row;
            } else if ($row['code_category'] === 'Deduction') {
                $deductions[] = $row;
            }
        }
    }
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => ['earnings' => $earnings, 'deductions' => $deductions]], JSON_PRETTY_PRINT);
    exit();
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Error accessing resource'], JSON_PRETTY_PRINT);
    exit();
}
