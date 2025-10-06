<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
// Initialize variables
$c_name = 'Latest Payslips';
$period_id = null;
$payroll_id = null;
$payslips = [];
// 
try {
    // Get default payroll if no payroll is selected
    $default_payroll = getDefaultPayroll($link);
    $payroll_id = $default_payroll['payroll_id'];

    // Check if period and payroll are specified in URL
    if (isset($_GET['period-id']) && !empty($_GET['period-id'])) {
        $period_id = base64_decode($_GET['period-id']);
        $payroll_id = base64_decode($_GET['payroll-id']);
    } else {
        // Get active period for default payroll
        $active_period = $current_active_period['period_id'] ?? null;
        if ($active_period) {
            $period_id = $active_period;
        } else {
            // Get latest period for default payroll if no active period
            $periods = getPayrollPeriods($link, $payroll_id);
            if (!empty($periods)) {
                $period_id = end($periods)['period_id'];
            }
        }
    }
    // Get payroll information
    $payroll = get__payroll($link, $period_id);
    $currency_arr = !empty($payroll['payroll_currency']) ?
        explode("+", $payroll['payroll_currency']) :
        [];
    // Get accounting periods for selected payroll
    $accounting_periods = getPayrollPeriods($link, $payroll_id);
    // Get payslips
    if ($period_id) {
        $payslips = getPayslips($link, $period_id, $_SESSION['center_id']);

        // Set content name based on payslips
        if (empty($payslips)) {
            $c_name = 'No payslips found for this period';
        } else {
            $c_name = 'Payslip for ' . $payslips[0]['month_name'] . ' ' .
                date('Y', strtotime($payslips[0]['period_end']));
        }
    }

    // Get additional data
    $earning_codes = getCodeByCategory($link, 'Earning');
    $deduction_codes = getCodeByCategory($link, 'Deduction');
    $exchange_rate = periodExchangeRate($link, $period_id);

} catch (Exception $e) {
    // Handle any errors
    error_log("Error in payroll processing: " . $e->getMessage());
    $c_name = 'Error loading payslips';
}
?>

