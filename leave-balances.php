<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$period_id = $current_active_period['period_id'] ?? NULL;
$c_name = 'Latest accumulated leave balances';
// 
$payroll = get__payroll($link, $period_id);

// : check center
if ($_SESSION['center_id'] == 0) {
    $sql = "SELECT pl.leave_balance_id, cc.center_id, cc.center_name, emp.employee_id, emp.firstname, emp.surname, emp.leave_entitlement, emp.leave_acrrued_rate, pl.period_id, pl.days_taken, pl.balancebf, pl.balancecf, pd.month_name, pd.month_name, pd.period_start, pd.period_end FROM accounting_period_leave_balances AS pl INNER JOIN employees AS emp ON emp.employee_id = pl.employee_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = pl.period_id WHERE pl.period_id = $period_id;";
} else {
    $sql = "SELECT pl.leave_balance_id, cc.center_id, cc.center_name, emp.employee_id, emp.firstname, emp.surname, emp.leave_entitlement, emp.leave_acrrued_rate, pl.period_id, pl.days_taken, pl.balancebf, pl.balancecf, pd.month_name, pd.month_name, pd.period_start, pd.period_end FROM accounting_period_leave_balances AS pl INNER JOIN employees AS emp ON emp.employee_id = pl.employee_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = pl.period_id WHERE pl.period_id= $period_id AND emp.center_id = {$_SESSION['center_id']};";
}
// user switches accounting periods
if (isset($_GET['period-id']) && !empty($_GET['period-id'])) {
    $period_id = base64_decode($_GET['period-id']);
    // : check center
    if ($_SESSION['center_id'] == 0) {
        $sql = "SELECT pl.leave_balance_id, cc.center_id, cc.center_name, emp.employee_id, emp.firstname, emp.surname, emp.leave_entitlement, emp.leave_acrrued_rate, pl.period_id, pl.days_taken, pl.balancebf, pl.balancecf, pd.month_name, pd.month_name, pd.period_start, pd.period_end FROM accounting_period_leave_balances AS pl INNER JOIN employees AS emp ON emp.employee_id = pl.employee_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = pl.period_id WHERE pl.period_id = $period_id;";
    } else {
        $sql = "SELECT pl.leave_balance_id, cc.center_id, cc.center_name, emp.employee_id, emp.firstname, emp.surname, emp.leave_entitlement, emp.leave_acrrued_rate, pl.period_id, pl.days_taken, pl.balancebf, pl.balancecf, pd.month_name, pd.month_name, pd.period_start, pd.period_end FROM accounting_period_leave_balances AS pl INNER JOIN employees AS emp ON emp.employee_id = pl.employee_id INNER JOIN costcenters AS cc ON cc.center_id = emp.center_id INNER JOIN payroll_accounting_periods AS pd ON pd.period_id = pl.period_id WHERE pl.period_id= $period_id AND emp.center_id = {$_SESSION['center_id']};";
    }
}
$result = mysqli_query($link, $sql);
$leave_balances = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
// :
if (empty($leave_balances)) {
    $c_name = 'No leave balances found for this period';
} else {
    $payroll = get__payroll($link, $period_id);
    $c_name = 'Accumulated leave balances for ' . $leave_balances[0]['month_name'] . ' ' . date('Y', strtotime($leave_balances[0]['period_end']));
}
?>

