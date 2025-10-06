<?php
function getIpAddress()
{
    $ipAddress = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        // to get shared ISP IP address
        $ipAddress = $_SERVER['HTTP_CLIENT_IP'];
    } else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // check for IPs passing through proxy servers
        // check if multiple IP addresses are set and take the first one
        $ipAddressList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        foreach ($ipAddressList as $ip) {
            if (!empty($ip)) {
                // if you prefer, you can check for valid IP address here
                $ipAddress = $ip;
                break;
            }
        }
    } else if (!empty($_SERVER['HTTP_X_FORWARDED'])) {
        $ipAddress = $_SERVER['HTTP_X_FORWARDED'];
    } else if (!empty($_SERVER['HTTP_X_CLUSTER_CLIENT_IP'])) {
        $ipAddress = $_SERVER['HTTP_X_CLUSTER_CLIENT_IP'];
    } else if (!empty($_SERVER['HTTP_FORWARDED_FOR'])) {
        $ipAddress = $_SERVER['HTTP_FORWARDED_FOR'];
    } else if (!empty($_SERVER['HTTP_FORWARDED'])) {
        $ipAddress = $_SERVER['HTTP_FORWARDED'];
    } else if (!empty($_SERVER['REMOTE_ADDR'])) {
        $ipAddress = $_SERVER['REMOTE_ADDR'];
    }
    return $ipAddress;
}
// : truncate text
function truncate_text($string, $limit, $break = " ", $pad = "...")
{
    // return with no change if string is shorter than $limit
    if (strlen($string) <= $limit)
        return $string;

    $string = substr($string, 0, $limit);
    if (false !== ($breakpoint = strrpos($string, $break))) {
        $string = substr($string, 0, $breakpoint);
    }

    return $string . $pad;
}
// : file size formats
function formatSizeUnits($bytes)
{
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }

    return $bytes;
}
// : client_details
function getDataCount($link, $tableName)
{
    $sql = "SELECT COUNT(*) as count FROM $tableName";
    $result = mysqli_query($link, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['count'];
        mysqli_free_result($result);
        return $rowCount;
    } else {

        return 'Error counting...';
    }
}
// : employees count
function getExEmployeesCount($link)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT COUNT(*) as count FROM employees WHERE is_ex = 1  AND emp_role = 'EMPLOYEE';";
    } else {
        $sql = "SELECT COUNT(*) as count FROM employees WHERE is_ex = 1  AND emp_role = 'EMPLOYEE' AND center_id = {$_SESSION['center_id']};";
    }
    $result = mysqli_query($link, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['count'];
        mysqli_free_result($result);
        return $rowCount;
    } else {

        return 'Error counting...';
    }
}
// : center employee count
function getEmpCenterCount($link, $center_id)
{
    $sql = "SELECT COUNT(*) as count FROM employees WHERE emp_role = 'EMPLOYEE' AND is_ex = 0 AND center_id = $center_id;";
    $result = mysqli_query($link, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['count'];
        mysqli_free_result($result);
        return $rowCount;
    } else {

        return 'Error counting...';
    }
}
function getEmpDefaultCount($link)
{
    $sql = "SELECT COUNT(*) as count FROM employees WHERE emp_role = 'EMPLOYEE' AND is_ex = 0;";
    $result = mysqli_query($link, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['count'];
        mysqli_free_result($result);
        return $rowCount;
    } else {

        return 'Error counting...';
    }
}
// : center dept count
function getDeptCenterCount($link, $center_id)
{
    $sql = "SELECT COUNT(DISTINCT(department_id)) as count FROM employees WHERE center_id = $center_id AND emp_role = 'EMPLOYEE' AND is_ex = 0;";
    $result = mysqli_query($link, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $rowCount = $row['count'];
        mysqli_free_result($result);
        return $rowCount;
    } else {

        return 'Error counting...';
    }
}
// : Function to encrypt data
function encryptData($data, $key)
{
    $cipher = "aes-256-cbc";
    $iv_length = openssl_cipher_iv_length($cipher);
    $iv = openssl_random_pseudo_bytes($iv_length);
    $encryptedData = openssl_encrypt($data, $cipher, $key, 0, $iv);
    return base64_encode($iv . $encryptedData);
}

// : Function to decrypt data
function decryptData($data, $key)
{
    $cipher = "aes-256-cbc";
    $data = base64_decode($data);
    $iv_length = openssl_cipher_iv_length($cipher);
    $iv = substr($data, 0, $iv_length);
    $encryptedData = substr($data, $iv_length);
    return openssl_decrypt($encryptedData, $cipher, $key, 0, $iv);
}
// : generate a random string 
function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
function maskAccountNumber($accountNumber)
{
    $lastFourDigits = substr($accountNumber, -4);
    $numAsterisks = strlen($accountNumber) - 4;
    $maskedAccountNumber = str_repeat('*', $numAsterisks) . $lastFourDigits;
    return $maskedAccountNumber;
}
// : fetch tax bands
function getTaxBands($link, $tableName)
{
    $sql = "SELECT * FROM $tableName";
    $result = mysqli_query($link, $sql);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $data;
}
// : fetch vehicle benefit bands
function getVehicleBenefitBands($link)
{
    $sql = "SELECT * FROM vehicle_benefits_bands";
    $result = mysqli_query($link, $sql);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $data;
}
// payee calulator 
function payee_calculator($link, $tableName, $taxable_income, $tax_credits = 0)
{
    // Return 0 if taxable income is 0 or negative
    if ($taxable_income <= 0) {
        return 0;
    }

    // Fetch the appropriate tax band from the database based on the taxable income
    $query = "SELECT * FROM $tableName WHERE min_salary <= ? AND max_salary >= ? ORDER BY min_salary DESC LIMIT 1";
    $stmt = mysqli_stmt_init($link);

    if (mysqli_stmt_prepare($stmt, $query)) {
        mysqli_stmt_bind_param($stmt, "dd", $taxable_income, $taxable_income);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $id, $min_salary, $max_salary, $tax_rate, $tax_amount);
            mysqli_stmt_fetch($stmt);

            // Calculate payee amount based on the fetched tax band
            $payee_amount = ($taxable_income * $tax_rate) - $tax_amount;

            // Apply tax credits if provided
            if ($tax_credits > 0) {
                $payee_amount = max(0, $payee_amount - $tax_credits);
            }

            return round($payee_amount, 2);
        } else {
            // No matching tax band found defaults to zero
            return 0;
        }
    } else {
        // Error preparing the statement
        logPayrollOperation($link, 0, 'PAYEE_CALC', 'ERROR', "Unable to prepare statement for tax calculation");
        return 0;
    }
}
/**
 * Save NSSA and basic salary payslip transactions
 */
function save_nssa_and_basic_payslip_transactions($link, $payslip_id, $basic_salary, $transaction_currency, $exchange_rate, $period_id, $basic_temp_hours)
{
    try {
        // Validate input
        if (!$payslip_id || !is_numeric($basic_salary) || !in_array($transaction_currency, ['ZWL', 'USD'])) {
            logPayrollOperation(
                $link,
                $period_id,
                'NSSA_BASIC_TRANS',
                'ERROR',
                "Invalid parameters: payslip_id={$payslip_id}, basic_salary={$basic_salary}, currency={$transaction_currency}"
            );
            return false;
        }

        if ($basic_salary <= 0) {
            logPayrollOperation(
                $link,
                $period_id,
                'NSSA_BASIC_TRANS',
                'WARNING',
                "Zero or negative basic salary for payslip_id={$payslip_id}, currency={$transaction_currency}"
            );
            return true; // Not treating this as an error - just log and continue
        }

        // Select transaction codes     
        $sql = "SELECT DISTINCT code_id, code_number, code_name FROM transaction_codes WHERE code_number IN ('" . BASIC_SALARY_CODE . "', '" . NSSA_CODE . "')";
        $result = mysqli_query($link, $sql);
        if (!$result) {
            logPayrollOperation(
                $link,
                $period_id,
                'NSSA_BASIC_TRANS',
                'ERROR',
                "Failed to fetch transaction codes: " . mysqli_error($link)
            );
            return false;
        }

        $codes = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_free_result($result);

        if (empty($codes)) {
            logPayrollOperation(
                $link,
                $period_id,
                'NSSA_BASIC_TRANS',
                'ERROR',
                "No transaction codes found for Basic Salary (010) or NSSA (500)"
            );
            return false;
        }

        // Get employee details to filter special cases
        $employee = getEmployeeByPayslip($link, $payslip_id);
        if (!$employee) {
            logPayrollOperation(
                $link,
                $period_id,
                'NSSA_BASIC_TRANS',
                'ERROR',
                "Failed to get employee details for payslip: $payslip_id"
            );
            return false;
        }

        // Calculate age for special cases
        $age = age_calculator($employee['dob'], date('Y-01-01'));

        // Special employee IDs to filter (these only get basic salary, no NSSA)
        $filter_employeeids = (array) EMPLOYEES_WITHOUT_NSSA;

        $hours_worked = $basic_temp_hours ?? 0;

        foreach ($codes as $code) {
            if ($code['code_number'] == BASIC_SALARY_CODE) { // Basic salary
                $transaction_effect = '+';
                $employee_amount = round($basic_salary, 2);

                // Always save basic salary for all employees
                $success = savePayslipTransactions(
                    $link,
                    $payslip_id,
                    $code['code_id'],
                    $transaction_effect,
                    $hours_worked,
                    $transaction_currency,
                    $employee_amount
                );

                if (!$success) {
                    logPayrollOperation(
                        $link,
                        $period_id,
                        'NSSA_BASIC_TRANS',
                        'ERROR',
                        "Failed to save basic salary for employee: {$employee['employee_id']}"
                    );
                    return false;
                }

            } elseif ($code['code_number'] == NSSA_CODE) { // NSSA
                // Skip NSSA for special categories
                if (
                    in_array($employee['employee_id'], $filter_employeeids) ||
                    strtolower(trim($employee['position_name'])) == 'student attache' ||
                    $age >= (double) TAX_CREDIT_AGE
                ) {
                    continue;
                }

                $transaction_effect = '-';
                // NSSA is 4.5% of basic salary, capped at max amount
                $employee_amount = calculateNssaAmount($basic_salary, $transaction_currency, $exchange_rate);

                // For NSSA, we need employer contribution as well (same amount)
                $success = savePayslipTransactions(
                    $link,
                    $payslip_id,
                    $code['code_id'],
                    $transaction_effect,
                    $hours_worked,
                    $transaction_currency,
                    $employee_amount,
                    $employee_amount  // employer contribution equals employee contribution
                );

                if (!$success) {
                    logPayrollOperation(
                        $link,
                        $period_id,
                        'NSSA_BASIC_TRANS',
                        'ERROR',
                        "Failed to save NSSA for employee: {$employee['employee_id']}"
                    );
                    return false;
                }
            }
        }

        return true;
    } catch (Exception $e) {
        logPayrollOperation($link, $period_id, 'NSSA_BASIC_TRANS', 'ERROR', $e->getMessage());
        return false;
    }
}
/**
 * Calculate NSSA amount based on basic salary and currency
 */
function calculateNssaAmount($basic_salary, $currency, $exchange_rate)
{
    if ($basic_salary <= 0 || $exchange_rate <= 0) {
        return 0;
    }

    // Calculate the raw NSSA (4.5% of basic salary)
    $raw_nssa_amount = $basic_salary * NSSA_RATE;

    // Determine ceiling based on currency
    if ($currency == 'ZWL') {
        // Convert the USD max cap to ZWL
        $ceiling = NSSA_USD_MAX_CHECK * $exchange_rate;
    } else {
        // Use USD max cap directly
        $ceiling = NSSA_USD_MAX_CHECK;
    }

    // Return the lesser of the calculated amount and the ceiling
    $applicable_nssa_amount = min($ceiling, $raw_nssa_amount);

    return round($applicable_nssa_amount, 2);
}
/**
 * nssa exemptions functions
 */
function noNSSAForEmployee($employee)
{
    global $link;
    $employee = getEmployeeByIdOnCenter($link, $employee['employee_id']);
    $age = age_calculator($employee['dob'], date('Y-01-01'));
    return in_array($employee['employee_id'], (array) EMPLOYEES_WITHOUT_NSSA)
        || $age >= (double) TAX_CREDIT_AGE
        || strtolower(trim($employee['position_name'])) == 'student attache';
}

/**
 * Save PAYE and AIDS levy payslip transactions
 */
