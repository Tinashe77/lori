<?php
session_start();
require_once '../layouts/config.php';
include 'functions.inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $band_id = $_POST['band_id'];
    $min_capacity = $_POST['min_capacity'];
    $max_capacity = $_POST['max_capacity'];
    $usd_amount = $_POST['usd_amount'];

    if ($min_capacity > $max_capacity) {
        handleErrorResponse("Min capacity cannot be greater than max capacity");
        exit();
    }
    // : Update  details
    $updateQuery = "UPDATE vehicle_benefits_bands SET min_capacity = ?, max_capacity = ?, usd_amount = ? WHERE band_id = ?";
    $stmt = $link->prepare($updateQuery);
    $stmt->bind_param("sssi", $min_capacity, $max_capacity, $usd_amount, $band_id);
    if ($stmt->execute()) {
        handleSuccessResponse('Vehicle Benefit Band updated successfully');
        exit();
    } else {
        handleErrorResponse('Error occurred while updating the band');
        exit();
    }
}
