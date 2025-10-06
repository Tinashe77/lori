<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Transaction Code | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <style>
        #projectList-table_length,
        #projectList-table_filter,
        #projectList-table_paginate {
            display: none;
        }

        #benefitContainer,
        #benefitContainerEdit {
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
                        <h4 class="mb-sm-0 font-size-18">Transaction Code</h4>
                        <div class="page-title-right">
                            <button type="button" class="btn btn-primary waves-effect waves-light"
                                data-bs-toggle="modal" data-bs-target="#new-tranasction-code-modal">+ Add Transaction
                                Code</button>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">

                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm">
                                    <div class="search-box me-2 d-inline-block">
                                        <div class="position-relative">
                                            <input type="text" class="form-control" autocomplete="off"
                                                id="searchTableList" placeholder="Search...">
                                            <i class="bx bx-search-alt search-icon"></i>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div>
                            <!-- end row -->
                            <div class="">
                                <?php if (empty($transaction_codes)): ?>
                                    <div class="text-center">Transaction codes not found</div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table
                                            class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless"
                                            id="projectList-table">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th scope="col">Code</th>
                                                    <th scope="col">Transaction</th>
                                                    <th scope="col">Category</th>
                                                    <th scope="col">Amount (USD)</th>
                                                    <th scope="col">Minimum Threshold (USD)</th>
                                                    <th scope="col">Maximum Threshold (USD)</th>
                                                    <th scope="col">Percentage (%)</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($transaction_codes as $code): ?>
                                                    <tr>
                                                        <td><?= str_pad($code['code_number'], 3, '0', STR_PAD_LEFT); ?></td>
                                                        <td><?= $code['code_name']; ?></td>
                                                        <td><?= ($code['is_benefit'] == 1) ? $code['code_category'] . ' | Benefit ' : $code['code_category']; ?>
                                                        </td>
                                                        <td><?= $code['code_amount']; ?></td>
                                                        <td><?= $code['minimum_threshold']; ?></td>
                                                        <td><?= $code['maximum_threshold']; ?></td>
                                                        <td><?= $code['code_percentage']; ?></td>
                                                        <td>
                                                            <?php if ($code['is_editable'] == 1): ?>
                                                                <div>
                                                                    <ul class="list-inline mb-0 font-size-16">
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-success p-1"
                                                                                onclick="editTransaction(<?= $code['code_id']; ?>, '<?= $code['code_name']; ?>', '<?= $code['code_category']; ?>', '<?= $code['is_benefit']; ?>', '<?= $code['code_amount']; ?>', '<?= $code['minimum_threshold']; ?>', '<?= $code['maximum_threshold']; ?>', '<?= $code['code_percentage']; ?>');"><i
                                                                                    class="bx bxs-edit-alt"></i></a>
                                                                        </li>
                                                                        <li class="list-inline-item">
                                                                            <a href="javascript: void(0);" class="text-danger p-1"
                                                                                onclick="deleteTransaction(<?= $code['code_id']; ?>);"><i
                                                                                    class="bx bxs-trash"></i></a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            <?php else: ?>
                                                                No Action
                                                            <?php endif; ?>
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

                    <!-- end col -->
                </div>
                <!-- end row -->
                <!-- add modal -->
                <div class="modal fade" id="new-tranasction-code-modal" tabindex="-1" aria-labelledby="myModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="addTransactionForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="myModalLabel">Add Transaction Code</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="code_name" class="form-label">Transaction Name</label>
                                        <input type="text" class="form-control" name="code_name" id="code_name"
                                            placeholder="Enter transaction name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="code_category" class="form-label">Category</label>
                                        <select name="code_category" id="code_category" class="form-select"
                                            onchange="toogleBenefit(this);" required>
                                            <option value="">Choose category</option>
                                            <option value="Earning">Earning</option>
                                            <option value="Deduction">Deduction</option>
                                            <option value="Contribution">Contribution</option>
                                        </select>
                                    </div>
                                    <div class="mb-3" id="benefitContainer">
                                        <div class="form-check form-checkbox-outline form-check-primary mb-1">
                                            <input class="form-check-input" type="checkbox" name="is_benefit"
                                                id="is_benefit">
                                            <label class="form-check-label" for="is_benefit">
                                                Employee Benefit
                                            </label>
                                        </div>
                                        <small>NB: Employee benefits are non-taxable and coushioning amounts will be
                                            automatically added in payslips. By checking the checkbox, the employee
                                            benefit will be created</small>
                                    </div>
                                    <div class="mb-3 mt-3">
                                        <label for="code_amount" class="form-label">Transaction Amount <small
                                                class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="code_amount"
                                            id="code_amount" placeholder="0" value="0.0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="minimum_threshold" class="form-label">Minimum Threshold Amount
                                            <small class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="minimum_threshold"
                                            id="minimum_threshold" placeholder="0" value="0.0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="maximum_threshold" class="form-label">Maximum Threshold Amount
                                            <small class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="maximum_threshold"
                                            id="maximum_threshold" placeholder="0" value="0.0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="code_percentage" class="form-label">Percentage(%) <small
                                                class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="code_percentage"
                                            id="code_percentage" placeholder="0" value="0">
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-info">NB: * - Leave blank if not applicable<br>- Amounts should be in USD, a prevailing exchange rate will be applied for ZWG transactions</small>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary waves-effect"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">
                                        <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Save Code
                                    </button>
                                </div>
                            </div>
                        </form><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div>
                <!-- end modal  -->
                <!-- edit modal -->
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit Transaction</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="editCodeId" name="code_id">
                                    <div class="mb-3">
                                        <label for="editCodeName" class="form-label">Transaction Name</label>
                                        <input type="text" class="form-control" id="editCodeName" name="code_name"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editCodeNumber" class="form-label">Catergory</label>
                                        <select name="code_category" id="editCodeCategory" class="form-select"
                                            onchange="toogleBenefitEdit(this);" required>
                                            <option value="">Choose category</option>
                                            <option value="Earning">Earning</option>
                                            <option value="Deduction">Deduction</option>
                                            <option value="Contribution">Contribution</option>
                                        </select>
                                    </div>
                                    <div class="mb-3" id="benefitContainerEdit">
                                        <div class="form-check form-checkbox-outline form-check-primary mb-1">
                                            <input class="form-check-input" type="checkbox" name="is_benefit"
                                                id="is_benefitEdit">
                                            <label class="form-check-label" for="is_benefit">
                                                Employee Benefit
                                            </label>
                                        </div>
                                        <small>NB: Employee benefits are non-taxable and coushioning amounts will be
                                            automatically added in payslips. By checking the checkbox, the employee
                                            benefit will be created</small>
                                    </div>
                                    <div class="mb-3 mt-3">
                                        <label for="code_amount" class="form-label">Transaction Amount <small
                                                class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="code_amount"
                                            id="editCodeAmount" placeholder="0" value="0.0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="minimum_threshold" class="form-label">Minimum Threshold Amount
                                            <small class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="minimum_threshold"
                                            id="editMinimumThreshold" placeholder="0" value="0.0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="maximum_threshold" class="form-label">Maximum Threshold Amount
                                            <small class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="maximum_threshold"
                                            id="editMaximumThreshold" placeholder="0" value="0.0">
                                    </div>
                                    <div class="mb-3">
                                        <label for="code_percentage" class="form-label">Percentage(%) <small
                                                class="text-info">*</small></label>
                                        <input type="number" step="0.01" class="form-control" name="code_percentage"
                                            id="editCodePercentage" placeholder="0" value="0" min="0" max="100">
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-info">NB: * - Leave blank if not applicable<br>- Amounts should be in USD, a prevailing exchange rate will be applied for ZWG transactions</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary waves-effect"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit"
                                        class="btn btn-primary waves-effect waves-light">Update</button>
                                </div>
                            </div>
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
    $('#searchTableList').keyup(function () {
        $('#projectList-table').DataTable().search($(this).val()).draw();
    });
