<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php include 'classes/payroll-extras.php'; ?>

<head>
    <title>Leave Report Summary | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <!-- bootstrap-datepicker css -->
    <link href="assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css">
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
                        <h4 class="mb-sm-0 font-size-18">Leave Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Leave</a></li>
                                <li class="breadcrumb-item active">Leave Report</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form id="filterLeaveSummaryForm">
                            <div class="row g-3">
                                <div class="col-xxl-3 col-lg-3">
                                    <select class="form-select" name="payroll_id" id="payroll_id" aria-label="Payroll" required>
                                        <?php foreach ($payrolls as $roll) : ?>
                                            <option value="<?= $roll['payroll_id']; ?>"><?= $roll['payroll_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-xxl-3 col-lg-3">
                                    <select class="form-select" name="currency" id="currency" aria-label="Currency" required>
                                        <option value="">Choose Currency</option>
                                        <option value="ZWL">ZWL</option>
                                        <option value="USD">USD</option>
                                    </select>
                                </div>
                                <div class="col-xxl-3 col-lg-3">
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
                                <div class="col-xxl-3 col-lg-3">
                                    <button type="submit" class="btn btn-primary w-100"><i class="mdi mdi-filter-outline align-middle"></i> Filter</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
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
<!-- bootstrap-datepicker js -->
<script src="assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // : add company details
    document.getElementById('filterLeaveSummaryForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/leave.inc.period.summary.lookup.php', {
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
                    window.open('<?= BASE_URL; ?>' + '/leave-report-summary-period-view.php?period-id=' + period_id + '&currency=' + currency, '_blank');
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