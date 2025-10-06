<?php
session_start();
require_once '../layouts/config.php';
include 'functions.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $id = $_POST['id'];
    $min_salary = $_POST['min_salary'];
    $max_salary = $_POST['max_salary'];
    $tax_rate = (float)($_POST['tax_rate']) / 100;
    $tax_amount = $_POST['tax_amount'];
    $tableName = $_POST['table_name'];

    if ($min_salary > $max_salary) {
        handleErrorResponse("Lower limit cannot be greater than upper limit");
        exit();
    }
    // : Update details
    $updateQuery = "UPDATE $tableName SET min_salary = ?, max_salary = ?, tax_rate = ?, tax_amount = ? WHERE id = ?";
    $stmt = $link->prepare($updateQuery);
    $stmt->bind_param("ssssi", $min_salary, $max_salary, $tax_rate, $tax_amount, $id);
    if ($stmt->execute()) {
        handleSuccessResponse('Tax Band updated successfully');
        exit();
    } else {
        handleErrorResponse('Error occurred while updating the tax band');
        exit();
    }
}
