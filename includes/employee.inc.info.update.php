<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    // : variables
    $title = Input::str($_POST['title']);
    ;
    $firstname = Input::str($_POST['firstname']);
    $surname = Input::str($_POST['surname']);
    $nationality = Input::str($_POST['nationality']);
    $nat_id = Input::str($_POST['nat_id']);
    $gender = Input::str($_POST['gender']);
    $dob = Input::str($_POST['dob']);
    $nassa_number = Input::str($_POST['nassa_number']);
    $marital_status = Input::str($_POST['marital_status']);
    $home_address = Input::str($_POST['home_address']);
    $city = Input::str($_POST['city']);
    $country = Input::str($_POST['country']);
    $phone_number = Input::str($_POST['phone_number']);
    $personal_email_address = Input::email($_POST['personal_email_address']);
    $drivers_licence_id = Input::str($_POST['drivers_licence_id']);
    $drivers_licence_class = Input::str($_POST['drivers_licence_class']);
    $passport_id = Input::str($_POST['passport_id']);
    $religion = Input::str($_POST['religion']);
    $joining_date = Input::str($_POST['joining_date']);
    $payment_method = Input::str($_POST['payment_method']);
    $payment_basis = Input::str($_POST['payment_basis']);
    $department_id = Input::str($_POST['department_id']);
    $position_id = Input::str($_POST['position_id']);
    $emp_role = Input::str($_POST['emp_role']);
    $employee_id = $_SESSION['employee_id'];

    if (!empty($_POST['personal_email_address']) && !$personal_email_address) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid employee personal email address'], JSON_PRETTY_PRINT);
        exit();
    } else {


        // update employee information
        $stmt = $link->prepare("UPDATE employees SET title = ?, firstname = ?, surname = ?, nationality = ?, nat_id = ?, gender = ?, dob = ?, nassa_number = ?, marital_status = ?, home_address = ?, city = ?, country = ?, phone_number = ?, personal_email_address = ?, drivers_licence_id = ?, drivers_licence_class = ?, passport_id = ?, religion = ?, joining_date = ?, payment_method = ?, payment_basis = ?, department_id = ?, position_id = ?, emp_role = ? WHERE employee_id = ?;");
        $stmt->bind_param("sssssssssssssssssssssssss", $title, $firstname, $surname, $nationality, $nat_id, $gender, $dob, $nassa_number, $marital_status, $home_address, $city, $country, $phone_number, $personal_email_address, $drivers_licence_id, $drivers_licence_class, $passport_id, $religion, $joining_date, $payment_method, $payment_basis, $department_id, $position_id, $emp_role, $employee_id);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Employee information has been updated successfully'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error while updating employee information'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        }


    }
}
