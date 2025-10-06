<?php
// Open existing CSV file
$file_data = fopen("data/estate march - Copy.CSV", "r");

// Open new CSV file for writing employee data
$file_output = fopen("data/estate_employees-march.CSV", "w");

// Write headers for the new employee CSV file
fputcsv($file_output, ["First Name", "Surname", "Nationality", "National ID", "Gender", "Date of Birth", "NSSA Number", "Marital Status", "Home Address", "City", "Country", "Phone Number", "Work Email", "Joining Date", "Department", "Designation", "Title", "Basic Salary ZWL", "Basic Salary USD", "Payment Method", "Average Working Days", "Leave Entitlement", "Leave Accrual Rate", "Rate of Pay USD", "Rate of Pay ZWL", "Day Working Hours", "Tax Directive", "Tax Percentage", "Is Blind", "Is Disabled", "Taxable Dependants"]);

// Process each line of the existing CSV file
$file_header = fgetcsv($file_data); // remove the header
while (($data = fgetcsv($file_data, 1000, ",")) !== FALSE) {
    // Extract data from the existing CSV
    $firstName = $data[2];
    $surname = $data[1];
    $basicPay = $data[3];

    // Generate work email
    $workEmail = strtolower($firstName) . "@lorimak.co.zw";

    // Write to the new employee CSV file
    fputcsv($file_output, [
        $firstName,
        $surname,
        "ZIMBABWE",
        "",
        "FEMALE", // Assuming all employees are female
        "",
        "",
        "MARRIED", // Assuming all employees are married
        "130 BD",
        "HARARE",
        "ZIMBABWE",
        "",
        $workEmail,
        "3/3/2024",
        "DEPARTMENT 1",
        "Designation 1",
        "MR",
        $basicPay,
        0,
        "Transfer",
        22,
        22,
        1.83,
        0,
        0,
        8,
        "Standard",
        5,
        0,
        0,
        0
    ]);
}

// Close files
fclose($file_data);
fclose($file_output);

echo "New employee CSV file has been created successfully.";