<head>
    <title>Leave Applications | Balances | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <!-- Responsive datatable examples -->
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
                        <h4 class="mb-sm-0 font-size-18">Accounting Period Leave Balances</h4>
                        <div class="row">
                            <label for="period_id" class="col-sm-4 col-form-label ">Select Period:</label>
                            <div class="col-sm-8">
                                <select name="period_id" id="period_switch_select" class="form-select form-control">
                                    <?php foreach ($accounting_periods as $period): ?>
                                        <option value="<?= base64_encode($period['period_id']); ?>"
                                            <?= ($period['period_id'] == $period_id) ? 'selected' : ''; ?>>
                                            <?= $period['month_name'] ?>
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

                                <h4 class="card-title">Leave Balances</h4>
                                <p class="card-title-desc"><?= $c_name; ?></p>

                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Employee Name</th>
                                            <th>Leave entitlement</th>
                                            <th>Accrual Rate</th>
                                            <th>Days Taken</th>
                                            <th>Previous Month Balance</th>
                                            <th>Current Month Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($leave_balances as $bal): ?>
                                            <tr>
                                                <td><?= ucwords($bal['firstname'] . ' ' . $bal['surname']); ?><br><span
                                                        class="badge bg-info"><?= system_id($bal['center_name'], $bal['employee_id']); ?></span>
                                                </td>
                                                <td><?= $bal['leave_entitlement']; ?></td>
                                                <td><?= $bal['leave_acrrued_rate']; ?></td>
                                                <td><?= $bal['days_taken']; ?></td>
                                                <td>
                                                    <?= number_format($bal['balancebf'], 2); ?>&nbsp;&nbsp;&nbsp;
                                                    <button class="btn btn-sm btn-soft-primary edit-balance-btn"
                                                        data-id="<?= $bal["leave_balance_id"]; ?>"
                                                        data-balance="<?= $bal['balancebf']; ?>">
                                                        <i class="mdi mdi-pencil-outline"></i>
                                                    </button>
                                                </td>
                                                <td><?= number_format($bal['balancecf'], 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php include 'layouts/footer.php'; ?>
        </div>
        <!-- end main content-->
        <div class="modal fade" id="editBalanceModal" tabindex="-1" aria-labelledby="editBalanceModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editBalanceModalLabel">Edit Previous Month Balance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editBalanceForm">
                            <input type="hidden" id="leaveBalanceId" name="leaveBalanceId">
                            <div class="mb-3">
                                <label for="newBalance" class="form-label">New Balance</label>
                                <input type="number" class="form-control" id="newBalance" name="newBalance" step="0.01"
                                    required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveBalanceBtn">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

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

    <script src="assets/js/app.js"></script>
    <!-- switch periods -->
    <script>
        let selectElement = document.getElementById('period_switch_select');
        selectElement.addEventListener('change', function () {
            let selectedValue = selectElement.value;
            let url = window.location.href;
            let updatedUrl = url.replace(/([?&])period-id=[^&]*(&|$)/, '$1').replace(/&$/, '');
            updatedUrl += (updatedUrl.indexOf('?') === -1 ? '?' : '') + 'period-id=' + selectedValue; // add or remove &
            window.location.href = updatedUrl;
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editButtons = document.querySelectorAll('.edit-balance-btn');
            const editBalanceModal = document.getElementById('editBalanceModal');
            const saveBalanceBtn = document.getElementById('saveBalanceBtn');
            const leaveBalanceIdInput = document.getElementById('leaveBalanceId');
            const newBalanceInput = document.getElementById('newBalance');

            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const balanceId = this.dataset.id;
                    const currentBalance = this.dataset.balance;

                    leaveBalanceIdInput.value = balanceId;
                    newBalanceInput.value = currentBalance;

                    new bootstrap.Modal(editBalanceModal).show();
                });
            });

            saveBalanceBtn.addEventListener('click', function () {
                const balanceId = leaveBalanceIdInput.value;
                const newBalance = newBalanceInput.value;

                const formData = new FormData();
                formData.append('leaveBalanceId', balanceId);
                formData.append('newBalance', newBalance);

                fetch('includes/leave.inc.update-balance.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        const { success, message } = data;
                        if (success) {
                            toastr.success(message, 'Success');
                            refreshData();
                        } else {
                            toastr.error(message, 'Error');
                        }
                    })
                    .catch(error => {
                        toastr.error('An error occurred, server busy, try again', 'NetworkError');
                    });

                bootstrap.Modal.getInstance(editBalanceModal).hide();
            });
        });
    </script>
    </body>

    </html>