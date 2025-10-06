<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Employee List | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Employee List</h4>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Employees List</h4>
                                <p class="card-title-desc">Update or delete employee information here</p>

                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Department</th>
                                            <th>Work Email</th>
                                            <th>Role</th>
                                            <th>Last Login</th>
                                            <th>Last IP</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($employees as $emp): ?>
                                            <tr>
                                                <td><?= ucwords($emp['firstname'] . ' ' . $emp['surname']); ?><br><span
                                                        class="badge bg-info"><?= shortenToInitials(get_costcenter($link, $emp['center_id'])) . str_pad($emp['employee_id'], 4, '0', STR_PAD_LEFT); ?></span>
                                                </td>
                                                <td><?= ucwords($emp['position_name']); ?></td>
                                                <td><?= ucwords($emp['dept_name']); ?></td>
                                                <td><?= $emp['emp_email']; ?></td>
                                                <td><?= $emp['emp_role'] ?></td>
                                                <td><?= $emp['last_login_time'] ?? 'NULL' ?></td>
                                                <td><?= !empty($emp['last_login_ip']) ? $emp['last_login_ip'] : '0.0.0.0' ?>
                                                </td>
                                                <td>
                                                    <div>
                                                        <ul class="list-inline mb-0 font-size-16">
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-placement="top"
                                                                data-bs-title="Updates employee information">
                                                                <a class="btn btn-soft-success"
                                                                    href="emp-edit-employee.php?emp-id=<?= base64_encode($emp['employee_id']); ?>&id=<?= base64_encode($emp['last_login_ip']); ?>"
                                                                    class="text-success"><i class="bx bxs-edit-alt"></i></a>
                                                            </li>
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-placement="top"
                                                                data-bs-title="Deletes employee data for future transactions and preserves old transactions">
                                                                <a class="btn btn-soft-danger" href="javascript: void(0);"
                                                                    onclick="deleteEmployee(<?= $emp['employee_id']; ?>)"
                                                                    class="text-danger"><i class="bx bxs-trash"></i></a>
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

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteEmployeeModal" tabindex="-1" aria-labelledby="deleteEmployeeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteEmployeeModalLabel">Discharge Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning" role="alert">
                            <i class="mdi mdi-alert-outline me-2"></i>Are you sure you want to discharge this employee?
                            This action is irreversible.
                        </div>
                        <form id="deleteEmployeeForm">
                            <input type="hidden" id="deleteEmployeeId" name="employee_id">
                            <div class="mb-3">
                                <label for="employment_status" class="form-label">Reason for Discharge</label>
                                <select class="form-select" id="employment_status" name="employment_status" required>
                                    <option value="" disabled selected>Select reason</option>
                                    <option value="END CONTRACT">END CONTRACT</option>
                                    <option value="RESIGNED">RESIGNED</option>
                                    <option value="DISMISSED">DISMISSED</option>
                                    <option value="DECEASED">DECEASED</option>
                                    <option value="SUSPENDED">SUSPENDED</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="discharge_notes" class="form-label">Additional Comments</label>
                                <textarea class="form-control" id="discharge_notes" name="discharge_notes"
                                    rows="3"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" onclick="confirmDeleteEmployee()">Yes, Delete</button>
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
    function deleteEmployee(id) {
        document.getElementById('deleteEmployeeId').value = id;
        var deleteEmployeeModal = new bootstrap.Modal(document.getElementById('deleteEmployeeModal'));
        deleteEmployeeModal.show();
    }

    function confirmDeleteEmployee() {
        const form = document.getElementById('deleteEmployeeForm');
        const formData = new FormData(form);

        const id = formData.get('employee_id');
        const employment_status = formData.get('employment_status');
        const discharge_notes = formData.get('discharge_notes');

        if (!employment_status) {
            alert('Please select a reason for deletion.');
            return;
        }

        if (confirm('Are you sure you want to delete this employee information data from the system?')) {
            fetch('includes/employee.info.inc.delete.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id,
                    employment_status,
                    discharge_notes
                })
            })
                .then(response => response.json())
                .then(data => {
                    const { success, message } = data;
                    if (success) {
                        toastr.warning(message, 'Success');
                        refreshData();
                    } else {
                        toastr.error(message, 'Error');
                    }
                })
                .catch(error => {
                    toastr.error('An error occurred while deleting employee data. Please try again later.', 'NetworkError');
                });

            var deleteEmployeeModal = bootstrap.Modal.getInstance(document.getElementById('deleteEmployeeModal'));
            deleteEmployeeModal.hide();
        }
    }

</script>
</body>

</html>