<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Payroll List | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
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
                        <h4 class="mb-sm-0 font-size-18">Payroll List</h4>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Add New Payroll</h4>
                                <form id="addPayrollForm">
                                    <div class="mb-3">
                                        <label for="payroll_name" class="form-label">Payroll Name</label>
                                        <input type="text" class="form-control" id="payroll_name" name="payroll_name" placeholder="Enter payroll name" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="payroll_type" class="form-label">Payroll Type</label>
                                        <select name="payroll_type" id="payroll_type" class="form-select" required>
                                            <option value="">Choose type</option>
                                            <option value="Period" selected>Period</option>
                                            <option value="Daily" disabled>Daily</option>
                                            <option value="Hourly" disabled>Hourly</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="payroll_period" class="form-label">Payroll Period</label>
                                        <select name="payroll_period" id="payroll_period" class="form-select" required>
                                            <option value="">Choose period</option>
                                            <option value="12" selected>12</option>
                                            <option value="26" disabled>26</option>
                                            <option value="52" disabled>52</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="start_date" class="form-label">Start Date</label>
                                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tax_method" class="form-label">Tax Method</label>
                                        <select name="tax_method" id="" class="form-select" required>
                                            <option value="FDS Average" selected>FDS Average</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="payroll_currency" class="form-label">Currency</label>
                                        <select name="payroll_currency" id="payroll_currency" class="form-select" required>
                                            <option value="USD + ZWL" selected>Multi-Currency</option>
                                        </select>
                                    </div>
                                    <div id="submitArea">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">
                                            <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Create Payroll
                                        </button>
                                    </div>

                                </form>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->

                    <div class="col-xl-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-sm">
                                        <div class="search-box me-2 d-inline-block">
                                            <div class="position-relative">
                                                <input type="text" class="form-control" autocomplete="off" id="searchTableList" placeholder="Search...">
                                                <i class="bx bx-search-alt search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <!-- end row -->
                                <div class="">
                                    <?php if (empty($payrolls)) : ?>
                                        <div class="text-center">Zero(0) Payroll found</div>
                                    <?php else : ?>
                                        <div class="table-responsive">
                                            <table class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless" id="projectList-table">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th scope="col">Payroll Name</th>
                                                        <th scope="col">Payroll Period</th>
                                                        <th scope="col">Start Date</th>
                                                        <th scope="col">Tax Method</th>
                                                        <th scope="col">Payroll Currency</th>
                                                        <th scope="col">Date Created</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($payrolls as $payroll) : ?>
                                                        <tr>
                                                            <td><?= $payroll['payroll_name']; ?></td>
                                                            <td><?= $payroll['payroll_period']; ?></td>
                                                            <td><?= $payroll['start_date']; ?></td>
                                                            <td><?= $payroll['tax_method']; ?></td>
                                                            <td><?= str_replace("ZWL", "ZWG", ($payroll['payroll_currency'])); ?></td>
                                                            <td><?= $payroll['datecreated']; ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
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
<!-- Required datatable js -->
<script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Responsive examples -->
<script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script>
    $('#searchTableList').keyup(function() {
        $('#projectList-table').DataTable().search($(this).val()).draw();
    });
</script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    const loader =
        `
            <div class="text-center justify-content-center">
                 <div class="spinner-border text-primary m-1" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            `;
    const submitBtn = `
            <button type="submit" class="btn btn-primary waves-effect waves-light">
                <i class="bx bx-check-double font-size-16 align-middle me-2"></i>  Create Payroll
            </button>
     `;
    // add payroll
    document.getElementById('addPayrollForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        let submitArea = document.getElementById('submitArea');
        submitArea.innerHTML = loader;
        fetch('includes/payroll.inc.add.php', {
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
                    refreshData();
                } else {
                    toastr.error(message, 'Error');
                    submitArea.innerHTML = submitBtn;
                }
            })
            .catch(error => {
                toastr.error('An error occurred, while creating payroll, server busy', 'NetworkError');
                submitArea.innerHTML = submitBtn;
            });
    });
</script>
</body>

</html>