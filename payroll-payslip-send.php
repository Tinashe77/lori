<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
// Initialize variables
$c_name = 'Send Payslips';
$period_id = null;
$payroll_id = null;
$payslips = [];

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

    // Get accounting periods for selected payroll
    $accounting_periods = getPayrollPeriods($link, $payroll_id);

    // Get payslips
    if ($period_id) {
        $payslips = getPayslips($link, $period_id, $_SESSION['center_id']);

        // Set content name based on payslips
        if (empty($payslips)) {
            $c_name = 'No payslips found for this period';
        } else {
            $c_name = 'Send Payslips for ' . $payslips[0]['month_name'] . ' ' .
                date('Y', strtotime($payslips[0]['period_end']));
        }

        // Get email logs for this period
        $email_logs = getPayslipEmailLogs($link, $period_id);
    }

} catch (Exception $e) {
    // Handle any errors
    error_log("Error in payroll email processing: " . $e->getMessage());
    $c_name = 'Error loading payslips';
}

// Function to get payslip email logs
function getPayslipEmailLogs($link, $period_id)
{
    $sql = "SELECT * FROM payslip_email_logs WHERE period_id = ? ORDER BY created_at DESC";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $period_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>

<head>
    <title>Send Payslips | Lorimak - HR & Payroll</title>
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
        .password-toggle {
            cursor: pointer;
        }

        .send-progress {
            display: none;
        }

        .password-toggle-eye {
            cursor: pointer;
            margin-left: 5px;
            color: #556ee6;
        }

        .password-toggle-eye:hover {
            color: #2a3eb1;
        }

        .password-field {
            display: flex;
            align-items: center;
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
                        <h4 class="mb-sm-0 font-size-18"><?= $c_name; ?></h4>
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

                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-6">
                                        <h4 class="card-title">Payslip Email Distribution</h4>
                                        <p class="card-title-desc">Send encrypted payslips to employees via email</p>
                                    </div>
                                    <div class="col-6 text-end">
                                        <?php if (!empty($payslips)): ?>
                                            <div class="btn-group">
                                                <button type="button" id="sendAllBtn"
                                                    class="btn btn-primary waves-effect waves-light">
                                                    <i class="bx bx-mail-send font-size-16 align-middle me-2"></i>Send All
                                                    Payslips
                                                </button>
                                                <button type="button" id="sendMissingBtn"
                                                    class="btn btn-info waves-effect waves-light ms-2">
                                                    <i class="bx bx-mail-send font-size-16 align-middle me-2"></i><span>Send
                                                        Missing or Failed</span>
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Sending progress bar -->
                                <div class="row send-progress mb-4" id="sendingProgress">
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <h5 class="text-info"><i
                                                    class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>Sending
                                                payslips in progress</h5>
                                            <div class="progress mt-2">
                                                <div id="emailProgressBar"
                                                    class="progress-bar progress-bar-striped progress-bar-animated"
                                                    role="progressbar" style="width: 0%"></div>
                                            </div>
                                            <p class="mt-2 mb-0">
                                                Sent: <span id="emailsSent">0</span> / <span id="totalEmails">0</span>
                                                <button id="cancelSendingBtn"
                                                    class="btn btn-sm btn-danger float-end">Cancel</button>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payslips table -->
                                <div class="table-responsive">
                                    <table id="payslip-table" class="table table-bordered dt-responsive nowrap w-100">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Employee Name</th>
                                                <th>Position</th>
                                                <th>Email</th>
                                                <th>Password</th>
                                                <th>Status</th>
                                                <th>Sent Time</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payslips as $slip):
                                                // Find email log for this payslip
                                                $log = null;
                                                if (!empty($email_logs)) {
                                                    foreach ($email_logs as $email_log) {
                                                        if ($email_log['payslip_id'] == $slip['payslip_id']) {
                                                            $log = $email_log;
                                                            break;
                                                        }
                                                    }
                                                }

                                                // Set status and sent time
                                                $status = 'Not sent';
                                                $status_class = 'bg-secondary';
                                                $sent_time = 'N/A';

                                                if ($log) {
                                                    if ($log['status'] == 'sent') {
                                                        $status = 'Sent';
                                                        $status_class = 'bg-success';
                                                        $sent_time = date('d M Y H:i:s', strtotime($log['sent_time']));
                                                    } elseif ($log['status'] == 'failed') {
                                                        $status = 'Failed';
                                                        $status_class = 'bg-danger';
                                                        $sent_time = date('d M Y H:i:s', strtotime($log['sent_time']));
                                                    } elseif ($log['status'] == 'pending') {
                                                        $status = 'Pending';
                                                        $status_class = 'bg-warning';
                                                    }
                                                }
                                                ?>
                                                <tr data-payslip-id="<?= $slip['payslip_id']; ?>"
                                                    data-employee-id="<?= $slip['employee_id']; ?>">
                                                    <td>
                                                        <?= ucwords($slip['firstname'] . ' ' . $slip['surname']); ?><br>
                                                        <span
                                                            class="badge bg-info"><?= shortenToInitials($slip['center_name']) . str_pad($slip['employee_id'], 4, '0', STR_PAD_LEFT); ?></span>
                                                    </td>
                                                    <td><?= ucwords($slip['position_name']); ?></td>
                                                    <td><?= $slip['emp_email'] ?? 'No email on file'; ?></td>
                                                    <td>
                                                        <span class="password-field">
                                                            <?php if (!empty($slip['nat_id'])): ?>
                                                                <span class="hidden-password">********</span>
                                                                <span class="visible-password"
                                                                    style="display: none;"><?= $slip['nat_id']; ?></span>
                                                                <i class="bx bx-show password-toggle-eye" data-toggle="tooltip"
                                                                    title="Show/Hide Password"></i>
                                                            <?php else: ?>
                                                                <span class="text-danger">No ID on file</span>
                                                            <?php endif; ?>
                                                        </span>
                                                    </td>
                                                    <td><span class="badge <?= $status_class; ?>"><?= $status; ?></span>
                                                    </td>
                                                    <td><?= $sent_time; ?></td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <?php if (empty($slip['emp_email'])): ?>
                                                                <button type="button" class="btn btn-sm btn-soft-secondary"
                                                                    disabled>
                                                                    <i class="bx bx-mail-send font-size-16"></i>
                                                                </button>
                                                            <?php else: ?>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-soft-primary send-single-btn"
                                                                    data-payslip-id="<?= $slip['payslip_id']; ?>"
                                                                    data-employee-id="<?= $slip['employee_id']; ?>"
                                                                    data-email="<?= $slip['emp_email']; ?>">
                                                                    <i class="bx bx-mail-send font-size-16"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                            <a href="payroll-view-payslip.php?payslip-id=<?= base64_encode($slip['payslip_id']); ?>"
                                                                target="_blank" class="btn btn-sm btn-soft-info">
                                                                <i class="bx bx-link-external font-size-16"></i>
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

<script src="assets/js/app.js"></script>

<script>
    $(document).ready(function () {
        // Initialize DataTable
        var dataTable = $('#payslip-table').DataTable({
            lengthChange: false,
            buttons: ['copy', 'excel', 'pdf', 'colvis']
        });

        dataTable.buttons().container().appendTo('#payslip-table_wrapper .col-md-6:eq(0)');

        // Password toggle
        $(document).on('click', '.password-toggle-eye', function (e) {
            e.stopPropagation();
            const passwordField = $(this).closest('.password-field');
            const hiddenPassword = passwordField.find('.hidden-password');
            const visiblePassword = passwordField.find('.visible-password');

            if (hiddenPassword.is(':visible')) {
                // Show password
                hiddenPassword.hide();
                visiblePassword.show();
                $(this).removeClass('bx-show').addClass('bx-hide');
            } else {
                // Hide password
                hiddenPassword.show();
                visiblePassword.hide();
                $(this).removeClass('bx-hide').addClass('bx-show');
            }
        });

        // Period switch handler
        $('#period_switch_select').change(function () {
            let selectedPeriodId = $(this).val();
            let selectedPayrollId = btoa($('#payroll_id').val());
            let baseUrl = window.location.href.split('?')[0];
            let newUrl = `${baseUrl}?period-id=${selectedPeriodId}&payroll-id=${selectedPayrollId}`;
            window.location.href = newUrl;
        });

        // Payroll switch handler
        $('#payroll_id').change(function () {
            let payroll_id = $(this).val();
            let period_select = $('#period_switch_select');

            // Fetch new periods for selected payroll
            fetch('includes/get.accounting.inc.periods.php?payroll_id=' + payroll_id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Clear existing options
                        period_select.html('<option value="">Choose Period</option>');

                        // Add new options
                        data.periods.forEach(period => {
                            let option = $('<option></option>')
                                .val(btoa(period.period_id))
                                .text(period.month_name);
                            period_select.append(option);
                        });
                    } else {
                        toastr.error(data.message, 'Error');
                    }
                })
                .catch(error => {
                    toastr.error('An error occurred, server busy, try again', 'NetworkError');
                });
        });

        // Send single payslip
        $('.send-single-btn').click(function () {
            const payslipId = $(this).data('payslip-id');
            const employeeId = $(this).data('employee-id');
            const email = $(this).data('email');

            if (!email) {
                toastr.error('No email address available for this employee', 'Error');
                return;
            }

            sendPayslip(payslipId, employeeId, email);
        });

        // Send all payslips
        $('#sendAllBtn').click(function () {
            if (confirm('Are you sure you want to send payslips to all employees?')) {
                sendPayslipsBatch('all');
            }
        });

        // Send only missing or failed payslips
        $('#sendMissingBtn').click(function () {
            if (confirm('Are you sure you want to send payslips to employees with missing or failed emails?')) {
                sendPayslipsBatch('missing');
            }
        });

        // Cancel sending button
        $('#cancelSendingBtn').click(function () {
            if (confirm('Are you sure you want to cancel the sending process?')) {
                window.sendingCancelled = true;
                $('#sendingProgress').hide();
            }
        });

        // Function to send a single payslip
        function sendPayslip(payslipId, employeeId, email) {
            const periodId = <?= $period_id ?? 0 ?>;

            $.ajax({
                url: 'includes/payslip.inc.email.send.php',
                type: 'POST',
                data: {
                    payslip_id: payslipId,
                    employee_id: employeeId,
                    period_id: periodId,
                    email: email,
                    action: 'send_single'
                },
                beforeSend: function () {
                    // Disable the button and show loading
                    $(`.send-single-btn[data-payslip-id="${payslipId}"]`).prop('disabled', true);
                    $(`.send-single-btn[data-payslip-id="${payslipId}"]`).html('<i class="bx bx-loader bx-spin font-size-16"></i>');
                },
                success: function (response) {
                    try {
                        const data = JSON.parse(response);
                        if (data.success) {
                            toastr.success(data.message, 'Success');

                            // Update the row data
                            const row = $(`tr[data-payslip-id="${payslipId}"]`);
                            row.find('td:eq(4)').html('<span class="badge bg-success">Sent</span>');
                            row.find('td:eq(5)').text(new Date().toLocaleString());

                        } else {
                            toastr.error(data.message, 'Error');
                            // Update as failed
                            const row = $(`tr[data-payslip-id="${payslipId}"]`);
                            row.find('td:eq(4)').html('<span class="badge bg-danger">Failed</span>');
                        }
                    } catch (e) {
                        toastr.error('Invalid response from server', 'Error');
                    }
                },
                error: function () {
                    toastr.error('Network error while sending email', 'Error');
                    // Re-enable the button
                    $(`.send-single-btn[data-payslip-id="${payslipId}"]`).prop('disabled', false);
                    $(`.send-single-btn[data-payslip-id="${payslipId}"]`).html('<i class="bx bx-mail-send font-size-16"></i>');
                },
                complete: function () {
                    // Re-enable the button
                    $(`.send-single-btn[data-payslip-id="${payslipId}"]`).prop('disabled', false);
                    $(`.send-single-btn[data-payslip-id="${payslipId}"]`).html('<i class="bx bx-mail-send font-size-16"></i>');
                }
            });
        }

        // Function to send payslips in batches
        function sendPayslipsBatch(type) {
            const periodId = <?= $period_id ?? 0 ?>;
            const batchSize = 5; // Number of emails to send in each batch

            // Get all payslips based on the selected type
            let payslips = [];
            if (type === 'all') {
                // Get all payslips with email addresses
                $('tr[data-payslip-id]').each(function () {
                    const row = $(this);
                    const email = row.find('td:eq(2)').text().trim();
                    if (email && email !== 'No email on file') {
                        payslips.push({
                            payslipId: row.data('payslip-id'),
                            employeeId: row.data('employee-id'),
                            email: email
                        });
                    }
                });
            } else if (type === 'missing') {
                // Get only payslips that are not sent or failed
                $('tr[data-payslip-id]').each(function () {
                    const row = $(this);
                    const status = row.find('td:eq(4) .badge').text().trim();
                    const email = row.find('td:eq(2)').text().trim();
                    if ((status === 'Not sent' || status === 'Failed') && email && email !== 'No email on file') {
                        payslips.push({
                            payslipId: row.data('payslip-id'),
                            employeeId: row.data('employee-id'),
                            email: email
                        });
                    }
                });
            }

            if (payslips.length === 0) {
                toastr.info('No payslips to send', 'Info');
                return;
            }

            // Show progress bar
            $('#sendingProgress').show();
            $('#totalEmails').text(payslips.length);
            $('#emailProgressBar').css('width', '0%');
            $('#emailsSent').text(0);

            // Reset cancellation flag
            window.sendingCancelled = false;

            // Process payslips in batches
            let currentIndex = 0;

            function processNextBatch() {
                if (window.sendingCancelled) {
                    toastr.warning('Sending process cancelled', 'Cancelled');
                    $('#sendingProgress').hide();
                    return;
                }

                if (currentIndex >= payslips.length) {
                    // All done
                    toastr.success('All payslips have been processed', 'Complete');
                    $('#sendingProgress').hide();
                    return;
                }

                const batchEnd = Math.min(currentIndex + batchSize, payslips.length);
                const batch = payslips.slice(currentIndex, batchEnd);

                $.ajax({
                    url: 'includes/payslip.inc.email.send.php',
                    type: 'POST',
                    data: {
                        period_id: periodId,
                        batch: JSON.stringify(batch),
                        action: 'send_batch'
                    },
                    success: function (response) {
                        try {
                            const data = JSON.parse(response);

                            // Update progress
                            const emailsSent = Math.min(batchEnd, payslips.length);
                            const progress = Math.round((emailsSent / payslips.length) * 100);

                            $('#emailProgressBar').css('width', progress + '%');
                            $('#emailsSent').text(emailsSent);

                            // Update rows based on results
                            if (data.results && Array.isArray(data.results)) {
                                data.results.forEach(result => {
                                    const row = $(`tr[data-payslip-id="${result.payslip_id}"]`);

                                    if (result.success) {
                                        row.find('td:eq(4)').html('<span class="badge bg-success">Sent</span>');
                                        row.find('td:eq(5)').text(new Date().toLocaleString());
                                    } else {
                                        row.find('td:eq(4)').html('<span class="badge bg-danger">Failed</span>');
                                    }
                                });
                            }

                            // Process next batch
                            currentIndex = batchEnd;
                            setTimeout(processNextBatch, 500); // Small delay between batches

                        } catch (e) {
                            toastr.error('Invalid response from server', 'Error');
                            $('#sendingProgress').hide();
                        }
                    },
                    error: function () {
                        toastr.error('Network error while sending emails', 'Error');
                        $('#sendingProgress').hide();
                    }
                });
            }

            // Start the batch processing
            processNextBatch();
        }
    });
</script>

</body>

</html>