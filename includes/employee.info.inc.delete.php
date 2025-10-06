<?php
session_start();
require_once '../layouts/config.php';
require_once './employee.info.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_SESSION["lori-loggedin"])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $employment_status = $data['employment_status'];
    $discharge_notes = $data['discharge_notes'];

    $is_ex = 1;
    $is_ex_by = ucwords($my_info['firstname'] . ' ' . $my_info['surname']);
    $is_ex_on = date('Y-m-d H:i:s');

    $stmt = $link->prepare("UPDATE employees SET is_ex = ?, is_ex_by = ?, is_ex_on = ?, employment_status = ?, discharge_notes = ? WHERE employee_id = ?");
    $stmt->bind_param("sssssi", $is_ex, $is_ex_by, $is_ex_on, $employment_status, $discharge_notes, $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Employee data has been deleted for future transactions successfully!'], JSON_PRETTY_PRINT);
        $stmt->close();
        exit();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unfortunately can\'t delete employee data for now!'], JSON_PRETTY_PRINT);
        $stmt->close();
        exit();
    }

}
