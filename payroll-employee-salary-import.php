<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
$active_period_id = isset($current_active_period['period_id']) ? $current_active_period['period_id'] : 0;
?>

<head>
    <title>Basic Salary Imports | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Basic Salary</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Utilites</a></li>
                                <li class="breadcrumb-item">Imports</li>
                                <li class="breadcrumb-item active">Basic Salary</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <form action="#" method="POST" id="transactionsImportForm" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Import Basic Salaries</h4>
                                    <p class="card-title-desc">You can update basic salaries for any period here.</p>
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
                                            <input type="file" class="form-control" type="file" id="bSalaryImportFile"
                                                name="bSalaryImportFile" aria-describedby="bSalaryImportFile"
                                                aria-label="Upload CSV" accept=".csv, text/csv" required>
                                        </div>
                                        <div class="col-xxl-4 col-lg-4" id="submitArea">
                                            <button class="btn btn-primary" type="submit"><i
                                                    class="mdi mdi-upload font-size-16"></i> Import Basic Salary
                                                CSV</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="modal fade" id="basicSalaryImportModal" tabindex="-1"
                            aria-labelledby="basicSalaryImportModal" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="basicSalaryImportModalLabel">Basic Salary
                                            Import</h1>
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
                <!-- off canvas end -->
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
            sessionStorage.setItem("_importBSalaryData", "");
            $.ajax({
                url: 'includes/import.inc.bsalary.imports.preview.php',
                type: 'POST',
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                success: function (response) {
                    const {
                        errors,
                        data
                    } = response
                    if (errors && errors[0]?.index === -1) {
                        toastr.error(errors[0].message, 'File Error');
                        sessionStorage.setItem("_importBSalaryData", "");
                    } else {
                        sessionStorage.setItem("_importBSalaryData", JSON.stringify(data));
                        $('#basicSalaryImportModal').modal('show');
                        $('#basicSalaryImportModal .modal-body').html(response.html);
                    }

                },
                error: function (xhr, status, error) {
                    toastr.error('Error while importing data, please try again', 'Network Error');
                }
            })
        })
        // : complete data import
        $(document).on('click', '#import_data', function (event) {
            event.preventDefault();
            $.ajax({
                url: 'includes/import.inc.bsalary.finalize.php',
                method: 'POST',
                data: sessionStorage.getItem('_importBSalaryData'),
                beforeSend: function () {
                    $('#modal-body').html(waitLoader)
                },
                success: function (data) {
                    const {
                        errors
                    } = data;
                    if (errors?.length > 0) {
                        let err = '';
                        for (const error of errors) {
                            err += `<li>${error}</li>`;
                        }
                        toastr.error(`Error while importing data. Please check the following errors:<br><ul>${err}</ul>`, 'Network Error');
                    } else {
                        toastr.success('Employee basic salaries have been updated successfully', 'Success');
                    }
                    $('#basicSalaryImportModal').modal('hide');
                    $('#bSalaryImportFile').val('')
                },
                error: function (xhr, status, error) {
                    toastr.error('Error while importing data, please try again', 'Network Error');
                }
            })
            // : empty session storage
            sessionStorage.setItem("_importBSalaryData", "");
        })
    });
</script>
</body>

</html>