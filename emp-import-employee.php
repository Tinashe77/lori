<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Employee Master Imports | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Employee Master</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Utilites</a></li>
                                <li class="breadcrumb-item">Imports</li>
                                <li class="breadcrumb-item active">Employee Master</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <form action="#" method="POST" id="importEmployeesForm" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Import Employee Master</h4>
                                    <p class="card-title-desc">Import new employees for the masterfile here.</p>
                                    <hr>
                                    <div class="input-group">
                                        <input type="file" class="form-control" type="file" id="importEmployeesFile" name="importEmployeesFile" aria-describedby="importEmployeesFile" aria-label="Upload CSV" accept=".csv, text/csv" required>
                                        <button class="btn btn-primary" type="submit"><i class="mdi mdi-upload font-size-16"></i> Import Employee Master CSV</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="modal fade" id="employeesImportModal" tabindex="-1" aria-labelledby="employeesImportModal" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="employeesImportModalLabel">Employees Data Import</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
    $(document).ready(function() {
        $('#importEmployeesForm').submit(function(e) {
            e.preventDefault();
            sessionStorage.setItem("_importEmployeeData", "");
            $.ajax({
                url: 'includes/import.inc.employees.data.preview.php',
                type: 'POST',
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response) {
                    const {
                        errors,
                        data
                    } = response
                    if (errors && errors[0]?.index === -1) {
                        toastr.error(errors[0].message, 'File Error');
                        sessionStorage.setItem("_importEmployeeData", "");
                    } else {
                        sessionStorage.setItem("_importEmployeeData", JSON.stringify(data));
                        $('#employeesImportModal').modal('show');
                        $('#employeesImportModal .modal-body').html(response.html);
                    }

                },
                error: function(xhr, status, error) {
                    toastr.error('Error while importing data, please try again', 'Network Error');
                }
            })
        })
        // : finalize import
        // : complete data import
        $(document).on('click', '#import_data', function(event) {
            event.preventDefault();
            $.ajax({
                url: 'includes/import.inc.employees.finalize.php',
                method: 'POST',
                data: sessionStorage.getItem('_importEmployeeData'),
                beforeSend: function() {
                    $('#modal-body').html(waitLoader)
                },
                success: function(data) {
                    const {
                        errors
                    } = data;
                    if (errors?.length > 0) {
                        let err = '';
                        for (const error of errors) {
                            err += `<li>${error}</li>`;
                        }
                        toastr.error(`Error while importing some of the data. Please check the following errors:<br><ul>${err}</ul>`, 'Network Error');
                    } else {
                        toastr.success('Employee data imports has been successful', 'Import Successful');
                    }
                    $('#employeesImportModal').modal('hide');
                    $('#employeesImportModal').val('')
                },
                error: function(xhr, status, error) {
                    toastr.error('Error while importing data, please try again', 'Network Error');
                }
            })
            // : empty session storage
            sessionStorage.setItem("_importEmployeeData", "");
        });
    });
</script>
</body>

</html>