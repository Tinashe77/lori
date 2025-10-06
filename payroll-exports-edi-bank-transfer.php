<?php include 'layouts/session.php'; ?>
<?php include 'classes/bank-file.php'; ?>
<?php require 'vendor/autoload.php'; ?>
<?php
// intialise excel sheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat\Wizard\Number;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_GET['period-id']) && isset($_GET['currency'])) {
    $period_id = base64_decode($_GET['period-id']);
    $currency = $_GET['currency'];

    // Start a transaction
    mysqli_begin_transaction($link);
    
    try {
        $sql = "SELECT * FROM payroll WHERE payroll_id = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("i", $payroll_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $payroll = $result->fetch_assoc();
        
        // Fetch data
        $helper = new BankFile($link);
        $employees = $helper->getEmployees($period_id);
        $company_bank_details = $helper->getCompanyBankDetails($currency);
        $period = $helper->getPeriod($period_id);
        
        // Create a new PhpSpreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set column headers
        $sheet->setCellValue('A1', 'BENEFICIARY NAME');
        $sheet->setCellValue('B1', 'DESTINATION ACCOUNT No. 1');
        $sheet->setCellValue('C1', 'BEN BANK CODE');
        $sheet->setCellValue('D1', 'PAYMENT CURRENCY');
        $sheet->setCellValue('E1', 'DEBIT ACCOUNT');
        $sheet->setCellValue('F1', 'CURRENT NET PAY');
        $sheet->setCellValue('G1', 'PAYMENT DETAILS');
        $sheet->setCellValue('H1', 'PAYMENT TYPE');
        $sheet->setCellValue('I1', 'PAYMENT REFERENCE');
        $sheet->setCellValue('J1', 'DEBIT ACCOUNT COUNTRY CODE');
        $sheet->setCellValue('K1', 'DEBIT ACCOUNT CITY CODE');
        $sheet->setCellValue('L1', 'BANK NAME');
        $sheet->setCellValue('M1', 'BEN BANK CODE');
        
        $row = 2;
        foreach ($employees as $data) {
            $employee_id = $data['employee_id'];
            $bank_details = $helper->getEmployeeBankDetails($employee_id, $currency);
            
            // Net paid calculations
            $empNetPaid = 0;
            $earnings = $helper->get_emp_transactions($period_id, $employee_id, '+');
            $earnings_defaults = $helper->get_default_employee_amounts($period_id, '+');
            $deductions = $helper->get_emp_transactions($period_id, $employee_id, '-');
            $deductions_defaults = $helper->get_default_employee_amounts($period_id, '-');
            
            $deductionTotal = ($deductions[$currency] + $deductions_defaults[$currency]);
            $earningTotal = ($earnings[$currency] + $earnings_defaults[$currency]);
            $empNetPaid = $earningTotal - $deductionTotal;

            $temp_currency = $currency == 'ZWL' ? 'ZWG' : $currency;
            if (is_array($company_bank_details['account_currency'] ?? null)) {
                $temp_account_currency = $temp_currency; // fallback to temp_currency
            } else {
                $temp_account_currency = $company_bank_details['account_currency'] ?? $temp_currency;
            }
            
            $temp_account_currency = $temp_account_currency == 'ZWL' ? 'ZWG' : $temp_account_currency;
            
            $sheet->setCellValue('A' . $row, ucwords($data['surname'] . ' ' . $data['firstname']));
            $sheet->setCellValueExplicit('B' . $row, (string)decryptData($bank_details['account_number'] ?? '', ENCRYPTION_KEY), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $row, $bank_details['branch_code'] ?? '');
            $sheet->setCellValue('D' . $row, $temp_currency);
            $sheet->setCellValueExplicit('E' . $row, (string)decryptData($company_bank_details['account_number'] ?? '', ENCRYPTION_KEY), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F' . $row, number_format($empNetPaid, 2, '.', ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G' . $row, strtoupper($period['month_name']) . ' SALARY');
            $sheet->setCellValue('H' . $row, 'PAY');
            $sheet->setCellValue('I' . $row, 'PAY' . str_pad($employee_id, 4, '0', STR_PAD_LEFT));
            $sheet->setCellValue('J' . $row, $temp_account_currency);
            $sheet->setCellValue('K' . $row, 'HRE');
            $sheet->setCellValue('L' . $row, strtoupper($company_bank_details['bank_name'] ?? ''));
            $sheet->setCellValue('M' . $row, $company_bank_details['branch_code'] ?? '');
            $row++;
        }

        // Automatically adjust column widths based on content
        foreach (range('A', 'M') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Set response headers for download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="LH' . str_pad($period_id, 4, '0', STR_PAD_LEFT) . '-' . $currency . '-STANBIC BANK FILE.xlsx"');
        header('Cache-Control: max-age=0');

        // Save the Excel file to php://output (output to browser)
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');

        // Commit the transaction
        mysqli_commit($link);
    } catch (Exception $e) {
        // Rollback the transaction if there is an error
        mysqli_rollback($link);
        // Optionally log the error message or display a user-friendly message
        error_log($e->getMessage());
        // Display an error message to the user
        echo "An error occurred. Please try again.";
    } finally {
        // Close the database connection
        mysqli_close($link);
        exit();
    }
}


