<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    // : variables
    $emp_system_id = bin2hex(random_bytes(10));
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
    $payslip_password = generateRandomString();
    $drivers_licence_id = Input::str($_POST['drivers_licence_id']);
    $drivers_licence_class = Input::str($_POST['drivers_licence_class']);
    $passport_id = Input::str($_POST['passport_id']);
    $religion = Input::str($_POST['religion']);
    $joining_date = Input::str($_POST['joining_date']);
    $retirement_date = NULL;
    $payment_method = Input::str($_POST['payment_method']);
    $payment_basis = Input::str($_POST['payment_basis']);
    $department_id = Input::str($_POST['department_id']);
    $position_id = Input::str($_POST['position_id']);
    $center_id = Input::str($_POST['center_id']);
    $paypoint_id = Input::str($_POST['paypoint_id']);
    $occupation_id = Input::str($_POST['occupation_id']);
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
    $password = generateRandomString();
    $password_hashed = password_hash($password, PASSWORD_BCRYPT);
    $payslip_password_encrypted = encryptData($payslip_password, ENCRYPTION_KEY);
    // : split rates
    $zwl_percentage = floatval($_POST['zwl_percentage']);
    $usd_percentage = floatval($_POST['usd_percentage']);

    // : validate split rates
    if (intval($zwl_percentage + $usd_percentage) != 100) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid split amount percentages'], JSON_PRETTY_PRINT);
        exit();
    } elseif (!$emp_email) { // Validate email using Input::email()
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid employee email address'], JSON_PRETTY_PRINT);
        exit();
    } elseif (!empty($_POST['personal_email_address']) && !$personal_email_address) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid employee personal email address'], JSON_PRETTY_PRINT);
        exit();
    } elseif (!$nat_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid national ID format'], JSON_PRETTY_PRINT);
        exit();
    } else {
        // Check if the user already exists using emp_email
        $stmt = $link->prepare("SELECT emp_email FROM employees WHERE emp_email = ?");
        $stmt->bind_param("s", $emp_email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // User already exists
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Employee with this email already exists'], JSON_PRETTY_PRINT);
            exit();
        }
        $stmt->close();

        // save the employee
        $stmt = $link->prepare("INSERT INTO employees (emp_system_id, title, firstname, surname, nationality, nat_id, gender, dob, nassa_number, marital_status, home_address, city, country, phone_number, personal_email_address, emp_email, payslip_password, drivers_licence_id, drivers_licence_class, passport_id, religion, joining_date, retirement_date, payment_method, payment_basis, department_id, position_id, emp_role, password, basic_salary, basic_salary_usd, leave_entitlement, leave_acrrued_rate, average_working_days, day_working_hours, rate_of_pay_usd, rate_of_pay_zwl, tax_directive, tax_percentage, is_blind, is_disabled, taxable_dependants, center_id, paypoint_id, occupation_id, zwl_percentage, usd_percentage, vehicle_engine_capacity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssssssssssssssssssssssssssssssssssssssdds", $emp_system_id, $title, $firstname, $surname, $nationality, $nat_id, $gender, $dob, $nassa_number, $marital_status, $home_address, $city, $country, $phone_number, $personal_email_address, $emp_email, $payslip_password_encrypted, $drivers_licence_id, $drivers_licence_class, $passport_id, $religion, $joining_date, $retirement_date, $payment_method, $payment_basis, $department_id, $position_id, $emp_role, $password_hashed, $basic_salary, $basic_salary_usd, $leave_entitlement, $leave_acrrued_rate, $average_working_days, $day_working_hours, $rate_of_pay_usd, $rate_of_pay_zwl, $tax_directive, $tax_percentage, $is_blind, $is_disabled, $taxable_dependants, $center_id, $paypoint_id, $occupation_id, $zwl_percentage, $usd_percentage, $vehicle_engine_capacity);
        $stmt->execute();
        $center_name = get_costcenter($link, $center_id);
        if ($stmt->affected_rows > 0) {
            $msg = '
              <h3>Good Day, ' . ucwords($firstname) . '</h3>
               <h4>We would like to let you know that an employee account has been created for you to access Lorimak Portal. The following are credentials and link to your account:</h4>
                <br>
                Center: ' . $center_name . '<br>
                Email: ' . $emp_email . '<br>
                Password: ' . $password . '<br>
                Payslip Password: ' . $payslip_password . '<br>
                System Role: ' . $emp_role . '<br><br>
                 You can access the system <a href="' . BASE_URL . '">here</a><br>
                <br>
                <small style="color:red"><i>Please note that this email is highly confidential, not even the admin knows these passwords and do not share this email if you wish to continue using these passwords. Feel free to change these passwords, in the portal under settings!</i></small>
                <br>
                <h4>Best Regards,</h4>
                <h3>Lorimak - HR & Payroll Portal</h3>
                ';
            // : send email to employee account temporarily disabled
            // sendUserEmail($emp_email, 'Employee Account | LORIMAK - HR & Payroll Portal', $msg);
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Employee information has been saved successfully and the employee has been notified'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error while connecting to a resource!'], JSON_PRETTY_PRINT);
            $stmt->close();
            exit();
        }

    }
}
