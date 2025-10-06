<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
// Initialize variables
$center_id = $_SESSION['center_id'];

// Get default payroll if no payroll is selected
$default_payroll = getDefaultPayroll($link);
$payroll_id = $default_payroll['payroll_id'];

// Determine period_id and payroll_id from URL parameters
if (isset($_GET['period']) && !empty($_GET['period'])) {
    $period_id = base64_decode($_GET['period']);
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

// Override payroll_id if specified in URL
if (isset($_GET['payroll-id']) && !empty($_GET['payroll-id'])) {
    $payroll_id = base64_decode($_GET['payroll-id']);
}

try {
    // Fetch all required data
    $employees = getActiveEmployees($link, $center_id);
    $transaction_codes = getTransactionCodes($link);
    $custom_transactions = getCustomTransactions($link, $period_id, $center_id);
    $accounting_periods = getPayrollPeriods($link, $payroll_id);
    $payrolls = getAllPayrolls($link); // Make sure you have this function

} catch (Exception $e) {
    error_log("Error in payroll processing: " . $e->getMessage());
    $employees = [];
    $transaction_codes = [];
    $custom_transactions = [];
    $accounting_periods = [];
    $payrolls = [];
}
?>

<head>
    <title>Custom Transactions | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <!-- Select2 -->
    <link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <style>
        #customTransactionsTable_length,
        #customTransactionsTable_filter,
        #customTransactionsTable_paginate {
            display: none;
        }
    </style>
</head>

<?php include 'layouts/body.php'; ?>

