<?php
session_start();
require_once '../layouts/config.php';
require_once 'functions.inc.php';
$errors = array();
$error = '';
$html = '';
$data = [];
$true__data = [];
$period_id = base64_decode($_POST['period_id']);
$period_status = getPayrollPeriodStatus($link, $period_id);
// : check splits
$split_basis = periodCurrencySplitBasis($link, $period_id);
// : check exchange rate
$exchange_data = periodExchangeRate($link, $period_id);
$exchange_rate = $exchange_data['exchange_amount'] ?? 0;
// : check periods
if (empty($period_status)) {
    $errors[] = array("index" => -1, "message" => "Data import not available, accounting period is not found");
} elseif (!empty($period_status['pay_run_date'])) {
    $errors[] = array("index" => -1, "message" => "Data import not available, accounting period is closed");
} elseif (empty($split_basis)) {
    $errors[] = array("index" => -1, "message" => "Please set period currency splitting basis here: SETTING UP --> Currency");
} elseif ($exchange_rate == 0) {
    $errors[] = array("index" => -1, "message" => "Please set period exchange rate here: UTILITIES --> Exchange Rate");
} else {
    if ($_FILES['bSalaryImportFile']['name'] != '') {
        $file_array = explode(".", $_FILES['bSalaryImportFile']['name']);
        $extension = end($file_array);
        if (in_array($extension, ["csv", "CSV"])) {
            $file_data = fopen($_FILES['bSalaryImportFile']['tmp_name'], 'r');
            $file_header = fgetcsv($file_data);
            $file_struct = ["EmpCode", "Name", "ZWG Basic Salary", "Rate of ZWG Pay", "USD Basic Salary", "Rate of USD Pay", "Hours Worked"]; // Added new column
            // : check file header validity
            if (count($file_header) == count($file_struct)) {
                for ($i = 0; $i < count($file_struct); $i++) {
                    if (trim(strtolower($file_header[$i])) != trim(strtolower($file_struct[$i]))) {
                        $errors[] = array("index" => -1, "message" => "File headers mismatch: " . $file_header[$i] . " - " . $file_struct[$i]);
                    }
                }
                $dataIndex = 0;
                $htmlContent = '';
                $hmlHeader = '';
                while ($data = fgetcsv($file_data)) {
                    if ($data[0] != '') {
                        // : check employee availablity
                        $employee_id = extractNumberFunc($data[0]);
                        $employee_name = $data[1];
                        $basic_salary = $data[2];
                        $rate_of_pay_zwl = $data[3];
                        $basic_salary_usd = $data[4];
                        $rate_of_pay_usd = $data[5];
                        $hours_worked = $data[6]; // Added new column

                        $employee = getEmployeeByIdOnCenter($link, $employee_id);
                        if (empty($employee)) {
                            $errors[] = array("index" => $dataIndex, "message" => "Employee not found: " . $data[0]);
                        } else {
                            // : validate if the name matches the employee code
                            $full_name = $employee['firstname'] . ' ' . $employee['surname'];
                            if (strtolower(trim($full_name)) !== strtolower(trim($employee_name))) {
                                $errors[] = array("index" => $dataIndex, "message" => "Employee name does not match the code: " . $data[0] . " - " . $employee_name);
                            }
                        }

                        // Validate hours worked is numeric
                        if (!is_numeric($hours_worked)) {
                            $errors[] = array("index" => $dataIndex, "message" => "Hours worked must be a number: " . $data[0]);
                        }

                        // : check error
                        $there_is_error = findErrorIndex($errors, $dataIndex);
                        if (!$there_is_error) {
                            $true__data[] = array(
                                "period_id" => (int) $period_id,
                                "employee_id" => $employee_id,
                                "basic_salary" => (float) $basic_salary,
                                "rate_of_pay_zwl" => (float) $rate_of_pay_zwl,
                                "basic_salary_usd" => $basic_salary_usd,
                                "rate_of_pay_usd" => $rate_of_pay_usd,
                                "hours_worked" => (float) $hours_worked 
                            );
                        }
                        // : html content;
                        $is_error = $there_is_error ? 'class="table-danger"' : '';
                        $htmlContent .= '<tr ' . $is_error . '>';
                        foreach ($data as $index => $cell) {
                            $htmlContent .= '<td>' . htmlspecialchars($cell) . '</td>';
                        }
                        $htmlContent .= '</tr>';
                        $dataIndex++;
                    }
                }
                $error_html = '';
                if (count($errors) > 0) {
                    foreach ($errors as $error) {
                        $error_html .= '<li>' . $error['message'] . '</li>';
                    }
                    $error_html = '<h5>Errors found:</h5><ul class="text-danger">' . $error_html . '</ul>';
                }
                // : html header
                $html = '<table class="table table-striped table-bordered">';
                $html .= ' <thead class="table-primary"><tr>';
                foreach ($file_header as $header) {
                    $html .= '<th>' . htmlspecialchars($header) . '</th>';
                }
                $html .= '</tr></thead> <tbody>' . $htmlContent . '</tbody></table>';
                $html .= $error_html;
                // : toggle import button
                if (count($errors) == 0) {
                    $html .= '<br><div align="right">';
                    $html .= '<button type="button" name="import_data" id="import_data" class="btn btn-primary"><i class="bx bx-check-double font-size-16 align-middle me-2"></i> Complete Import</button>';
                    $html .= '</div>';
                }
            } else {
                $errors[] = array("index" => -1, "message" => "Provided file does not match expected format: Expected file includes: " . implode(', ', $file_struct));
            }
        } else {
            $errors[] = array("index" => -1, "message" => "File type error: only csv files are allowed");
        }
    } else {
        $errors[] = array("index" => -1, "message" => "File empty: please select the CSV file to import");
    }
}
// : find current error match
function findErrorIndex($errors, $dataIndex)
{
    foreach ($errors as $err) {
        if ($err['index'] == $dataIndex) {
            return true;
        }
    }
    return false;
}

$output = array(
    'errors' => $errors,
    'html' => $html,
    'data' => $true__data
);

echo json_encode($output);