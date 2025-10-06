<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    // : variables
    $employee_id = $_POST['employee_id'];
    $title = Input::str($_POST['title']);
    $firstname = Input::str($_POST['firstname']);
    $surname = Input::str($_POST['surname']);
    $nationality = Input::str($_POST['nationality']);
    $nat_id = Input::natId($_POST['nat_id']);
    $gender = Input::str($_POST['gender']);
    $dob = Input::str($_POST['dob']);
    $nassa_number = Input::str($_POST['nassa_number']);
    $marital_status = Input::str($_POST['marital_status']);
    $home_address = Input::str($_POST['home_address']);
    $city = Input::str($_POST['city']);
    $country = Input::str($_POST['country']);
    $phone_number = Input::str($_POST['phone_number']);
    $personal_email_address = Input::email($_POST['personal_email_address']);
    $emp_email = Input::email($_POST['emp_email']);
    $drivers_licence_id = Input::str($_POST['drivers_licence_id']);
    $drivers_licence_class = Input::str($_POST['drivers_licence_class']);
    $passport_id = Input::str($_POST['passport_id']);
    $religion = Input::str($_POST['religion']);
    $joining_date = date('Y-m-d', strtotime(Input::str($_POST['joining_date'])));
    $retirement_date = NULL;
    $payment_method = Input::str($_POST['payment_method']);
    $payment_basis = Input::str($_POST['payment_basis']);
    $department_id = Input::str($_POST['department_id']);
    $position_id = Input::str($_POST['position_id']);
    $center_id = Input::str($_POST['center_id']);
    $emp_role = Input::str($_POST['emp_role']);
    $basic_salary = $_POST['basic_salary'];
    $basic_salary_usd = $_POST['basic_salary_usd'];
    $leave_entitlement = $_POST['leave_entitlement'];
    $leave_acrrued_rate = $_POST['leave_acrrued_rate'];
    $average_working_days = Input::str($_POST['average_working_days']);
    $day_working_hours = Input::str($_POST['day_working_hours']);
    $rate_of_pay_usd = Input::str($_POST['rate_of_pay_usd']);
    $rate_of_pay_zwl = Input::str($_POST['rate_of_pay_zwl']);
    $tax_directive = Input::str($_POST['tax_directive']);
    $tax_percentage = Input::str($_POST['tax_percentage']);
    $is_blind = isset($_POST['is_blind']) ? 1 : 0;
    $is_disabled = isset($_POST['is_disabled']) ? 1 : 0;
    $taxable_dependants = Input::str($_POST['taxable_dependants']);
    $vehicle_engine_capacity = Input::str($_POST['vehicle_engine_capacity']) ?? 0;
    // : split rates
    $zwl_percentage = floatval($_POST['zwl_percentage']);
    $usd_percentage = floatval($_POST['usd_percentage']);

    // : validate split rates
    if (intval($zwl_percentage + $usd_percentage) != 100) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid split amount percentages'], JSON_PRETTY_PRINT);
        exit();
    } elseif (!$emp_email) {   // Validate email using Input::email()
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid employee email address'], JSON_PRETTY_PRINT);
        exit();
    } elseif (!empty($_POST['personal_email_address']) && !$personal_email_address) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid employee personal email address'], JSON_PRETTY_PRINT);
        exit();
    } elseif (!$nat_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid national ID format, should be eg.: 48-123456Z48'], JSON_PRETTY_PRINT);
        exit();
    } else {
        // Get the current email for the employee
        $current_email_query = $link->prepare("SELECT emp_email FROM employees WHERE employee_id = ?");
        $current_email_query->bind_param("i", $employee_id);
        $current_email_query->execute();
        $current_email_result = $current_email_query->get_result();
        $current_email_row = $current_email_result->fetch_assoc();
        $current_email = $current_email_row['emp_email'];
        $current_email_query->close();

        // Only check for uniqueness if the email is being changed
        if ($emp_email !== $current_email) {
            // Check if the new email exists for any other employee
            $check_email_query = $link->prepare("SELECT employee_id FROM employees WHERE emp_email = ? AND employee_id != ?");
            $check_email_query->bind_param("si", $emp_email, $employee_id);
            $check_email_query->execute();
            $check_email_result = $check_email_query->get_result();

            if ($check_email_result->num_rows > 0) {
                // Email already exists for another employee
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Email address already exists for another employee'], JSON_PRETTY_PRINT);
                $check_email_query->close();
                exit();
            }
            $check_email_query->close();
        }

        // Update the employee
        $stmt = $link->prepare("UPDATE employees SET title = ?, firstname = ?, surname = ?, nationality = ?, nat_id = ?, gender = ?, dob = ?, nassa_number = ?, marital_status = ?, home_address = ?, city = ?, country = ?, phone_number = ?, personal_email_address = ?, emp_email = ?, drivers_licence_id = ?, drivers_licence_class = ?, passport_id = ?, religion = ?, joining_date = ?, retirement_date = ?, payment_method = ?, payment_basis = ?, department_id = ?, position_id = ?, emp_role = ?, basic_salary = ?, basic_salary_usd = ?, leave_entitlement = ?, leave_acrrued_rate = ?, average_working_days = ?, day_working_hours = ?, rate_of_pay_usd = ?, rate_of_pay_zwl = ?, tax_directive = ?, tax_percentage = ?, is_blind = ?, is_disabled = ?, taxable_dependants = ?, center_id = ?, zwl_percentage = ?, usd_percentage = ?, vehicle_engine_capacity = ? WHERE employee_id = ?");
        $stmt->bind_param(
            "sssssssssssssssssssssssssssssssssssssssssssi",
            $title,
            $firstname,
            $surname,
            $nationality,
            $nat_id,
            $gender,
            $dob,
            $nassa_number,
            $marital_status,
            $home_address,
            $city,
            $country,
            $phone_number,
            $personal_email_address,
            $emp_email,
            $drivers_licence_id,
            $drivers_licence_class,
            $passport_id,
            $religion,
            $joining_date,
            $retirement_date,
            $payment_method,
            $payment_basis,
            $department_id,
            $position_id,
            $emp_role,
            $basic_salary,
            $basic_salary_usd,
            $leave_entitlement,
            $leave_acrrued_rate,
            $average_working_days,
            $day_working_hours,
            $rate_of_pay_usd,
            $rate_of_pay_zwl,
            $tax_directive,
            $tax_percentage,
            $is_blind,
            $is_disabled,
            $taxable_dependants,
            $center_id,
            $zwl_percentage,
            $usd_percentage,
            $vehicle_engine_capacity,
            $employee_id
        );

        if ($stmt->execute()) {
            // Update successful
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Employee information successfully updated!'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error while updating employee information!'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        }
    }
}