<!-- Begin page -->
<div id="layout-wrapper">
    <?php include 'layouts/menu.php'; ?>
    <!-- Start main content -->
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Custom Transactions</h4>
                            <div class="page-title-right">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addCustomTransactionModal">
                                    + Add Transaction
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row mb-2">
                    💡 You can click on tags to view tagged employees or transactions
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Search and Period Filter -->
                                <div class="row mb-2">
                                    <div class="col-sm-6">
                                        <div class="search-box me-2 d-inline-block">
                                            <div class="position-relative">
                                                <input type="text" class="form-control" id="searchTableList"
                                                    placeholder="Search...">
                                                <i class="bx bx-search-alt search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label for="payroll_id" class="form-label">Select Payroll</label>
                                                <select class="form-select" name="payroll_id" id="payroll_id"
                                                    aria-label="Payroll" required>
                                                    <?php foreach ($payrolls as $roll): ?>
                                                        <option value="<?= $roll['payroll_id']; ?>"
                                                            <?= ($roll['payroll_id'] == $payroll_id) ? 'selected' : ''; ?>>
                                                            <?= $roll['payroll_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="period_id" class="form-label">Select Period</label>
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
                                    </div>
                                </div>
                                <!-- main table -->
                                <div class="table-responsive">
                                    <table class="table align-middle table-nowrap table-hover"
                                        id="customTransactionsTable">
                                        <thead class="table-primary">
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Employees Tagged</th>
                                                <th scope="col">Transactions Tagged</th>
                                                <th scope="col">Hours Worked</th>
                                                <th scope="col">Base Hours</th>
                                                <th scope="col">Amount Type</th>
                                                <th scope="col">Base Amount(USD)</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($custom_transactions as $transaction): ?>
                                                <tr>
                                                    <td><?= $transaction['custom_id']; ?></td>
                                                    <td title="Click to view tagged employees">
                                                        <a href="javascript:void(0);"
                                                            onclick="viewEmployees(<?= $transaction['custom_id'] ?>)"
                                                            class="btn btn-link">
                                                            <?= $transaction['employee_count'] ?> employees
                                                        </a>
                                                    </td>
                                                    <td title="Click to view tagged transactions">
                                                        <a href="javascript:void(0);"
                                                            onclick="viewTransactions(<?= $transaction['custom_id'] ?>)"
                                                            class="btn btn-link">
                                                            <?= $transaction['transaction_count'] ?> transactions
                                                        </a>
                                                    </td>
                                                    <td><?= number_format($transaction['worked_hours'], 2) ?></td>
                                                    <td><?= number_format($transaction['base_hours'], 2) ?></td>
                                                    <td><?= $transaction['use_basic'] == '1' ? 'Basic Salary' : 'Custom Amount' ?>
                                                    </td>
                                                    <td><?= $transaction['use_basic'] == '1' ? 'N/A' : number_format($transaction['base_amount'], 2) ?>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-3">
                                                            <a href="javascript:void(0);" class="text-success"
                                                                onclick="editCustomTransaction(<?= $transaction['custom_id'] ?>)">
                                                                <i class="mdi mdi-pencil font-size-18"></i>
                                                            </a>
                                                            <a href="javascript:void(0);" class="text-danger"
                                                                onclick="deleteCustomTransaction(<?= $transaction['custom_id'] ?>)">
                                                                <i class="mdi mdi-delete font-size-18"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- modals start -->
                <!-- Add Custom Transaction Modal -->
                <div class="modal fade" id="addCustomTransactionModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <form id="addCustomTransactionForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Custom Transaction</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Period</label>
                                            <select class="form-select" name="period_id" required>
                                                <?php foreach ($accounting_periods as $period): ?>
                                                    <option value="<?= $period['period_id'] ?>"
                                                        <?= ($period['period_id'] == $period_id) ? 'selected' : '' ?>>
                                                        <?= $period['month_name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Hours worked</label>
                                            <input type="number" class="form-control" name="worked_hours"
                                                placeholder="Hours worked e.g. 100" min="0" step="0.01" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Base Hours</label>
                                            <input type="number" class="form-control" name="base_hours" value="176"
                                                min="0" step="0.01" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Amount Type</label>
                                            <select class="form-select" name="use_basic" id="amountType" required>
                                                <option value="1">Use Basic Salary</option>
                                                <option value="0">Use Custom Amount</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Base Amount (USD)</label>
                                            <input type="number" class="form-control" name="base_amount" id="baseAmount"
                                                min="0" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Employees</label>
                                        <select class="select2-multiple" name="employees[]" multiple required>
                                            <option value="all">All Employees</option>
                                            <?php foreach ($employees as $emp): ?>
                                                <option value="<?= $emp['employee_id'] ?>">
                                                    <?= htmlspecialchars($emp['firstname'] . ' ' . $emp['surname']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Transaction Codes</label>
                                        <select class="select2-multiple" name="transaction_codes[]" multiple required>
                                            <?php foreach ($transaction_codes as $code): ?>
                                                <option value="<?= $code['code_id'] ?>">
                                                    <?= htmlspecialchars($code['code_number'] . ' - ' . $code['code_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Transaction</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Edit Custom Transaction Modal -->
                <div class="modal fade" id="editCustomTransactionModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <form id="editCustomTransactionForm">
                            <input type="hidden" name="custom_id" id="editCustomId">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Custom Transaction</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Period</label>
                                            <select class="form-select" name="period_id" id="editPeriodId" required>
                                                <?php foreach ($accounting_periods as $period): ?>
                                                    <option value="<?= $period['period_id'] ?>">
                                                        <?= $period['month_name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Hours worked</label>
                                            <input type="number" class="form-control" name="worked_hours"
                                                id="editWorkedHours" min="0" step="0.01" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Base Hours</label>
                                            <input type="number" class="form-control" name="base_hours"
                                                id="editBaseHours" min="0" step="0.01" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Amount Type</label>
                                            <select class="form-select" name="use_basic" id="editUseBasic" required>
                                                <option value="1">Use Basic Salary</option>
                                                <option value="0">Use Custom Amount</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Base Amount(USD)</label>
                                            <input type="number" class="form-control" name="base_amount"
                                                id="editBaseAmount" min="0" step="0.01">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Employees</label>
                                        <select class="select2-multiple" name="employees[]" id="editEmployees" multiple
                                            required>
                                            <option value="all">All Employees</option>
                                            <?php foreach ($employees as $emp): ?>
                                                <option value="<?= $emp['employee_id'] ?>">
                                                    <?= htmlspecialchars($emp['firstname'] . ' ' . $emp['surname']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Transaction Codes</label>
                                        <select class="select2-multiple" name="transaction_codes[]"
                                            id="editTransactionCodes" multiple required>
                                            <?php foreach ($transaction_codes as $code): ?>
                                                <option value="<?= $code['code_id'] ?>">
                                                    <?= htmlspecialchars($code['code_number'] . ' - ' . $code['code_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Update Transaction</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- View Employees Modal -->
                <div class="modal fade" id="employeesModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tagged Employees</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-centered table-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Employee ID</th>
                                                <th>Name</th>
                                            </tr>
                                        </thead>
                                        <tbody id="employeesTableBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- View Transactions Modal -->
                <div class="modal fade" id="transactionsModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tagged Transactions</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-centered table-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Code</th>
                                                <th>Name</th>
                                            </tr>
                                        </thead>
                                        <tbody id="transactionsTableBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modals end -->

            </div>
        </div>
    </div>
</div>

<?php include 'layouts/vendor-scripts.php'; ?>
<script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/libs/select2/js/select2.min.js"></script>

<!-- App js -->
<script src="assets/js/app.js"></script>

<script>
    $(document).ready(function () {
        // Initialize Select2
        function initializeSelect2(modalId) {
            $(`${modalId} .select2-multiple`).select2({
                dropdownParent: $(modalId),
                width: '100%',
                placeholder: "Select items..."
            });
        }

        // Initialize DataTable
        const table = $('#customTransactionsTable').DataTable({
            "pageLength": 10,
            "ordering": true
        });

        // Search functionality
        $('#searchTableList').on('keyup', function () {
            table.search(this.value).draw();
        });

        // Period switch handler
        $('#period_switch_select').change(function () {
            let selectedPeriod = $(this).val();
            let selectedPayroll = $('#payroll_id').val();
            window.location.href = 'payroll-custom-transactions.php?period=' + selectedPeriod + '&payroll-id=' + btoa(selectedPayroll);
        });

        // Modal Event Handlers
        $('#addCustomTransactionModal, #editCustomTransactionModal').on({
            'shown.bs.modal': function () {
                initializeSelect2(`#${this.id}`);
            },
            'hidden.bs.modal': function () {
                $(this).find('select').select2('destroy');
                $(this).find('form')[0].reset();
            }
        });

        // Form Submit Handlers
        $('#addCustomTransactionForm').submit(function (e) {
            e.preventDefault();
            submitForm(this, 'includes/custom-transaction.inc.add.php');
        });

        $('#editCustomTransactionForm').submit(function (e) {
            e.preventDefault();
            submitForm(this, 'includes/custom-transaction.inc.update.php');
        });

        function submitForm(form, url) {
            const formData = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        toastr.success(data.message);
                        refreshData();
                    } else {
                        toastr.error(data.message);
                    }
                }
            });
        }
        handleAmountTypeToggle('#addCustomTransactionModal');
        handleAmountTypeToggle('#editCustomTransactionModal');
    });

    // Custom Transaction Management Functions
    function editCustomTransaction(customId) {
        $.ajax({
            url: 'includes/custom-transaction.inc.get.php',
            type: 'POST',
            data: { custom_id: customId },
            success: function (response) {
                const data = JSON.parse(response);
                if (data.success) {
                    const transaction = data.data;

                    // Populate form fields
                    $('#editCustomId').val(transaction.custom_id);
                    $('#editPeriodId').val(transaction.period_id);
                    $('#editWorkedHours').val(transaction.worked_hours);
                    $('#editBaseHours').val(transaction.base_hours);

                    // Set amount type and base amount
                    $('#editCustomTransactionModal select[name="use_basic"]').val(transaction.use_basic);
                    const baseAmountInput = $('#editCustomTransactionModal input[name="base_amount"]');
                    baseAmountInput.val(transaction.base_amount);
                    baseAmountInput.prop('disabled', transaction.use_basic === '1');

                    // Set other fields as before
                    $('#editEmployees').val(data.employees).trigger('change');
                    $('#editTransactionCodes').val(data.transaction_codes).trigger('change');

                    $('#editCustomTransactionModal').modal('show');
                }
            }
        });
    }

    function viewEmployees(customId) {
        $.ajax({
            url: 'includes/custom-transaction.inc.get-employees.php',
            type: 'POST',
            data: { custom_id: customId },
            success: function (response) {
                const data = JSON.parse(response);
                if (data.success) {
                    const tbody = data.data.map(emp =>
                        `<tr>
                        <td>${emp.modified_employee_id}</td>
                        <td>${emp.firstname} ${emp.surname}</td>
                    </tr>`
                    ).join('');

                    $('#employeesTableBody').html(tbody);
                    $('#employeesModal').modal('show');
                }
            }
        });
    }

    function viewTransactions(customId) {
        $.ajax({
            url: 'includes/custom-transaction.inc.get-transactions.php',
            type: 'POST',
            data: { custom_id: customId },
            success: function (response) {
                const data = JSON.parse(response);
                if (data.success) {
                    const tbody = data.data.map(trans =>
                        `<tr>
                        <td>${trans.code_number}</td>
                        <td>${trans.code_name}</td>
                    </tr>`
                    ).join('');

                    $('#transactionsTableBody').html(tbody);
                    $('#transactionsModal').modal('show');
                }
            }
        });
    }

    function deleteCustomTransaction(customId) {
        if (confirm('Are you sure you want to delete this custom transaction?')) {
            $.ajax({
                url: 'includes/custom-transaction.inc.delete.php',
                type: 'POST',
                data: { custom_id: customId },
                success: function (response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        toastr.success(data.message);
                        location.reload();
                    } else {
                        toastr.error(data.message);
                    }
                }
            });
        }
    }

    // Amount Type Toggle Function
    function handleAmountTypeToggle(modalId) {
        $(`${modalId} select[name="use_basic"]`).change(function () {
            const useBasic = $(this).val() === '1';
            $(`${modalId} input[name="base_amount"]`).prop('disabled', useBasic);
            if (useBasic) {
                $(`${modalId} input[name="base_amount"]`).val('');
            }
        });
    }

    // 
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