function save_payee_and_aids_payslip_transactions($link, $payslip_id, $payee_amount, $transaction_currency)
{
    try {
        // Validate input
        if (!$payslip_id || !is_numeric($payee_amount) || !in_array($transaction_currency, ['ZWL', 'USD'])) {
            return false;
        }

        if ($payee_amount <= 0) {
            return true; // Not an error - just skip if no tax to pay
        }

        // Select transaction codes
        $sql = "SELECT * FROM transaction_codes WHERE code_number = '" . PAYE_CODE . "' OR code_number = '" . AIDS_CODE . "'";
        $result = mysqli_query($link, $sql);

        if (!$result) {
            logPayrollOperation(
                $link,
                0,
                'PAYE_AIDS_TRANS',
                'ERROR',
                "Failed to fetch PAYE/AIDS codes: " . mysqli_error($link)
            );
            return false;
        }

        $codes = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_free_result($result);

        if (empty($codes)) {
            logPayrollOperation(
                $link,
                0,
                'PAYE_AIDS_TRANS',
                'ERROR',
                "No transaction codes found for PAYE or AIDS"
            );
            return false;
        }

        $hours_worked = 0;
        foreach ($codes as $code) {
            if ($code['code_number'] == PAYE_CODE) { // PAYE
                $transaction_effect = '-';
                $employee_amount = round($payee_amount, 2);

                $success = savePayslipTransactions(
                    $link,
                    $payslip_id,
                    $code['code_id'],
                    $transaction_effect,
                    $hours_worked,
                    $transaction_currency,
                    $employee_amount
                );

                if (!$success) {
                    logPayrollOperation(
                        $link,
                        0,
                        'PAYE_AIDS_TRANS',
                        'ERROR',
                        "Failed to save PAYE for payslip: {$payslip_id}, currency: {$transaction_currency}"
                    );
                    return false;
                }

            } elseif ($code['code_number'] == AIDS_CODE) { // AIDS levy
                $transaction_effect = '-';
                // AIDS levy is 3% of PAYE
                $employee_amount = round(($payee_amount * AIDS_RATE), 2);

                $success = savePayslipTransactions(
                    $link,
                    $payslip_id,
                    $code['code_id'],
                    $transaction_effect,
                    $hours_worked,
                    $transaction_currency,
                    $employee_amount
                );

                if (!$success) {
                    logPayrollOperation(
                        $link,
                        0,
                        'PAYE_AIDS_TRANS',
                        'ERROR',
                        "Failed to save AIDS levy for payslip: {$payslip_id}, currency: {$transaction_currency}"
                    );
                    return false;
                }
            }
        }

        return true;
    } catch (Exception $e) {
        logPayrollOperation($link, 0, 'PAYE_AIDS_TRANS', 'ERROR', $e->getMessage());
        return false;
    }
}
// net paid amount for each employee
function employee_net_paid($link, $payslip_id)
{
    $sql = "SELECT emp.basic_salary, emp.employee_id, emp.nassa_number, emp.basic_salary_usd, dept.dept_name, emp.firstname, emp.joining_date, emp.dob, emp.nat_id,  roll.payroll_currency, roll.payroll_name, slip.payslip_id, emp.surname, roll.tax_method, transc.employee_amount, transc.transaction_effect, transc.transaction_currency, transc.transaction_id, codes.code_id, codes.code_name, codes.code_number, codes.is_editable, roll.start_date, pos.position_name, pd.month_name, pd.period_id, pd.period_start, pd.period_end FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.payslip_id = ?;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payslip = $result->fetch_all(MYSQLI_ASSOC);
    $net_paid_usd = 0;
    $net_paid_zwl = 0;
    // : merge default transactions
    $default_tranasctions = get_default_transactions_by_period($link, $payslip[0]['period_id'] ?? 0);
    $merged_payslip = array_merge($payslip, $default_tranasctions);
    // 
    foreach ($merged_payslip as $slip) {
        if ($slip['transaction_effect'] == "+") {
            // add
            if ($slip['transaction_currency'] == "ZWL") {
                $net_paid_zwl += $slip['employee_amount'];
            }
            if ($slip['transaction_currency'] == "USD") {
                $net_paid_usd += $slip['employee_amount'];
            }
        } elseif ($slip['transaction_effect'] == "-") {
            // deduct
            if ($slip['transaction_currency'] == "ZWL") {
                $net_paid_zwl -= $slip['employee_amount'];
            }
            if ($slip['transaction_currency'] == "USD") {
                $net_paid_usd -= $slip['employee_amount'];
            }
        }
    }
    return array("ZWL" => $net_paid_zwl, "USD" => $net_paid_usd);
}
// transaction totals
function code_sum($link, $period_id, $code_id)
{
    $sql = "SELECT SUM(CASE WHEN transc.transaction_currency = 'ZWL' THEN transc.employee_amount ELSE 0 END) AS total_zwl_amount, SUM(CASE WHEN transc.transaction_currency = 'USD' THEN transc.employee_amount ELSE 0 END) AS total_usd_amount FROM payroll_accounting_periods AS pd INNER JOIN payslips AS slip ON pd.period_id = slip.period_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.period_id = ? AND codes.code_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $code_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    return array("ZWL" => $data["total_zwl_amount"], "USD" => $data["total_usd_amount"]);
}
function getNextMonth10th($givenDate)
{
    // Calculate the first day of the next month
    $firstDayOfNextMonth = date('Y-m-01', strtotime($givenDate . ' +1 month'));
    // Calculate the 10th of the next month
    $nextMonth10th = date('Y-m-10', strtotime($firstDayOfNextMonth));
    return $nextMonth10th;
}
function get_accounting_periods($start_date)
{
    $start_month = date('n', strtotime($start_date));
    $start_year = date('Y', strtotime($start_date));
    $end_year = date('Y', strtotime($start_date));
    $month_range = array();

    for ($month = $start_month; $month <= 12; $month++) {
        $start_of_month = date('Y-m-01', mktime(0, 0, 0, $month, 1, $start_year));
        $end_of_month = date('Y-m-t', mktime(23, 59, 59, $month, 1, $end_year));
        $month_name = date('F', strtotime($start_of_month));
        $month_range[] = array(
            'month_name' => $month_name,
            'start_date' => $start_of_month,
            'end_date' => $end_of_month
        );

        if ($month == 12) {
            $start_year++;
        }
    }

    return $month_range;
}
function check_period_status($periodData)
{
    $currentDate = date('Y-m-d');
    $periodStart = strtotime($periodData['period_start']);
    $periodEnd = strtotime($periodData['period_end']);
    $currentTimestamp = strtotime($currentDate);

    if ($currentTimestamp < $periodStart) {
        return "Future";
    } elseif ($currentTimestamp > $periodEnd) {
        return "Over";
    } else {
        return "Current";
    }
}
function get_default_transactions($link, $effect)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT * FROM default_transactions AS dt INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id WHERE dt.transaction_effect = '$effect' AND dt.period_id = (SELECT period_id FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end);";
    } else {
        $sql = "SELECT * FROM default_transactions AS dt INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id WHERE dt.center_id = {$_SESSION['center_id']} AND dt.transaction_effect = '$effect' AND dt.period_id = (SELECT period_id FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end);";
    }
    $result = mysqli_query($link, $sql);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $data ?? NULL;
}
function get_default_transactions_by_period($link, $period_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT * FROM default_transactions AS dt INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id WHERE dt.period_id = $period_id;";
    } else {
        $sql = "SELECT * FROM default_transactions AS dt INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id WHERE dt.center_id = {$_SESSION['center_id']} AND dt.period_id = $period_id;";
    }
    $result = mysqli_query($link, $sql);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $data ?? NULL;
}
function get_req_transactions($link, $effect, $period_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT * FROM default_transactions AS dt INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id WHERE dt.transaction_effect = '$effect' AND dt.period_id = $period_id";
    } else {
        $sql = "SELECT * FROM default_transactions AS dt INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id WHERE dt.center_id = {$_SESSION['center_id']} AND dt.transaction_effect = '$effect' AND dt.period_id = $period_id";
    }

    $result = mysqli_query($link, $sql);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $data ?? NULL;
}
function get__payroll($link, $period_id)
{
    if ($period_id) {
        $sql = "SELECT * FROM payroll AS pr INNER JOIN payroll_accounting_periods AS pd ON pr.payroll_id = pd.payroll_id WHERE pd.period_id = $period_id;";
        $result = mysqli_query($link, $sql);
        $payroll = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        return $payroll;
    }
    return [];
}
function default_earnings_totals($link, $period_id)
{
    $zwl_total = 0;
    $usd_total = 0;

    // Prepare the SQL query based on center_id
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT dt.*, tc.* 
                FROM default_transactions AS dt 
                INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id 
                WHERE dt.transaction_effect = '+' 
                AND dt.period_id = ?";

        // Prepare the statement
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $period_id); // Bind the period_id
    } else {
        $sql = "SELECT dt.*, tc.* 
                FROM default_transactions AS dt 
                INNER JOIN transaction_codes AS tc ON dt.code_id = tc.code_id 
                WHERE dt.center_id = ? 
                AND dt.transaction_effect = '+' 
                AND dt.period_id = ?";

        // Prepare the statement
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ii", $_SESSION['center_id'], $period_id); // Bind the center_id and period_id
    }

    // Execute the query
    if (!$stmt->execute()) {
        die('Error executing query: ' . $stmt->error); // Handle query error
    }

    // Fetch the results
    $result = $stmt->get_result();
    $transactions = $result->fetch_all(MYSQLI_ASSOC);

    // Free the result and close the statement
    $stmt->free_result();
    $stmt->close();

    // Remove medical aid transaction credit
    $transactions = removeMedicalAidCreditOnPayslip($transactions);

    // Calculate the totals
    if (!empty($transactions)) {
        // : remove medical transaction credit
        $transactions = removeMedicalAidCreditOnPayslip($transactions);
        // : calculate totals
        foreach ($transactions as $row) {
            // Check for ZWL currency
            if ($row['transaction_currency'] == "ZWL") {
                $zwl_total += $row['employee_amount'];
            }
            // Check for USD currency
            if ($row['transaction_currency'] == "USD") {
                $usd_total += $row['employee_amount'];
            }
        }
    }

    // Return the totals as an array
    return array("ZWL" => $zwl_total, "USD" => $usd_total);
}

function get_month_first_date($dateString)
{
    $startDate = date('Y-m-01', strtotime($dateString));
    return $startDate;
}
function get_month_end_date($dateString)
{
    $endDate = date('Y-m-t', strtotime($dateString));
    return $endDate;
}
function gross_leave_days_calculator($from, $to)
{
    $from_ft = date("Y-m-d", strtotime($from));
    $to_ft = date("Y-m-d", strtotime($to));
    $days = (strtotime($to_ft) - strtotime($from_ft)) / 60 / 60 / 24;
    return $days + 1;
}
// 
function excludeWeekends($from, $to)
{
    $from = date("Y-m-d", strtotime($from));
    $to = date("Y-m-d", strtotime($to));
    $excludeDays = 0;
    while ($from <= $to) {
        if (date('l', strtotime($from)) == 'Saturday') {
            $excludeDays = $excludeDays + 1;
        }
        if (date('l', strtotime($from)) == 'Sunday') {
            $excludeDays = $excludeDays + 1;
        }
        // increment days
        $from = date('Y-m-d', strtotime($from . ' +1 day'));
    }
    return $excludeDays;
}
function publicHoidays($from, $to)
{
    $from = date("Y-m-d", strtotime($from));
    $to = date("Y-m-d", strtotime($to));
    $year = date('Y', strtotime($from));
    //    
    //    
    $newYear = $year . "-01-01";
    $robMugabe = $year . "-02-21";
    $independenceDay = $year . "-04-18";
    $workersDay = $year . "-05-01";
    $africaDay = $year . "-05-25";
    $heroesDay = heroes_day($year);
    $defenceDay = date("Y-m-d", strtotime($heroesDay . ' +1 day'));
    $unityDay = $year . "-12-22";
    $christmasDay = $year . "-12-25";
    $boxingDay = $year . "-12-26";
    $excludeDays = 0;
    // 
    $holidays = [$newYear, $robMugabe, $independenceDay, $workersDay, $africaDay, $heroesDay, $defenceDay, $unityDay, $christmasDay, $boxingDay];
    while ($from <= $to) {
        for ($hl = 0; $hl < count($holidays); $hl++) {
            if ($from == $holidays[$hl]) {
                if (date('l', strtotime($from)) != 'Sunday') {
                    $excludeDays = $excludeDays + 1;
                }
            }
        }
        // increment days
        $from = date('Y-m-d', strtotime($from . ' +1 day'));
    }
    return $excludeDays;
}
function heroes_day($year)
{
    $secondMonday = strtotime("second monday of August $year");
    return date("Y-m-d", $secondMonday);
}

function net_leave_days($from, $to)
{
    return gross_leave_days_calculator($from, $to) - excludeWeekends($from, $to) - publicHoidays($from, $to);
}
/**
 * Recalculate period leave data without creating duplicates
 */
function recalculate_period_leave_data($link, $period_id)
{
    // Fetch current period details
    $sql = "SELECT * FROM payroll_accounting_periods WHERE period_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $period_id);
    $stmt->execute();
    $period = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $period_start = $period['period_start'];
    $period_end = $period['period_end'];

    // Get all employees
    $sql = "SELECT * FROM employees WHERE is_ex = 0 AND emp_role = 'EMPLOYEE' AND center_id = ? ORDER BY surname ASC";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $_SESSION['center_id']);
    $stmt->execute();
    $employees = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Fetch existing leave balances for this period
    $sql = "SELECT * FROM accounting_period_leave_balances 
            WHERE period_id = ? AND employee_id IN 
            (SELECT employee_id FROM employees WHERE center_id = ?)";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $_SESSION['center_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    // Create lookup array for existing balances
    $existing_lookup = [];
    while ($balance = $result->fetch_assoc()) {
        $existing_lookup[$balance['employee_id']] = $balance;
    }
    $stmt->close();

    // Process each employee
    foreach ($employees as $emp) {
        $employee_id = $emp['employee_id'];
        $accrued = $emp['leave_acrrued_rate'];

        // Check if we already have a record for this employee
        $has_existing = isset($existing_lookup[$employee_id]);

        // If record exists, use its balancebf (preserving manual edits)
        // Otherwise, calculate from previous period
        if ($has_existing) {
            $balancebf = $existing_lookup[$employee_id]['balancebf'];
        } else {
            // Fetch previous period balance
            $sql = "SELECT balancecf FROM accounting_period_leave_balances 
                    WHERE employee_id = ? AND period_id = (
                        SELECT MAX(period_id) FROM accounting_period_leave_balances 
                        WHERE period_id < ?
                    ) LIMIT 1";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("ii", $employee_id, $period_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $prev_record = $result->fetch_assoc();
            $balancebf = $prev_record ? $prev_record['balancecf'] : 0;
            $stmt->close();
        }

        // Calculate leave days taken
        $sql = "SELECT * FROM leave_applications 
                WHERE employee_id = ? AND date_leave_applied BETWEEN ? AND ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("iss", $employee_id, $period_start, $period_end);
        $stmt->execute();
        $emp_leave_applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $days_taken = array_reduce($emp_leave_applications, function ($carry, $leave) {
            return $carry + net_leave_days($leave['date_from'], $leave['date_to']);
        }, 0);

        // Handle CILL transactions if that function exists
        $cill_days = function_exists('handleCILLTransactions') ?
            handleCILLTransactions($link, $emp, $period_id) : 0;

        // Calculate final balance
        $balancecf = ($balancebf + $accrued) - $days_taken - $cill_days;

        if ($has_existing) {
            // Update existing record
            $sql = "UPDATE accounting_period_leave_balances 
                    SET days_taken = ?, balancecf = ? 
                    WHERE employee_id = ? AND period_id = ?";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("ddii", $days_taken, $balancecf, $employee_id, $period_id);
        } else {
            // Insert new record
            $sql = "INSERT INTO accounting_period_leave_balances 
                    (employee_id, period_id, balancebf, days_taken, balancecf) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("iiddd", $employee_id, $period_id, $balancebf, $days_taken, $balancecf);
        }

        if (!$stmt->execute()) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Error saving leave period data for employee ' . $employee_id . ': ' . $stmt->error]);
            exit;
        }
        $stmt->close();
    }
}

