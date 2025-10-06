<?php include 'layouts/session.php'; ?>
<?php
if (isset($_GET['param']) && isset($_GET['period-id'])) {
    $param = base64_decode($_GET['param']);
    $period_id = base64_decode($_GET['period-id']);
    $transactions = [];

    // get all transactions that only exists in payslips, not all to avoid unnecessary empty columns
    $sql = "SELECT DISTINCT code_number, code_name FROM transaction_codes 
           WHERE code_id IN (SELECT t.code_id FROM payslips s INNER JOIN payslip_transactions t ON s.payslip_id = t.payslip_id WHERE s.period_id = $period_id) 
           OR code_id IN (SELECT code_id FROM default_transactions WHERE period_id = $period_id)
           ORDER BY code_number ASC;";
    $result = $link->query($sql);
    $transaction_codes = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);

    // Get default transactions
    $sql = "SELECT * FROM default_transactions AS def INNER JOIN transaction_codes AS code ON def.code_id = code.code_id WHERE def.period_id = $period_id;";
    $result = $link->query($sql);
    $default_transactions = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
    
    $centerIntial = shortenToInitials(CENTER_NAME);
    
    if ($param != 'all') {
        $sql = "SELECT CONCAT('$centerIntial', LPAD(slip.employee_id, 4, '0')) AS modified_employee_id, 
                       emp.surname,
                       emp.firstname,
                       code.code_number, 
                       trans.employee_amount 
                FROM payslips AS slip 
                INNER JOIN payslip_transactions AS trans ON slip.payslip_id = trans.payslip_id 
                INNER JOIN transaction_codes AS code ON code.code_id = trans.code_id 
                INNER JOIN employees AS emp ON emp.employee_id = slip.employee_id 
                WHERE slip.employee_id IN($param) 
                AND slip.period_id = $period_id;";
        $result = $link->query($sql);
        $transactions = $result->fetch_all(MYSQLI_ASSOC);
        mysqli_free_result($result);

        // Add default transactions
        $emp_arr = explode(',', $param);
        for ($i = 0; $i < count($emp_arr); $i++) {
            foreach ($default_transactions as $trans) {
                $transactions[] = array(
                    "modified_employee_id" => $centerIntial . str_pad($emp_arr[$i], 4, "0", STR_PAD_LEFT),
                    "surname" => "", // Will be filled later
                    "firstname" => "", // Will be filled later
                    "code_number" => $trans['code_number'],
                    "employee_amount" => $trans['employee_amount']
                );
            }
        }
    } else {
        $sql = "SELECT CONCAT('$centerIntial', LPAD(slip.employee_id, 4, '0')) AS modified_employee_id, 
                       emp.surname,
                       emp.firstname,
                       code.code_number, 
                       trans.employee_amount 
                FROM payslips AS slip 
                INNER JOIN payslip_transactions AS trans ON slip.payslip_id = trans.payslip_id 
                INNER JOIN transaction_codes AS code ON code.code_id = trans.code_id 
                INNER JOIN employees AS emp ON emp.employee_id = slip.employee_id 
                WHERE  slip.period_id = $period_id ORDER BY code.code_number ASC;";
        $result = $link->query($sql);
        $transactions = $result->fetch_all(MYSQLI_ASSOC);
        mysqli_free_result($result);

        // Add default transactions
        foreach ($employees as $emp) {
            foreach ($default_transactions as $trans) {
                $transactions[] = array(
                    "modified_employee_id" => $centerIntial . str_pad($emp['employee_id'], 4, "0", STR_PAD_LEFT),
                    "surname" => $emp["surname"],
                    "firstname" => $emp["firstname"],
                    "code_number" => $trans['code_number'],
                    "employee_amount" => $trans['employee_amount']
                );
            }
        }
    }

    // Reorganize data with transaction codes as columns
    $transformed_data = [];
    foreach ($transactions as $trans) {
        $emp_key = $trans['modified_employee_id'];
        if (!isset($transformed_data[$emp_key])) {
            $transformed_data[$emp_key] = [
                'EmpCode' => $trans['modified_employee_id'],
                'Surname' => $trans['surname'],
                'Firstname' => $trans['firstname']
            ];
            // Initialize all code columns to 0
            foreach ($transaction_codes as $code) {
                $transformed_data[$emp_key][$code['code_number']] = 0;
            }
        }
        // Set the amount for the specific code
        $transformed_data[$emp_key][$trans['code_number']] = $trans['employee_amount'];
    }

    // Prepare CSV header with code numbers and names
    $csv_header = ['EmpCode', 'Surname', 'Firstname'];
    foreach ($transaction_codes as $code) {
        $csv_header[] = $code['code_number'] . '_' . strtoupper($code['code_name']);
    }

    $filename = CENTER_NAME . date('Ymd-Hmis') . "_TransactionsFile.csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    // Open file handle for writing
    $output = fopen('php://output', 'w');
    
    // Write header
    fputcsv($output, $csv_header);
    
    // Write data
    foreach ($transformed_data as $row) {
        $csv_row = [];
        // Handle the first three columns (EmpCode, Surname, and Firstname)
        $csv_row[] = $row['EmpCode'];
        $csv_row[] = $row['Surname'];
        $csv_row[] = $row['Firstname'];
        // Handle the transaction code columns
        foreach ($transaction_codes as $code) {
            $csv_row[] = $row[$code['code_number']] ?? 0;
        }
        fputcsv($output, $csv_row);
    }
    
    fclose($output);
    exit();
}
?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Payslip Transactions | Exports | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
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
                        <h4 class="mb-sm-0 font-size-18">Payslip Transactions File</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                <li class="breadcrumb-item">Exports</li>
                                <li class="breadcrumb-item active">Payslip Transactions File</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form id="zimdefForm">
                                    <div class="row g-3">
                                        <div class="col-xxl-2 col-lg-2">
                                            <select class="form-select" name="payroll_id" id="payroll_id"
                                                aria-label="Payroll" required>
                                                <?php foreach ($payrolls as $roll): ?>
                                                    <option value="<?= $roll['payroll_id']; ?>">
                                                        <?= $roll['payroll_name']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xxl-4 col-lg-4">
                                            <select class="form-select" name="period" id="Period" aria-label="Period"
                                                required>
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
                                        <div class="col-xxl-4 col-lg-4">
                                            <div class="mb-3" data-select2-id="select2-data-15-db4j">
                                                <select
                                                    class="select2 form-control select2-multiple select2-hidden-accessible"
                                                    name="employees[]" multiple=""
                                                    data-placeholder="Choose all employees or search manually"
                                                    data-select2-id="select2-data-4-cb1d" tabindex="-1"
                                                    aria-hidden="true" required>
                                                    <option value="all">All</option>
                                                    <?php foreach ($employees as $emp): ?>
                                                        <option value="<?= $emp['employee_id']; ?>">
                                                            <?= $emp['firstname'] . ' ' . $emp['surname']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-xxl-2 col-lg-2">
                                            <button type="submit" class="btn btn-primary w-100">Download File</button>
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
<script src="assets/libs/select2/js/select2.min.js"></script>
<script>
    // Select2
    $(".select2").select2();

    $(".select2-limiting").select2({
        maximumSelectionLength: 2
    });


    $(".select2-search-disable").select2({
        minimumResultsForSearch: Infinity
    });
</script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // : add company details
    document.getElementById('zimdefForm').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/payroll.inc.download.transactions.file.lookup.php', {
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
                        param
                    } = message;
                    // : open
                    window.location.href = '<?= BASE_URL; ?>' + '/payroll-exports-transactions-file.php?period-id=' + period_id + '&param=' + param;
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