</script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // Function to handle form submission
    document.getElementById('addTransactionForm').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);
        //  post the task to an endpoint if successful so success toast
        fetch('includes/transaction.inc.add.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json()) // Parse the response body as JSON
            .then(data => {
                const {
                    success,
                    message
                } = data;
                if (success == true) {
                    toastr.success(message, 'Success');
                    this.reset();
                    refreshData();
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                // Handle any errors that occurred during the fetch
                toastr.error('An error occurred connecting to network', 'Error');
            });


    });
    // : delete translation
    function deleteTransaction(code_id) {
        var confirmDelete = confirm("Do you want to delete this transaction?");
        if (confirmDelete) {
            fetch('includes/transaction.inc.delete.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    code_id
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
                    toastr.error(
                        'An error occurred while deleting the transaction code, it could have been referenced by other records',
                        'NetworkError');
                });
        }
    }
    // Function to populate modal fields with existing data
    function editTransaction(code_id, code_name, code_category, is_benefit, code_amount, minimum_threshold, maximum_threshold, code_percentage) {
        document.getElementById('editCodeId').value = code_id;
        document.getElementById('editCodeCategory').value = code_category;
        document.getElementById('editCodeName').value = code_name;
        document.getElementById('editCodeAmount').value = code_amount;
        document.getElementById('editMinimumThreshold').value = minimum_threshold;
        document.getElementById('editMaximumThreshold').value = maximum_threshold;
        document.getElementById('editCodePercentage').value = code_percentage;
        // 
        let benefitContainer = document.getElementById('benefitContainerEdit');
        if (code_category === 'Earning') {
            benefitContainer.style.display = 'inline';
            if (is_benefit == 1) {
                document.getElementById('is_benefitEdit').setAttribute('checked', true);
            } else {
                document.getElementById('is_benefitEdit').removeAttribute('checked');
            }
        } else {
            benefitContainer.style.display = 'none';
            document.getElementById('is_benefitEdit').removeAttribute('checked');
        }
        // Show the modal
        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();
    }
    // edit designation
    document.getElementById('editForm').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/transaction.inc.update.php', {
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
    // : toggle employee benefits
    function toogleBenefit(selectBox) {
        let benefitContainer = document.getElementById('benefitContainer');
        if (selectBox.value === 'Earning') {
            benefitContainer.style.display = 'inline';
        } else {
            benefitContainer.style.display = 'none';
            document.getElementById('is_benefit').removeAttribute('checked');
        }
    }

    function toogleBenefitEdit(selectBox) {
        let benefitContainer = document.getElementById('benefitContainerEdit');
        if (selectBox.value === 'Earning') {
            benefitContainer.style.display = 'inline';
        } else {
            benefitContainer.style.display = 'none';
            document.getElementById('is_benefit').removeAttribute('checked');
        }
    }
</script>
</body>

</html>