function handleCILLTransactions($link, $employee, $period_id)
{
    // vars
    $employee_id = $employee['employee_id'];
    $day_working_hours = $employee['day_working_hours'] ?? 8;
    // Fetch CILL transactions for the employee in the current period
    $sql = "SELECT pt.* FROM payslip_transactions pt
            JOIN payslips p ON pt.payslip_id = p.payslip_id
            JOIN transaction_codes tc ON pt.code_id = tc.code_id
            WHERE p.employee_id = ? AND p.period_id = ? AND tc.code_number = '" . CILL_CODE . "'";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $employee_id, $period_id);
    $stmt->execute();
    $cill_transactions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $total_cill_days = 0;

    foreach ($cill_transactions as $transaction) {
        $days_worked = $transaction['days_worked'] > 0 ? $transaction['days_worked'] : ($transaction['hours_worked'] / $day_working_hours);
        $total_cill_days += $days_worked;
    }

    return $total_cill_days;
}
// : generate unique code
function generateUniqueCode($array)
{
    do {
        $randomNumber = rand(100, 999);
    } while (in_array($randomNumber, $array));

    return $randomNumber;
}
// Function to get the current code name for a given code_id
function getCurrentCodeName($code_id, $link)
{
    $selectQuery = "SELECT code_name FROM transaction_codes WHERE code_id = ?";
    $selectStmt = $link->prepare($selectQuery);
    $selectStmt->bind_param("i", $code_id);
    $selectStmt->execute();
    $selectResult = $selectStmt->get_result();
    $row = $selectResult->fetch_assoc();

    return $row['code_name'];
}
// Function to get the current code name for a given code_id
function getCurrentTCode($link, $code_number)
{
    $selectQuery = "SELECT * FROM transaction_codes WHERE code_number = ?";
    $selectStmt = $link->prepare($selectQuery);
    $selectStmt->bind_param("s", $code_number);
    $selectStmt->execute();
    $selectResult = $selectStmt->get_result();
    $row = $selectResult->fetch_assoc();

    return $row;
}
// Function to codes
function getCodeByCategory($link, $category)
{
    $sql = "SELECT * FROM transaction_codes WHERE code_category = '$category' ORDER BY code_id ASC;";
    $result = mysqli_query($link, $sql);
    $immutable_codes = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $immutable_codes ?? array();
}
function extractOvertimeRate($code_id, $link)
{
    $text = getCurrentCodeName($code_id, $link);
    if (strpos(strtolower($text), 'overtime') === 0) {
        return extractNumberFunc($text);
    }
    return null;
}
function employeesData($link)
{
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id;";
    $result = mysqli_query($link, $sql);
    $employees = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $employees ?? [];
}

function extractNumberFunc($text)
{
    preg_match('/\d+(\.\d+)?/', $text, $matches);
    return $matches ? floatval($matches[0]) : null;
}
function age_calculator($birth_date, $current_date)
{
    $birth_date_ft = date("Y-m-d", strtotime($birth_date));
    $current_date_ft = date("Y-m-d", strtotime($current_date));

    $birth_timestamp = strtotime($birth_date_ft);
    $current_timestamp = strtotime($current_date_ft);

    $age = date("Y", $current_timestamp) - date("Y", $birth_timestamp);

    // Check if the birthday has occurred this year
    if (date("md", $current_timestamp) < date("md", $birth_timestamp)) {
        $age--;
    }

    return $age < 1 ? 0 : $age;
}


function taxCreditsAmount($is_blind, $is_disabled, $period_start, $dob, $currency)
{
    $total_credit_usd = 0;
    $total_credit_zwl = 0;
    $start_date = date("Y-01-01", strtotime($period_start));
    $age = age_calculator($dob, $start_date);
    if ($currency === 'USD') {
        if ($is_blind == 1) {
            $total_credit_usd += TAX_CREDIT_USD;
        }
        if ($is_disabled == 1) {
            $total_credit_usd += TAX_CREDIT_USD;
        }
        if ($age > TAX_CREDIT_AGE) {
            $total_credit_usd += TAX_CREDIT_USD;
        }
        return $total_credit_usd;
    } elseif ($currency === 'ZWL') {
        if ($is_blind == 1) {
            $total_credit_zwl += TAX_CREDIT_ZWG;
        }
        if ($is_disabled == 1) {
            $total_credit_zwl += TAX_CREDIT_ZWG;
        }
        if ($age > TAX_CREDIT_AGE) {
            $total_credit_zwl += TAX_CREDIT_ZWG;
        }
        return $total_credit_zwl;
    }
}

function get_costcenter($link, $center_id)
{
    $selectQuery = "SELECT * FROM costcenters WHERE center_id = ?";
    $selectStmt = $link->prepare($selectQuery);
    $selectStmt->bind_param("i", $center_id);
    $selectStmt->execute();
    $selectResult = $selectStmt->get_result();
    $row = $selectResult->fetch_assoc();
    return $row['center_name'] ?? 'DEFAULT';
}

function shortenToInitials($input)
{
    $words = explode(' ', $input);
    $initials = '';

    foreach ($words as $word) {
        $initials .= strtoupper($word[0]);
    }

    return $initials;
}

// : save employee bank information
function saveEmployeeBankDetails($link, $bank_name, $account_number, $account_type, $account_currency, $branch_name, $branch_code, $employee_id, $capacity, $is_default)
{
    // : encrypt account number
    $account_number = encryptData($account_number, ENCRYPTION_KEY);
    $stmt = $link->prepare("INSERT INTO employee_bank_detail (bank_name, account_number, account_type, account_currency, branch_name, branch_code, employee_id, capacity, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?);");
    $stmt->bind_param("sssssssis", $bank_name, $account_number, $account_type, $account_currency, $branch_name, $branch_code, $employee_id, $capacity, $is_default);
    if ($stmt->execute()) {
        return true;
    }
    return false;
}

function sendUserEmail($email, $subject, $msg)
{
    require_once '../vendor/mail/phpmailer/PHPMailerAutoload.php';
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com"; // use smtp.example.com
    $mail->SMTPAuth = true;
    $mail->Username = EMAIL_ACCOUNT;
    $mail->Password = EMALL_PASS;
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;
    $mail->isHTML(true);
    $mail->setFrom(EMAIL_ACCOUNT, "Lorimak - HR & Payroll");
    $mail->addAddress($email, 'Employee');
    $mail->Subject = $subject;
    $mail->Body = $msg;
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    return $mail->send();
}
// get current account period
function getCurrentAccountPeriod($link)
{
    $sql = "SELECT * FROM payroll_accounting_periods WHERE CURDATE() BETWEEN period_start AND period_end";
    $result = mysqli_query($link, $sql);
    $current_active_period = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    return $current_active_period ?? NULL;
}

function checkPayslipCount($link)
{
    $period_id = getCurrentAccountPeriod($link)['period_id'] ?? NULL;
    $center_id = $_SESSION['center_id'];
    $sql = "SELECT COUNT(*) slip_count FROM payslips WHERE period_id = $period_id AND employee_id IN(SELECT employee_id FROM employees WHERE center_id = $center_id AND emp_role = 'EMPLOYEE');";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_assoc($result);
    $rowCount = $row['slip_count'];
    mysqli_free_result($result);
    if ($_SESSION['center_id'] == 0) {
        return 999;
    }
    return $rowCount;
}

function getPeriodRunCenterCount($link, $period_id)
{

    $sql = "SELECT COUNT(*) as center_count FROM center_period_status WHERE period_id = $period_id;";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_assoc($result);
    $rowCount = $row['center_count'];
    mysqli_free_result($result);
    return $rowCount;
}

// get account period by id
function getAccountingPeriodById($link, $period_id)
{
    $sql = "SELECT * FROM payroll_accounting_periods WHERE period_id =? LIMIT 1";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $period_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row;
}

// : save or update period status
function savePayrollPeriodStatus($link, $period_id, $period_currency)
{
    $accounting_period = getAccountingPeriodById($link, $period_id);
    $current_period = getCurrentAccountPeriod($link);
    // 
    $period_run_date = date('Y-m-d H:i:s');
    if ($accounting_period['period_id'] != $current_period['period_id']) {
        $period_run_date = date('Y-m-d H:i:s', strtotime($accounting_period['period_end'] . ' ' . date('H:i:s')));
    }
    $sql = "INSERT INTO center_period_status (period_id, center_id, period_currency, period_run_date, updated_at) 
            VALUES (?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE 
                period_currency = VALUES(period_currency),
                period_run_date = VALUES(period_run_date),
                updated_at = NOW()";

    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("iiss", $period_id, $_SESSION['center_id'], $period_currency, $period_run_date);
        if (!$stmt->execute()) {
            throw new Exception("Error executing statement: " . $stmt->error);
        }
        $stmt->close();
    } else {
        throw new Exception("Error preparing statement: " . $link->error);
    }
}

// : get period status
function getPayrollPeriodStatus($link, $period_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT * FROM center_period_status WHERE period_id =? LIMIT 1";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $period_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        mysqli_free_result($result);
    } else {
        $sql = "SELECT * FROM center_period_status WHERE period_id =? AND center_id =?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ii", $period_id, $_SESSION['center_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        mysqli_free_result($result);
    }

    return $row ?? [];
}
// : employee by id
function getEmployeeByIdOnCenter($link, $employee_id)
{
    $sql = "SELECT * FROM employees AS emp INNER JOIN work_position AS pos ON pos.position_id = emp.position_id WHERE emp.employee_id =? AND emp.emp_role = 'EMPLOYEE' AND emp.center_id =? AND emp.is_ex = 0";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $employee_id, $_SESSION['center_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row ?? [];
}
// : get employees on center
function getEmployeesActiveOnCenter($link)
{
    $sql = "SELECT * FROM employees WHERE emp_role = 'EMPLOYEE' AND center_id =? AND is_ex = 0";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $_SESSION['center_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $row ?? [];
}
// : update employee salaries
function updateCenterEmployeeSalaries($link, $employee_id, $basic_salary_usd, $basic_salary_zwl)
{
    $sql = "UPDATE employees SET basic_salary_usd = ?, basic_salary = ? WHERE employee_id = ? AND center_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ddii", $basic_salary_usd, $basic_salary_zwl, $employee_id, $_SESSION['center_id']);
    $stmt->execute();
    $stmt->close();
}

// : get code 
function getTransCode($link, $codeNum)
{
    $sql = "SELECT * FROM transaction_codes WHERE code_number =?;";
    $codeNum = str_pad($codeNum, 3, '0', STR_PAD_LEFT);
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $codeNum);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row ?? [];
}
function getTransCodeById($link, $code_id)
{
    $sql = "SELECT * FROM transaction_codes WHERE code_id =?;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $code_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row ?? [];
}

//:  get current payroll currecy
function getCurrentPayrollCurrency($link)
{
    $sql = "SELECT payroll_currency FROM payroll ORDER BY payroll_id DESC LIMIT 1";
    $result = mysqli_query($link, $sql);
    $currency = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    return $currency ?? NULL;
}

function getPayslipByEmployeeIdAndPeriodId($link, $employee_id, $period_id)
{
    $sql = "SELECT * FROM payslips WHERE employee_id =? AND period_id =?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $employee_id, $period_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row ?? [];
}

// : check if transaction exits by payslip_id, code_id, currency
function checkTransactionExits($link, $payslip_id, $code_id, $currency, $period_id)
{
    $merge_transactions = array();
    // : fetch transaction
    $sql = "SELECT * FROM payslip_transactions WHERE payslip_id =? AND code_id =? AND transaction_currency =?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $payslip_id, $code_id, $currency);
    $stmt->execute();
    $result = $stmt->get_result();
    $transactions = $result->fetch_assoc();
    mysqli_free_result($result);
    // : fetch default transactions
    $sql = "SELECT * FROM default_transactions WHERE period_id =? AND code_id =? AND center_id =?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $period_id, $code_id, $_SESSION['center_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $default_tranasctions = $result->fetch_assoc();
    mysqli_free_result($result);
    $merge_transactions = array_merge($transactions ?? [], $default_tranasctions ?? []);
    return $merge_transactions;
}
function deleteExistingTransaction($link, $payslip_id, $code_id, $currency)
{

    $sql = "DELETE FROM payslip_transactions WHERE payslip_id =? AND code_id =? AND transaction_currency =?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $payslip_id, $code_id, $currency);
    if ($stmt->execute()) {
        return true;
    }
    return false;
}

// : check if transaction exits for defaults save
function checkTransactionExitsForDefaults($link, $code_id, $currency, $period_id)
{
    $merge_transactions = array();
    // : fetch transaction
    $sql = "SELECT * FROM payslip_transactions AS pt INNER JOIN payslips AS slip ON pt.payslip_id = slip.payslip_id WHERE slip.period_id =? AND pt.code_id =? AND pt.transaction_currency =?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $period_id, $code_id, $currency);
    $stmt->execute();
    $result = $stmt->get_result();
    $transactions = $result->fetch_assoc();
    mysqli_free_result($result);
    // : fetch default transactions
    $sql = "SELECT * FROM default_transactions WHERE period_id =? AND code_id =? AND center_id =?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $period_id, $code_id, $_SESSION['center_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $default_tranasctions = $result->fetch_assoc();
    mysqli_free_result($result);
    $merge_transactions = array_merge($transactions ?? [], $default_tranasctions ?? []);
    return $merge_transactions;
}
/**
 * Save a single payslip transaction
 */
