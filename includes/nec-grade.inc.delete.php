<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    try {
        $link->begin_transaction();
        $grade_id = intval($_POST['grade_id']);

        // Delete employee assignments
        $sql = "DELETE FROM nec_grades_employees WHERE grade_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $grade_id);
        $stmt->execute();

        // Delete grade
        $sql = "DELETE FROM nec_grades WHERE grade_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $grade_id);
        $stmt->execute();

        $link->commit();
        echo json_encode(['success' => true, 'message' => 'Grade deleted successfully']);
    } catch (Exception $e) {
        $link->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}