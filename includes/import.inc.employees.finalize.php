<?php
session_start();
require_once '../layouts/config.php';
require_once 'functions.inc.php';
require_once 'functions.inc.employee.imports.helper.php';
include 'validate.inc.php';
// :
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION["lori-loggedin"])) {
    $errors = array();
    $raw_data = json_decode(file_get_contents('php://input'), true);
    if (count($raw_data) > 0) {
        $index = 0;
        foreach ($raw_data as $data) {
            // : check duplicates
            $emp_email = Input::email($data[12]);
            $employee_availability = checkEmployee($link, $emp_email);
            if ($employee_availability > 0) {
                $errors[] =  "Employee already exists with email: " . $emp_email;
            } else {
                $emp_system_id = bin2hex(random_bytes(10));
                $title = Input::str($data[16]);
                $firstname = Input::str($data[0]);
                $surname = Input::str($data[1]);
                $nationality = Input::str($data[2]);
                $nat_id = Input::str($data[3]);
                $gender = Input::str($data[4]);
                $dob = date("Y-m-d", strtotime($data[5]));
                $nassa_number = Input::str($data[6]);
                $marital_status = Input::str($data[7]);
                $home_address = Input::str($data[8]);
                $city = Input::str($data[9]);
                $country = Input::str($data[10]);
                $phone_number = Input::str($data[11]);
                $payslip_password = generateRandomString();
                $joining_date = date('Y-m-d', strtotime($data[13]));
                $department_id = getDepartmentId($link, Input::str($data[14]));
                $position_id = getDesignationId($link, Input::str($data[15]));
                $emp_role = 'EMPLOYEE';
                $basic_salary = $data[17];
                $basic_salary_usd = $data[18];
                $payment_method = $data[19];
                $leave_entitlement = $data[21];
                $leave_acrrued_rate = $data[22];
                $average_working_days = Input::str($data[20]);
                $day_working_hours = Input::str($data[25]);
                $rate_of_pay_usd = Input::str($data[23]);
                $rate_of_pay_zwl = Input::str($data[24]);
                $tax_directive = Input::str($data[26]);
                $tax_percentage = $data[27];
                $is_blind = $data[28];
                $is_disabled = $data[29];
                $taxable_dependants = $data[30];
                $password = generateRandomString();
                $password_hashed = password_hash($password, PASSWORD_BCRYPT);
                $payslip_password_encrypted = encryptData($payslip_password, ENCRYPTION_KEY);
                // : save employee
                $is_a_save = saveEmployee($link, $emp_system_id, $title, $firstname, $surname, $nationality, $nat_id, $gender, $dob, $nassa_number, $marital_status, $home_address, $city, $country, $phone_number, '', $emp_email, $payslip_password_encrypted, '', '', '', '', $joining_date, '', $payment_method, '', $department_id, $position_id, $emp_role, $password_hashed, $basic_salary, $basic_salary_usd, $leave_entitlement, $leave_acrrued_rate, $average_working_days, $day_working_hours, $rate_of_pay_usd, $rate_of_pay_zwl, $tax_directive, $tax_percentage, $is_blind, $is_disabled, $taxable_dependants, $_SESSION['center_id']);
                if ($is_a_save) {
                    $msg = '
                    <h3>Good Day, ' . ucwords($firstname) . '</h3>
                    <h4>We would like to let you know that an employee account has been created for you to access Lorimak Portal. The following are credentials and link to your account:</h4>
                    <br>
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
                    // : send email
                    // sendUserEmail($emp_email, 'Employee Account | LORIMAK - HR & Payroll Portal', $msg);
                } else {
                    $errors[] = "Failed to save employee information for : " . $firstname . ' ' . $surname;
                }
            }
        }
    } else {
        $errors[] = "Error reading data from the file";
    }
    echo json_encode($errors);
}
