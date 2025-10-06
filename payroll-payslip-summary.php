<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<?php
try {
    $period_id = null;
    $payroll_id = null;
    $payslips = [];

    // Get default payroll if no payroll is selected
    $default_payroll = getDefaultPayroll($link);
    $payroll_id = $default_payroll['payroll_id'];

    // Check if period and payroll are specified in URL
    if (isset($_GET['period-id']) && !empty($_GET['period-id'])) {
        $period_id = base64_decode($_GET['period-id']);
        $payroll_id = base64_decode($_GET['payroll-id']);
    } else {
        // Get active period or use default
        $active_period = $current_active_period['period_id'] ?? null;
        if ($active_period) {
            $period_id = $active_period;
            $payroll = get__payroll($link, $period_id);
            $payroll_id = $payroll['payroll_id'] ?? $payroll_id;
        } else {
            // Get latest period for default payroll if no active period
            $periods = getPayrollPeriods($link, $payroll_id);
            if (!empty($periods)) {
                $period_id = end($periods)['period_id'];
            }
        }
    }

    // Get payslips for the selected period
    $payslips = getPayslips($link, $period_id, $_SESSION['center_id']);

    // Get accounting periods for the selected payroll
    $accounting_periods = getPayrollPeriods($link, $payroll_id);

} catch (Exception $e) {
    error_log("Error in payroll processing: " . $e->getMessage());
    $payslips = [];
    $accounting_periods = [];
}

?>


<head>
    <title>Payslip Summary | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Payslip Summary</h4>
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="payroll_id" class="form-label">Select Payroll</label>
                                <select class="form-select" name="payroll_id" id="payroll_id" aria-label="Payroll"
                                    required>
                                    <?php foreach ($payrolls as $roll): ?>
                                        <option value="<?= $roll['payroll_id']; ?>" <?= ($roll['payroll_id'] == $payroll_id) ? 'selected' : ''; ?>>
                                            <?= $roll['payroll_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-sm-6">
                                <label for="period_id" class="form-label ">Select Period</label>
                                <select name="period_id" id="period_switch_select" class="form-select">
                                    <?php foreach ($accounting_periods as $period): ?>
                                        <option value="<?= base64_encode($period['period_id']); ?>"
                                            <?= ($period['period_id'] == $period_id) ? 'selected' : ''; ?>>
                                            <?= $period['month_name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="page-title-right">
                            <a href="payroll-payslip-summary-view.php?period-id=<?= base64_encode($period_id); ?>"
                                target="_blank" class="btn btn-primary">View Summary PDF&nbsp;&nbsp;&nbsp;<i
                                    class="bx bx-link-external font-size-16 align-middle"></i></a>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <?php
                    foreach ($payslips as $slip):
                        $net_paid = employee_net_paid($link, $slip['payslip_id']);
                        $period_status = getPayrollPeriodStatus($link, $period_id);
                        $pay_run_date = (!empty($period_status['pay_run_date'])) ? date('d M, y', strtotime($period_status['pay_run_date'])) : 'UNCONFIRMED';
                        ?>
                        <div class="col-xl-4 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="text-lg-center">
                                                <?php if (empty($slip['avatar']) || !file_exists('assets/images/users/' . $slip['avatar'])): ?>
                                                    <div class="avatar-sm me-3 mx-lg-auto mb-3 mt-1 float-start float-lg-none">
                                                        <span
                                                            class="avatar-title rounded-circle bg-primary-subtle text-primary font-size-16">
                                                            <?= $slip['firstname'][0] ?>
                                                        </span>
                                                    </div>
                                                <?php else: ?>
                                                    <img src="assets/images/users/<?= $slip['avatar']; ?>"
                                                        class="avatar-sm me-3 mx-lg-auto mb-3 mt-1 float-start float-lg-none rounded-circle"
                                                        alt="Avatar" loading="lazy">
                                                <?php endif; ?>
                                                <h5 class="mb-1 font-size-15 text-truncate">
                                                    <?= ucwords($slip['firstname'] . ' ' . $slip['surname']); ?>
                                                </h5>
                                                <a href="javascript: void(0);"
                                                    class="text-muted"><?= $slip['position_name']; ?></a><br>
                                                <a href="javascript: void(0);"
                                                    class="text-muted"><?= $slip['center_name']; ?></a>
                                            </div>
                                        </div>

                                        <div class="col-lg-8">
                                            <div>
                                                <a target="_blank"
                                                    href="payroll-view-payslip.php?payslip-id=<?= base64_encode($slip['payslip_id']); ?>"
                                                    class="d-block text-primary text-decoration-underline mb-2">Payslip
                                                    #<?= base64_encode($slip['payslip_id']); ?></a>
                                                <h5 class="text-truncate mb-4 mb-lg-5">
                                                    <?= $slip['payroll_name'] . ' - ' . $slip['month_name'] . ' ' . date('Y', strtotime($slip['period_end'])); ?>
                                                </h5>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item me-3">
                                                        <h5 class="font-size-14" data-bs-toggle="tooltip"
                                                            data-bs-placement="top" data-bs-original-title="Amount"><i
                                                                class="bx bx-money me-1 text-muted"></i><?= number_format($net_paid['ZWL'], 2) . ' ZWG'; ?>
                                                        </h5>
                                                    </li>
                                                    <li class="list-inline-item me-3">
                                                        <h5 class="font-size-14" data-bs-toggle="tooltip"
                                                            data-bs-placement="top" data-bs-original-title="Amount"><i
                                                                class="bx bx-money me-1 text-muted"></i><?= number_format($net_paid['USD'], 2) . ' USD'; ?>
                                                        </h5>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <h5 class="font-size-14" data-bs-toggle="tooltip"
                                                            data-bs-placement="top" data-bs-original-title="Due Date"><i
                                                                class="bx bx-calendar me-1 text-muted"></i><?= $pay_run_date; ?>
                                                        </h5>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>
                <!-- end row -->
                <!-- edit modal -->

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
    // handle payroll period switcher
    let selectElement = document.getElementById('period_switch_select');
    selectElement.addEventListener('change', function () {
        let selectedPeriodId = selectElement.value;
        let selectedPayrollId = btoa(document.getElementById('payroll_id').value); // Get current payroll ID

        // Construct new URL with both period and payroll IDs
        let baseUrl = window.location.href.split('?')[0]; // Get base URL without parameters
        let newUrl = `${baseUrl}?period-id=${selectedPeriodId}&payroll-id=${selectedPayrollId}`;

        window.location.href = newUrl;
    });
    // handle payroll switches
    document.getElementById('payroll_id').addEventListener('change', function (event) {
        event.preventDefault();
        let payroll_id = this.value;
        let period_select = document.getElementById('period_switch_select');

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