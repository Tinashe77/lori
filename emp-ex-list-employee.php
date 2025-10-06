<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Discharged Employees | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Discharged Employees</h4>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Discharged Employees</h4>
                                <p class="card-title-desc">Shows a list of discharged employees</p>

                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-warning">
                                        <tr>
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Department</th>
                                            <th>Work Email</th>
                                            <th>Last Login</th>
                                            <th>Last IP</th>
                                            <th>Deleted By</th>
                                            <th>Deleted On</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($ex_employees as $emp): ?>
                                            <tr class="text-muted">
                                                <td><?= ucwords($emp['firstname'] . ' ' . $emp['surname']); ?><br><span
                                                        class="badge bg-warning"><?= shortenToInitials(get_costcenter($link, $emp['center_id'])) . str_pad($emp['employee_id'], 4, '0', STR_PAD_LEFT); ?></span>
                                                </td>
                                                <td><?= ucwords($emp['position_name']); ?></td>
                                                <td><?= ucwords($emp['dept_name']); ?></td>
                                                <td><?= $emp['emp_email']; ?></td>
                                                <td><?= $emp['last_login_time'] ?? 'NULL' ?></td>
                                                <td><?= !empty($emp['last_login_ip']) ? $emp['last_login_ip'] : '0.0.0.0' ?>
                                                </td>
                                                <td><?= $emp['is_ex_by']; ?></td>
                                                <td><?= $emp['is_ex_on']; ?></td>
                                                <td>
                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-title="Reinstate employee">

                                                        <a href="javascript: void(0);"
                                                            class="btn btn-warning waves-effect waves-light btn-sm"
                                                            onclick="reinstateEmployee(<?= $emp['employee_id']; ?>)">Reinstate employee <i class="mdi mdi-arrow-right ms-1"></i></a>
                                                    </li>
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

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        <!-- Reinstate Confirmation Modal -->
        <div class="modal fade" id="reinstateEmployeeModal" tabindex="-1" aria-labelledby="reinstateEmployeeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reinstateEmployeeModalLabel">Reinstate Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning" role="alert">
                            <i class="mdi mdi-alert-outline me-2"></i>Reinstating this employee may cause data
                            inconsistencies. Proceed with caution.
                        </div>
                        <form id="reinstateEmployeeForm">
                            <input type="hidden" id="reinstateEmployeeId" name="employee_id">
                            <div class="mb-3">
                                <label for="employee_status" class="form-label">Employee Status</label>
                                <select class="form-select" id="employee_status" name="employee_status" required>
                                    <option value="" disabled selected>Select status</option>
                                    <option value="PERMANENT">PERMANENT</option>
                                    <option value="PART_TIME">PART_TIME</option>
                                    <option value="CONTRACT">CONTRACT</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="reinstated_date" class="form-label">Reinstated Date</label>
                                <input type="date" class="form-control" id="reinstated_date" name="reinstated_date"
                                    required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" onclick="confirmReinstateEmployee()">Yes,
                            Reinstate</button>
                    </div>
                </div>
            </div>
        </div>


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
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    function reinstateEmployee(id) {
        document.getElementById('reinstateEmployeeId').value = id;
        var reinstateEmployeeModal = new bootstrap.Modal(document.getElementById('reinstateEmployeeModal'));
        reinstateEmployeeModal.show();
    }

    function confirmReinstateEmployee() {
        const form = document.getElementById('reinstateEmployeeForm');
        const formData = new FormData(form);

        const id = formData.get('employee_id');
        const employee_status = formData.get('employee_status');
        const reinstated_date = formData.get('reinstated_date');

        if (!employee_status || !reinstated_date) {
            alert('Please fill out all required fields.');
            return;
        }

        fetch('includes/employee.info.inc.reinstate.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id,
                employee_status,
                reinstated_date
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
                }
            })
            .catch(error => {
                toastr.error('An error occurred while reinstating the employee. Please try again later.', 'NetworkError');
            });

        var reinstateEmployeeModal = bootstrap.Modal.getInstance(document.getElementById('reinstateEmployeeModal'));
        reinstateEmployeeModal.hide();
    }

</script>
</body>

</html>