<?php
session_start();
require '../vendor/autoload.php';
include '../layouts/config.php';
require_once '../classes/zimdef.php';
require_once '../classes/sl.php';
require_once '../classes/payslip_pdf.class.php';
include 'validate.inc.php';
include 'functions.inc.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use setasign\FpdiProtection\FpdiProtection;

// Set max execution time to handle large batches
set_time_limit(300);

// Check if the request is valid
if (!isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Process based on the action
$action = $_POST['action'];

if ($action === 'send_single') {
    // Send a single payslip
    if (!isset($_POST['payslip_id']) || !isset($_POST['employee_id']) || !isset($_POST['period_id']) || !isset($_POST['email'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        exit;
    }

    $payslip_id = $_POST['payslip_id'];
    $employee_id = $_POST['employee_id'];
    $period_id = $_POST['period_id'];
    $email = $_POST['email'];

    $result = sendPayslipEmail($link, $payslip_id, $employee_id, $period_id, $email);
    echo json_encode($result);
    exit;

} elseif ($action === 'send_batch') {
    // Send a batch of payslips
    if (!isset($_POST['batch']) || !isset($_POST['period_id'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        exit;
    }

    $batch = json_decode($_POST['batch'], true);
    $period_id = $_POST['period_id'];

    if (!is_array($batch)) {
        echo json_encode(['success' => false, 'message' => 'Invalid batch data']);
        exit;
    }

    $results = [];

    foreach ($batch as $item) {
        $result = sendPayslipEmail($link, $item['payslipId'], $item['employeeId'], $period_id, $item['email']);
        $results[] = [
            'payslip_id' => $item['payslipId'],
            'employee_id' => $item['employeeId'],
            'success' => $result['success'],
            'message' => $result['message']
        ];
    }

    echo json_encode(['success' => true, 'results' => $results]);
    exit;

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

/**
 * Function to send a payslip email
 * 
 * @param mysqli $link Database connection
 * @param int $payslip_id Payslip ID
 * @param int $employee_id Employee ID
 * @param int $period_id Period ID
 * @param string $email Email address
 * @return array Result of the operation
 */
function sendPayslipEmail($link, $payslip_id, $employee_id, $period_id, $email)
{
    // First, check if the employee has a valid email and national ID
    $employee = getEmployeeByPayslip($link, $payslip_id);

    if (!$employee) {
        logEmailStatus($link, $payslip_id, $employee_id, $period_id, '', '', 'failed', 'Employee not found');
        return ['success' => false, 'message' => 'Employee not found'];
    }

    if (empty($employee['emp_email']) || $employee['emp_email'] !== $email) {
        logEmailStatus(
            $link,
            $payslip_id,
            $employee_id,
            $period_id,
            $employee['firstname'] . ' ' . $employee['surname'],
            $email,
            'failed',
            'Invalid email address'
        );
        return ['success' => false, 'message' => 'Invalid email address'];
    }

    if (empty($employee['nat_id'])) {
        logEmailStatus(
            $link,
            $payslip_id,
            $employee_id,
            $period_id,
            $employee['firstname'] . ' ' . $employee['surname'],
            $email,
            'failed',
            'No national ID found for password'
        );
        return ['success' => false, 'message' => 'No national ID found for password'];
    }

    // Generate the encrypted PDF
    $pdfPath = generateEncryptedPayslipPDF($link, $payslip_id, $employee['nat_id']);

    if (!$pdfPath) {
        logEmailStatus(
            $link,
            $payslip_id,
            $employee_id,
            $period_id,
            $employee['firstname'] . ' ' . $employee['surname'],
            $email,
            'failed',
            'Failed to generate PDF'
        );
        return ['success' => false, 'message' => 'Failed to generate PDF'];
    }

    // Get the period information for email subject
    $period = getPeriodInfo($link, $period_id);
    $periodName = $period ? $period['month_name'] . ' ' . date('Y', strtotime($period['period_end'])) : 'Current';

    // Send the email with the PDF attachment
    try {
        $mail = new PHPMailer(true);

        // Server settings
        $mail->SMTPDebug = 0; // Set to 2 for debugging
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Use 'tls' or 'ssl' based on your server configuration
        $mail->Port = SMTP_PORT;

        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($email, $employee['firstname'] . ' ' . $employee['surname']);

        // Attachments
        $mail->addAttachment($pdfPath);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Payslip for ' . $periodName;
        $mail->Body = buildEmailBody($employee, $periodName, $employee['nat_id']);
        $mail->AltBody = strip_tags(str_replace('<br>', "\n", buildEmailBody($employee, $periodName, $employee['nat_id'])));

        $mail->send();

        // Clean up the temporary file
        @unlink($pdfPath);

        // Log success
        logEmailStatus(
            $link,
            $payslip_id,
            $employee_id,
            $period_id,
            $employee['firstname'] . ' ' . $employee['surname'],
            $email,
            'sent',
            '',
            $employee['nat_id']
        );

        return ['success' => true, 'message' => 'Payslip sent successfully to ' . $email];

    } catch (Exception $e) {
        // Clean up the temporary file
        @unlink($pdfPath);

        // Log failure
        logEmailStatus(
            $link,
            $payslip_id,
            $employee_id,
            $period_id,
            $employee['firstname'] . ' ' . $employee['surname'],
            $email,
            'failed',
            $mail->ErrorInfo,
            $employee['nat_id']
        );

        return ['success' => false, 'message' => 'Error sending email: ' . $mail->ErrorInfo];
    }
}

/**
 * Function to generate an encrypted PDF payslip
 * 
 * @param mysqli $link Database connection
 * @param int $payslip_id Payslip ID
 * @param string $password Password for PDF encryption (national ID)
 * @return string|bool Path to the generated PDF or false on failure
 */
function generateEncryptedPayslipPDF($link, $payslip_id, $password)
{
    try {
        // Get payslip details
        $payslip = getEmployeePayslipTransactions($link, $payslip_id);
        if (!$payslip) {
            return false;
        }

        $period_id = $payslip[0]['period_id'] ?? 0;
        $employee_id = $payslip[0]['employee_id'] ?? 0;
        $payroll_id = $payslip[0]['payroll_id'] ?? 0;

        // Default transactions
        $default_transactions = get_default_transactions_by_period($link, $period_id);
        $merged_payslip = array_merge($payslip, $default_transactions);
        $merged_payslip = removeMedicalAidCreditOnPayslip($merged_payslip);

        // Leave balances data
        $sql = "SELECT bl.balancebf, bl.days_taken, bl.balancecf, emp.leave_entitlement, emp.leave_acrrued_rate 
                FROM accounting_period_leave_balances AS bl 
                INNER JOIN employees AS emp ON bl.employee_id = emp.employee_id 
                INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = bl.period_id 
                WHERE bl.period_id = ? AND emp.employee_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ii", $period_id, $employee_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $leave_data = $result->fetch_assoc();

        // Period status
        $period_status = getPayrollPeriodStatus($link, $period_id);
        $pay_run_date = !empty($period_status['pay_run_date'])
            ? date('d/m/Y', strtotime($period_status['pay_run_date']))
            : date('d/m/Y', strtotime($period_status['period_run_date'])) . ' - UNCONFIRMED';

        // Initialize needed classes
        $zimdef = new Zimdef($link);
        $sl = new StandardLevy($link);

        // Exchange rate
        $exchangeData = periodExchangeRate($link, $period_id);
        $exchange_rate = $exchangeData['exchange_amount'] ?? 0;

        // Previous periods
        $previous_periods = previousPeriodsWithinPayrollFromCurrent($link, $period_id, $payroll_id);

        // Create a temporary file for the PDF
        $tempFile = tempnam(sys_get_temp_dir(), 'payslip_');

        // Buffer the PDF output
        ob_start();

        // Generate the PDF
        $pdf = new PDF($link, $merged_payslip, $leave_data, $zimdef, $sl, $pay_run_date, $exchange_rate, $previous_periods, $period_status);
        $pdf->AddPage();
        $pdf->HeaderData();

        // Save the PDF to the temporary file
        $pdf->Output('F', $tempFile);

        // Clean up the buffer
        ob_end_clean();

        // Now encrypt the PDF with the password
        $encryptedFile = $tempFile . '_encrypted.pdf';

        // Use qpdf for encryption (assumes qpdf is installed)
        if (function_exists('exec')) {
            $command = 'qpdf --encrypt "' . $password . '" "' . $password . '" 128 -- "' . $tempFile . '" "' . $encryptedFile . '"';
            exec($command, $output, $returnVar);

            if ($returnVar !== 0) {
                // If qpdf fails, try using FPDI for encryption
                encryptPdfWithFpdi($tempFile, $encryptedFile, $password);
            }
        } else {
            // If exec is not available, use FPDI
            encryptPdfWithFpdi($tempFile, $encryptedFile, $password);
        }

        // Clean up the original file
        @unlink($tempFile);

        // Check if encryption succeeded
        if (file_exists($encryptedFile)) {
            return $encryptedFile;
        } else {
            return false;
        }

    } catch (Exception $e) {
        error_log("Error generating PDF: " . $e->getMessage());
        return false;
    }
}

/**
 * Function to encrypt a PDF using FPDI Protection
 */
function encryptPdfWithFpdi($inputFile, $outputFile, $password)
{
    try {
        // Create instance of FpdiProtection
        $pdf = new FpdiProtection('L', 'mm', 'A4');

        // Set protection mode
        $pdf->SetProtection(
            ['print', 'copy'], // Permissions (allowed actions)
            $password,         // User password
            $password,         // Owner password
            3                  // Encryption mode (3 = 128-bit encryption)
        );

        // Get the number of pages from the source file
        $pageCount = $pdf->setSourceFile($inputFile);

        // Import and add each page
        for ($i = 1; $i <= $pageCount; $i++) {
            $template = $pdf->importPage($i);
            $pdf->AddPage();
            $pdf->useTemplate($template);
        }

        // Save the encrypted file
        $pdf->Output('F', $outputFile);

        return true;
    } catch (Exception $e) {
        error_log("Error encrypting PDF with FPDI: " . $e->getMessage());
        return false;
    }
}

/**
 * Function to get period information
 */
function getPeriodInfo($link, $period_id)
{
    $sql = "SELECT * FROM payroll_accounting_periods WHERE period_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $period_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

/**
 * Function to log email status in the database
 */
function logEmailStatus($link, $payslip_id, $employee_id, $period_id, $employee_name, $email, $status, $error = '', $password = '')
{
    // Check if a log already exists
    $sql = "SELECT log_id FROM payslip_email_logs WHERE payslip_id = ? AND period_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $payslip_id, $period_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $log = $result->fetch_assoc();

    $now = date('Y-m-d H:i:s');

    if ($log) {
        // Update existing log
        $sql = "UPDATE payslip_email_logs SET 
                status = ?, 
                error_message = ?, 
                sent_time = ? 
                WHERE log_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("sssi", $status, $error, $now, $log['log_id']);
        $stmt->execute();
    } else {
        // Create new log
        $sql = "INSERT INTO payslip_email_logs 
                (payslip_id, employee_id, period_id, employee_name, email_address, pdf_password, status, error_message, sent_time) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("iiissssss", $payslip_id, $employee_id, $period_id, $employee_name, $email, $password, $status, $error, $now);
        $stmt->execute();
    }
}

/**
 * Function to build email body
 */
function buildEmailBody($employee, $periodName, $password)
{
    $companyName = COMPANY_NAME ?? 'Lorimak';

    $body = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <div style='background-color: #f8f9fa; padding: 20px; border-bottom: 3px solid #28166F;'>
            <h2 style='color: #28166F;'>Payslip Notification</h2>
        </div>
        
        <div style='padding: 20px; background-color: #ffffff;'>
            <p>Dear <strong>{$employee['firstname']} {$employee['surname']}</strong>,</p>
            
            <p>Your payslip for <strong>{$periodName}</strong> is attached to this email as a password-protected PDF document.</p>
            
            <p>To open the document, you will need to enter your password:</p>
            
            <div style='background-color: #f8f9fa; padding: 15px; border-left: 4px solid #28166F; margin: 15px 0;'>
                <p style='margin: 0;'><strong>Password:</strong> Your National ID Number without spaces in the format eg 48-166371Z48</p>
            </div>
            
            <p>If you have any questions about your payslip, please contact the HR department.</p>
            
            <p>Best regards,<br>
            {$companyName} HR Department</p>
        </div>
        
        <div style='background-color: #f8f9fa; padding: 10px; text-align: center; font-size: 12px; color: #6c757d;'>
            <p>This is an automated email. Please do not reply directly to this message.</p>
            <p>© " . date('Y') . " {$companyName}. All rights reserved.</p>
        </div>
    </div>
    ";

    return $body;
}