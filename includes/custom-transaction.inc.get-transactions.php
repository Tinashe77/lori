<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    $custom_id = intval($_POST['custom_id']);
    $sql = "SELECT tc.code_id, tc.code_number, tc.code_name
            FROM transaction_codes tc
            INNER JOIN custom_transactions_tag_tbl ctt ON tc.code_id = ctt.code_id
            WHERE ctt.custom_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $custom_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $transactions = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $transactions
    ]);
}