<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Leave Applications | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css">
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
                        <h4 class="mb-sm-0 font-size-18">Leave Applications</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Leave</a></li>
                                <li class="breadcrumb-item active">Leave Applications</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="datatable-buttons" data-order='[[ 7, "desc" ]]' class="table table-bordered dt-responsive nowrap w-100">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Name</th>
                                            <th>Department</th>
                                            <th>Leave Type</th>
                                            <th>Leave Source</th>
                                            <th>From</th>
                                            <th>To</th>
                                            <th>Total Days</th>
                                            <th>Application Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($leave_applications as $lv) : ?>
                                            <tr>
                                                <td><?= ucwords($lv['firstname'] . ' ' . $lv['surname']); ?></td>
                                                <td><?= ucwords($lv['dept_name']); ?></td>
                                                <td><?= $lv['leave_type']; ?></td>
                                                <td><?= $lv['leave_source']; ?></td>
                                                <td><?= $lv['date_from']; ?></td>
                                                <td><?= $lv['date_to']; ?></td>
                                                <td><?= net_leave_days($lv['date_from'], $lv['date_to']); ?></td>
                                                <td><?= $lv['date_leave_applied'] ?></td>
                                                <td>
                                                    <ul class="list-unstyled hstack gap-1 mb-0">
                                                        <?php if ($lv['comments']) : ?>
                                                            <li data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View Comment"> <button onclick="alert('<?= $lv['comments']; ?>');" ; class="btn btn-sm btn-soft-primary"><i class="mdi mdi-android-messages"></i></button> </li>
                                                        <?php endif; ?>
                                                        <li data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit Leave"> <button onclick="editLeave(<?= $lv['leave_id']; ?>, <?= $lv['employee_id']; ?>, '<?= $lv['leave_type']; ?>', '<?= $lv['leave_source']; ?>', '<?= date('m/d/Y', strtotime($lv['date_from'])); ?>', '<?= date('m/d/Y', strtotime($lv['date_to'])); ?>', '<?= $lv['comments']; ?>')" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></button> </li>
                                                        <li data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete Leave"> <button onclick="return confirmLeaveDelete('<?= base64_encode($lv['leave_id']); ?>')" ; class="btn btn-sm btn-soft-danger"><i class="mdi mdi-delete-outline"></i></button> </li>
                                                    </ul>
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
                <!-- edit leave modal -->
                <div class="modal fade" id="editLeaveModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editLeaveForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit Leave Application</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <input type="hidden" name="leave_id" id="leave_id">
                                                <label for="employee_id" class="form-label">Employee Name</label>
                                                <select name="employee_id" id="employee_id" class="form-select" required>
                                                    <option value="">Choose Employee</option>
                                                    <?php foreach ($employees as $emp) : ?>
                                                        <option value="<?= $emp['employee_id']; ?>"><?= ucwords($emp['firstname'] . ' ' . $emp['surname']); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="leave_type" class="form-label">Leave Type</label>
                                                <select name="leave_type" id="leave_type" class="form-select" required>
                                                    <option value="">Choose type</option>
                                                    <option value="Ordinary">Ordinary</option>
                                                    <option value="Sick">Sick</option>
                                                    <option value="Study">Study</option>
                                                    <option value="Maternity">Maternity</option>
                                                    <option value="Annual">Annual</option>
                                                    <option value="Forced">Forced</option>
                                                    <option value="Special">Special</option>
                                                    <option value="Unpaid">Unpaid</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="leave_source" class="form-label">Leave Source</label>
                                                <select name="leave_source" id="leave_source" class="form-select" required>
                                                    <option value="Normal Leave">Normal Leave</option>
                                                    <option value="Leave Bank">Leave Bank</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3 mb-4">
                                        <div class="input-daterange input-group" data-provide="datepicker">
                                            <input type="text" class="form-control" id="date_from" placeholder="Leave Date From" name="outer-group[0][start]" required>
                                            <input type="text" class="form-control" id="date_to" placeholder="Leave Date To" name="outer-group[0][end]" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="comments" class="form-label">Comment</label>
                                        <textarea name="comments" id="comments" cols="30" rows="3" class="form-control" placeholder="Any comment(optional)"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                                </div>
                            </div>for
                        </form>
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
<!-- bootstrap-datepicker js -->
<script src="assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<!-- Responsive examples -->
<script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script src="assets/js/pages/datatables.init.js"></script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    function confirmLeaveDelete(id) {
        if (confirm('Are you sure you want to delete this leave application?')) {
            fetch('includes/leave.inc.delete.php?id=' + id, {
                    method: 'DELETE',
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
                    }
                })
                .catch(error => {
                    toastr.error('An error occurred, server busy, try again', 'NetworkError');
                });
        }
    }
    var leaveEditModal = new bootstrap.Modal(document.getElementById('editLeaveModal'));
    // edit leave form
    function editLeave(leave_id, employee_id, leave_type, leave_source, date_from, date_to, comments) {
        document.getElementById('leave_id').value = leave_id;
        document.getElementById('employee_id').value = employee_id;
        document.getElementById('leave_type').value = leave_type;
        document.getElementById('leave_source').value = leave_source;
        document.getElementById('date_from').value = date_from;
        document.getElementById('date_to').value = date_to;
        document.getElementById('comments').value = comments;
        leaveEditModal.show();

    }
    //    edit 
    document.getElementById('editLeaveForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        leaveEditModal.hide();
        fetch('includes/leave.inc.update.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const {
                    success,
                    message
                } = data;
                if (success) {
                    toastr.success(message, 'Success');
                    refreshData();
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred while updating the department', 'NetworkError');
            });
    });
</script>
</body>

</html>