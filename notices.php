<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Notices | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Notice</h4>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Add Notice</h4>
                                <form id="addNoticeForm">
                                    <div class="mb-3">
                                        <label for="code_number" class="form-label">Notice Title</label>
                                        <textarea name="notice_title" id="notice_title" cols="30" rows="3" class="form-control" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="attach_file" class="form-label">Attachment File</label>
                                        <input type="file" class="form-control" id="attach_file" name="attach_file" required>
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
                                    <?php if (empty($emp_notices)) : ?>
                                        <div class="text-center">Nothing to see here</div>
                                    <?php else : ?>
                                        <div class="table-responsive">
                                            <table class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless" id="projectList-table">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th scope="col">Title</th>
                                                        <th scope="col">File</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($emp_notices as $notice) : ?>
                                                        <tr>
                                                            <td><?= $notice['notice_title']; ?></td>
                                                            <td><?= truncate_text($notice['file_name'], 50); ?>&nbsp;<span class="badge badge-soft-success"><?= formatSizeUnits($notice['file_size']); ?></span></td>
                                                            <td>
                                                                <div>
                                                                    <ul class="list-inline mb-0 font-size-16">
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-success p-1" onclick="editNotice(<?= $notice['notice_id']; ?>, '<?= $notice['notice_title']; ?>', '<?= $notice['file_name']; ?>');"><i class="bx bxs-edit-alt"></i></a>
                                                                        </li>
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-danger p-1" onclick="confirmDelete(<?= $notice['notice_id']; ?>, '<?= $notice['file_name']; ?>');"><i class="bx bxs-trash"></i></a>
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
                                    <h5 class="modal-title" id="editModalLabel">Edit Notice</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="editNoticeId" name="notice_id">
                                    <input type="hidden" id="editNoticeFilename" name="file_name">
                                    <div class="mb-3">
                                        <label for="editNoticeTitle" class="form-label">Notice Title</label>
                                        <input type="text" class="form-control" id="editNoticeTitle" name="notice_title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editAttachFile" class="form-label">Attach File</label>
                                        <input type="file" class="form-control" id="editAttachFile" name="attach_file">
                                        <small class="text-muted" id="currentFileName"></small>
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
    // Add Notice
    document.getElementById('addNoticeForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);

        fetch('includes/notice.inc.upload.php', {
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
                }
            })
            .catch(error => {
                toastr.error('An error occurred, while uploading', 'NetworkError');
            });
    });
    // : delete notice
    function confirmDelete(notice_id, file_name) {
        var confirmDelete = confirm("Do you want to delete the notice?");
        if (confirmDelete) {
            fetch('includes/notice.inc.delete.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        notice_id,
                        file_name
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const {
                        success,
                        message
                    } = data;
                    if (success == true) {
                        toastr.warning(message, 'Success');
                        refreshData();
                    } else {
                        toastr.error(message, 'Error');
                    }
                })
                .catch(error => {
                    toastr.error('An error occurred while deleting the notice', 'NetworkError');
                });
        }
    }

    // Function to populate modal fields with existing data
    function editNotice(noticeId, noticeTitle, fileName) {
        document.getElementById('editNoticeId').value = noticeId;
        document.getElementById('editNoticeTitle').value = noticeTitle;
        document.getElementById('editNoticeFilename').value = fileName;
        document.getElementById('currentFileName').textContent = fileName;
        // Show the modal
        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();
    }
    //: edit notice
    document.getElementById('editForm').addEventListener('submit', function(event) {
        event.preventDefault();

        var formData = new FormData(this);

        fetch('includes/notices.inc.update.php', {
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
                toastr.error('An error occurred while updating the notice', 'NetworkError');
            });
    });
</script>
</body>

</html>