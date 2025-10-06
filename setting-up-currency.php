<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$active_period_id = isset($current_active_period['period_id']) ? $current_active_period['period_id'] : 0;
?>

<head>
    <title>Currency | Setting Up | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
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
                        <h4 class="mb-sm-0 font-size-18">Currency</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Setting Up</a></li>
                                <li class="breadcrumb-item active">Currency</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Setup Bulky Currency Splitting</h4>
                                <p class="card-title-desc">You can set up bulky currency splitting here for employees on
                                    this center here - <span class="text-info">By default the system is multi-currency,
                                        i.e it will accept any currency</span> </p>
                                <form id="currencySplitForm">
                                    <div class="row g-3">
                                        <!-- add column for payroll -->
                                        <div class="col-xxl-2 col-lg-2">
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
                                            <label for="period_id" class="form-label">Period</label>
                                            <select name="period_id" id="period_switch_select" class="form-select"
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
                                        <div class="col-xxl-2 col-lg-2">
                                            <label for="zwl_percentage" class="form-label">ZWG (%)</label>
                                            <input type="number" class="form-control" id="zwl_percentage"
                                                name="zwl_percentage" placeholder="0.0%" step="0.01"
                                                value="<?= $latest_currency_split['zwl_percentage'] ?? NULL; ?>"
                                                max="100" min="0" required>
                                        </div>
                                        <div class="col-xxl-2 col-lg-2">
                                            <label for="usd_percentage" class="form-label">USD (%)</label>
                                            <input type="number" class="form-control" id="usd_percentage"
                                                name="usd_percentage" placeholder="0.0%" step="0.01"
                                                value="<?= $latest_currency_split['usd_percentage'] ?? NULL; ?>"
                                                max="100" min="0" required>
                                        </div>
                                        <div class="col-xxl-3 col-lg-3" id="submitArea">
                                            <label for="action" class="form-label">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary w-100" name="action">Update
                                                Spliting Basis</button>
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
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    document.getElementById('currencySplitForm').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);
        let submitArea = document.getElementById('submitArea');
        let submitBtn = '<label for="action" class="form-label">&nbsp;</label><button type="submit" class="btn btn-primary w-100" name="action">Update Spliting Basis</button>';
        submitArea.innerHTML = waitLoader;

        fetch('includes/setting-up.inc.apply.currency.splits.php', {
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
        fetch('includes/setting-up.inc.apply.currency.splits.php?period_id=' + period_id)
            .then(response => response.json())
            .then(data => {
                const {
                    success,
                    message
                } = data;
                if (success == true) {
                    // actions
                    if (message) {
                        document.getElementById('zwl_percentage').value = message.zwl_percentage
                        document.getElementById('usd_percentage').value = message.usd_percentage
                    } else {
                        document.getElementById('zwl_percentage').value = ''
                        document.getElementById('usd_percentage').value = ''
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

        // Clear current percentage values
        document.getElementById('zwl_percentage').value = '';
        document.getElementById('usd_percentage').value = '';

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