<head>
    <title>Generate Payslips | Payslips | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <style>
        #offcanvasPayslipItems {
            width: 100% !important;
        }

        .offcanvas {
            -webkit-transition: -webkit-transform 1.0s ease-in-out !important;
            transition: -webkit-transform 1.0s ease-in-out !important;
            transition: transform 1.0s ease-in-out !important;
            transition: transform 1.0s ease-in-out, -webkit-transform 1.0s ease-in-out !important;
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
                        <h4 class="mb-sm-0 font-size-18">Generate Payslip</h4>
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
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-6">
                                        <h4 class="card-title"><?= $c_name; ?></h4>
                                        <p class="card-title-desc">Add or remove payslip transactions here</p>
                                    </div>
                                    <div class="col-6 text-end">
                                        <?php if (!empty($payslips)): ?>
                                            <button type="button" class="btn btn-primary btn-sm waves-effect waves-light"
                                                data-bs-toggle="modal" data-bs-target="#notesModal">
                                                <i class="bx bx-chat font-size-16 align-middle me-2"></i>Add Payslip Notes
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Employee Name</th>
                                            <th>Position</th>
                                            <th>Department</th>
                                            <th>Basic Salary(USD)</th>
                                            <th>Basic Salary(ZWG)</th>
                                            <th>Notes</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($payslips as $slip): ?>
                                            <tr>
                                                <td><?= ucwords($slip['firstname'] . ' ' . $slip['surname']); ?><br><span
                                                        class="badge bg-info"><?= shortenToInitials($slip['center_name']) . str_pad($slip['employee_id'], 4, '0', STR_PAD_LEFT); ?></span>
                                                </td>
                                                <td><?= ucwords($slip['position_name']); ?></td>
                                                <td><?= ucwords($slip['dept_name']); ?></td>
                                                <td><?= number_format(getPayslipBasicSalaries($link, $slip['payslip_id'], 'USD'), 2); ?>
                                                </td>
                                                <td><?= number_format(getPayslipBasicSalaries($link, $slip['payslip_id'], 'ZWL'), 2); ?>
                                                </td>
                                                <td>
                                                    <a class="text-muted" href="javascript:void(0);"
                                                        onclick="showNotesModal('<?= $slip['payslip_id'] ?>', '<?= htmlspecialchars($slip['payslip_notes'] ?? '') ?>')">
                                                        <i class="bx bx-edit-alt font-size-16 float-end"></i>
                                                        <?= truncate_text($slip['payslip_notes'] ?: 'Add payslip notes', 20); ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <div>
                                                        <ul class="list-unstyled hstack gap-1 mb-0 font-size-16">
                                                            <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                data-bs-title="Add Transactions"> <a
                                                                    href="javascript:void(0);" data-bs-toggle="offcanvas"
                                                                    data-bs-target="#offcanvasPayslipItems"
                                                                    onclick="showAddTransactionsCanvas('<?= base64_encode($slip['payslip_id']); ?>', '<?= base64_encode($slip['period_id']); ?>')"
                                                                    class="btn btn-sm btn-soft-success"><i
                                                                        class="bx bx-plus-circle font-size-16"></i></a>
                                                            </li>
                                                            <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                data-bs-title="View Payslip"> <a target="_blank"
                                                                    href="payroll-view-payslip.php?payslip-id=<?= base64_encode($slip['payslip_id']); ?>"
                                                                    class="btn btn-sm btn-soft-info"><i
                                                                        class="bx bx-link-external font-size-16"></i></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->
                <!-- off canvas start -->
                <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasPayslipItems"
                    aria-labelledby="offcanvasPayslipItemsLabel">
                    <div class="offcanvas-header bg-primary">
                        <h5 class="offcanvas-title text-white" id="offcanvasWithBothOptionsLabel">Payslip Transactions
                        </h5>
                        <span role="button" class="btn btn-primary btn-sm" data-bs-dismiss="offcanvas"
                            aria-label="Close">Close</span>
                    </div>
                    <div class="offcanvas-body">
                        <form id="offCanvasPayrollForm" method="post">
                            <div class="details">
                                <input type="hidden" name="payslip_id" id="payslip_id_on_canvas">
                                <input type="hidden" name="basic_salary" id="basic_salary_input">
                                <input type="hidden" name="basic_salary_usd" id="basic_salary_usd_input">
                                <input type="hidden" name="payroll_currency" id="payroll_currency_input">
                                <input type="hidden" name="period_id" id="payroll_period_id_input">
                                <div class="table-responsive">
                                    <table class="table table-nowrap mb-0">
                                        <tbody id="payroll_details"></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="mt-3">
                                <h5>Earnings</h5>
                            </div>
                            <div class="form-group row mt-4 mb-4" id="earnings_container">
                                <!-- earnings section -->
                            </div>
                            <div class="form-group row mb-2">
                                <div class="col-lg-5">
                                    <button type="button" id="addEarningBtn" class="btn btn-primary">+ Add
                                        Earnings</button>
                                </div>
                            </div>
                            <hr>
                            <div class="mt-3">
                                <h5>Deductions</h5>
                            </div>
                            <div class="form-group row mt-4 mb-4" id="deductions_container">
                                <!-- deductions section -->
                            </div>
                            <div class="form-group row mb-2">
                                <div class="col-lg-5">
                                    <button type="button" id="addDeductionBtn" class="btn btn-primary">+ Add
                                        Deductions</button>
                                </div>
                            </div>
                            <div class="row text-center">
                                <div id="submitArea">
                                    <button type="submit" class="btn btn-success waves-effect btn-label waves-light"><i
                                            class="bx bx-check-double label-icon"></i> Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- off canvas end -->
                <!-- over period warning -->
                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content card bg-warning text-white-50 border-0">
                            <div class="">
                                <div class="card-body">
                                    <h5 class="mb-4 text-white"><i class="mdi mdi-alert-outline me-3"></i>Period Over
                                    </h5>
                                    <p class="card-text">Please note that this period over, adding changes at this point
                                        will affect the whole payroll.</p>
                                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Yes, I
                                        understood</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Payslip Notes Modal -->
                <div class="modal fade" id="notesModal" tabindex="-1" aria-labelledby="notesModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="notesModalLabel">Add Payslip Notes</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form id="payslipNotesForAllForm" method="post">
                                <div class="modal-body">
                                    <input type="hidden" id="period_id" name="period_id" value="<?= $period_id; ?>">
                                    <div class="mb-3">
                                        <label for="payslipNotes" class="form-label">Notes</label>
                                        <textarea class="form-control" id="payslipNotes" name="payslip_notes" rows="3"
                                            placeholder="Leave here empty to remove the notes on all payslips..."></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save
                                        Notes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- End Payslip Notes Modal -->

                <!-- Modal for editing payslip notes -->
                <div class="modal fade" id="payslipNotesModal" tabindex="-1" aria-labelledby="payslipNotesModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="payslipNotesModalLabel">Payslip Notes</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="payslipNotesForm" method="post">
                                    <input type="hidden" id="payslip_id" name="payslip_id">
                                    <div class="mb-3">
                                        <textarea class="form-control" id="payslip_notes" name="payslip_notes"
                                            placeholder="Leave here empty to remove note on the payslip..."
                                            rows="4"></textarea>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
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
    <script src="assets/js/custom.payroll.repeater.js"></script>
    <script>
        // : populate off canvass with payslip details
        function showAddTransactionsCanvas(payslip_id, period_id) {
            sessionStorage.setItem('_empDATA', {});
            fetch(`includes/payslip.inc.fetch.details.php?payslip_id=${payslip_id}&period_id=${period_id}`, {
                method: 'GET',
                headers: {
                    'Cache-Control': 'no-cache, no-store, must-revalidate',
                    'Pragma': 'no-cache',
                    'Expires': '0'
                }
            })
                .then(response => response.json()) // Parse the response body as JSON
                .then(data => {
                    const {
                        success,
                        message,
                    } = data;
                    if (success == true) {
                        // add payroll details
                        let payroll_details = document.getElementById('payroll_details');
                        let earnings_container = document.getElementById('earnings_container');
                        let deductions_container = document.getElementById('deductions_container');
                        // : pass payslip id
                        document.getElementById('payslip_id_on_canvas').value = message[0].payslip_id;
                        document.getElementById('basic_salary_input').value = message[0].basic_salary;
                        document.getElementById('basic_salary_usd_input').value = message[0].basic_salary_usd;
                        document.getElementById('payroll_currency_input').value = message[0].payroll_currency;
                        document.getElementById('payroll_period_id_input').value = message[0].period_id;
                        // SET EMPLOYEE DATA in session
                        sessionStorage.setItem('_empDATA', JSON.stringify(message));
                        payroll_details.innerHTML = '';
                        // : payslip headings section
                        payroll_details.innerHTML = `
                        <tr>
                            <th scope="row">Payroll Name :</th>
                            <td>${message[0].payroll_name} - ${zwlToZWG(message[0].payroll_currency)}</td>
                        </tr>
                        <tr>
                            <th scope="row">Month :</th>
                            <td>${message[0].month_name} ${new Date(message[0].period_end).getFullYear()}</td>
                        </tr>
                        <tr>
                            <th scope="row">Employee Name :</th>
                            <td>${message[0].firstname} ${message[0].surname}</td>
                        </tr>
                        <tr>
                            <th scope="row">Department :</th>
                            <td>${message[0].dept_name}</td>
                        </tr>
                  `;

                        earnings_container.innerHTML = '';
                        deductions_container.innerHTML = '';

                        //   lets try prepending the earning section
                        const earningsArr = message.filter(item => item.transaction_effect === "+");
                        //   lets try prepending the earning section
                        const deductionsArr = message.filter(item => item.transaction_effect === "-" && item.is_editable === "1");
                        // Usage
                        createFormSection(earnings_container, earningsArr, '+', <?= json_encode($earning_codes); ?>);
                        createFormSection(deductions_container, deductionsArr, '-', <?= json_encode($deduction_codes); ?>);

                        // hide passed or future periods
                        // hide stuff here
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
                                        // $('#addDeductionBtn').hide();
                                        // $('#addEarningBtn').hide();
                                        // $('#submitArea').hide();
                                        // $('.bx-x').hide();
                                        // $('#staticBackdrop').modal('show');
                                    }
                                } else {
                                    toastr.error(message, 'Error');
                                }
                            })
                            .catch(function (error) {
                                toastr.error('An error occurred, while validating current period data', 'NetworkError');
                            });

                    } else {
                        toastr.error(message, 'Error');
                    }
                })
                .catch(error => {
                    // Handle any errors that occurred during the fetch
                    toastr.error('An error occurred connecting to network', 'Error');
                    console.log(error);
                });

        }
        // dynamic forms
        function createFormSection(container, items, effect, transaction_codes) {
            container.innerHTML = '';
            const currency_arr = <?= json_encode($currency_arr); ?>;
            items.forEach((item, index) => {
                let code_id = item.code_id;
                let selectId = `select_code_${code_id}_${Math.random().toString(36).substr(2, 9)}`;
                let selectTransactionId = `select_transaction_${code_id}_${Math.random().toString(36).substr(2, 9)}`;

                // Create the HTML for the row
                let div = document.createElement('div');
                div.className = 'form-repeater row align-items-center';
                div.setAttribute('onchange', 'calculateEmployeeAmount(this);');
                div.setAttribute('onkeyup', 'calculateEmployeeAmount(this);');
                div.innerHTML = `
                    <div class="col-lg-2">
                        <label>${index === 0 ? 'Transaction Code' : ''}</label>
                        <select class="form-select" id="${selectId}" name="code_id[]">
                        <option value="">Choose transaction</option>
                        ${transaction_codes.map(code => `<option value="${code.code_id}">${code.code_name}</option>`).join('')}
                        </select>
                    </div>
                    <input type="hidden" name="code_number[]" value="${item.code_number}"/>
                    <div class="col-lg-2">
                        <label>${index === 0 ? 'Currency' : ''}</label>
                        <select id="${selectTransactionId}" name="transaction_currency[]" class="form-select">
                        ${currency_arr.length > 1 ? '<option value="">Choose currency</option>' : ''}
                        ${currency_arr.map(currency => `<option value="${currency.trim()}">${zwlToZWG(currency.trim())}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-lg-1">
                        <label>${index === 0 ? 'Interval' : ''}</label>
                        <select class="form-select" name="time_type[]" onchange="toggleTimeInput(this)">
                        <option value="hours" ${item.hours_worked > 0 ? 'selected' : ''}>Hours</option>
                        <option value="days" ${item.days_worked > 0 ? 'selected' : ''}>Days</option>
                        </select>
                    </div>
                    <div class="col-lg-1">
                        <label>${index === 0 ? 'Hours' : ''}</label>
                        <input type="number" class="form-control" name="hours_worked[]" step="0.01" value="${item.hours_worked ?? 0}" placeholder="0.00">
                    </div>
                    <div class="col-lg-1">
                        <label>${index === 0 ? 'Days' : ''}</label>
                        <input type="number" class="form-control" name="days_worked[]" step="0.01" value="${item.days_worked ?? 0}" placeholder="0.00" readonly>
                    </div>
                    <div class="col-lg-2">
                        <label>${index === 0 ? 'Employee Amount' : ''}</label>
                        <input type="number" class="form-control" name="employee_amount[]" value="${item.employee_amount ?? 0}" step="0.01" placeholder="0.00">
                    </div>
                    <div class="col-lg-2">
                        <label>${index === 0 ? 'Employer Amount' : ''}</label>
                        <input type="number" class="form-control" name="employer_amount[]" value="${item.employer_amount ?? 0}" step="0.01" placeholder="0.00">
                    </div>
                    <div class="col-lg-1 mt-2">
                        <i class="bx bx-x bx-lg text-danger" id="remove" type="button"></i>
                    </div>
                    <input type="hidden" name="transaction_effect[]" value="${effect}">
                    `;

                container.appendChild(div);

                // Set values for existing items
                const selectBox = document.getElementById(selectId);
                const selecTransactionBox = document.getElementById(selectTransactionId);
                selectBox.value = item.code_id;
                selecTransactionBox.value = item.transaction_currency;

                // Disable employee amount input for overtime
                if (selectBox.options[selectBox.selectedIndex].text.trim().startsWith("Overtime")) {
                    let targetEmpInput = selectBox.closest('.form-repeater').querySelector('input[name="employee_amount[]"]');
                    targetEmpInput.setAttribute('readonly', true);
                }
            });

            // Add initial form section if array is empty
            if (items.length === 0) {
                let div = document.createElement('div');
                div.className = 'form-repeater row align-items-center';
                div.setAttribute('onchange', 'calculateEmployeeAmount(this);');
                div.setAttribute('onkeyup', 'calculateEmployeeAmount(this);');
                div.innerHTML = `
                <div class="col-lg-2">
                <label>Transaction Code</label>
                <select class="form-select" name="code_id[]">
                    <option value="">Choose transaction</option>
                    ${transaction_codes.map(code => `<option value="${code.code_id}">${code.code_name}</option>`).join('')}
                </select>
                </div>
                 <input type="hidden" name="code_number[]"/>
                <div class="col-lg-2">
                <label>Currency</label>
                <select name="transaction_currency[]" class="form-select">
                    ${currency_arr.length > 1 ? '<option value="">Choose currency</option>' : ''}
                    ${currency_arr.map(currency => `<option value="${currency.trim()}">${zwlToZWG(currency.trim())}</option>`).join('')}
                </select>
                </div>
                <div class="col-lg-1">
                <label>Interval</label>
                <select class="form-select" name="time_type[]" onchange="toggleTimeInput(this)">
                    <option value="hours">Hours</option>
                    <option value="days">Days</option>
                </select>
                </div>
                <div class="col-lg-1">
                <label>Hours</label>
                <input type="number" class="form-control" name="hours_worked[]" step="0.01" value="0" placeholder="0.00">
                </div>
                <div class="col-lg-1">
                <label>Days</label>
                <input type="number" class="form-control" name="days_worked[]" step="0.01" value="0" placeholder="0.00" readonly>
                </div>
                <div class="col-lg-2">
                <label>Employee Amount</label>
                <input type="number" class="form-control" name="employee_amount[]" step="0.01" value="0" placeholder="0.00">
                </div>
                <div class="col-lg-2">
                <label>Employer Amount</label>
                <input type="number" class="form-control" name="employer_amount[]" step="0.01" value="0" placeholder="0.00">
                </div>
                <div class="col-lg-1 mt-2">
                <i class="bx bx-x bx-lg text-danger" id="remove" type="button"></i>
                </div>
                <input type="hidden" name="transaction_effect[]" value="${effect}">
            `;
                container.appendChild(div);
            }
        }

        // : submit payslip transactions
        document.getElementById('offCanvasPayrollForm').addEventListener('submit', function (event) {
            event.preventDefault();
            var formData = new FormData(this);
            fetch('includes/payslip.inc.transactions.save.php', {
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
                        // refreshData();
                    } else {
                        toastr.error(message, 'Error');
                    }
                })
                .catch(error => {
                    toastr.error('An error occurred, while saving payslip transactions', 'NetworkError');
                });
        });
    </script>
    <!-- switch periods -->
    <script>
        let selectElement = document.getElementById('period_switch_select');
        selectElement.addEventListener('change', function () {
            let selectedPeriodId = selectElement.value;
            let selectedPayrollId = btoa(document.getElementById('payroll_id').value); // Get current payroll ID

            // Construct new URL with both period and payroll IDs
            let baseUrl = window.location.href.split('?')[0]; // Get base URL without parameters
            let newUrl = `${baseUrl}?period-id=${selectedPeriodId}&payroll-id=${selectedPayrollId}`;

            window.location.href = newUrl;
        });
        // :
        // Function to toggle between hours and days inputs
        function toggleTimeInput(select) {
            const row = select.closest('.form-repeater');
            const hoursInput = row.querySelector('input[name="hours_worked[]"]');
            const daysInput = row.querySelector('input[name="days_worked[]"]');

            if (select.value === 'hours') {
                hoursInput.removeAttribute('readonly');
                daysInput.setAttribute('readonly', true);
                daysInput.value = 0;
            } else {
                hoursInput.setAttribute('readonly', true);
                daysInput.removeAttribute('readonly');
                hoursInput.value = 0;
            }
            calculateEmployeeAmount(row);
        }

        // Function to calculate employee amount
        function calculateEmployeeAmount(row) {
            const codeIdSelect = row.querySelector('select[name="code_id[]"]');
            const timeTypeSelect = row.querySelector('select[name="time_type[]"]');
            const hoursWorkedInput = row.querySelector('input[name="hours_worked[]"]');
            const daysWorkedInput = row.querySelector('input[name="days_worked[]"]');
            const employeeAmountInput = row.querySelector('input[name="employee_amount[]"]');
            const transactionCurrencySelect = row.querySelector('select[name="transaction_currency[]"]');

            const empData = JSON.parse(sessionStorage.getItem('_empDATA') || '[]');
            const filteredZWLData = empData.filter(obj => obj.code_id === 1 && obj.transaction_currency === 'ZWL')[0] || {};
            const filteredUSDData = empData.filter(obj => obj.code_id === 1 && obj.transaction_currency === 'USD')[0] || {};

            const currentPeriodId = <?= $current_active_period['period_id'] ?? 0 ?>;
            const exchange_rate = <?= $exchange_rate['exchange_amount'] ?? 0 ?>;
            const pensionRate = <?= (float) PENSION_RATE; ?>

            const isCurrentPeriod = currentPeriodId === empData[0]?.period_id;
            const isUSD = transactionCurrencySelect.value === 'USD';

            const getRateOfPay = () => {
                const usdRate = isCurrentPeriod ?
                    filteredUSDData.rate_of_pay_usd || filteredUSDData.basic_salary_usd :
                    filteredUSDData.employee_amount || filteredUSDData.basic_salary_usd;

                const zwlRate = isCurrentPeriod ?
                    filteredZWLData.rate_of_pay_zwl || filteredZWLData.basic_salary :
                    filteredZWLData.employee_amount || filteredZWLData.basic_salary;

                return isUSD ? (usdRate || (zwlRate / exchange_rate)) : (zwlRate || (usdRate * exchange_rate));
            };

            const rateOfPay = getRateOfPay();
            const averageWorkingDays = filteredZWLData.average_working_days || filteredUSDData.average_working_days || 22; // Default to 22 if not set
            const averageWorkingHours = filteredZWLData.day_working_hours || filteredUSDData.day_working_hours || 8; // Default to 8 if not set

            const selectedOption = codeIdSelect.options[codeIdSelect.selectedIndex].text.trim();
            const timeType = timeTypeSelect.value;
            const timeValue = timeType === 'hours' ? parseFloat(hoursWorkedInput.value) : parseFloat(daysWorkedInput.value) * averageWorkingHours;

            let calculatedValue = 0;

            if (selectedOption.startsWith("Overtime")) {
                const overtimeRate = extractOvertimeRate(selectedOption);
                calculatedValue = (rateOfPay * overtimeRate * timeValue) / (averageWorkingDays * averageWorkingHours);
            } else if (selectedOption.startsWith("CILL")) {
                const daysEntered = timeType === 'days' ? parseFloat(daysWorkedInput.value) : timeValue / averageWorkingHours;
                calculatedValue = (daysEntered / averageWorkingDays) * rateOfPay;
            } else if (selectedOption.startsWith("Pension")) {
                calculatedValue = pensionRate * rateOfPay;
            }

            if (calculatedValue !== 0) {
                employeeAmountInput.value = calculatedValue.toFixed(2);
                employeeAmountInput.setAttribute('readonly', true);
            } else {
                employeeAmountInput.removeAttribute('readonly');
            }
            // : vehicle benefit calculations, by default is USD, then to get the ZWL figure, multiply by the exchange rate
            // : refresh tip
            const benefitTip = document.querySelector('.benefit-tip');
            if (benefitTip) {
                benefitTip.parentNode.removeChild(benefitTip);
            }
            // : vehicle benefit calculations
            if (selectedOption.toLowerCase().includes('vehicle benefit')) {
                const engineCapacity = empData[0]?.vehicle_engine_capacity;
                const tip = !engineCapacity || engineCapacity === 0 ? 'Please set engine capacity in master file' : 'Engine Capacity: ' + engineCapacity;
                const tipHTML = `<small class="text-info benefit-tip">${tip}</small >`;
                codeIdSelect.insertAdjacentHTML('afterend', tipHTML);
                // 
                getEngineCapacityAmount(engineCapacity)
                    .then(result => {
                        const vehicleBenefit = result?.amount;
                        employeeAmountInput.value = isUSD ? vehicleBenefit : (vehicleBenefit * exchange_rate).toFixed(2);
                    })
                    .catch(error => {
                        console.error(error);
                    });

            }


        }

        function extractOvertimeRate(str) {
            const matches = str.match(/\d+(\.\d+)?/g);
            return matches ? parseFloat(matches[0], 10) : 1.0; // Default to 1.0 if no rate is found
        }
        // fetch engine capacity value
        function getEngineCapacityAmount(capacity) {
            return fetch('includes/employee.engine-capacity.inc.php', {
                method: 'POST',
                body: JSON.stringify({ capacity })
            })
                .then(response => response.json())
                .then(data => {
                    const { success, message } = data;
                    if (success === true) {
                        return message;
                    } else {
                        toastr.error(message, 'Fetch Error');
                        return 0;
                    }
                })
                .catch(error => {
                    toastr.error('An error connecting to network, server might be busy', 'NetworkError');
                    return 0;
                });
        }
        // 
        //   PAYSLIP NOTES FUNCTIONALITIES
        // Function to show modal with existing notes
        function showNotesModal(payslipId, existingNotes) {
            const modal = new bootstrap.Modal(document.getElementById('payslipNotesModal'));
            document.getElementById('payslip_id').value = payslipId;
            document.getElementById('payslip_notes').value = existingNotes;
            modal.show();
        }

        // Handle notes form submission
        function submitFormData(url, formData) {
            return fetch(url, {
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
                    toastr.error('An error occurred while submitting the form', 'NetworkError');
                });
        }
        // Handle individualform submission
        document.getElementById('payslipNotesForm').addEventListener('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            submitFormData("includes/payslip.notes.individual.inc.php", formData);
        });
        // handle for all form submission
        document.getElementById('payslipNotesForAllForm').addEventListener('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            submitFormData("includes/payslip.notes.all.inc.php", formData);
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