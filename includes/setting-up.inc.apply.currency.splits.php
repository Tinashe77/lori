<?php
session_start();
require_once '../layouts/config.php';
include 'functions.inc.php';
include 'validate.inc.php';
// : UPDATE  splits
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {

        // Validate inputs
        $zwl_percentage = floatval($_POST['zwl_percentage']);
        $usd_percentage = floatval($_POST['usd_percentage']);
        // : valiadte center period
        if (!isset($_SESSION['center_id'])) {
            throw new Exception('Invalid session');
        }

        $center_id = $_SESSION['center_id'];
        $period_id = base64_decode($_POST['period_id']);
        $updated_at = date('Y-m-d H:i:s');

        if (
            !is_numeric($zwl_percentage) || !is_numeric($usd_percentage) ||
            abs(($zwl_percentage + $usd_percentage) - 100) > 0.0001
        ) {
            throw new Exception('Invalid split amount percentages');
        }


        $current_period = getCurrentAccountPeriod($link)['period_id'] ?? null;

        // Begin transaction for data consistency
        if (!$link->begin_transaction()) {
            throw new Exception('Failed to begin transaction');
        }

        // If current period, update the master file in the employees table
        if ($period_id == $current_period) {
            $stmt = $link->prepare("UPDATE employees SET zwl_percentage = ?, usd_percentage = ? WHERE center_id = ?");
            if (!$stmt) {
                throw new Exception('Failed to prepare statement: ' . $link->error);
            }
            $stmt->bind_param("ddi", $zwl_percentage, $usd_percentage, $center_id);
            $stmt->execute();
            $stmt->close();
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
        $stmt->close();

        // Commit the transaction
        if (!$link->commit()) {
            throw new Exception('Failed to commit transaction');
        }

        // Handle success response
        handleSuccessResponse('Split rate updated successfully');

    } catch (Exception $e) {
        // Rollback the transaction in case of an error
        $link->rollback();
        logPayrollOperation($link, $period_id, 'ERROR', 'SPLIT_UPDATE', $e->getMessage());
        handleErrorResponse($e->getMessage());
    } finally {
        // Ensure the prepared statement is closed
        if (isset($stmt)) {
            $stmt->close();
        }
    }
}

// get splits
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_SESSION["lori-loggedin"])) {
    $period_id = base64_decode($_GET['period_id']);
    $center_id = $_SESSION['center_id'];
    $sql = "SELECT * FROM currency_splits WHERE period_id = ? AND center_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $period_id, $center_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_assoc();
    handleSuccessResponse($row);
}
