<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php include 'classes/payroll-extras.php'; ?>

<head>
    <title>Cost Report | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Cost Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                <li class="breadcrumb-item">Reports</li>
                                <li class="breadcrumb-item active">Cost Report</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form id="filterCostReportsForm">
                            <div class="row g-3">
                                <div class="col-xxl-2 col-lg-4">
                                    <select class="form-select" name="payroll_id" id="payroll_id" aria-label="Payroll" required>
                                        <?php foreach ($payrolls as $roll) : ?>
                                            <option value="<?= $roll['payroll_id']; ?>"><?= $roll['payroll_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-xxl-2 col-lg-4">
                                    <select class="form-select" name="currency" id="currency" aria-label="Currency" required>
                                        <option value="">Choose Currency</option>
                                        <option value="ZWL">ZWG</option>
                                        <option value="USD">USD</option>
                                    </select>
                                </div>
                                <div class="col-xxl-2 col-lg-4">
                                    <select class="form-select" id="module" name="module" aria-label="Module Name" required>
                                        <option value="">Select Module</option>
                                        <option value="department">Department</option>
                                        <option value="designation">Designation</option>
                                        <option value="codes">Transaction Codes</option>
                                        <option value="leave">Leave Summary</option>

                                    </select>
                                </div>
                                <div class="col-xxl-4 col-lg-8">
                                    <div class="input-daterange input-group" data-provide="datepicker">
                                        <input type="text" class="form-control" placeholder="Start Period" name="outer-group[0][start]" required>
                                        <input type="text" class="form-control" placeholder="End Period" name="outer-group[0][end]" required>
                                    </div>
                                </div>

                                <div class="col-xxl-2 col-lg-4">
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
    document.getElementById('filterCostReportsForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/payroll.inc.cost.reports.lookup.php', {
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
                        payroll_id,
                        module,
                        period_start,
                        period_end,
                        currency
                    } = message;
                    if (module === 'codes') {
                        window.open('<?= BASE_URL; ?>' + '/payroll-transaction-costs-view.php?payroll-id=' + payroll_id + '&period-start=' + period_start + '&period-end=' + period_end + '&currency=' + currency, '_blank');
                    } else if (module === 'department') {
                        window.open('<?= BASE_URL; ?>' + '/payroll-department-costs-view.php?payroll-id=' + payroll_id + '&period-start=' + period_start + '&period-end=' + period_end + '&currency=' + currency, '_blank');
                    } else if (module === 'designation') {
                        window.open('<?= BASE_URL; ?>' + '/payroll-designation-costs-view.php?payroll-id=' + payroll_id + '&period-start=' + period_start + '&period-end=' + period_end + '&currency=' + currency, '_blank');
                    }else if (module === 'leave') {
                        window.open('<?= BASE_URL; ?>' + '/leave-summary-costs-view.php?payroll-id=' + payroll_id + '&period-start=' + period_start + '&period-end=' + period_end + '&currency=' + currency, '_blank');
                    }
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