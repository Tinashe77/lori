<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$period_id = $current_active_period['period_id'] ?? NULL;
$current_payslip_transactions = [];
if ($period_id) {
    $sql = "SELECT *  FROM payslips AS slip INNER JOIN payslip_transactions AS trans ON slip.payslip_id = trans.payslip_id INNER JOIN transaction_codes AS code ON code.code_id = trans.code_id WHERE code.code_number NOT IN('" . BASIC_SALARY_CODE . "', '" . PAYE_CODE . "', '" . AIDS_CODE . "', '" . NSSA_CODE . "', '" . NET_PAID_CODE . "') AND slip.period_id = $period_id;";
    $result = $link->query($sql);
    $current_payslip_transactions  = $result->fetch_all(MYSQLI_ASSOC);
    mysqli_free_result($result);
}
$transactions_unique = [];
$temp = [];
// : uniquify all transactions
foreach ($current_payslip_transactions as $k) {
    if (!in_array($k['code_id'], $temp)) {
        $transactions_unique[] = $k;
        $temp[] = $k['code_id'];
    }
}
$active_period_id = isset($current_active_period['period_id']) ? $current_active_period['period_id'] : 0;
?>

<head>
    <title>Remove Transactions | Payslips | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Remove Transactions</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Payslips</a></li>
                                <li class="breadcrumb-item active">Remove Transactions</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form id="removeEmployeeTransactions">
                                    <div class="row g-3">
                                        <div class="col-xxl-3 col-lg-3">
                                            <label class="form-label">Accounting Period</label>
                                            <select name="period_id" id="period_switch_select" class="form-control" required>
                                                <option value="">Choose Period</option>
                                                <?php foreach ($accounting_periods as $period) : ?>
                                                    <option value="<?= base64_encode($period['period_id']); ?>" <?= ($period['period_id'] == $active_period_id) ? 'selected' : ''; ?>>
                                                        <?= $period['month_name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xxl-3 col-lg-3">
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
                                        <div class="col-xxl-3 col-lg-3">
                                            <div class="mb-3" data-select2-id="select2-data-16-db4j">
                                                <label class="form-label">Transactions</label>
                                                <select class="select2 form-control select2-multiple select2-hidden-accessible" name="transactions[]" multiple="" data-placeholder="Choose all transactions or search manually" data-select2-id="select2-data-5-cb1d" tabindex="-1" aria-hidden="true" required>
                                                    <option value="all">All</option>
                                                    <?php foreach ($transactions_unique as $trans) : ?>
                                                        <option value="<?= $trans['payslip_id'] . '-' . $trans['code_id']; ?>"><?= $trans['code_number'] . ' - ' . $trans['code_name']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-lg-3 mt-4" id="removeArea">
                                            <br>
                                            <button type="submit" class="btn btn-danger w-100">Remove Transactions Permanently</button>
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

    document.getElementById('removeEmployeeTransactions').addEventListener('submit', function(event) {
        let removeArea = document.getElementById('removeArea');
        let removeBtn = '<br><button type = "submit"class = "btn btn-danger w-100" > Remove Transactions Permanently </button>';
        event.preventDefault();
        var formData = new FormData(this);
        removeArea.innerHTML = waitLoader;
        fetch('includes/payroll.inc.payslips.transactions.remove.php', {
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
                    toastr.success(message, 'Success');
                } else {
                    toastr.error(message, 'Error');
                }
                removeArea.innerHTML = removeBtn;
            })
            .catch(error => {
                toastr.error('An error occurred, server busy, try again', 'NetworkError');
                removeArea.innerHTML = removeBtn;
            });
    });
</script>
</body>

</html>