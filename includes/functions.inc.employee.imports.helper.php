<?php
function checkDepartment($link, $deptName)
{
    $sql = "SELECT * FROM departments WHERE dept_name = ? LIMIT 1";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $deptName);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row ?? [];
}
// : get department id
function getDepartmentId($link, $deptName)
{
    $sql = "SELECT dept_id FROM departments WHERE dept_name = ? LIMIT 1";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $deptName);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    if (empty($row)) {
        $sql = "INSERT INTO departments (dept_name) VALUES (?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $deptName);
        $stmt->execute();
        return $stmt->insert_id;
    }
    return $row['dept_id'];
}
// : get designations id
function getDesignationId($link, $designationName)
{
    $sql = "SELECT position_id  FROM work_position WHERE position_name =? LIMIT 1";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $designationName);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    if (empty($row)) {
        $sql = "INSERT INTO work_position (position_name) VALUES (?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $designationName);
        $stmt->execute();
        return $stmt->insert_id;
    }
    return $row['position_id'];
}


function checkDesignation($link, $designation)
{
    $sql = "SELECT * FROM work_position WHERE position_name =? LIMIT 1";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $designation);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row ?? [];
}

function checkEmployee($link, $emp_email)
{
    $sql = "SELECT emp_email FROM employees WHERE emp_email = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $emp_email);
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows;
}

function findDataIndex($errors, $dataIndex)
{
    foreach ($errors as $err) {
        if ($err['index'] == $dataIndex) {
            return true;
        }
    }
    return false;
}

// : save employee
function saveEmployee($link,$emp_system_id, $title, $firstname, $surname, $nationality, $nat_id, $gender, $dob, $nassa_number, $marital_status, $home_address, $city, $country, $phone_number, $personal_email_address, $emp_email, $payslip_password_encrypted, $drivers_licence_id, $drivers_licence_class, $passport_id, $religion, $joining_date, $retirement_date, $payment_method, $payment_basis, $department_id, $position_id, $emp_role, $password_hashed, $basic_salary, $basic_salary_usd, $leave_entitlement, $leave_acrrued_rate, $average_working_days, $day_working_hours, $rate_of_pay_usd, $rate_of_pay_zwl, $tax_directive, $tax_percentage, $is_blind, $is_disabled, $taxable_dependants, $center_id)
{
    $stmt = $link->prepare("INSERT INTO employees (emp_system_id, title, firstname, surname, nationality, nat_id, gender, dob, nassa_number, marital_status, home_address, city, country, phone_number, personal_email_address, emp_email, payslip_password, drivers_licence_id, drivers_licence_class, passport_id, religion, joining_date, retirement_date, payment_method, payment_basis, department_id, position_id, emp_role, password, basic_salary, basic_salary_usd, leave_entitlement, leave_acrrued_rate, average_working_days, day_working_hours, rate_of_pay_usd, rate_of_pay_zwl, tax_directive, tax_percentage, is_blind, is_disabled, taxable_dependants, center_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssssssssssssssssssssssssssssssssss", $emp_system_id, $title, $firstname, $surname, $nationality, $nat_id, $gender, $dob, $nassa_number, $marital_status, $home_address, $city, $country, $phone_number, $personal_email_address, $emp_email, $payslip_password_encrypted, $drivers_licence_id, $drivers_licence_class, $passport_id, $religion, $joining_date, $retirement_date, $payment_method, $payment_basis, $department_id, $position_id, $emp_role, $password_hashed, $basic_salary, $basic_salary_usd, $leave_entitlement, $leave_acrrued_rate, $average_working_days, $day_working_hours, $rate_of_pay_usd, $rate_of_pay_zwl, $tax_directive, $tax_percentage, $is_blind, $is_disabled, $taxable_dependants, $center_id);
    if ($stmt->execute()) {
        return true;
    }
    return false;
}
