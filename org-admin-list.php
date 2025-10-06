<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Admin List | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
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
                        <h4 class="mb-sm-0 font-size-18">Admin List</h4>
                        <?php if ($_SESSION['center_id'] == 0) : ?>
                            <div class="page-title-right">
                                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="openAdminModal()">+ Add New Admin</button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Admin List</h4>
                                <p class="card-title-desc">List of admin that access different cost centers</p>
                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th>Name</th>
                                            <th>Cost Center</th>
                                            <th>Email</th>
                                            <th>Last Login</th>
                                            <th>Last IP</th>
                                            <?= $_SESSION['center_id'] == 0 ? '<th>Action</th>' : ''; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($admin_list as $emp) : ?>
                                            <tr>
                                                <td><?= ucwords($emp['firstname'] . ' ' . $emp['surname']); ?><br><span class="badge bg-dark"><?= shortenToInitials(get_costcenter($link, $emp['center_id'])) . str_pad($emp['employee_id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                                                <td><?= $emp['center_name']; ?></td>
                                                <td><?= $emp['emp_email']; ?></td>
                                                <td><?= $emp['last_login_time'] ?? 'NULL' ?></td>
                                                <td><?= !empty($emp['last_login_ip']) ? $emp['last_login_ip'] : '0.0.0.0' ?></td>
                                                <?php if ($_SESSION['center_id'] == 0) : ?>
                                                    <td>
                                                        <div>
                                                            <ul class="list-inline mb-0 font-size-16">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Updates employee information">
                                                                    <a class="btn btn-soft-success edit-admin" href="javascript:void(0);" onclick="openEditAdminModal(<?= htmlspecialchars(json_encode($emp), ENT_QUOTES, 'UTF-8'); ?>)">
                                                                        <i class="bx bxs-edit-alt"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Deletes admin from the system">
                                                                    <a class="btn btn-soft-danger" href="javascript:void(0);" onclick="return deleteAdmin(<?= $emp['employee_id']; ?>);" class="text-danger"><i class="bx bxs-trash"></i></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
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

            <!-- Admin Modal -->
            <div class="modal fade" id="adminModal" tabindex="-1" aria-labelledby="adminModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="adminForm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="adminModalLabel">Add New Admin</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" id="employee_id" name="employee_id">
                                <div class="mb-3">
                                    <label for="firstname" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="firstname" name="firstname" required>
                                </div>
                                <div class="mb-3">
                                    <label for="surname" class="form-label">Surname</label>
                                    <input type="text" class="form-control" id="surname" name="surname" required>
                                </div>
                                <div class="mb-3">
                                    <label for="emp_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="emp_email" name="emp_email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="center_id" class="form-label">Cost Center</label>
                                    <select name="center_id" id="center_id" class="form-select" required>
                                        <option value="">Choose center</option>
                                        <?php foreach ($costcenters as $center) : ?>
                                            <option value="<?= $center['center_id'] ?>"><?= $center['center_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3 password-fields">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div>
                                <div class="mb-3 password-fields">
                                    <label for="repeat-password" class="form-label">Repeat Password</label>
                                    <input type="password" class="form-control" id="repeat-password" name="repeat-password">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save Admin Details</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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
<!-- App js -->
<script src="assets/js/app.js"></script>

<script>
    let isEditing = false;

    function openAdminModal() {
        isEditing = false;
        document.getElementById('adminModalLabel').textContent = 'Add New Admin';
        document.getElementById('adminForm').reset();
        document.getElementById('employee_id').value = '';
        document.querySelectorAll('.password-fields').forEach(el => el.style.display = 'block');
        $('#adminModal').modal('show');
    }

    function openEditAdminModal(emp) {
        isEditing = true;
        document.getElementById('adminModalLabel').textContent = 'Edit Admin';
        document.getElementById('adminForm').reset();

        document.getElementById('employee_id').value = emp.employee_id;
        document.getElementById('firstname').value = emp.firstname;
        document.getElementById('surname').value = emp.surname;
        document.getElementById('emp_email').value = emp.emp_email;
        document.getElementById('center_id').value = emp.center_id;

        document.querySelectorAll('.password-fields').forEach(el => el.style.display = 'none');

        $('#adminModal').modal('show');
    }

    document.getElementById('adminForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);

        // Validate email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(formData.get('emp_email'))) {
            toastr.error('Invalid email address', 'Email Error');
            return;
        }

        // Validate password if adding new admin
        if (!isEditing) {
            const password = document.getElementById('password').value;
            const repeatPassword = document.getElementById('repeat-password').value;

            if (password.length < 8) {
                toastr.error('Password must contain at least 8 characters', 'Password Error');
                return;
            }

            if (password !== repeatPassword) {
                toastr.error('Passwords do not match', 'Password Error');
                return;
            }
        }

        // Send data to server
        fetch(isEditing ? 'includes/admin.inc.info.edit.php' : 'includes/admin.inc.info.add.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message, 'Success');
                    $('#adminModal').modal('hide');
                    refreshData();
                } else {
                    toastr.error(data.message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred. Please try again later.', 'Network Error');
            });
    });

    function deleteAdmin(id) {
        if (confirm('Are you sure you want to delete this administrator from the system?')) {
            fetch('includes/employee.info.inc.delete.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toastr.warning('Administrator deleted successfully', 'Success');
                        refreshData();
                    } else {
                        toastr.error(data.message, 'Error');
                    }
                })
                .catch(error => {
                    toastr.error('An error occurred while deleting admin data. Please try again later.', 'Network Error');
                });
        }
    }
</script>
</body>

</html>