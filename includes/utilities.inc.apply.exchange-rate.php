<?php
session_start();
require_once '../layouts/config.php';
include 'functions.inc.php';
include 'validate.inc.php';
// : UPDATE exchange rate
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $exchange_amount = $_POST['exchange_rate'];
    $center_id = $_SESSION['center_id'];
    $period_id = base64_decode($_POST['period_id']);
    $updated_at = date('Y-m-d H:i:s');
    // : check if exists exchange rates period_id and center_id then update 
    $sql = "SELECT * FROM exchange_rates WHERE period_id = ? AND center_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $center_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    if ($result->num_rows > 0) {
        $sql = "UPDATE exchange_rates SET exchange_amount = ?, updated_at = ? WHERE period_id = ? AND center_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("dsii", $exchange_amount, $updated_at, $period_id, $center_id);
        $stmt->execute();
        $stmt->close();
    } else {
        $sql = "INSERT INTO exchange_rates (period_id, center_id, exchange_amount, updated_at) VALUES (?, ?, ?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("iids", $period_id, $center_id, $exchange_amount, $updated_at);
        $stmt->execute();
        $stmt->close();
    }
    // : 
    if (!(mysqli_error($link))) {
        handleSuccessResponse('Exchange rate successfully applied, new exchange rate:' . $exchange_amount);
    } else {
        // Error saving task
        handleErrorResponse('Error  encountered while updating the exchange rate');
    }
}
// get exchange rate
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_SESSION["lori-loggedin"])) {
    $period_id = base64_decode($_GET['period_id']);
    $center_id = $_SESSION['center_id'];
    $sql = "SELECT * FROM exchange_rates WHERE period_id = ? AND center_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $center_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_assoc();
    handleSuccessResponse($row);
}
