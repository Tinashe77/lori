<?php include 'layouts/session.php'; ?>
<?php
if (isset($_GET['param'])) {
    $param = base64_decode($_GET['param']);
    $employees = [];
    $uniqueEmployees = []; // To track unique employees

    // Start a transaction
    $link->begin_transaction();

    try {
        if ($param != 'all') {
            $sql = "SELECT emp.firstname, emp.surname, emp.nationality, emp.nat_id, emp.gender, emp.dob, emp.nassa_number, emp.marital_status, emp.home_address, emp.city, emp.country, emp.phone_number, emp.emp_email, emp.joining_date, dept.dept_name, pos.position_name, emp.title, emp.basic_salary, emp.basic_salary_usd, emp.payment_method, emp.average_working_days, emp.leave_entitlement, emp.leave_acrrued_rate, emp.rate_of_pay_usd, emp.rate_of_pay_zwl, emp.day_working_hours, emp.tax_directive, emp.tax_percentage, emp.is_blind, emp.is_disabled, emp.taxable_dependants FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.employee_id IN ($param);";
            $result = $link->query($sql);
            if (!$result) {
                throw new Exception("Database query failed: " . $link->error);
            }
            
            while ($employee = $result->fetch_assoc()) {
                $uniqueId = $employee['nat_id']; // Use a unique key
                if (!isset($uniqueEmployees[$uniqueId])) {
                    $uniqueEmployees[$uniqueId] = $employee; // Add to unique array
                }
            }
        } else {
            $sql = "SELECT emp.firstname, emp.surname, emp.nationality, emp.nat_id, emp.gender, emp.dob, emp.nassa_number, emp.marital_status, emp.home_address, emp.city, emp.country, emp.phone_number, emp.emp_email, emp.joining_date, dept.dept_name, pos.position_name, emp.title, emp.basic_salary, emp.basic_salary_usd, emp.payment_method, emp.average_working_days, emp.leave_entitlement, emp.leave_acrrued_rate, emp.rate_of_pay_usd, emp.rate_of_pay_zwl, emp.day_working_hours, emp.tax_directive, emp.tax_percentage, emp.is_blind, emp.is_disabled, emp.taxable_dependants FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.center_id = {$_SESSION['center_id']} AND emp.emp_role ='EMPLOYEE';";
            $result = $link->query($sql);
            if (!$result) {
                throw new Exception("Database query failed: " . $link->error);
            }
            
            while ($employee = $result->fetch_assoc()) {
                $uniqueId = $employee['nat_id']; // Use a unique key
                if (!isset($uniqueEmployees[$uniqueId])) {
                    $uniqueEmployees[$uniqueId] = $employee; // Add to unique array
                }
            }
        }

        $csv_header = ['First Name', 'Surname', 'Nationality', 'National ID', 'Gender', 'Date of Birth', 'NSSA Number', 'Marital Status', 'Home Address', 'City', 'Country', 'Phone Number', 'Work Email', 'Joining Date', 'Department', 'Designation', 'Title', 'Basic Salary ZWG', 'Basic Salary USD', 'Payment Method', 'Average Working Days', 'Leave Entitlement', 'Leave Accrual Rate', 'Rate of Pay USD', 'Rate of Pay ZWG', 'Day Working Hours', 'Tax Directive', 'Tax Percentage', 'Is Blind', 'Is Disabled', 'Taxable Dependants'];

        $filename = CENTER_NAME . date('Ymd') . "_EmployeeMaster.csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $csv_header);
        
        // Write unique employee data to CSV
        foreach ($uniqueEmployees as $employee) {
            fputcsv($output, $employee);
        }

        fclose($output);

        // Commit the transaction
        $link->commit();
        exit();

    } catch (Exception $e) {
        // Rollback the transaction
        $link->rollback();
        
        // Handle the error (log it, display an error message, etc.)
        error_log($e->getMessage());
        echo "An error occurred while processing your request. Please try again later.";
        exit();
    }
}
?>

<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Employee Master | Exports | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Employee Master File</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                <li class="breadcrumb-item">Exports</li>
                                <li class="breadcrumb-item active">Employee Master File</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form id="downloadEmployeeMasterFile">
                                    <div class="row g-3">
                                        <div class="col-xxl-10 col-lg-10">
                                            <div class="mb-3" data-select2-id="select2-data-15-db4j">
                                                <label class="form-label">Employees</label>
                                                <select class="select2 form-control select2-multiple select2-hidden-accessible" name="employees[]" multiple="" data-placeholder="Choose all employees or search manually" data-select2-id="select2-data-4-cb1d" tabindex="-1" aria-hidden="true" required>
                                                    <option value="all">All</option>
                                                    <?php foreach ($employees as $emp) : ?>
                                                        <option value="<?= $emp['employee_id']; ?>"><?= $emp['firstname'] . ' ' . $emp['surname']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-2 col-lg-2 mt-4">
                                            <br>
                                            <button type="submit" class="btn btn-primary w-100">Download Master File</button>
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
    document.getElementById('downloadEmployeeMasterFile').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/payroll.inc.download.employee.master.lookup.php', {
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
                    // : download file
                    window.location.href = '<?= BASE_URL; ?>' + '/payroll-exports-employee-master.php?param=' + message;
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