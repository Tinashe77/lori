<?php
session_start();
require_once '../layouts/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_SESSION["lori-loggedin"])) {
    $payroll_id = base64_decode($_GET['payroll_id']);

    if (isset($_GET['payroll_id']) && !empty($payroll_id)) {
        // : fetch distinct quarters
        $sql = "SELECT DISTINCT QUARTER(period_start) AS quarter, YEAR(period_start) AS year FROM payroll_accounting_periods WHERE payroll_id = $payroll_id ORDER BY year, quarter";
        $result = $link->query($sql);
        $quarterOptions = "";
        // :
        while ($row = $result->fetch_assoc()) {
            $quarter = $row['quarter'];
            $year = $row['year'];
            $start_month = ($quarter - 1) * 3 + 1; // : calculate the start month of the quarter
            $start_date = date('Y-m-d', strtotime("$year-$start_month-01"));
            $end_date = date('Y-m-t', strtotime("$start_date + 2 months"));
            // : quarter option text
            $quarter_text = date('F', strtotime($start_date)) . " - " . date('F', strtotime($end_date));
            // : quarter option value
            $option_value = $start_date . "_" . $end_date;
            $quarterOptions .= "<option value=\"$option_value\">$quarter_text</option>";
        }
        echo $quarterOptions;
    }
}