?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>EDI Bank Transfer| Exports | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
</head>

<?php include 'layouts/body.php'; ?>

<!-- Begin page -->
<div id="layout-wrapper">

    <?php include 'layouts/menu.php'; ?>

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">EDI Bank Transfer</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                <li class="breadcrumb-item">Exports</li>
                                <li class="breadcrumb-item active">EDI Bank Transfer</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form id="downloadEDIFileForm">
                                    <div class="row g-3">
                                        <div class="col-xxl-4 col-lg-6">
                                            <select class="form-select" name="payroll_id" id="payroll_id" aria-label="Payroll" required>
                                                <?php foreach ($payrolls as $roll) : ?>
                                                    <option value="<?= $roll['payroll_id']; ?>"><?= $roll['payroll_name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xxl-2 col-lg-6">
                                            <select class="form-select" name="currency" id="currency" aria-label="Currency" required>
                                                <option value="">Choose Currency</option>
                                                <option value="ZWL">ZWG</option>
                                                <option value="USD">USD</option>
                                            </select>
                                        </div>
                                        <div class="col-xxl-4 col-lg-8">
                                            <select class="form-select" name="period" id="Period" aria-label="Period" required>
                                                <option value="">Choose Period</option>
                                                <option value="January">January</option>
                                                <option value="February">February</option>
                                                <option value="March">March</option>
                                                <option value="April">April</option>
                                                <option value="May">May</option>
                                                <option value="June">June</option>
                                                <option value="July">July</option>
                                                <option value="August">August</option>
                                                <option value="September">September</option>
                                                <option value="October">October</option>
                                                <option value="November">November</option>
                                                <option value="December">December</option>
                                            </select>
                                        </div>

                                        <div class="col-xxl-2 col-lg-4">
                                            <button type="submit" class="btn btn-primary w-100">Download Bank File</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <?php include 'layouts/footer.php'; ?>
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<?php include 'layouts/vendor-scripts.php'; ?>
<!-- Required datatable js -->
<script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="assets/libs/jszip/jszip.min.js"></script>
<script src="assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>

<!-- Responsive examples -->
<script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script src="assets/js/pages/datatables.init.js"></script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // : add company details
    document.getElementById('downloadEDIFileForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/payroll.inc.bank.file.lookup.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const {
                    success,
                    message
                } = data;
                if (success == true) {
                    const {
                        period_id,
                        currency
                    } = message;
                    // : download file
                    window.location.href = '<?= BASE_URL; ?>' + '/payroll-exports-edi-bank-transfer.php?period-id=' + period_id + '&currency=' + currency;
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred, server busy, try again', 'NetworkError');
            });
    });
</script>
</body>

</html>