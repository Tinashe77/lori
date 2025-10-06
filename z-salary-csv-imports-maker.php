<?php
include 'layouts/session.php';

// Function to find the employee ID from the associative array of employees
function findEmployeeID($employees, $surname, $firstname)
{
    foreach ($employees as $employee) {
        if (
            strtolower(trim($employee['surname'])) === strtolower(trim($surname)) ||
            strtolower(trim($employee['firstname'])) === strtolower(trim($firstname))
        ) {
            return $employee['employee_id'];
        }
    }
    return false;
}
// Open old CSV file
$file_data = fopen("data/RHM MARCH TRANSACTIONS.csv", "r");

// Open new CSV file for writing
$file_output = fopen("data/salary/senior-mar.csv", "w");

// Write headers for the new CSV file
fputcsv($file_output, ["EmpCode", "ZWL Basic Salary", "Rate of ZWL Pay", "USD Basic Salary", "Rate of USD Pay"]);

// Process each line of the old CSV file
$file_header = fgetcsv($file_data); // remove the header
while (($data = fgetcsv($file_data, 1000, ",")) !== FALSE) {
    // Extract data from the old CSV
    $surname = $data[2];
    $firstname = $data[1];
    $basic_pay = $data[3];

    // Find employee ID
    $employee_id = findEmployeeID($employees, $surname, $firstname);

    // Calculate basic pay and rates
    $zwl_basic_salary = $basic_pay;
    $rate_of_zwl_pay = $basic_pay;
    $usd_basic_salary = 0;
    $rate_of_usd_pay = 0;

    if (strlen($basic_pay) < 4) {
        $usd_basic_salary = $basic_pay;
        $rate_of_usd_pay = $basic_pay;
    }

    // Write to the new CSV file
    fputcsv($file_output, [$employee_id, $zwl_basic_salary, $rate_of_zwl_pay, $usd_basic_salary, $rate_of_usd_pay]);
}

// Close files
fclose($file_data);
fclose($file_output);

echo "Basic Salary CSV file has been created successfully.";
