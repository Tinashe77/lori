<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Employee Bank Details | Lorimak - HR & Payroll</title>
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
    <link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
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
                        <h4 class="mb-sm-0 font-size-18">Employee Bank Details</h4>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Add Banking Details</h4>
                                <form id="addEmployeeBankDetails">
                                    <div class="mb-3" data-select2-id="select2-data-15-rs64">
                                        <label class="form-label">Employee Name</label>
                                        <select name="employee_id" id="employee_id" class="form-control select2 select2-hidden-accessible" data-select2-id="select2-data-1-4zml" tabindex="-1" aria-hidden="true">
                                            <option value="">Search from lists</option>
                                            <?php foreach ($employees as $emp) : ?>
                                                <option value="<?= $emp['employee_id']; ?>"><?= ucwords($emp['firstname'] . ' ' . $emp['surname']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="bank_name" class="form-label">Bank Name</label>
                                        <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter bank name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="branch_name" class="form-label">Branch Name</label>
                                        <input type="text" class="form-control" id="branch_name" name="branch_name" placeholder="Enter branch name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="branch_code" class="form-label">Branch Code</label>
                                        <input type="text" class="form-control" id="branch_code" name="branch_code" placeholder="Enter branch code" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="account_number" class="form-label">Account Number</label>
                                        <input type="text" class="form-control" minlength="10" id="account_number" name="account_number" placeholder="Enter your account number" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="account_type" class="form-label">Account Type</label>
                                        <select name="account_type" id="account-type" class="form-select" required>
                                            <option value="">Choose Type</option>
                                            <option value="Current">Current</option>
                                            <option value="FCA">FCA</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="account_currency" class="form-label">Currency</label>
                                        <select name="account_currency" id="currency" class="form-select" required>
                                            <option value="">Choose Currency</option>
                                            <option value="ZiG">ZiG</option>
                                            <option value="ZWL">ZWL</option>
                                            <option value="USD">USD</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="capacity" class="form-label">Capacity (%)</label>
                                        <input type="number" class="form-control" maxlength="3" min="1" max="100" step="1" id="capacity" name="capacity" placeholder="100" required>
                                    </div>
                                    <div class="mb-3">

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="gridCheck" name="is_default">
                                            <label class="form-check-label" for="gridCheck">
                                                Set as default
                                            </label>
                                        </div>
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
                                    <?php if (empty($emp_bank_details)) : ?>
                                        <div class="text-center">No bank details not found</div>
                                    <?php else : ?>
                                        <div class="table-responsive">
                                            <table class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless" id="projectList-table">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th scope="col">Employee Name</th>
                                                        <th scope="col">Bank Name</th>
                                                        <th scope="col">Branch Code</th>
                                                        <th scope="col">Account Number</th>
                                                        <th scope="col">Account Type</th>
                                                        <th scope="col">Currency</th>
                                                        <th scope="col">Capacity(%)</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($emp_bank_details as $emp_bank) :?>
                                                        <tr>
                                                            <td><?= ucwords($emp_bank['firstname'] . ' ' . $emp_bank['surname']); ?></td>
                                                            <td><?= $emp_bank['bank_name'] . ' - ' . $emp_bank['branch_name']; ?></td>
                                                            <td><?= $emp_bank['branch_code']; ?></td>
                                                            <td><?= maskAccountNumber(decryptData($emp_bank['account_number'], ENCRYPTION_KEY)); ?></td>
                                                            <td><?= $emp_bank['account_type']; ?></td>
                                                            <td><?= $emp_bank['account_currency']; ?></td>
                                                            <td><?= $emp_bank['capacity']; ?>&nbsp;&nbsp;&nbsp;<span class="badge badge-pill badge-soft-warning font-size-11"><?= 0; ?>%</span> </td>
                                                            <td>
                                                                <div>
                                                                    <ul class="list-inline mb-0 font-size-16">
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-success p-1" onclick="editBankDetails(<?= $emp_bank['id']; ?>, '<?= ucwords($emp_bank['firstname'] . ' ' . $emp_bank['surname']); ?>', '<?= $emp_bank['bank_name']; ?>', '<?= decryptData($emp_bank['account_number'], ENCRYPTION_KEY); ?>', '<?= $emp_bank['branch_name']; ?>',  '<?= $emp_bank['branch_code'] ?>', '<?= $emp_bank['is_default']; ?>', '<?= $emp_bank['account_type']; ?>', '<?= $emp_bank['account_currency']; ?>');"><i class="bx bxs-edit-alt"></i></a>
                                                                        </li>
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-danger p-1" onclick="deleteBankDetails(<?= $emp_bank['id']; ?>);"><i class="bx bxs-trash"></i></a>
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
                                    <h5 class="modal-title" id="editModalLabel">Edit Bank Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="editId" name="id">
                                    <div class="mb-3">
                                        <label for="editEmpId" class="form-label">Employee Name</label>
                                        <input type="text" class="form-control" id="editEmpId" name="emplioyee_id" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editBankName" class="form-label">Bank Name</label>
                                        <input type="text" class="form-control" id="editBankName" name="bank_name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editAccountNumber" class="form-label">Account Number</label>
                                        <input type="text" class="form-control" id="editAccountNumber" name="account_number" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editAccountType" class="form-label">Account Type</label>
                                        <select name="account_type" id="editAccountType" class="form-control" required></select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editAccountCurrency" class="form-label">Account Currency</label>
                                        <select name="account_currency" id="editAccountCurrency" class="form-control" required></select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editBranchName" class="form-label">Branch Name</label>
                                        <input type="text" class="form-control" id="editBranchName" name="branch_name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editBranchCode" class="form-label">Branch Code</label>
                                        <input type="text" class="form-control" id="editBranchCode" name="branch_code" required>
                                    </div>
                                    <div class="mb-3">

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="editIsDefault" name="is_default">
                                            <label class="form-check-label" for="gridCheck">
                                                Set as default
                                            </label>
                                        </div>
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
<script src="assets/libs/select2/js/select2.min.js"></script>
<script>
    // Select2
    $(".select2").select2();

    $(".select2-limiting").select2({
        maximumSelectionLength: 2
    });


    $(".select2-search-disable").select2({
        minimumResultsForSearch: Infinity
    });
</script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    document.getElementById('addEmployeeBankDetails').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/employee.inc.bank.add.php', {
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
    // : delete translation
    function deleteBankDetails(id) {
        var confirmDelete = confirm("Do you want to delete these bank details?");
        if (confirmDelete) {
            fetch('includes/employee.inc.bank.delete.php', {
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
                    toastr.error('An error occurred while deleting the bank details', 'NetworkError');
                });
        }
    }
    // Function to populate modal fields with existing data
    function editBankDetails(id, employee_name, bank_name, account_number, branch_name, branch_code, is_default, account_type, account_currency) {
        document.getElementById('editId').value = id;
        document.getElementById('editEmpId').value = employee_name;
        document.getElementById('editBankName').value = bank_name;
        document.getElementById('editAccountNumber').value = account_number;
        document.getElementById('editAccountType').innerHTML = `
        <option value="">Choose Type</option>
        <option value="Current">Current</option>
        <option value="Nostro">Nostro</option>
        <option value="FCA">FCA</option>
        `;
        document.getElementById('editAccountType').value = account_type;
        document.getElementById('editAccountCurrency').innerHTML = `
        <option value="">Choose Currency</option>
        <option value="ZWL">ZWL</option>
        <option value="RTGS">RTGS</option>
        <option value="USD">USD</option>
        `;
        document.getElementById('editAccountCurrency').value = account_currency;
        document.getElementById('editBranchName').value = branch_name;
        document.getElementById('editBranchCode').value = branch_code;
        if (is_default == '1') {
            document.getElementById('editIsDefault').checked = true;
        } else {
            document.getElementById('editIsDefault').checked = false;
        }
        // Show the modal
        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();
    }
    // edit designation
    document.getElementById('editForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/employee.inc.bank.update.php', {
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
                toastr.error('An error occurred while updating the transaction', 'NetworkError');
            });
    });
</script>
</body>

</html>