function savePayslipTransactions($link, $payslip_id, $code_id, $transaction_effect, $hours_worked, $transaction_currency, $employee_amount, $employer_amount = null)
{
    try {
        // Validate input
        if (!$payslip_id || !$code_id || !in_array($transaction_effect, ['+', '-'])) {
            return false;
        }

        // Round amounts to 2 decimal places
        $employee_amount = round($employee_amount, 2);
        if ($employer_amount !== null) {
            $employer_amount = round($employer_amount, 2);
        }

        // Prepare the SQL statement
        $sql = 'INSERT INTO payslip_transactions (payslip_id, code_id, transaction_effect, hours_worked, transaction_currency, employee_amount, employer_amount) VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = mysqli_stmt_init($link);

        if (!mysqli_stmt_prepare($stmt, $sql)) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "iisdsdd", $payslip_id, $code_id, $transaction_effect, $hours_worked, $transaction_currency, $employee_amount, $employer_amount);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    } catch (Exception $e) {
        return false;
    }
}
// : save transactions codes
function saveTransactionCode($link, $code_number, $code_name, $code_category, $is_benefit, $code_amount, $minimum_threshold, $maximum_threshold, $code_percentage)
{
    $stmt = $link->prepare("INSERT INTO transaction_codes (code_number, code_name, code_category, is_benefit, code_amount, minimum_threshold, maximum_threshold, code_percentage) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    // Bind the parameters
    $stmt->bind_param("isssdddd", $code_number, $code_name, $code_category, $is_benefit, $code_amount, $minimum_threshold, $maximum_threshold, $code_percentage);
    // Execute the statement
    if ($stmt->execute()) {
        return true;
    }
    return false;
}
function saveTransactionImmutableCode($link, $code_number, $code_name, $code_category)
{
    $is_editable = 0;
    $stmt = $link->prepare("INSERT INTO transaction_codes (code_number, code_name, code_category, is_editable) VALUES (?, ?, ?, ?)");
    // Bind the parameters
    $stmt->bind_param("isss", $code_number, $code_name, $code_category, $is_editable);
    // Execute the statement
    if ($stmt->execute()) {
        return true;
    }
    return false;
}
// : fetch old transactions
function fetchOldTransactions($link, $payslip_id)
{
    $sql = "SELECT * FROM payslip_transactions AS pt INNER JOIN transaction_codes AS tc ON pt.code_id = tc.code_id WHERE pt.payslip_id = ? AND pt.code_id NOT IN (SELECT code_id FROM transaction_codes WHERE code_number = '" . BASIC_SALARY_CODE . "' OR code_number = '" . PAYE_CODE . "' OR code_number = '" . AIDS_CODE . "' OR code_number = '" . NSSA_CODE . "' OR code_number = '" . NET_PAID_CODE . "');";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $row ?? [];
}
// : fetch basic transactions
function fetchBasicTransactions($link, $payslip_id, $currency)
{
    $sql = "SELECT * FROM payslip_transactions AS pt INNER JOIN transaction_codes AS tc ON pt.code_id = tc.code_id WHERE pt.payslip_id = ? AND pt.transaction_currency = ? AND pt.code_id = 1;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("is", $payslip_id, $currency);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $row ?? [];
}
function updateBasicCustomTransactions($link, $payslip_id, $period_id, $exchange_rate, $currency)
{

    global $link;
    try {
        // Fetch custom transactions with improved query
        $sql = "SELECT 
                    ct.*,
                    tc.*,
                    e.employee_id,
                    e.day_working_hours,
                    e.emp_system_id,
                    e.basic_salary,
                    e.basic_salary_usd
                FROM custom_transactions_tbl ct
                INNER JOIN custom_transactions_employees_tbl cte 
                    ON ct.custom_id = cte.custom_id
                INNER JOIN custom_transactions_tag_tbl ctt 
                    ON ct.custom_id = ctt.custom_id
                INNER JOIN employees e 
                    ON cte.employee_id = e.employee_id
                INNER JOIN transaction_codes tc 
                    ON ctt.code_id = tc.code_id
                INNER JOIN payslips p 
                    ON e.employee_id = p.employee_id
                INNER JOIN payslip_transactions pt 
                    ON p.payslip_id = pt.payslip_id
                WHERE ct.period_id = ? 
                    AND tc.code_number = ?
                    AND p.payslip_id = ?
                    AND pt.transaction_currency = ?
                    AND pt.code_id = 1
                    AND pt.employee_amount > 0;";

        $stmt = $link->prepare($sql);
        if (!$stmt) {
            throw new Exception("Failed to prepare custom transaction query: " . $link->error);
        }
        $basic_salary_code = BASIC_SALARY_CODE;
        $stmt->bind_param("isis", $period_id, $basic_salary_code, $payslip_id, $currency);
        $stmt->execute();
        $result = $stmt->get_result();
        $basic_transaction = $result->fetch_assoc();
        mysqli_free_result($result);
        $stmt->close();
        // 
        if (empty($basic_transaction)) {
            return false;
        }
        // Calculate the proportion of time worked
        $work_ratio = $basic_transaction['worked_hours'] / $basic_transaction['base_hours'];
        $base_amount = $basic_transaction['base_amount'] ?: ($basic_transaction['basic_salary_usd']) ?: ($basic_transaction['basic_salary'] / $exchange_rate);
        $employee_amount_usd = round($work_ratio * $base_amount, 2);
        $employee_amount_zwl = round($employee_amount_usd * $exchange_rate, 2);

        // update the payslip_transaction found with these new amount: employee_amount_usd for usd, employee_amount_zwl for zwl
        $sql = "UPDATE payslip_transactions SET employee_amount= ?, hours_worked = ? WHERE payslip_id = ? AND code_id = 1 AND transaction_currency = ?";
        $stmt = $link->prepare($sql);
        $employee_amount = ($currency == 'ZWL') ? $employee_amount_zwl : $employee_amount_usd;
        $stmt->bind_param("ddis", $employee_amount, $basic_transaction['worked_hours'], $payslip_id, $currency);
        $stmt->execute();
        $stmt->close();
        // Update the employee master file
        $stmt = $link->prepare("UPDATE employees SET basic_salary = ?, basic_salary_usd = ?, temp_worked_hours = ? WHERE employee_id = ?");
        $stmt->bind_param("dddi", $employee_amount_zwl, $employee_amount_usd, $basic_transaction['worked_hours'], $basic_transaction['employee_id']);
        $stmt->execute();
        $stmt->close();
        return true;
    } catch (Exception $e) {
        // Log the error
        logPayrollOperation($link, $period_id, 'BASIC SALARY FROM CUSTOM TRANSACTION', $e->getMessage());
        return false;
    }
}
// fetch the employee salaries

function fetchEmployeeSalaries($employee_id)
{
    global $link;
    $sql = "SELECT basic_salary, basic_salary_usd, temp_worked_hours FROM employees WHERE employee_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    mysqli_free_result($result);
    return $row ?? [];

}
// : delete leave period data
function deleteLeavePeriod($link, $period_id)
{
    $sql = "DELETE FROM accounting_period_leave_balances WHERE employee_id IN (SELECT employee_id FROM employees WHERE center_id = ?) AND period_id = ?;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $_SESSION['center_id'], $period_id);
    $stmt->execute();
}
// : update employee salaries
function updateEmployeeSalaries($link, $employee_id, $basic_salary, $rate_of_pay_zwl, $basic_salary_usd, $rate_of_pay_usd, $temp_hours_worked)
{
    $sql = "UPDATE employees SET basic_salary = ?, rate_of_pay_zwl = ?, basic_salary_usd = ?, rate_of_pay_usd = ?, temp_worked_hours = ? WHERE employee_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("dddddi", $basic_salary, $rate_of_pay_zwl, $basic_salary_usd, $rate_of_pay_usd, $temp_hours_worked, $employee_id);
    $execute = $stmt->execute();
    $stmt->close();
    return $execute;
}

function isJoinedAtStartOfYear($dateString)
{
    $dateTimestamp = strtotime($dateString);
    $startOfYear = strtotime(date('Y-01-01'));
    return $dateTimestamp <= $startOfYear;
}

// : convert currency
function convertCurrency($amount, $from_currency, $to_currency, $exchange_rate)
{
    // Validate inputs
    if (!is_numeric($amount) || !is_numeric($exchange_rate) || $exchange_rate <= 0) {
        logPayrollOperation(
            null,
            0,
            'CURRENCY_CONVERSION',
            'ERROR',
            "Invalid parameters: amount=$amount, exchange_rate=$exchange_rate"
        );
        throw new InvalidArgumentException("Invalid amount or exchange rate");
    }

    $from_currency = strtoupper(trim($from_currency));
    $to_currency = strtoupper(trim($to_currency));

    // No conversion needed if currencies are the same or DEFAULT is involved
    if ($from_currency === $to_currency || $to_currency === 'DEFAULT' || $from_currency === 'DEFAULT') {
        return $amount;
    }

    // Convert ZWL to USD
    if ($from_currency === 'ZWL' && $to_currency === 'USD') {
        return round($amount / $exchange_rate, 2);
    }

    // Convert USD to ZWL
    if ($from_currency === 'USD' && $to_currency === 'ZWL') {
        return round($amount * $exchange_rate, 2);
    }

    // Default case - no conversion rule matches
    logPayrollOperation(
        null,
        0,
        'CURRENCY_CONVERSION',
        'WARNING',
        "No conversion rule for $from_currency to $to_currency"
    );
    return $amount;
}
// : fetch periodic transactions for fds
function fetchPeriodicTransactionsFDS($link, $payslip_id, $requested_currency)
{
    $earnings_amount_usd = 0;
    $earnings_amount_zwl = 0;
    $taxable_amount_usd = 0;
    $taxable_amount_zwl = 0;
    $exempt_income_usd = 0;
    $exempt_income_zwl = 0;
    $nssa_amount_zwl = 0;
    $nssa_amount_usd = 0;
    $paye_amount_zwl = 0;
    $paye_amount_usd = 0;
    $aids_amount_zwl = 0;
    $aids_amount_usd = 0;
    $medical_credit_zwl = 0;
    $medical_credit_usd = 0;
    $elapsed_period_id = NULL;
    $elapsed_exchange_rate = 0;
    // Fetch gross transactions
    $sql = "SELECT * FROM payslip_transactions AS pt INNER JOIN transaction_codes AS tc ON pt.code_id = tc.code_id INNER JOIN payslips AS p ON p.payslip_id = pt.payslip_id WHERE pt.payslip_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $gross_transactions = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);

    // Convert currencies if needed
    foreach ($gross_transactions as &$trans) {
        $elapsed_period_id = $trans['period_id'];
        $exchange_data = periodExchangeRate($link, $elapsed_period_id);
        $elapsed_exchange_rate = $exchange_data['exchange_amount'] ?? 0;

        if ($trans['transaction_currency'] != $requested_currency) {
            try {
                $trans['employee_amount'] = convertCurrency(
                    $trans['employee_amount'],
                    $trans['transaction_currency'],
                    $requested_currency,
                    $elapsed_exchange_rate
                );
                $trans['transaction_currency'] = $requested_currency;
            } catch (InvalidArgumentException $e) {
                logPayrollOperation($link, $elapsed_period_id, 'FETCH_PERIODIC_TRANSACTIONS', 'ERROR', "Currency conversion error: " . $e->getMessage());
            }
        }
    }
    unset($trans);

    // Process transactions
    foreach ($gross_transactions as $trans) {
        $employee_amount = (float) $trans['employee_amount'];
        $transaction_effect = $trans['transaction_effect'];
        $transaction_currency = $trans['transaction_currency'];

        // Determine NSSA amount
        if ($trans['code_number'] == NSSA_CODE) {
            if ($trans['transaction_currency'] == 'ZWL') {
                $nssa_amount_zwl = $employee_amount;
            } elseif ($trans['transaction_currency'] == 'USD') {
                $nssa_amount_usd = $employee_amount;
            }
        }
        // Determine exempt income
        $exemptData = getExemptAmount($trans, $employee_amount);
        $exempt_income_usd += $exemptData['USD'];
        $exempt_income_zwl += $exemptData['ZWL'];

        // Determine PAYE amount
        if ($trans['code_number'] == PAYE_CODE) {
            if ($trans['transaction_currency'] == 'ZWL') {
                $paye_amount_zwl = $employee_amount;
            } elseif ($trans['transaction_currency'] == 'USD') {
                $paye_amount_usd = $employee_amount;
            }
        }
        // Determine AIDS Levy amount
        if ($trans['code_number'] == AIDS_CODE) {
            if ($trans['transaction_currency'] == 'ZWL') {
                $aids_amount_zwl = $employee_amount;
            } elseif ($trans['transaction_currency'] == 'USD') {
                $aids_amount_usd = $employee_amount;
            }
        }
        // Determine medical tax credits
        $medical_credit_usd += getMedicalTaxCreditAmount($trans, 'USD');
        $medical_credit_zwl += getMedicalTaxCreditAmount($trans, 'ZWL');

        // Determine earnings inclusive of basic salaries
        if ($transaction_effect == '+') {
            if ($transaction_currency == 'USD') {
                $earnings_amount_usd += $employee_amount;
            } elseif (
                $transaction_currency == 'ZWL'
            ) {
                $earnings_amount_zwl += $employee_amount;
            }
        }
    }

    // Remove medical aid tax credit from earnings
    $earnings_amount_usd -= $medical_credit_usd;
    $earnings_amount_zwl -= $medical_credit_zwl;

    // Calculate taxable amounts
    $default_earnings = default_earnings_totals($link, $elapsed_period_id);
    // do the conversions on default earnings
    $default_earnings_zwl = convertCurrency($default_earnings["ZWL"], 'ZWL', $requested_currency, $elapsed_exchange_rate);
    $default_earnings_usd = convertCurrency($default_earnings["USD"], 'USD', $requested_currency, $elapsed_exchange_rate);

    // $taxable_amount_usd = ($earnings_amount_usd + $default_earnings_usd) - ($nssa_amount_usd + $exempt_income_usd + getNECAmountFromTransactions($gross_transactions, 'USD'));
    // $taxable_amount_zwl = ($earnings_amount_zwl + $default_earnings_zwl) - ($nssa_amount_zwl + $exempt_income_zwl + getNECAmountFromTransactions($gross_transactions, 'ZWL'));
    // 
    $taxable_amount_usd = $earnings_amount_usd + $default_earnings_usd;
    $taxable_amount_zwl = $earnings_amount_zwl + $default_earnings_zwl;

    // Construct data array
    $data = array(
        'taxable_amount_usd' => $taxable_amount_usd,
        'taxable_amount_zwl' => $taxable_amount_zwl,
        'paye_amount_usd' => $paye_amount_usd,
        'paye_amount_zwl' => $paye_amount_zwl,
        'aids_amount_usd' => $aids_amount_usd,
        'aids_amount_zwl' => $aids_amount_zwl,
        'medical_credit_usd' => $medical_credit_usd,
        'medical_credit_zwl' => $medical_credit_zwl
    );
    return $data;
}
// : payslips data for employee given the period
function cummulativePayslipData($link, $employee_id, $period_id, $payroll_id)
{
    $sql = "SELECT * FROM payslips WHERE employee_id = ? AND period_id IN (SELECT period_id FROM payroll_accounting_periods WHERE period_id < ? AND payroll_id = ?);";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iii", $employee_id, $period_id, $payroll_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $data ?? array();
}
// : numerators and denominators for FDS 
function currentPeriodVsOverallPeriod($link, $period_id, $payroll_id)
{
    // : current
    $sql1 = "SELECT * FROM payroll_accounting_periods WHERE period_id <= ? AND payroll_id = ?";
    $stmt = $link->prepare($sql1);
    $stmt->bind_param("ii", $period_id, $payroll_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current_period = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
    // : total
    $sql1 = "SELECT * FROM payroll_accounting_periods WHERE payroll_id = ?";
    $stmt = $link->prepare($sql1);
    $stmt->bind_param("i", $payroll_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $overall_period = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
    return array('CURRENT' => $current_period ?? [], 'OVERALL' => $overall_period ?? []);
}
/**
 * Save payslip and all associated transactions
 */
function savePayslipAndTransactions(
    $link,
    $period_id,
    $employee_id,
    $basic_salary,
    $basic_salary_usd,
    $tax_due_usd,
    $tax_due_zwl,
    $exchange_rate,
    $period_currency,
    $basic_temp_hours
) {
    try {
        // Ensure tax values are not negative
        $tax_due_usd = max(0, $tax_due_usd);
        $tax_due_zwl = max(0, $tax_due_zwl);

        // Create payslip record
        $sql = "INSERT INTO payslips (employee_id, period_id) VALUES (?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ii", $employee_id, $period_id);

        if (!$stmt->execute()) {
            throw new Exception("Failed to create payslip: " . $stmt->error);
        }

        $payslip_id = $stmt->insert_id;
        $stmt->close();

        // Define currency options
        $currencies = [
            'ZWL' => ['salary' => $basic_salary, 'tax' => $tax_due_zwl],
            'USD' => ['salary' => $basic_salary_usd, 'tax' => $tax_due_usd]
        ];

        // Process based on period currency
        if ($period_currency == 'ZWL' || $period_currency == 'USD') {
            // Single currency mode
            $curr = $period_currency;

            if ($currencies[$curr]['salary'] > 0) {
                if (
                    !save_nssa_and_basic_payslip_transactions(
                        $link,
                        $payslip_id,
                        $currencies[$curr]['salary'],
                        $curr,
                        $exchange_rate,
                        $period_id,
                        $basic_temp_hours
                    )
                ) {
                    throw new Exception("Failed to save basic salary and NSSA transactions for $curr");
                }

                if ($currencies[$curr]['tax'] > 0) {
                    if (
                        !save_payee_and_aids_payslip_transactions(
                            $link,
                            $payslip_id,
                            $currencies[$curr]['tax'],
                            $curr
                        )
                    ) {
                        throw new Exception("Failed to save PAYE and AIDS transactions for $curr");
                    }
                }

                // NEC contributions
                saveNECContributions(
                    $link,
                    $payslip_id,
                    $employee_id,
                    $currencies[$curr]['salary'],
                    $curr,
                    $exchange_rate
                );

                // Custom transactions
                addCustomTransaction(
                    $period_id,
                    $employee_id,
                    $payslip_id,
                    $currencies[$curr]['salary'],
                    $curr,
                    $exchange_rate
                );
            }
        } else {
            // Multi-currency mode - process both currencies
            foreach ($currencies as $currency => $data) {
                if ($data['salary'] > 0) {
                    if (
                        !save_nssa_and_basic_payslip_transactions(
                            $link,
                            $payslip_id,
                            $data['salary'],
                            $currency,
                            $exchange_rate,
                            $period_id,
                            $basic_temp_hours
                        )
                    ) {
                        throw new Exception("Failed to save basic salary and NSSA transactions for $currency");
                    }

                    if ($data['tax'] > 0) {
                        if (
                            !save_payee_and_aids_payslip_transactions(
                                $link,
                                $payslip_id,
                                $data['tax'],
                                $currency
                            )
                        ) {
                            throw new Exception("Failed to save PAYE and AIDS transactions for $currency");
                        }
                    }

                    // NEC contributions
                    saveNECContributions(
                        $link,
                        $payslip_id,
                        $employee_id,
                        $data['salary'],
                        $currency,
                        $exchange_rate
                    );

                    // Custom transactions
                    addCustomTransaction(
                        $period_id,
                        $employee_id,
                        $payslip_id,
                        $data['salary'],
                        $currency,
                        $exchange_rate
                    );
                }
            }
        }

        return $payslip_id;
    } catch (Exception $e) {
        logPayrollOperation(
            $link,
            $period_id,
            'SAVE_PAYSLIP',
            'ERROR',
            "Failed to save payslip for employee $employee_id: " . $e->getMessage()
        );
        return false;
    }
}
/**
 * Save only transactions for an existing payslip
 */
function saveTransactionsOnly(
    $link,
    $payslip_id,
    $period_id,
    $basic_salary,
    $basic_salary_usd,
    $tax_due_usd,
    $tax_due_zwl,
    $exchange_rate,
    $period_currency,
    $basic_temp_hours
) {
    try {
        // Ensure tax values are not negative
        $tax_due_usd = max(0, $tax_due_usd);
        $tax_due_zwl = max(0, $tax_due_zwl);

        // Define currency options
        $currencies = [
            'ZWL' => ['salary' => $basic_salary, 'tax' => $tax_due_zwl],
            'USD' => ['salary' => $basic_salary_usd, 'tax' => $tax_due_usd]
        ];

        // Process based on period currency
        if ($period_currency == 'ZWL' || $period_currency == 'USD') {
            // Single currency mode
            $curr = $period_currency;

            if ($currencies[$curr]['salary'] > 0) {
                if (
                    !save_nssa_and_basic_payslip_transactions(
                        $link,
                        $payslip_id,
                        $currencies[$curr]['salary'],
                        $curr,
                        $exchange_rate,
                        $period_id,
                        $basic_temp_hours
                    )
                ) {
                    throw new Exception("Failed to save basic salary and NSSA transactions for $curr");
                }

                if ($currencies[$curr]['tax'] > 0) {
                    if (
                        !save_payee_and_aids_payslip_transactions(
                            $link,
                            $payslip_id,
                            $currencies[$curr]['tax'],
                            $curr
                        )
                    ) {
                        throw new Exception("Failed to save PAYE and AIDS transactions for $curr");
                    }
                }
            }
        } else {
            // Multi-currency mode - process both currencies
            foreach ($currencies as $currency => $data) {
                if ($data['salary'] > 0) {
                    if (
                        !save_nssa_and_basic_payslip_transactions(
                            $link,
                            $payslip_id,
                            $data['salary'],
                            $currency,
                            $exchange_rate,
                            $period_id,
                            $basic_temp_hours
                        )
                    ) {
                        throw new Exception("Failed to save basic salary and NSSA transactions for $currency");
                    }

                    if ($data['tax'] > 0) {
                        if (
                            !save_payee_and_aids_payslip_transactions(
                                $link,
                                $payslip_id,
                                $data['tax'],
                                $currency
                            )
                        ) {
                            throw new Exception("Failed to save PAYE and AIDS transactions for $currency");
                        }
                    }
                }
            }
        }

        return true;
    } catch (Exception $e) {
        logPayrollOperation(
            $link,
            $period_id,
            'SAVE_TRANSACTIONS',
            'ERROR',
            "Failed to save transactions for payslip $payslip_id: " . $e->getMessage()
        );
        return false;
    }
}


// : remove medical allowance
function removeMedicalAidCreditOnPayslip($payslip)
{
    // : remove the entire transaction form the earning array
    foreach ($payslip as $key => $value) {
        if ($value['code_number'] == MEDICAL_CODE) {
            unset($payslip[$key]);
        }
    }
    return $payslip;
}

function getMedicalTaxCreditAmount($transaction, $currency)
{
    if ($transaction['code_number'] == MEDICAL_CODE && $transaction['transaction_currency'] == $currency) {
        return $transaction['employee_amount'];
    }
    return 0;
}

function getMedicalTaxCreditAmountFromTransactions($transactions, $currency)
{
    foreach ($transactions as $transaction) {
        if ($transaction['code_number'] == MEDICAL_CODE && $transaction['transaction_currency'] == $currency) {
            return $transaction['employee_amount'];
        }
    }
    return 0;
}

function getNECAmount($transaction, $currency)
{
    if ($transaction['code_number'] == NEC_CODE && $transaction['transaction_currency'] == $currency) {
        return $transaction['employee_amount'];
    }
    return 0;
}
function getNECAmountFromTransactions($transactions, $currency)
{
    foreach ($transactions as $transaction) {
        if ($transaction['code_number'] == NEC_CODE && $transaction['transaction_currency'] == $currency) {
            return $transaction['employee_amount'];
        }
    }
    return 0;
}

function getExemptAmount($trans, $employee_amount)
{
    // : determine excempt costs
    $exempt_income_usd = 0;
    $exempt_income_zwl = 0;
    if (strtolower($trans['code_name']) == 'bonus' && $trans['transaction_currency'] == 'ZWL') {
        $exempt_income_zwl += $employee_amount;
    }
    if (strtolower($trans['code_name']) == 'bonus' && $trans['transaction_currency'] == 'USD') {
        $exempt_income_usd += $employee_amount;
    }
    // : determine benefits
    if ($trans['is_benefit'] == 1 && $trans['transaction_currency'] == 'ZWL') {
        $exempt_income_zwl += $employee_amount;
    }
    if ($trans['is_benefit'] == 1 && $trans['transaction_currency'] == 'USD') {
        $exempt_income_usd += $employee_amount;
    }
    $data = array("USD" => $exempt_income_usd, "ZWL" => $exempt_income_zwl);
    return $data;
}
function getPayslipBasicSalaries($link, $payslip_id, $currency)
{
    $sql = "SELECT * FROM payslip_transactions where code_id = 1 AND payslip_id = ? AND transaction_currency = ?;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("is", $payslip_id, $currency);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    mysqli_free_result($result);
    return $data['employee_amount'] ?? 0;
}
function periodExchangeRate($link, $period_id)
{
    $center_id = $_SESSION['center_id'];
    $sql = "SELECT * FROM exchange_rates WHERE period_id = ? AND center_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $center_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_assoc();
    return $row ?? array();
}
// : split basis
function periodCurrencySplitBasis($link, $period_id)
{
    $center_id = $_SESSION['center_id'];
    $sql = "SELECT * FROM currency_splits WHERE period_id = ? AND center_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $center_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_assoc();
    return $row ?? array();
}

function filterBasicTransactions($data, $currency)
{
    $filteredTransactions = [];
    for ($i = 0; $i < count($data['code_id']); $i++) {
        if (
            $data['code_number'][$i] == BASIC_SALARY_CODE && $data['transaction_currency'][$i] == $currency
        ) {
            $filteredTransactions[] = [
                'payslip_id' => $data['payslip_id'],
                'employee_amount' => $data['employee_amount'][$i],
                'transaction_effect' => $data['transaction_effect'][$i]
            ];
        }
    }
    return $filteredTransactions;
}
function removeBasicTransactions($data)
{
    $filteredTransactions = [];
    $systemCodes = [BASIC_SALARY_CODE, PAYE_CODE, AIDS_CODE];

    for ($i = 0; $i < count($data['code_id']); $i++) {
        $code_number = $data['code_number'][$i];
        // Exclude system codes and zero amounts
        if (!in_array($code_number, $systemCodes) && $data['employee_amount'][$i] != 0) {
            $filteredTransactions[] = [
                'code_id' => $data['code_id'][$i],
                'employee_amount' => $data['employee_amount'][$i],
                'employer_amount' => $data['employer_amount'][$i],
                'hours_worked' => $data['hours_worked'][$i],
                'days_worked' => $data['days_worked'][$i],
                'transaction_currency' => $data['transaction_currency'][$i],
                'transaction_effect' => $data['transaction_effect'][$i]
            ];
        }
    }
    return $filteredTransactions;
}
// : remove CILL days from current balance
function removeCILLDaysFromBalance($link, $payslip_id, $data)
{
    // Check CILL id in code table
    $cill_id = 0;
    $sql = "SELECT * FROM transaction_codes WHERE code_number = '" . CILL_CODE . "' LIMIT 1";
    $stmt = $link->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_assoc();
    $cill_id = $row['code_id'];

    // Lookup employee based on payslip_id
    $sql = "SELECT em.employee_id, em.day_working_hours, ps.period_id FROM employees AS em INNER JOIN payslips AS ps ON em.employee_id = ps.employee_id WHERE ps.payslip_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_assoc();
    $employee_id = $row['employee_id'];
    $period_id = $row['period_id'];
    $day_working_hours = $row['day_working_hours'];

    // Check if there was a previous CILL transaction
    $sql = "SELECT * FROM payslip_transactions WHERE payslip_id = ? AND code_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $payslip_id, $cill_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $previous_transaction = $result->fetch_assoc();

    // Check if there's a new CILL transaction in the data
    $new_cill_transaction = null;
    foreach ($data as $dt) {
        if ($dt['code_id'] == $cill_id) {
            $new_cill_transaction = $dt;
            break;
        }
    }

    // If there was a previous transaction but no new one, restore the days
    if ($previous_transaction && !$new_cill_transaction) {
        $restore_days = ($previous_transaction['days_worked'] > 0)
            ? $previous_transaction['days_worked']
            : ($previous_transaction['hours_worked'] / $day_working_hours);

        $sql = "UPDATE accounting_period_leave_balances SET balancecf = balancecf + ? WHERE employee_id = ? AND period_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("dii", $restore_days, $employee_id, $period_id);
        $stmt->execute();
        $stmt->close();
    }

    // Process new or updated CILL transaction
    if ($new_cill_transaction) {
        $hours_worked = $new_cill_transaction['hours_worked'];
        $days_worked = $new_cill_transaction['days_worked'];
        $subtractDays = ($days_worked > 0) ? $days_worked : ($hours_worked / $day_working_hours);

        // If there was a previous transaction, calculate the difference
        if ($previous_transaction) {
            $existing_days = ($previous_transaction['days_worked'] > 0)
                ? $previous_transaction['days_worked']
                : ($previous_transaction['hours_worked'] / $day_working_hours);
            $subtractDays -= $existing_days;
        }

        // Update the balance
        $sql = "UPDATE accounting_period_leave_balances SET balancecf = balancecf - ? WHERE employee_id = ? AND period_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("dii", $subtractDays, $employee_id, $period_id);
        $stmt->execute();
        $stmt->close();
    }
}

// : error response
function handleErrorResponse($message)
{
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $message], JSON_PRETTY_PRINT);
    exit();
}
// : success response
function handleSuccessResponse($message)
{
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => $message], JSON_PRETTY_PRINT);
    exit();
}
// : employee payslip transactions
function getEmployeePayslipTransactions($link, $payslip_id)
{
    $sql = "SELECT emp.basic_salary, emp.employee_id, emp.nassa_number, emp.basic_salary_usd,emp.average_working_days, emp.day_working_hours, emp.rate_of_pay_usd, emp.rate_of_pay_zwl, dept.dept_name, emp.firstname, emp.joining_date, emp.dob, emp.nat_id,  cc.center_id, cc.center_name, roll.payroll_id, roll.payroll_currency, roll.payroll_name, slip.*, emp.surname, roll.tax_method, transc.*, codes.code_id, codes.code_name, codes.code_number, codes.is_editable, roll.payroll_currency, roll.start_date, pos.position_name, pd.month_name, pd.period_id, pd.period_start, pd.period_end FROM payslips AS slip INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE slip.payslip_id = ? ORDER BY codes.code_number ASC;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payslip = $result->fetch_all(MYSQLI_ASSOC);
    return $payslip ?? NULL;
}
// get employee by payslip_id
function getEmployeeByPayslip($link, $payslip_id)
{
    $sql = "SELECT * FROM payslips AS sl INNER JOIN employees AS em ON em.employee_id = sl.employee_id INNER JOIN work_position AS ps ON em.position_id = ps.position_id WHERE sl.payslip_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();
    return $employee ?? NULL;
}
// update past transactions basic salaries
function updatePastBasicSalaryTransactions($link, $employee_amount, $transaction_currency, $period_id, $employee_id, $temp_hours_worked)
{
    $sql = "SELECT * FROM payslip_transactions WHERE code_id = 1 AND transaction_currency = ? AND payslip_id = (SELECT payslip_id FROM payslips WHERE period_id = ? AND employee_id = ?)";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("sii", $transaction_currency, $period_id, $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    if ($result->num_rows > 0) {
        $sql = "UPDATE payslip_transactions SET employee_amount = ?, hours_worked = ? WHERE code_id = 1 AND transaction_currency = ? AND payslip_id = (SELECT payslip_id FROM payslips WHERE period_id = ? AND employee_id = ?);";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ddsii", $employee_amount, $temp_hours_worked, $transaction_currency, $period_id, $employee_id);
        $execute = $stmt->execute();
        $stmt->close();
        return $execute;
    } else {
        // : insert transaction
        // payslip lookup try
        $sql = "SELECT payslip_id FROM payslips WHERE period_id = ? AND employee_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ii", $period_id, $employee_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $payslip = $result->fetch_assoc();
        $payslip_id = $payslip['payslip_id'];
        $stmt->close();
        savePayslipTransactions($link, $payslip_id, 1, '+', $temp_hours_worked, $transaction_currency, $employee_amount);
    }
    // 

}
function periodLeaveEmpData($link, $period_id, $employee_id)
{
    // : leave balances data
    $sql = "SELECT bl.balancebf, bl.days_taken, bl.balancecf, emp.leave_entitlement, emp.leave_acrrued_rate FROM accounting_period_leave_balances AS bl INNER JOIN employees AS emp ON bl.employee_id = emp.employee_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = bl.period_id WHERE bl.period_id = $period_id AND emp.employee_id = $employee_id;";
    $result = mysqli_query($link, $sql);
    $leave_data = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    return $leave_data;
}
// : calculate CILL
function calculateCILL($link, $period_id, $employee_id, $basic, $working_days)
{
    // CILL = days_accrued *  working days * basic salary
    $cill = 0;
    $leave_data = periodLeaveEmpData($link, $period_id, $employee_id);
    $balancecf = $leave_data['balancecf'];
    $cill = ($balancecf / $working_days) * $basic;
    return (float) $cill;
}
// system id
function system_id($text, $id, $pad = 4)
{
    return shortenToInitials($text) . str_pad($id, $pad, '0', STR_PAD_LEFT);
}
// 
function employees_code_report($link, $period_id, $code_id, $currency)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT emp.employee_id, emp.firstname, emp.surname, pt.employee_amount FROM payslips p INNER JOIN payslip_transactions pt ON p.payslip_id = pt.payslip_id INNER JOIN employees emp ON emp.employee_id = p.employee_id WHERE p.period_id = ? AND pt.code_id = ? AND pt.transaction_currency = ? GROUP BY pt.code_id, emp.surname, emp.firstname";
    } else {
        $sql = "SELECT emp.employee_id, emp.firstname, emp.surname, pt.employee_amount FROM payslips p INNER JOIN payslip_transactions pt ON p.payslip_id = pt.payslip_id INNER JOIN employees emp ON emp.employee_id = p.employee_id WHERE p.period_id = ? AND pt.code_id = ? AND pt.transaction_currency = ? AND emp.center_id = {$_SESSION['center_id']} GROUP BY pt.code_id, emp.surname, emp.firstname";
    }
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $period_id, $code_id, $currency);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    return $data ?? NULL;
}
// 
function codes_code_report($link, $period_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT tc.code_id, tc.code_name, tc.code_number, p.period_id FROM transaction_codes tc INNER JOIN payslip_transactions pt ON tc.code_id = pt.code_id INNER JOIN payslips p ON p.payslip_id = pt.payslip_id WHERE p.period_id = ? GROUP BY pt.code_id ORDER BY tc.code_number ASC; ";
    } else {
        $sql = "SELECT tc.code_id, tc.code_name, tc.code_number, p.period_id FROM transaction_codes tc INNER JOIN payslip_transactions pt ON tc.code_id = pt.code_id INNER JOIN payslips p ON p.payslip_id = pt.payslip_id WHERE p.period_id = ? AND p.employee_id IN(SELECT employee_id FROM employees WHERE center_id = {$_SESSION['center_id']}) GROUP BY pt.code_id ORDER BY tc.code_number ASC; ";
    }
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $period_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    return $data ?? NULL;
}
function departments_code_report($link, $period_id, $department_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT pt.code_id, tc.code_number, tc.code_name, tc.code_category, pt.transaction_effect, pt.transaction_currency, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employee_amount ELSE 0 END) AS total_zwl_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employee_amount ELSE 0 END) AS total_usd_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employer_amount ELSE 0 END) AS total_zwl_employer_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employer_amount ELSE 0 END) AS total_usd_employer_amount, COUNT(p.employee_id) AS employee_count, SUM(pt.hours_worked) AS total_hours FROM payslips p INNER JOIN payslip_transactions pt ON p.payslip_id = pt.payslip_id INNER JOIN transaction_codes tc ON pt.code_id = tc.code_id WHERE p.period_id = ? AND p.employee_id IN (SELECT employee_id FROM employees WHERE department_id = ?) GROUP BY pt.code_id, tc.code_number;";
    } else {
        $sql = "SELECT pt.code_id, tc.code_number, tc.code_name, tc.code_category, pt.transaction_effect, pt.transaction_currency, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employee_amount ELSE 0 END) AS total_zwl_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employee_amount ELSE 0 END) AS total_usd_employee_amount, SUM(CASE WHEN pt.transaction_currency = 'ZWL' THEN pt.employer_amount ELSE 0 END) AS total_zwl_employer_amount, SUM(CASE WHEN pt.transaction_currency = 'USD' THEN pt.employer_amount ELSE 0 END) AS total_usd_employer_amount, COUNT(p.employee_id) AS employee_count, SUM(pt.hours_worked) AS total_hours FROM payslips p INNER JOIN payslip_transactions pt ON p.payslip_id = pt.payslip_id INNER JOIN transaction_codes tc ON pt.code_id = tc.code_id WHERE p.period_id = ? AND p.employee_id IN (SELECT employee_id FROM employees WHERE center_id = {$_SESSION['center_id']} AND department_id = ?) GROUP BY pt.code_id, tc.code_number;";
    }
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $department_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    return $data ?? NULL;
}

