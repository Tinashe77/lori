<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$p_id = $payrolls[0]['payroll_id'] ?? NULL;
$c_name = 'Latest Payslips';
if (isset($_GET['payroll-id']) && !empty($_GET['payroll-id'])) {
    $p_id = base64_decode($_GET['payroll-id']);
    //    : selct payslips
    $sql = "SELECT * FROM payroll_accounting_periods WHERE payroll_id = $p_id;";
    $result = mysqli_query($link, $sql);
    $accounting_periods = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
}
?>

<head>
    <title>Accounting Period | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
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
                        <h4 class="mb-sm-0 font-size-18">Accounting Periods</h4>
                        <div class="row">
                            <label for="payroll_id" class="col-sm-4 col-form-label ">Select Payroll:</label>
                            <div class="col-sm-8">
                                <select name="payroll_id" id="payroll_switch_select" class="form-select form-control">
                                    <?php foreach ($payrolls as $roll): ?>
                                        <option value="<?= base64_encode($roll['payroll_id']); ?>"
                                            <?= ($roll['payroll_id'] == $p_id) ? 'selected' : ''; ?>>
                                            <?= $roll['payroll_name'] ?> -
                                            <?= date('d/m/Y', strtotime($roll['datecreated'])); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-sm">
                                        <div class="search-box me-2 d-inline-block">
                                            <div class="position-relative">
                                                <input type="text" class="form-control" autocomplete="off"
                                                    id="searchTableList" placeholder="Search...">
                                                <i class="bx bx-search-alt search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <!-- end row -->
                                <div class="">
                                    <?php if (empty($accounting_periods)): ?>
                                        <div class="text-center">Zero(0) Accounting found</div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table
                                                class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless"
                                                id="projectList-table">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">Month</th>
                                                        <th scope="col">Period Start</th>
                                                        <th scope="col">Period End</th>
                                                        <th scope="col">Run Date</th>
                                                        <th scope="col">Pay Date</th>
                                                        <th scope="col">Currency</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    foreach ($accounting_periods as $period):
                                                        $pay_period_status = getPayrollPeriodStatus($link, $period['period_id']);
                                                        ?>
                                                        <tr
                                                            class="<?= (check_period_status($period) == 'Current' ? 'table-warning' : '') ?>">
                                                            <td><?= $period['period_id']; ?></td>
                                                            <td><?= $period['month_name']; ?></td>
                                                            <td><?= $period['period_start']; ?></td>
                                                            <td><?= $period['period_end']; ?></td>
                                                            <td><?= $pay_period_status['period_run_date'] ?? 'NULL'; ?></td>
                                                            <td><?= $pay_period_status['pay_run_date'] ?? 'NULL'; ?></td>
                                                            <td>
                                                                <select class="form-select period-currency"
                                                                    data-period-id="<?= $period['period_id']; ?>"
                                                                    id="period_currency_<?= $period['period_id']; ?>">
                                                                    <option value="DEFAULT"
                                                                        <?= ($pay_period_status['period_currency'] ?? NULL) == 'DEFAULT' ? 'selected' : ''; ?>>Multi</option>
                                                                    <option value="USD"
                                                                        <?= ($pay_period_status['period_currency'] ?? NULL) == 'USD' ? 'selected' : ''; ?>>USD</option>
                                                                    <option value="ZWL"
                                                                        <?= ($pay_period_status['period_currency'] ?? NULL) == 'ZWL' ? 'selected' : ''; ?>>ZWG</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <?php if (check_period_status($period) == 'Current' || (!isset($pay_period_status['pay_run_date']) && check_period_status($period) == 'Over')): ?>
                                                                    <?php if ($_SESSION['center_id'] > 0): ?>

                                                                        <ul class="list-unstyled hstack gap-1 mb-0">
                                                                            <?php if (empty($pay_period_status['period_run_date'])): ?>
                                                                                <li class="runArea">
                                                                                    <button
                                                                                        onclick="runPayrollPeriod(this, <?= $period['payroll_id']; ?>, <?= $period['period_id']; ?>);"
                                                                                        class="btn btn-sm btn-primary">Run Period</button>
                                                                                </li>
                                                                            <?php else: ?>
                                                                                <?php if ($pay_period_status['is_closed_confirmed'] == NULL && $pay_period_status['pay_run_date'] == NULL): ?>
                                                                                    <li class="refreshArea">
                                                                                        <button
                                                                                            onclick="refreshPayrollPeriod(this, <?= $period['payroll_id']; ?>, <?= $period['period_id']; ?>);"
                                                                                            class="btn btn-sm btn-primary">Re-Calculate</button>
                                                                                    </li>
                                                                                    <li class="closeArea">
                                                                                        <button
                                                                                            onclick="closePayrollPeriod(this, <?= $period['payroll_id']; ?>, <?= $period['period_id']; ?>);"
                                                                                            class="btn btn-sm btn-danger">Close Period</button>
                                                                                    </li>
                                                                                <?php else: ?>
                                                                                    <span class="badge badge-soft-success">Completed</span>
                                                                                <?php endif; ?>
                                                                            <?php endif; ?>
                                                                        </ul>

                                                                    <?php elseif ($_SESSION['center_id'] == 0): ?>
                                                                        <span class="badge badge-soft-success">
                                                                            <?= getPeriodRunCenterCount($link, $period['period_id']) . ' / ' . count($costcenters) . ' Complete'; ?>
                                                                        </span>
                                                                    <?php else: ?>
                                                                        <span class="badge badge-soft-success">Completed</span>
                                                                    <?php endif; ?>

                                                                <?php elseif (check_period_status($period) == 'Over'): ?>
                                                                    <span class="badge badge-soft-success">Completed</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-soft-info">Pending</span>
                                                                <?php endif; ?>

                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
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
<script>
    $('#searchTableList').keyup(function () {
        $('#projectList-table').DataTable().search($(this).val()).draw();
    });
