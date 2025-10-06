<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$active_period_id = isset($current_active_period['period_id']) ? $current_active_period['period_id'] : 0;
?>
<head>
    <title>Exchange Rate | Utilities | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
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
                        <h4 class="mb-sm-0 font-size-18">Exchange Rate</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Utilites</a></li>
                                <li class="breadcrumb-item active">Exchange Rate</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title" id="currentRateDisplay">Current Rate:
                                    <?= empty($latest_exchange_rate) ? 'N/A' : '<span class="text-success">1 USD = ' . number_format($latest_exchange_rate['exchange_amount'], 2, '.', '') . ' ZWL/ZiG</span>'; ?>
                                </h4>
                                <p class="card-title-desc">This rate is calculated 1 USD value against ZWL/ZiG amount.
                                    Exchange rate changes basic salaries amounts</p>
                                <form id="exchangeRatesForm">
                                    <div class="row g-3">
                                        <div class="col-xxl-3 col-lg-3">
                                            <label for="payroll_id" class="form-label">Select Payroll</label>
                                            <select class="form-select" name="payroll_id" id="payroll_id"
                                                aria-label="Payroll" required>
                                                <?php foreach ($payrolls as $roll): ?>
                                                    <option value="<?= $roll['payroll_id']; ?>">
                                                        <?= $roll['payroll_name']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xxl-3 col-lg-3">
                                            <label for="period_id" class="form-label">Select Period</label>
                                            <select name="period_id" id="period_switch_select" class="form-control"
                                                required>
                                                <option value="">Choose Period</option>
                                                <?php foreach ($accounting_periods as $period): ?>
                                                    <option value="<?= base64_encode($period['period_id']); ?>"
                                                        <?= ($period['period_id'] == $active_period_id) ? 'selected' : ''; ?>>
                                                        <?= $period['month_name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xxl-3 col-lg-3">
                                            <label for="exchange_rate" class="form-label">Exchange Rate (ZWG)</label>
                                            <input type="number" name="exchange_rate" step="0.01" id="exchange_rate"
                                                value="<?= $latest_exchange_rate['exchange_amount']; ?>"
                                                placeholder="Enter amount" id="exchange_rate" class="form-control"
                                                required>
                                        </div>
                                        <div class="col-xxl-3 col-lg-3" id="submitArea">
                                            <label for="submit" class="form-label">Action</label>
                                            <button type="submit" class="btn btn-primary w-100">Update Exchange
                                                Rate</button>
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
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    document.getElementById('exchangeRatesForm').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);
        let submitArea = document.getElementById('submitArea');
        let submitBtn = ' <label for="submit" class="form-label">Action</label><button type="submit" class="btn btn-primary w-100">Apply Exchange Rate</button>';
        submitArea.innerHTML = waitLoader;

        fetch('includes/utilities.inc.apply.exchange-rate.php', {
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
                toastr.error('An error occurred, server busy, try again', 'NetworkError');
                submitArea.innerHTML = submitBtn;
            });
    });
    // period switch
    document.getElementById('period_switch_select').addEventListener('change', function (event) {
        event.preventDefault();
        let period_id = document.getElementById('period_switch_select').value;
        fetch('includes/utilities.inc.apply.exchange-rate.php?period_id=' + period_id)
            .then(response => response.json())
            .then(data => {
                const {
                    success,
                    message
                } = data;
                if (success == true) {
                    // actions
                    if (message) {
                        document.getElementById('exchange_rate').value = message.exchange_amount
                    } else {
                        document.getElementById('exchange_rate').value = ''
                    }
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred, server busy, try again', 'NetworkError');
            });
    });
    // handle payroll switches
    document.getElementById('payroll_id').addEventListener('change', function (event) {
        event.preventDefault();
        let payroll_id = this.value;
        let period_select = document.getElementById('period_switch_select');

        // Clear exchange rate values
        document.getElementById('exchange_rate').value = '';

        // Fetch new periods for selected payroll
        fetch('includes/get.accounting.inc.periods.php?payroll_id=' + payroll_id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear existing options
                    period_select.innerHTML = '<option value="">Choose Period</option>';

                    // Add new options
                    data.periods.forEach(period => {
                        let option = document.createElement('option');
                        option.value = btoa(period.period_id); // base64 encode to match existing code
                        option.textContent = period.month_name;
                        period_select.appendChild(option);
                    });
                } else {
                    toastr.error(data.message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred, server busy, try again', 'NetworkError');
            });
    });
</script>
</body>

</html>