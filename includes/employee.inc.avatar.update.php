<?php
session_start();
require_once '../layouts/config.php';
include 'validate.inc.php';
include 'functions.inc.php';
include 'employee.info.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION["lori-loggedin"])) {
    // image proccessing
    $profile_pic = $_FILES["fileImage"]["name"];
    $pics_extension = pathinfo($profile_pic, PATHINFO_EXTENSION);
    $pic_file = $_FILES['fileImage']['tmp_name'];
    $pic_size = $_FILES["fileImage"]['size'];
    //  changing filename
    $temp = explode(".", $_FILES["fileImage"]["name"]);
    $newPicName = round(microtime(true)) . '.' . end($temp);
    $pic_destination = "../assets/images/users/" . $newPicName;
    if (!in_array($pics_extension, ['png', 'jpg', 'jpeg', 'svg', 'JPG', 'PNG'])) {
        //  wrong extension
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid picture format, choose jpg or png file format'], JSON_PRETTY_PRINT);
        exit();
    } elseif ($pic_size > 131072) { // restricted to 128kb 1mb = 1048576 128kb = 1mb /8
        //: picture size
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Picture too large, please select picture less than 128kb!'], JSON_PRETTY_PRINT);
        exit();
    } elseif (move_uploaded_file($pic_file, $pic_destination)) {
        // delete the current profile picture if existed
        if (file_exists("../assets/images/users/" . $my_info['avatar'])) {
            unlink("../assets/images/users/" . $my_info['avatar']);
        }
        $sql = "UPDATE employees SET avatar = '$newPicName' WHERE employee_id = {$_SESSION['employee_id']};";
        if (mysqli_query($link, $sql)) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Profile picture successfully updated'], JSON_PRETTY_PRINT);
            exit();
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Failed to update the profile  picture'], JSON_PRETTY_PRINT);
            exit();
        }
    } else {
        // : failed to upload
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Error occured while uploading the picture'], JSON_PRETTY_PRINT);
        exit();
    }
}