function departments_period_leave_data($link, $period_id, $department_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT bl.leave_balance_id, bl.employee_id, bl.balancebf, bl.days_taken, bl.balancecf, emp.surname, emp.firstname, emp.leave_entitlement, emp.leave_acrrued_rate, cc.center_name, pd.period_id FROM accounting_period_leave_balances AS bl INNER JOIN employees AS emp ON bl.employee_id = emp.employee_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = bl.period_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE bl.period_id = ? AND emp.department_id = (SELECT dept_id FROM departments WHERE dept_id = ?) ORDER BY emp.surname ASC;";
    } else {
        $sql = "SELECT bl.leave_balance_id, bl.employee_id, bl.balancebf, bl.days_taken, bl.balancecf, emp.surname, emp.firstname, emp.leave_entitlement, emp.leave_acrrued_rate, cc.center_name, pd.period_id FROM accounting_period_leave_balances AS bl INNER JOIN employees AS emp ON bl.employee_id = emp.employee_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = bl.period_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id WHERE bl.period_id = ? AND cc.center_id = {$_SESSION['center_id']} AND emp.department_id = (SELECT dept_id FROM departments WHERE dept_id = ?) ORDER BY emp.surname ASC;";
    }

    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $department_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    return $data ?? NULL;
}

function departments_requisition_report($link, $period_id, $department_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT c.center_id, c.center_name, e.employee_id, e.surname, e.firstname, w.position_name, e.joining_date, e.is_ex_on, e.employment_status FROM employees AS e INNER JOIN payslips AS p ON e.employee_id = p.employee_id INNER JOIN costcenters AS c ON e.center_id = c.center_id INNER JOIN work_position AS w ON w.position_id = e.position_id WHERE p.period_id <= ? AND department_id = ? GROUP BY e.employee_id ORDER BY e.surname ASC;";
    } else {
        $sql = "SELECT c.center_id, c.center_name, e.employee_id, e.surname, e.firstname, w.position_name, e.joining_date, e.is_ex_on, e.employment_status FROM employees AS e INNER JOIN payslips AS p ON e.employee_id = p.employee_id INNER JOIN costcenters AS c ON e.center_id = c.center_id INNER JOIN work_position AS w ON w.position_id = e.position_id WHERE p.period_id <= ? AND e.center_id = {$_SESSION['center_id']} AND department_id = ? GROUP BY e.employee_id ORDER BY e.surname ASC;";
    }
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $department_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    return $data ?? NULL;
}
// :  periods
function periodCodeTotals($link, $period_id, $code_number)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT SUM(CASE WHEN transc.transaction_currency = 'ZWL' THEN transc.employee_amount ELSE 0 END) AS total_zwl_amount, SUM(CASE WHEN transc.transaction_currency = 'USD' THEN transc.employee_amount ELSE 0 END) AS total_usd_amount FROM payslips AS slip INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.period_id = ? AND codes.code_number = ?;";
    } else {
        $sql = "SELECT SUM(CASE WHEN transc.transaction_currency = 'ZWL' THEN transc.employee_amount ELSE 0 END) AS total_zwl_amount, SUM(CASE WHEN transc.transaction_currency = 'USD' THEN transc.employee_amount ELSE 0 END) AS total_usd_amount FROM payslips AS slip INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.period_id = ? AND codes.code_number = ? AND slip.employee_id IN(SELECT employee_id FROM employees WHERE center_id ={$_SESSION['center_id']});";
    }
    $stmt = $link->prepare($sql);
    $stmt->bind_param("is", $period_id, $code_number);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return array('ZWL' => $row['total_zwl_amount'], 'USD' => $row['total_usd_amount']);
}
function periodEarningTotals($link, $period_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT SUM(CASE WHEN transc.transaction_currency = 'ZWL' THEN transc.employee_amount ELSE 0 END) AS total_zwl_amount, SUM(CASE WHEN transc.transaction_currency = 'USD' THEN transc.employee_amount ELSE 0 END) AS total_usd_amount FROM payslips AS slip INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.period_id = ? AND transc.transaction_effect = '+';";
    } else {
        $sql = "SELECT SUM(CASE WHEN transc.transaction_currency = 'ZWL' THEN transc.employee_amount ELSE 0 END) AS total_zwl_amount, SUM(CASE WHEN transc.transaction_currency = 'USD' THEN transc.employee_amount ELSE 0 END) AS total_usd_amount FROM payslips AS slip INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.period_id = ? AND transc.transaction_effect = '+' AND slip.employee_id IN(SELECT employee_id FROM employees WHERE center_id ={$_SESSION['center_id']});";
    }
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $period_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return array('ZWL' => $row['total_zwl_amount'], 'USD' => $row['total_usd_amount']);
}
// 
function employeeCodeTotals($link, $period_id, $employee_id, $code_number)
{
    $sql = "SELECT SUM(CASE WHEN transc.transaction_currency = 'ZWL' THEN transc.employee_amount ELSE 0 END) AS total_zwl_amount, SUM(CASE WHEN transc.transaction_currency = 'USD' THEN transc.employee_amount ELSE 0 END) AS total_usd_amount FROM payslips AS slip INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.period_id = ? AND slip.employee_id = ? AND codes.code_number = ?;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $period_id, $employee_id, $code_number);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return array('ZWL' => $row['total_zwl_amount'], 'USD' => $row['total_usd_amount']);
}
function employeeEarningTotals($link, $period_id, $employee_id)
{

    $sql = "SELECT SUM(CASE WHEN transc.transaction_currency = 'ZWL' THEN transc.employee_amount ELSE 0 END) AS total_zwl_amount, SUM(CASE WHEN transc.transaction_currency = 'USD' THEN transc.employee_amount ELSE 0 END) AS total_usd_amount FROM payslips AS slip INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id INNER JOIN payslip_transactions AS transc ON transc.payslip_id = slip.payslip_id INNER JOIN transaction_codes AS codes ON codes.code_id = transc.code_id WHERE slip.period_id = ? AND slip.employee_id = ? AND transc.transaction_effect = '+';";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return array('ZWL' => $row['total_zwl_amount'], 'USD' => $row['total_usd_amount']);
}
// : previous periods within payroll traversing back from the given id
function previousPeriodsWithinPayrollFromCurrent($link, $period_id, $payroll_id)
{
    $sql = "SELECT * FROM payroll_accounting_periods WHERE period_id <= ? AND payroll_id = ?;";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $payroll_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_all(MYSQLI_ASSOC);
    return $row;
}
// : emeployees available at a given period
function employeesAtPeriod($link, $period_id)
{
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT * FROM employees e INNER JOIN costcenters c ON c.center_id = e.center_id WHERE employee_id IN(SELECT employee_id FROM payslips WHERE period_id = $period_id) ORDER BY surname ASC;";
    } else {
        $sql = "SELECT * FROM employees e INNER JOIN costcenters c ON c.center_id = e.center_id WHERE e.center_id = {$_SESSION['center_id']} AND employee_id IN(SELECT employee_id FROM payslips WHERE period_id = $period_id) ORDER BY surname ASC;";
    }

    $result = mysqli_query($link, $sql);
    $employees = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    return $employees ?? [];
}
function getCILLCodeId($link)
{
    $sql = "SELECT code_id FROM transaction_codes WHERE LOWER(code_name) = 'cill'";
    $result = $link->query($sql);
    $row = $result->fetch_assoc();
    return $row ? $row['code_id'] : 0;
}

