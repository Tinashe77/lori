<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Departments | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Departments</h4>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Add Department</h4>
                                <form id="addDepartmentForm">
                                    <div class="mb-3">
                                        <label for="dept-name" class="form-label">Department Name</label>
                                        <input type="text" class="form-control" id="dept-name" placeholder="Enter Department Name" required>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">
                                            <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Save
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
                                    <?php if (empty($departments)) : ?>
                                        <div class="text-center">Departments not found</div>
                                    <?php else : ?>
                                        <div class="table-responsive">
                                            <table class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless" id="projectList-table">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th scope="col">Department</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($departments as $dept) : ?>
                                                        <tr>
                                                            <td><?= $dept['dept_name']; ?></td>
                                                            <td>
                                                                <div>
                                                                    <ul class="list-inline mb-0 font-size-16">
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-success p-1" onclick="passModalValues(modalID='editModal', targetID=<?= $dept['dept_id']; ?>, dataValue='<?= $dept['dept_name']; ?>')"><i class="bx bxs-edit-alt"></i></a>
                                                                        </li>
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-danger p-1" onclick="delete_organization_data(targetID=<?= $dept['dept_id']; ?>, tableName='departments', targetColumn='dept_id', targetName='Department')"><i class="bx bxs-trash"></i></a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </td>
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
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit Department</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="editTargetID" name="target_id" required>
                                    <input type="hidden" name="target_id_colname" value="dept_id" required>
                                    <input type="hidden" name="target_column" value="dept_name" required>
                                    <input type="hidden" name="target_name" value="Department" required>
                                    <input type="hidden" name="table_name" value="departments" required>
                                    <div class="mb-3">
                                        <label for="editcenterName" class="form-label">Department Name</label>
                                        <input type="text" class="form-control" id="editDataValue" name="data_value" required>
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
    // : save
    save_organization_data(formID = "addDepartmentForm", valueID = "dept-name", targetName = "Department", tableName = "departments", targetColumn = "dept_name");
    // : update
    update_organization_data(formID = "editForm");
</script>
</body>

</html>