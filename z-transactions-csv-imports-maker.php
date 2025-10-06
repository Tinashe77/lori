<?php
include 'layouts/session.php';

// Function to extract EDCODE from the column name
function extractEDCODE($column)
{
    $column = str_replace("_", " ", $column);
    $parts = explode(" ", $column);
    if (is_numeric($parts[0])) {
        return $parts[0];
    }
    return false;
}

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
$file_data = fopen("data/estate-march-inconsistent.csv", "r");

// Open new CSV file for writing
$file_output = fopen("data/transactions/estate-march-inconsistent-new.csv", "w");

// Write headers for the new CSV file
fputcsv($file_output, ["EmpCode", "EDCODE", "Employee Amount", "Employer Amount", "Currency", "Hours"]);

// Process each line of the old CSV file
$file_header = fgetcsv($file_data); // remove the header
while (($data = fgetcsv($file_data, 1000, ",")) !== FALSE) {
    // Extract data from the old CSV
    $surname = $data[2];
    $firstname = $data[1];
    $empCode = findEmployeeID($employees, $surname, $firstname);

    // Iterate through columns to find relevant data
    foreach ($data as $index => $value) {
        // Skip columns that should not be included

        // Extract EDCODE from column name
        $edCode = extractEDCODE($file_header[$index]);
        $removeCodes = [10, 500, 910, 930, 987, 988, 989];
        if (!in_array($edCode, $removeCodes)) {
            if ($edCode !== false && is_numeric($value) && $value > 0) {
                // Check if this is a contribution
                $isContribution = strpos($file_header[$index], 'Co.Contrib') !== false;

                // Write to the new CSV file
                fputcsv($file_output, [$empCode, $edCode, $isContribution ? 0 : $value, $isContribution ? $value : 0, "ZWL", 0]);
            }
        }
        
    }
}

// Close files
fclose($file_data);
fclose($file_output);

echo "New CSV file has been created successfully.";
?>