function getEmployeeFromPayslip($link, $payslip_id)
{
    $sql = "SELECT em.employee_id, em.day_working_hours, ps.period_id 
            FROM employees AS em 
            INNER JOIN payslips AS ps ON em.employee_id = ps.employee_id 
            WHERE ps.payslip_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row;
}

function getPreviousCILLTransaction($link, $payslip_id, $cill_id)
{
    $sql = "SELECT * FROM payslip_transactions WHERE payslip_id = ? AND code_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $payslip_id, $cill_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row;
}

function updateLeaveBalance($link, $employee_id, $period_id, $subtractDays)
{
    $sql = "UPDATE accounting_period_leave_balances 
            SET balancecf = balancecf - ? 
            WHERE employee_id = ? AND period_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("dii", $subtractDays, $employee_id, $period_id);
    $stmt->execute();
    $stmt->close();
}
// engine capacity
function determineEngineCapacityAmount($link, $capacity)
{
    // Fetch the appropriate bands
    $query = "SELECT usd_amount  FROM vehicle_benefits_bands WHERE min_capacity <= ? AND max_capacity >= ? ORDER BY min_capacity DESC LIMIT 1";
    $stmt = mysqli_stmt_init($link);

    if (mysqli_stmt_prepare($stmt, $query)) {
        mysqli_stmt_bind_param($stmt, "dd", $capacity, $capacity);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $usd_amount);
            mysqli_stmt_fetch($stmt);

            // Calculate payee amount based on the fetched tax band
            return $usd_amount;
        } else {
            // No matching tax band found defaults to zero
            return 0;
        }
    } else {
        // Error preparing the statement
        return "Error: Unable to prepare statement.";
    }
}
// PAYROLL LOGGING
function logPayrollOperation($link, $periodId, $operation, $status, $details = '')
{
    $stmt = $link->prepare("INSERT INTO payroll_logs (period_id, operation, status, details, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isss", $periodId, $operation, $status, $details);
    return $stmt->execute();
}

