<?php
require_once 'layouts/config.php';
include 'validate.inc.php';
// : GET
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM costcenters ORDER BY center_id DESC;";
    $result = mysqli_query($link, $sql);
    $costcenters = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
}
