<?php
require_once '../layouts/config.php';
require_once 'simple-csrf.inc.php';
include 'validate.inc.php';
include 'functions.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // : data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate CSRF token
    if (!isset($data['csrf_token']) || !validateCSRFToken($data['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Invalid security token. Please refresh the page and try again.'], JSON_PRETTY_PRINT);
        exit();
    }
    
    $center_id = (int)base64_decode($data['center_id']);
    $email = trim($data['email']);
    $password = trim($data['password']);

    if (!empty($email) && !empty($password)) {
        if (!Input::email($email)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid email address'], JSON_PRETTY_PRINT);
            exit();
        } else {
            // Check cost center using prepared statements
            if ($center_id == 0) {
                $sql = "SELECT * FROM employees WHERE emp_email = ? AND center_id IS NULL AND emp_role = 'ADMIN'";
                $stmt = mysqli_prepare($link, $sql);
                mysqli_stmt_bind_param($stmt, "s", $email);
            } else {
                $sql = "SELECT * FROM employees WHERE emp_email = ? AND center_id = ? AND is_ex = 0";
                $stmt = mysqli_prepare($link, $sql);
                mysqli_stmt_bind_param($stmt, "si", $email, $center_id);
            }
            
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if (!$user) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Account not found or invalid cost center!'], JSON_PRETTY_PRINT);
                exit();
            } elseif ($user['is_active'] == 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Account is not activated'], JSON_PRETTY_PRINT);
                exit();
            } else {
                // : get set
                $sql = "SELECT employee_id, emp_email, emp_role, password FROM employees WHERE emp_email = ?";
                if ($stmt = mysqli_prepare($link, $sql)) {
                    mysqli_stmt_bind_param($stmt, "s", $param_email);
                    $param_email = $email;

                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_store_result($stmt);

                        if (mysqli_stmt_num_rows($stmt) == 1) {
                            // Bind result variables
                            mysqli_stmt_bind_result($stmt, $employee_id, $emp_email, $emp_role, $password);

                            if (mysqli_stmt_fetch($stmt)) {
                                // :
                                if ($emp_role == 'ADMIN') {
                                    if (password_verify($data['password'], $password)) {
                                        // : update ip address, last_logged in time
                                        $last_login_ip = getIPAddress();
                                        $last_login_time = date("Y-m-d H:i:s");

                                        $update_sql = "UPDATE employees SET last_login_ip = ?, last_login_time = ? WHERE employee_id = ?";
                                        $update_stmt = mysqli_prepare($link, $update_sql);
                                        mysqli_stmt_bind_param($update_stmt, "ssi", $last_login_ip, $last_login_time, $employee_id);
                                        $update_utils = mysqli_stmt_execute($update_stmt);
                                        mysqli_stmt_close($update_stmt);

                                        if ($update_utils) {
                                            // Store data in session variables
                                            $_SESSION["lori-loggedin"] = true;
                                            $_SESSION["employee_id"] = $employee_id;
                                            $_SESSION['lori-role'] = $emp_role;
                                            $_SESSION['center_id'] = $center_id;

                                            // login success
                                            http_response_code(400);
                                            echo json_encode(['success' => true, 'message' => 'Authentication successful, now taking you there !'], JSON_PRETTY_PRINT);
                                            exit();
                                        } else {
                                            http_response_code(400);
                                            echo json_encode(['success' => false, 'message' => 'An error has occurred, please try again later'], JSON_PRETTY_PRINT);
                                            exit();
                                        }
                                    } else {
                                        http_response_code(400);
                                        echo json_encode(['success' => false, 'message' => 'Invalid password or username'], JSON_PRETTY_PRINT);
                                        exit();
                                    }
                                } else {
                                    http_response_code(400);
                                    echo json_encode(['success' => false, 'message' => 'Account restricted for now, please check back sometime'], JSON_PRETTY_PRINT);
                                    exit();
                                }
                            }
                        } else {
                            http_response_code(400);
                            echo json_encode(['success' => false, 'message' => 'Account not found!'], JSON_PRETTY_PRINT);
                            exit();
                        }
                    } else {
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'A critical error has occurred, please try again later'], JSON_PRETTY_PRINT);
                        exit();
                    }

                    mysqli_stmt_close($stmt);
                }
            }
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.'], JSON_PRETTY_PRINT);
        exit();
    }
}
