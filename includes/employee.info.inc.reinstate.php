<?php
session_start();
require_once '../layouts/config.php';
require_once './employee.info.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $employee_status = $data['employee_status'];
    $reinstated_date = $data['reinstated_date'];

    $is_ex = 0;  // Set the employee as active
    $is_ex_by = null;
    $is_ex_on = null;
    $discharge_notes = null;

    $stmt = $link->prepare("UPDATE employees SET is_ex = ?, is_ex_by = ?, is_ex_on = ?, employment_status = ?, discharge_notes = ?, reinstated_date = ? WHERE employee_id = ?");
    $stmt->bind_param("ssssssi", $is_ex, $is_ex_by, $is_ex_on, $employee_status, $discharge_notes, $reinstated_date, $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Employee has been reinstated successfully!'], JSON_PRETTY_PRINT);
        $stmt->close();
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unfortunately, the employee cannot be reinstated at this time.'], JSON_PRETTY_PRINT);
        $stmt->close();
        exit();
    }
}
