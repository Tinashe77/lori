<?php
session_start();
require_once '../layouts/config.php';
require_once 'functions.inc.php';
require_once 'functions.inc.employee.imports.helper.php';
include 'validate.inc.php';

$errors = [];
$new_inserts = [];
$html = '';
$true_data = [];

function addDataRow($data, $is_error, $is_insert)
{
    $class = $is_error ? 'table-danger' : ($is_insert ? 'table-warning' : '');
    $row = "<tr class='$class'>";
    foreach ($data as $cell) {
        $row .= '<td>' . htmlspecialchars($cell) . '</td>';
    }
    return $row . '</tr>';
}

function generateMessageList($messages, $title, $class)
{
    if (empty($messages))
        return '';
    $html = "<h5>$title</h5><ul class='$class'>";
    foreach ($messages as $message) {
        $html .= "<li>{$message['message']}</li>";
    }
    return $html . '</ul>';
}

if (!empty($_FILES['importEmployeesFile']['name'])) {
    $file_extension = strtolower(pathinfo($_FILES['importEmployeesFile']['name'], PATHINFO_EXTENSION));

    if ($file_extension === 'csv') {
        $file_data = fopen($_FILES['importEmployeesFile']['tmp_name'], 'r');
        $file_header = fgetcsv($file_data);
        $file_struct = ['First Name', 'Surname', 'Nationality', 'National ID', 'Gender', 'Date of Birth', 'NSSA Number', 'Marital Status', 'Home Address', 'City', 'Country', 'Phone Number', 'Work Email', 'Joining Date', 'Department', 'Designation', 'Title', 'Basic Salary ZWL', 'Basic Salary USD', 'Payment Method', 'Average Working Days', 'Leave Entitlement', 'Leave Accrual Rate', 'Rate of Pay USD', 'Rate of Pay ZWL', 'Day Working Hours', 'Tax Directive', 'Tax Percentage', 'Is Blind', 'Is Disabled', 'Taxable Dependants'];

        if (count($file_header) === count($file_struct)) {
            for ($i = 0; $i < count($file_struct); $i++) {
                if (trim(strtolower($file_header[$i])) !== trim(strtolower($file_struct[$i]))) {
                    $errors[] = ["index" => -1, "message" => "File headers mismatch: {$file_header[$i]} - {$file_struct[$i]}"];
                }
            }

            $dataIndex = 0;
            $htmlContent = '';

            while (($data = fgetcsv($file_data)) !== false) {
                $emp_email = Input::email($data[12] ?? '');
                $dept_name = $data[14] ?? '';
                $designation = Input::str($data[15] ?? '');
                $nat_id = Input::natId($data[3]);

                $is_error = false;
                $is_insert = false;

                if (empty($emp_email)) {
                    $errors[] = ["index" => $dataIndex, "message" => "Empty or invalid email address found for: {$data[0]} {$data[1]}"];
                    $is_error = true;
                } elseif (!$nat_id) {
                    $errors[] = ["index" => $dataIndex, "message" => "Invalid national ID format found for: {$data[0]} {$data[1]}"];
                    $is_error = true;
                } else {
                    if (checkEmployee($link, $emp_email) > 0) {
                        $errors[] = ["index" => $dataIndex, "message" => "Employee already exists with email: $emp_email"];
                        $is_error = true;
                    }
                    if (empty(checkDepartment($link, $dept_name))) {
                        $new_inserts[] = ["index" => $dataIndex, "message" => "New department found: $dept_name"];
                        $is_insert = true;
                    }
                    if (empty(checkDesignation($link, $designation))) {
                        $new_inserts[] = ["index" => $dataIndex, "message" => "New designation found: $designation"];
                        $is_insert = true;
                    }
                }

                if (!$is_error) {
                    $true_data[] = $data;
                }

                $htmlContent .= addDataRow($data, $is_error, $is_insert);
                $dataIndex++;
            }

            $html = '<table class="table table-striped table-bordered">';
            $html .= '<thead class="table-primary"><tr>';
            foreach ($file_header as $header) {
                $html .= '<th>' . htmlspecialchars($header) . '</th>';
            }
            $html .= '</tr></thead><tbody>' . $htmlContent . '</tbody></table>';

            $html .= generateMessageList($errors, 'Errors found:', 'text-danger');
            $html .= generateMessageList($new_inserts, 'New Records found:', 'text-warning');

            if (empty($errors)) {
                $html .= '<br><div align="right">';
                $html .= '<button type="button" name="import_data" id="import_data" class="btn btn-primary"><i class="bx bx-check-double font-size-16 align-middle me-2"></i> Complete Import</button>';
                $html .= '</div>';
            }
        } else {
            $errors[] = ["index" => -1, "message" => "Provided file does not match expected format: Please check format under resources and try again"];
        }
    } else {
        $errors[] = ["index" => -1, "message" => "File type error: only CSV files are allowed"];
    }
} else {
    $errors[] = ["index" => -1, "message" => "File empty: please select the CSV file to import"];
}

echo json_encode([
    'errors' => $errors,
    'new_inserts' => $new_inserts,
    'html' => $html,
    'data' => $true_data
]);