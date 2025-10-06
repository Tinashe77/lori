<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Add Leave | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <!-- bootstrap-datepicker css -->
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
                        <h4 class="mb-sm-0 font-size-18">Add Leave</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Leave</a></li>
                                <li class="breadcrumb-item active">Add Leave</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <form id="applyLeaveForm">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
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
                                            <input type="text" class="form-control" placeholder="Leave Date From" name="outer-group[0][start]" required>
                                            <input type="text" class="form-control" placeholder="Leave Date To" name="outer-group[0][end]" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="comments" class="form-label">Comment</label>
                                        <textarea name="comments" id="comments" cols="30" rows="3" class="form-control" placeholder="Any comment(optional)"></textarea>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-primary w-md">Save Application</button>
                                    </div>
                                </form>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                    <!-- end col -->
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
<!-- bootstrap-datepicker js -->
<script src="assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // Add Notice
    document.getElementById('applyLeaveForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);

        fetch('includes/leave.inc.add.php', {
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
                     this.reset();
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred, server busy!, try again', 'NetworkError');
            });
    });
</script>
</body>

</html>