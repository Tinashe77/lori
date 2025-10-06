<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$active_period_id = isset($current_active_period['period_id']) ? $current_active_period['period_id'] : 0;
?>

<head>
    <title>Transactions Imports | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <style>
        #modal-body {
            overflow: scroll;
            max-height: 75vh;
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
                        <h4 class="mb-sm-0 font-size-18">Transactions</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Utilities</a></li>
                                <li class="breadcrumb-item">Imports</li>
                                <li class="breadcrumb-item active">Transactions</li>
                            </ol>
                        </div>
                    </div>
                    <!-- start row -->
                    <div class="row">
                        <div class="col-12">
                            <form action="#" method="POST" id="transactionsImportForm" enctype="multipart/form-data">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Import Transactions</h4>
                                        <p class="card-title-desc">This imports all other transactions in any order
                                            which includes (Overtime, NEC, Medical Aid, Cost of Living, CILL, Pension,
                                            etc).</p>
                                        <div class="row g-3">
                                            <div class="col-xxl-4 col-lg-4">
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
                                            <div class="col-xxl-4 col-lg-4">
                                                <input type="file" class="form-control" id="transactionsImportFile"
                                                    name="transactionsImportFile"
                                                    aria-describedby="transactionsImportFile" aria-label="Upload CSV"
                                                    accept=".csv, text/csv" required>
                                            </div>
                                            <div class="col-xxl-4 col-lg-4" id="submitArea">
                                                <button class="btn btn-primary" type="submit"><i
                                                        class="mdi mdi-upload font-size-16"></i> Import Transaction
                                                    CSV</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="modal fade" id="transactionsImportModal" tabindex="-1"
                                aria-labelledby="transactionsImportModal" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="transactionsImportModalLabel">Transactions
                                                Data Import</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body" id="modal-body"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
    <script src="assets/js/app.js"></script>
    <script>
        $(document).ready(function () {
            $('#transactionsImportForm').submit(function (e) {
                e.preventDefault();
                sessionStorage.setItem("_importData", "");
                $.ajax({
                    url: 'includes/import.inc.code.imports.preview.php',
                    type: 'POST',
                    data: new FormData(this),
                    dataType: 'json',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (response) {
                        const { errors, data } = response;
                        if (errors && errors[0]?.index === -1) {
                            toastr.error(errors[0].message, 'File Error');
                            sessionStorage.setItem("_importData", "");
                        } else {
                            sessionStorage.setItem("_importData", JSON.stringify(data));
                            $('#transactionsImportModal').modal('show');
                            $('#transactionsImportModal .modal-body').html(response.html);
                        }
                    },
                    error: function (xhr, status, error) {
                        toastr.error('Error while importing data, please try again', 'Network Error');
                    }
                });
            });

            $(document).on('click', '#import_data', function (event) {
                event.preventDefault();
                $.ajax({
                    url: 'includes/import.inc.code.finalize.php',
                    method: 'POST',
                    data: sessionStorage.getItem('_importData'),
                    beforeSend: function () {
                        $('#modal-body').html(waitLoader);
                    },
                    success: function (data) {
                        const { errors } = data;
                        if (errors?.length > 0) {
                            let err = '';
                            for (const error of errors) {
                                err += `<li>${error}</li>`;
                            }
                            toastr.error(`Error while importing data. Please check the following errors:<br><ul>${err}</ul>`, 'Import Error');
                        } else {
                            toastr.success('Transactions have been imported successfully', 'Import Successful');
                        }
                        $('#transactionsImportModal').modal('hide');
                        $('#transactionsImportFile').val('');
                    },
                    error: function (xhr, status, error) {
                        toastr.error('Error while importing data, please try again', 'Network Error');
                    }
                });
                sessionStorage.setItem("_importData", "");
            });
        });
    </script>
    </body>

    </html>