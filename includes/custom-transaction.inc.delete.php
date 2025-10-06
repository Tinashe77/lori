<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {
        $link->begin_transaction();
        $custom_id = intval($_POST['custom_id']);

        // Delete employee assignments
        $sql = "DELETE FROM custom_transactions_employees_tbl WHERE custom_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $custom_id);
        $stmt->execute();

        // Delete transaction code assignments
        $sql = "DELETE FROM custom_transactions_tag_tbl WHERE custom_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $custom_id);
        $stmt->execute();

        // Delete custom transaction
        $sql = "DELETE FROM custom_transactions_tbl WHERE custom_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $custom_id);
        $stmt->execute();

        $link->commit();
        echo json_encode(['success' => true, 'message' => 'Custom transaction deleted successfully']);
    } catch (Exception $e) {
        $link->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}