// update currency splits:
function updateCurrencySplit($link, $zwl_percentage, $usd_percentage, $period_id)
{
    try {
        // Validate inputs early
        if (
            !is_numeric($zwl_percentage) || !is_numeric($usd_percentage) ||
            abs(($zwl_percentage + $usd_percentage) - 100) > 0.0001
        ) {
            throw new Exception('Invalid split amount percentages');
        }

        // Check if center_id exists in session
        if (!isset($_SESSION['center_id'])) {
            throw new Exception('Invalid session');
        }

        $center_id = $_SESSION['center_id'];
        $updated_at = date('Y-m-d H:i:s');

        // Begin transaction for data consistency
        if (!$link->begin_transaction()) {
            throw new Exception('Failed to begin transaction');
        }

        // Update master file if current period
        $current_period = getCurrentAccountPeriod($link)['period_id'] ?? null;
        if ($period_id == $current_period) {
            $stmt = $link->prepare("UPDATE employees SET zwl_percentage = ?, usd_percentage = ? WHERE center_id = ?");
            if (!$stmt) {
                throw new Exception('Failed to prepare update statement: ' . $link->error);
            }
            $stmt->bind_param("ddi", $zwl_percentage, $usd_percentage, $center_id);
            $stmt->execute();
        }
        // save or update currency splits
        $sql = "INSERT INTO currency_splits (period_id, center_id, zwl_percentage, usd_percentage, updated_at) VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            zwl_percentage = VALUES(zwl_percentage),
            usd_percentage = VALUES(usd_percentage),
            updated_at = VALUES(updated_at)";

        $stmt = $link->prepare($sql);
        if (!$stmt) {
            throw new Exception('Failed to prepare INSERT statement: ' . $link->error);
        }
        $stmt->bind_param("iidds", $period_id, $center_id, $zwl_percentage, $usd_percentage, $updated_at);
        $stmt->execute();

        // Commit the transaction
        if (!$link->commit()) {
            throw new Exception('Failed to commit transaction');
        }

    } catch (Exception $e) {
        // Rollback transaction in case of error
        $link->rollback();
        logPayrollOperation($link, $period_id, 'ERROR', 'SPLIT_UPDATE', $e->getMessage());
        throw $e;
    } finally {
        // Ensure the prepared statement is closed
        if (isset($stmt)) {
            $stmt->close();
        }
    }
}
// : convert to zwg
function zwlToZWG(string $str): string
{
    return str_replace("ZWL", "ZWG", $str);
}