</script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // : select currency, helper function
    function getSelectedCurrency(periodId) {
        return document.getElementById(`period_currency_${periodId}`).value;
    }
    //  : run period
    function runPayrollPeriod(el, payroll_id, period_id) {
        let runArea = el.closest('.runArea');
        runArea.innerHTML = waitLoader;
        const periodCurrency = getSelectedCurrency(period_id);
        fetch('includes/payroll.inc.period.run.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                payroll_id,
                period_id,
                period_currency: periodCurrency
            })
        })
            .then(response => response.json())
            .then(data => {
                const { success, message } = data;
                if (success) {
                    toastr.success(message, 'Success');
                    refreshData();
                } else {
                    toastr.error(message, 'Error');
                    refreshData();
                }
            })
            .catch(error => {
                toastr.error('An error occurred connecting to network, server busy', 'Error');
                refreshData();
            });
    }
    // : refresh period
    function refreshPayrollPeriod(el, payroll_id, period_id) {
        let refreshArea = el.closest('.refreshArea');
        refreshArea.innerHTML = waitLoader;

        const periodCurrency = getSelectedCurrency(period_id);

        fetch('includes/payroll.inc.period.refresh.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                payroll_id,
                period_id,
                period_currency: periodCurrency
            })
        })
            .then(response => response.json())
            .then(data => {
                const { success, message } = data;
                if (success) {
                    toastr.success(message, 'Success');
                    refreshData();
                } else {
                    toastr.error(message, 'Error');
                    refreshData();
                }
            })
            .catch(error => {
                toastr.error('An error occurred connecting to network, server busy', 'Error');
                refreshData();
            });
    }
    // : close period
    function closePayrollPeriod(el, payroll_id, period_id) {
        if (confirm('Please make sure all the transactions are correctly captured before continuing, as this action will close the accounting period permanently. Do you want to continue?')) {
            let runArea = el.closest('.closeArea');
            runArea.innerHTML = waitLoader;
            // : shoot running
            fetch('includes/payroll.inc.period.close.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    payroll_id,
                    period_id
                })
            })
                .then(response => response.json()) // Parse the response body as JSON
                .then(data => {
                    const {
                        success,
                        message
                    } = data;
                    if (success == true) {
                        toastr.success(message, 'Success');
                        refreshData();
                    } else {
                        toastr.error(message, 'Error');
                        refreshData();
                    }
                })
                .catch(error => {
                    // Handle any errors that occurred during the fetch
                    toastr.error('An error occurred connecting to network, server busy', 'Error');
                    refreshData();
                });
        } else {
            alert('Always click on re-calculate button before continuing to close the period.');
        }
    }
</script>
<!-- switch payrolls -->
<script>
    var selectElement = document.getElementById('payroll_switch_select');
    selectElement.addEventListener('change', function () {
        var selectedValue = selectElement.value;
        var url = window.location.href;
        var updatedUrl = url.replace(/([?&])payroll-id=[^&]*(&|$)/, '$1').replace(/&$/, '');
        updatedUrl += (updatedUrl.indexOf('?') === -1 ? '?' : '') + 'payroll-id=' + selectedValue; // add or remove &
        window.location.href = updatedUrl;
    });
</script>
</body>

</html>