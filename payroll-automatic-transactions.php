<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$period_id = $current_active_period['period_id'] ?? NULL;
$earnings = get_default_transactions($link, '+');
$deductions = get_default_transactions($link, '-');
$payroll = get__payroll($link, $period_id);
$currency_arr = explode("+", $payroll['payroll_currency'] ?? NULL);
// 
if (isset($_GET['period-id']) && !empty($_GET['period-id'])) {
    $period_id = base64_decode($_GET['period-id']);
    $earnings = get_req_transactions($link, '+', $period_id);
    $deductions = get_req_transactions($link, '-', $period_id);
}
// :
$earning_codes = getCodeByCategory($link, 'Earning');
$deduction_codes = getCodeByCategory($link, 'Deduction');
?>

<head>
    <title>Default Transactions | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <style>
        #projectList-table_length,
        #projectList-table_filter,
        #projectList-table_paginate {
            display: none;
        }
    </style>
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
                        <h4 class="mb-sm-0 font-size-18">Default Transactions</h4>
                        <div class="row">
                            <label for="period_id" class="col-sm-4 col-form-label ">Select Period:</label>
                            <div class="col-sm-8">
                                <select name="period_id" id="period_switch_select" class="form-select form-control">
                                    <?php foreach ($accounting_periods as $period) : ?>
                                        <option value="<?= base64_encode($period['period_id']); ?>" <?= ($period['period_id'] == $period_id) ? 'selected' : ''; ?>><?= $period['month_name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Add Transaction</h4>
                                <form id="defaultTransactionForm" method="post">
                                    <input type="hidden" name="period_id" value="<?= $period_id; ?>">
                                    <div class="mt-3">
                                        <h5>Earnings</h5>
                                    </div>
                                    <div class="form-group row mt-2 mb-4" id="earnings_container">
                                        <!-- earnings section -->
                                        <!-- deductions section -->
                                        <?php foreach ($earnings as $transc) : ?>
                                            <div class="form-repeter row" onchange="calculateEmployeeAmount(this);">
                                                <div class="col-lg-2"><label></label>
                                                    <select id="code_id" name="code_id[]" class="form-control">
                                                        <option value="">Choose transaction</option>
                                                        <?php foreach ($earning_codes as $code) : ?>
                                                            <option value="<?= $code['code_id'] ?>" <?= ($code['code_id'] == $transc['code_id']) ? 'selected' : ''; ?>><?= $code['code_name']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                    </select>
                                                </div>
                                                <div class="col-lg-2"><label></label><select id="transaction_currency" name="transaction_currency[]" class="form-control">
                                                        <option value="">Choose currency</option>
                                                        <option value="ZWL" <?= ($transc['transaction_currency'] == 'ZWL') ? 'selected' : ''; ?>>ZWL</option>
                                                        <option value="USD" <?= ($transc['transaction_currency'] == 'USD') ? 'selected' : ''; ?>>USD</option>
                                                    </select></div>
                                                <div class="col-lg-2"><label></label> <input type="number" class="form-control" id="hours_worked" name="hours_worked[]" step="0.01" value="<?= $transc['hours_worked']; ?>" placeholder="Hrs Worked: 0.00"></div>
                                                <div class="col-lg-2"><label></label> <input type="number" class="form-control" id="employee_amount" name="employee_amount[]" step="0.01" value="<?= $transc['employee_amount']; ?>" placeholder="Emp Amount: 0.00"></div>
                                                <div class="col-lg-2"><label></label> <input type="number" class="form-control" id="employer_amount" name="employer_amount[]" step="0.01" value="<?= $transc['employer_amount']; ?>" placeholder="Co Amount: 0.00"><input type="hidden" class="form-control" id="transaction_effect" name="transaction_effect[]" value="+"></div>
                                                <div class="col-lg-2"><br><i class="bx bx-x bx-lg text-danger" id="remove" type="button"></i></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="form-group row mb-2">
                                        <div class="col-lg-5">
                                            <button type="button" id="addEarningBtn" class="btn btn-primary">+ Add Earnings</button>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <h5>Deductions</h5>
                                    </div>
                                    <div class="form-group row mt-2 mb-4" id="deductions_container">
                                        <!-- deductions section -->
                                        <?php foreach ($deductions as $transc) : ?>
                                            <div class="form-repeter row" onchange="calculateEmployeeAmount(this);">
                                                <div class="col-lg-2"><label></label>
                                                    <select id="code_id" name="code_id[]" class="form-control">
                                                        <option value="">Choose transaction</option>
                                                        <?php foreach ($deduction_codes as $code) : ?>
                                                            <option value="<?= $code['code_id'] ?>" <?= ($code['code_id'] == $transc['code_id']) ? 'selected' : ''; ?>><?= $code['code_name']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                    </select>
                                                </div>
                                                <div class="col-lg-2"><label></label><select id="transaction_currency" name="transaction_currency[]" class="form-control">
                                                        <option value="">Choose currency</option>
                                                        <option value="ZWL" <?= ($transc['transaction_currency'] == 'ZWL') ? 'selected' : ''; ?>>ZWL</option>
                                                        <option value="USD" <?= ($transc['transaction_currency'] == 'USD') ? 'selected' : ''; ?>>USD</option>
                                                    </select></div>
                                                <div class="col-lg-2"><label></label> <input type="number" class="form-control" id="hours_worked" name="hours_worked[]" step="0.01" value="<?= $transc['hours_worked']; ?>" placeholder="Hrs Worked: 0.00"></div>
                                                <div class="col-lg-2"><label></label> <input type="number" class="form-control" id="employee_amount" name="employee_amount[]" step="0.01" value="<?= $transc['employee_amount']; ?>" placeholder="Emp Amount: 0.00"></div>
                                                <div class="col-lg-2"><label></label> <input type="number" class="form-control" id="employer_amount" name="employer_amount[]" step="0.01" value="<?= $transc['employer_amount']; ?>" placeholder="Co Amount: 0.00"><input type="hidden" class="form-control" id="transaction_effect" name="transaction_effect[]" value="-"></div>
                                                <div class="col-lg-2"><br><i class="bx bx-x bx-lg text-danger" id="remove" type="button"></i></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="form-group row mb-2">
                                        <div class="col-lg-5">
                                            <button type="button" id="addDeductionBtn" class="btn btn-primary">+ Add Deductions</button>
                                        </div>
                                    </div>
                                    <div class="row text-center">
                                        <div id="submitArea">
                                            <button type="submit" class="btn btn-success waves-effect btn-label waves-light"><i class="bx bx-check-double label-icon"></i> Save Transactions</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->

                    <!-- end col -->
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
<!-- Responsive examples -->
<script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script>
    $('#searchTableList').keyup(function() {
        $('#projectList-table').DataTable().search($(this).val()).draw();
    });
</script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script src="assets/js/custom.payroll.repeater.js"></script>
<!-- hide buttons when period is not ready -->
<script>
    $(document).ready(function() {
        const periodId = <?= $period_id ?>;
        fetch('includes/payroll.inc.current.period.fetch.php')
            .then(response => response.json())
            .then(data => {
                const {
                    success,
                    message
                } = data;
                if (success == true) {
                    if (Number(message) !== Number(periodId)) {
                        $('#addDeductionBtn').hide();
                        $('#addEarningBtn').hide();
                        $('#submitArea').hide();
                        $('.bx.bx-x.bx-lg.text-danger').hide();

                    }
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(function(error) {
                toastr.error('An error occurred, while validating current period data', 'NetworkError');
            });
    });
</script>
<script>
    const submitBtn = `<button type="submit" class="btn btn-success waves-effect btn-label waves-light"><i class="bx bx-check-double label-icon"></i> Save Transactions</button>`;
    // 
    document.getElementById('defaultTransactionForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        let submitArea = document.getElementById('submitArea');
        submitArea.innerHTML = waitLoader;
        fetch('includes/payroll.inc.defaults.save.php', {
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
                    submitArea.innerHTML = submitBtn;
                } else {
                    toastr.error(message, 'Error');
                    submitArea.innerHTML = submitBtn;
                }
            })
            .catch(error => {
                toastr.error('An error occurred, while saving transactions', 'NetworkError');
                submitArea.innerHTML = submitBtn;
            });
    });
</script>
<script>
    var selectElement = document.getElementById('period_switch_select');
    selectElement.addEventListener('change', function() {
        var selectedValue = selectElement.value;
        var url = window.location.href;
        var updatedUrl = url.replace(/([?&])period-id=[^&]*(&|$)/, '$1').replace(/&$/, '');
        updatedUrl += (updatedUrl.indexOf('?') === -1 ? '?' : '') + 'period-id=' + selectedValue; // add or remove &
        window.location.href = updatedUrl;
    });

    function calculateEmployeeAmount(row) {}
</script>
</body>

</html>