// NEC TRANSACTION FUNCTIONS START HERE
function saveNECContributions($link, $payslip_id, $employee_id, $basic_salary, $currency, $exchange_rate)
{
    try {
        // Fetch grades and associated employees in a single query
        $stmt = $link->prepare("
        SELECT g.*, tc.code_number, tc.code_id, e.employee_id
        FROM nec_grades g
        LEFT JOIN nec_grades_employees ge ON g.grade_id = ge.grade_id
        LEFT JOIN employees e ON ge.employee_id = e.employee_id
        LEFT JOIN transaction_codes tc ON g.t_code_id = tc.code_id
        WHERE (g.is_automatic = 1 or g.is_automatic = '1') AND e.employee_id = ? LIMIT 1");
        $stmt->bind_param("i", $employee_id);
        $stmt->execute();
        $grade = $stmt->get_result()->fetch_assoc();

        if ($grade) {
            // : check minimum threshold
            $min_threshold = calculateMinNECThreshold($grade, $currency, $exchange_rate);
            if ($basic_salary >= $min_threshold) {
                $employee_amount = calculateContribution($grade, $basic_salary, $currency, $exchange_rate);
                $employer_amount = calculateContribution($grade, $basic_salary, $currency, $exchange_rate, false);
                $code_id = $grade['code_id'];
                $effect = '-';
                $hours = null;
                savePayslipTransactions($link, $payslip_id, $code_id, $effect, $hours, $currency, $employee_amount, $employer_amount);
            }
        }

    } catch (Exception $e) {
        // Handle errors and exceptions
        error_log("Error saving NEC contributions: " . $e->getMessage());
        return false;
    }

    return true;
}

function calculateContribution($grade, $basic_salary, $currency, $exchange_rate, $isEmployee = true)
{
    if ($grade['contribution'] == 'Percentage') {
        $percentage = $isEmployee ? $grade['employee_contr_percentage'] : $grade['employer_contr_percentage'];
        return $basic_salary * convertToDecimal($percentage); // converts percentage to decimal
    } else {
        $amount = $isEmployee ? $grade['employee_contr_amount'] : $grade['employer_contr_amount'];
        if ($currency == 'ZWL') {
            return $amount * $exchange_rate;
        }
        return $amount;
    }
}

function convertToDecimal($percentage): float
{
    $value = str_replace('%', '', (string) $percentage);
    $value = (float) $value;
    return $value > 0 ? $value / 100 : $value;
}


function refreshNECTransactions($link, $payslip_id, $employee_id, $basic_salary, $currency, $exchange_rate)
{
    $link->begin_transaction();
    try {
        // Delete old NEC transactions
        deleteOldNECTransactions($link, $payslip_id);
        // Fetch new NEC transactions
        $newTransactions = fetchNewNECTransactions($link, $payslip_id, $employee_id, $basic_salary, $currency, $exchange_rate);
        // Save the merged transactions
        saveRefreshedNECTransactions($link, $newTransactions);
        $link->commit();
    } catch (Exception $e) {
        $link->rollback();
        throw $e;
    }
}

function deleteOldNECTransactions($link, $payslip_id)
{
    $stmt = $link->prepare("
        DELETE FROM payslip_transactions
        WHERE payslip_id = ? AND code_id = (
            SELECT code_id FROM transaction_codes WHERE code_number = ?
        );
    ");
    $code = NEC_CODE;
    $stmt->bind_param("is", $payslip_id, $code);
    $stmt->execute();
}

function fetchNewNECTransactions($link, $payslip_id, $employee_id, $basic_salary, $currency, $exchange_rate)
{
    // Fetch grades and associated employees in a single query
    $stmt = $link->prepare("
        SELECT g.*, tc.code_number, tc.code_id, e.employee_id
        FROM nec_grades g
        LEFT JOIN nec_grades_employees ge ON g.grade_id = ge.grade_id
        LEFT JOIN employees e ON ge.employee_id = e.employee_id
        LEFT JOIN transaction_codes tc ON g.t_code_id = tc.code_id
        WHERE (g.is_automatic = 1 or g.is_automatic = '1') AND e.employee_id = ? LIMIT 1
    ");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $grade = $stmt->get_result()->fetch_assoc();

    $newTransactions = [];

    if ($grade) {
        // : check minimum threshold
        $min_threshold = calculateMinNECThreshold($grade, $currency, $exchange_rate);
        if ($basic_salary >= $min_threshold) {
            $employeeAmount = calculateContribution($grade, $basic_salary, $currency, $exchange_rate);
            $employerAmount = calculateContribution($grade, $basic_salary, $currency, $exchange_rate, false);
            $newTransactions[] = [
                'payslip_id' => $payslip_id,
                'code_id' => $grade['code_id'],
                'transaction_effect' => '-',
                'transaction_currency' => $currency,
                'hours_worked' => null,
                'employee_amount' => $employeeAmount,
                'employer_amount' => $employerAmount,
            ];
        }
    }

    return $newTransactions;
}


function saveRefreshedNECTransactions($link, $transactions)
{

    $stmt = $link->prepare("
        INSERT INTO payslip_transactions (
            payslip_id, code_id, transaction_effect, transaction_currency, hours_worked, employee_amount, employer_amount
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($transactions as $transaction) {
        $stmt->bind_param(
            "iissddd",
            $transaction['payslip_id'],
            $transaction['code_id'],
            $transaction['transaction_effect'],
            $transaction['transaction_currency'],
            $transaction['hours_worked'],
            $transaction['employee_amount'],
            $transaction['employer_amount']
        );
        $stmt->execute();
    }
}

function calculateMinNECThreshold($grade, $currency, $exchange_rate)
{
    if ($currency == 'ZWL') {
        if ($grade['min_threshold'] > 0) {
            return $grade['min_threshold'] * $exchange_rate;
        } else {
            return 0;
        }
    } else {
        if ($grade['min_threshold'] > 0) {
            return $grade['min_threshold'];
        } else {
            return 0;
        }
    }
}
// NEC TRANSACTION END HERE

// CUSTOM TRANSACTION FUNCTIONS START HERE
function intializeBasicSalaryFromCustomTransaction($period_id, $exchange_rate)
{
    global $link;
    try {
        // Fetch custom transactions with improved query
        $sql = "SELECT ct.*,
                tc.*,
                e.employee_id,
                e.day_working_hours,
                e.emp_system_id,
                e.basic_salary,
                e.basic_salary_usd
                FROM custom_transactions_tbl ct
                JOIN custom_transactions_employees_tbl cte ON ct.custom_id = cte.custom_id
                JOIN custom_transactions_tag_tbl ctt ON ct.custom_id = ctt.custom_id
                JOIN employees e ON cte.employee_id = e.employee_id
                JOIN transaction_codes tc ON ctt.code_id = tc.code_id
                WHERE ct.period_id = ? AND tc.code_number = ?";

        $stmt = $link->prepare($sql);
        if (!$stmt) {
            throw new Exception("Failed to prepare custom transaction query: " . $link->error);
        }
        $basic_salary_code = BASIC_SALARY_CODE;
        $stmt->bind_param("is", $period_id, $basic_salary_code);
        $stmt->execute();
        $result = $stmt->get_result();
        $basic_transactions = $result->fetch_all(MYSQLI_ASSOC);
        mysqli_free_result($result);
        $stmt->close();
        // 
        if (empty($basic_transactions)) {
            return false;
        }
        foreach ($basic_transactions as $bt) {
            // Calculate the proportion of time worked
            $work_ratio = $bt['worked_hours'] / $bt['base_hours'];
            $base_amount = $bt['base_amount'] ?: ($bt['basic_salary_usd'] ?: ($bt['basic_salary'] / $exchange_rate));
            $employee_amount_usd = round($work_ratio * $base_amount, 2);
            $employee_amount_zwl = round($employee_amount_usd * $exchange_rate, 2);
            // Update the employee
            $stmt = $link->prepare("UPDATE employees SET basic_salary = ?, basic_salary_usd = ?, temp_worked_hours = ? WHERE employee_id = ?");
            $stmt->bind_param("dddi", $employee_amount_zwl, $employee_amount_usd, $bt['worked_hours'], $bt['employee_id']);
            $stmt->execute();
            $stmt->close();
        }
        return true;
    } catch (Exception $e) {
        // Log the error
        logPayrollOperation($link, $period_id, 'BASIC SALARY FROM CUSTOM TRANSACTION', $e->getMessage());
        return false;
    }
}

function addCustomTransaction($period_id, $employee_id, $payslip_id, $basic_salary, $currency, $exchange_rate)
{
    global $link;
    // Input validation
    if (!$period_id || !$employee_id || !$payslip_id || !$basic_salary) {
        error_log("Invalid input for custom transaction: Missing required parameters");
        return false;
    }
    try {
        // Fetch custom transactions with improved query
        $sql = "SELECT ct.*,
                tc.*,
                e.employee_id,
                e.day_working_hours,
                e.emp_system_id
                FROM custom_transactions_tbl ct
                JOIN custom_transactions_employees_tbl cte ON ct.custom_id = cte.custom_id
                JOIN custom_transactions_tag_tbl ctt ON ct.custom_id = ctt.custom_id
                JOIN employees e ON cte.employee_id = e.employee_id
                JOIN transaction_codes tc ON ctt.code_id = tc.code_id
                WHERE e.employee_id = ? AND ct.period_id = ?";

        $stmt = $link->prepare($sql);
        if (!$stmt) {
            throw new Exception("Failed to prepare custom transaction query: " . $link->error);
        }
        $stmt->bind_param("ii", $employee_id, $period_id);
        $stmt->execute();
        $custom_transactions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // No custom transactions found
        if (empty($custom_transactions)) {
            return true; // Not an error, just no custom transactions
        }
        $link->begin_transaction();

        // remove basic salary from custom transactions
        $custom_transactions = array_filter($custom_transactions, function ($ct) {
            return $ct['code_number'] != BASIC_SALARY_CODE;
        });
        foreach ($custom_transactions as $ct) {
            // Validate transaction code
            if (!isset($ct['code_id'])) {
                error_log("Invalid transaction code for employee $employee_id in period $period_id");
                continue;
            }
            // Shift allowance is not capped at 176 hours hence thats the base hours: revise here
            if (strtolower($ct['code_name']) != 'shift allowance') {
                if ($ct['worked_hours'] > $ct['base_hours']) {
                    $ct['worked_hours'] = $ct['base_hours'];
                }
            }
            // Calculate the proportion of time worked
            $work_ratio = $ct['worked_hours'] / $ct['base_hours'];
            // Determine base amount based on use_basic flag
            if ($ct['use_basic'] == '1') {
                // Use basic salary
                $base_amount = $basic_salary;
            } else {
                $base_amount = $ct['base_amount'];
                if ($currency == 'ZWL') {
                    $base_amount = $base_amount * $exchange_rate;
                }
            }
            // Calculate final amount based on work ratio
            $employee_amount = round($work_ratio * $base_amount, 2);
            // Determine transaction effect (default to positive)
            $transaction_effect = $ct['transaction_effect'] ?? '+';
            // Save payslip transaction
            $save_result = savePayslipTransactions(
                $link,
                $payslip_id,
                $ct['code_id'],
                $transaction_effect,
                $ct['worked_hours'],
                $currency,
                $employee_amount
            );
            // Check if transaction save was successful
            if (!$save_result) {
                throw new Exception("Failed to save payslip transaction for employee $employee_id");
            }
        }
        // Commit the transaction
        $link->commit();
        return true;
    } catch (Exception $e) {
        // Rollback the transaction in case of any error
        if ($link->errno) {
            $link->rollback();
        }
        // Log the error
        logPayrollOperation($link, $period_id, 'ADD CUSTOM TRANSACTION', $e->getMessage());
        return false;
    }
}

function getEmployeeLeavePeriodDays($employee_id, $period_id)
{
    global $link;

    // Input validation
    if (!$employee_id || !$period_id) {
        return 0;
    }

    try {
        // Fetch current period details with error handling
        $sql = "SELECT period_start, period_end FROM payroll_accounting_periods WHERE period_id = ?";
        $stmt = $link->prepare($sql);

        if (!$stmt) {
            throw new Exception("Failed to prepare period query: " . $link->error);
        }

        $stmt->bind_param("i", $period_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("No period found with ID: $period_id");
        }

        $period = $result->fetch_assoc();
        $stmt->close();

        $period_start = $period['period_start'];
        $period_end = $period['period_end'];

        // Improved leave application query with status check
        $sql = "SELECT date_from, date_to 
                FROM leave_applications 
                WHERE employee_id = ? 
                AND (
                    (date_from BETWEEN ? AND ?) OR 
                    (date_to BETWEEN ? AND ?) OR 
                    (date_from <= ? AND date_to >= ?)
                )";
        $stmt = $link->prepare($sql);
        if (!$stmt) {
            throw new Exception("Failed to prepare leave application query: " . $link->error);
        }
        $stmt->bind_param(
            "issssss",
            $employee_id,
            $period_start,
            $period_end,
            $period_start,
            $period_end,
            $period_start,
            $period_end
        );
        $stmt->execute();
        $result = $stmt->get_result();
        $emp_leave_applications = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        // More robust day calculation
        $days_taken = 0;
        foreach ($emp_leave_applications as $leave) {
            $leave_start = max($leave['date_from'], $period_start);
            $leave_end = min($leave['date_to'], $period_end);
            $days_taken += net_leave_days($leave_start, $leave_end);
        }
        return round($days_taken, 2);
    } catch (Exception $e) {
        // Log the error
        logPayrollOperation($link, $period_id, 'GET EMPLOYEE LEAVE DAYS', $e->getMessage());
        return 0;
    }
}

function refreshCustomTransactions($link, $payslip_id, $employee_id, $base_amount, $currency, $exchange_rate, $period_id)
{
    $link->begin_transaction();
    try {
        // Delete old custom transactions
        deleteOldCustomTransactions($link, $payslip_id);

        // Fetch and save new custom transactions
        $newTransactions = fetchNewCustomTransactions($link, $payslip_id, $employee_id, $base_amount, $currency, $exchange_rate, $period_id);
        if (!empty($newTransactions)) {
            saveRefreshedCustomTransactions($link, $newTransactions);
        }

        $link->commit();
        return true;
    } catch (Exception $e) {
        $link->rollback();
        logPayrollOperation($link, $period_id, 'REFRESH CUSTOM TRANSACTION', $e->getMessage());
        return false;
    }
}

function deleteOldCustomTransactions($link, $payslip_id)
{
    $stmt = $link->prepare("
        DELETE FROM payslip_transactions 
        WHERE payslip_id = ? AND code_id IN (
            SELECT DISTINCT ctt.code_id 
            FROM custom_transactions_tag_tbl ctt
            JOIN custom_transactions_tbl ct ON ctt.custom_id = ct.custom_id
        )
    ");
    $stmt->bind_param("i", $payslip_id);
    $stmt->execute();
}

function fetchNewCustomTransactions($link, $payslip_id, $employee_id, $base_amount, $currency, $exchange_rate, $period_id)
{
    // Fetch custom transactions
    $stmt = $link->prepare("
        SELECT ct.*,
               tc.*,
               e.employee_id,
               e.day_working_hours,
               e.emp_system_id
        FROM custom_transactions_tbl ct
        JOIN custom_transactions_employees_tbl cte ON ct.custom_id = cte.custom_id
        JOIN custom_transactions_tag_tbl ctt ON ct.custom_id = ctt.custom_id
        JOIN employees e ON cte.employee_id = e.employee_id
        JOIN transaction_codes tc ON ctt.code_id = tc.code_id
        WHERE e.employee_id = ? AND ct.period_id = ?
    ");
    $stmt->bind_param("ii", $employee_id, $period_id);
    $stmt->execute();
    $custom_transactions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $newTransactions = [];
    // remove basic salary from custom transactions
    $custom_transactions = array_filter($custom_transactions, function ($ct) {
        return $ct['code_number'] != BASIC_SALARY_CODE;
    });
    // 
    foreach ($custom_transactions as $ct) {
        // Shift allowance is not capped at 176 hours hence thats the base hours: revise here
        if (strtolower($ct['code_name']) != 'shift allowance') {
            if ($ct['worked_hours'] > $ct['base_hours']) {
                $ct['worked_hours'] = $ct['base_hours'];
            }
        }
        // Calculate the proportion of time worked
        $work_ratio = $ct['worked_hours'] / $ct['base_hours'];
        // Determine transaction base amount based on use_basic flag
        if ($ct['use_basic'] == '1') {
            $transaction_base_amount = $base_amount;
        } else {
            $transaction_base_amount = $ct['base_amount'];
            if ($currency == 'ZWL') {
                $transaction_base_amount *= $exchange_rate;
            }
        }
        // Calculate final amount
        $employee_amount = round($work_ratio * $transaction_base_amount, 2);
        if ($employee_amount > 0) {
            $newTransactions[] = [
                'payslip_id' => $payslip_id,
                'code_id' => $ct['code_id'],
                'transaction_effect' => $ct['transaction_effect'] ?? '+',
                'transaction_currency' => $currency,
                'hours_worked' => $ct['worked_hours'],
                'employee_amount' => $employee_amount,
                'employer_amount' => null
            ];
        }
    }

    return $newTransactions;
}

function saveRefreshedCustomTransactions($link, $transactions)
{
    $stmt = $link->prepare("
        INSERT INTO payslip_transactions (
            payslip_id, code_id, transaction_effect, 
            transaction_currency, hours_worked, 
            employee_amount, employer_amount
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    foreach ($transactions as $transaction) {
        $stmt->bind_param(
            "iissddd",
            $transaction['payslip_id'],
            $transaction['code_id'],
            $transaction['transaction_effect'],
            $transaction['transaction_currency'],
            $transaction['hours_worked'],
            $transaction['employee_amount'],
            $transaction['employer_amount']
        );
        $stmt->execute();
    }
}


function getActiveEmployees($link, $center_id)
{
    $sql = "SELECT e.employee_id, e.firstname, e.surname, e.emp_system_id 
            FROM employees e 
            WHERE e.is_ex = 0 
            AND e.emp_role = 'EMPLOYEE' 
            AND e.center_id = ?
            ORDER BY e.firstname, e.surname";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $center_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $employees = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $employees;
}

function getTransactionCodes($link)
{
    $sql = "SELECT * FROM transaction_codes ORDER BY code_number";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $codes = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $codes;
}

function getCustomTransactions($link, $period_id, $center_id)
{
    if (!$period_id || !$center_id)
        return [];

    $sql = "SELECT ct.*, 
            COUNT(DISTINCT cte.employee_id) as employee_count,
            COUNT(DISTINCT ctt.code_id) as transaction_count
            FROM custom_transactions_tbl ct
            LEFT JOIN custom_transactions_employees_tbl cte ON ct.custom_id = cte.custom_id
            LEFT JOIN custom_transactions_tag_tbl ctt ON ct.custom_id = ctt.custom_id
            WHERE ct.period_id = ? AND ct.center_id = ?
            GROUP BY ct.custom_id
            ORDER BY ct.custom_id DESC";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $period_id, $center_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $transactions = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $transactions;
}

// CUSTOM FUNCTIONS END HERE

// PAYROLL PERIODS SWITCHING MECHANICS
// Get default payroll
function getDefaultPayroll($link)
{
    $sql = "SELECT * FROM payroll ORDER BY payroll_id DESC LIMIT 1";
    $result = mysqli_query($link, $sql);
    $payroll = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    return $payroll;
}

// Get payroll periods
function getPayrollPeriods($link, $payroll_id)
{
    $sql = "SELECT * FROM payroll_accounting_periods AS pd 
            INNER JOIN payroll AS roll ON pd.payroll_id = roll.payroll_id 
            WHERE pd.payroll_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $payroll_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $periods;
}

// Get payslips for period
function getPayslips($link, $period_id, $center_id)
{
    $center_condition = $center_id == 0 ? "" : "AND emp.center_id = $center_id";

    $sql = "SELECT * FROM payslips AS slip 
            INNER JOIN employees AS emp ON slip.employee_id = emp.employee_id 
            INNER JOIN departments AS dept ON emp.department_id = dept.dept_id 
            INNER JOIN work_position AS pos ON emp.position_id = pos.position_id 
            INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = slip.period_id 
            INNER JOIN payroll AS roll ON roll.payroll_id = pd.payroll_id 
            INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id 
            WHERE slip.period_id = ? $center_condition";

    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $period_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $payslips = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $payslips;
}

function getAllPayrolls($link)
{
    $sql = "SELECT * FROM payroll ORDER BY payroll_id";
    $result = mysqli_query($link, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
