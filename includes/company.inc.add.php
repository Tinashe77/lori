<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {

    $company_name = Input::str($_POST['company_name']);
    $company_email_address = Input::email($_POST['company_email_address']);
    $physical_address = Input::str($_POST['physical_address']);
    $phone_number = Input::str($_POST['phone_number']);
    $telephone_number = Input::str($_POST['telephone_number']);

    if (!$company_email_address) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid company email address'], JSON_PRETTY_PRINT);
        exit();
    } else {
        $stmt = $link->prepare("SELECT * FROM company_details");
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $stmt = $link->prepare("UPDATE company_details SET company_name = ?, company_email_address = ?, physical_address = ?, phone_number = ?, telephone_number = ?;");
        } else {
            $stmt = $link->prepare("INSERT INTO company_details (company_name, company_email_address, physical_address, phone_number, telephone_number) VALUES (?, ?, ?, ?, ?)");
        }

        $stmt->bind_param("sssss", $company_name, $company_email_address, $physical_address, $phone_number, $telephone_number);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Company details updated successfully'], JSON_PRETTY_PRINT);
            exit();
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error occurred while updating the company details'], JSON_PRETTY_PRINT);
            exit();
        }
    }
}
