<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Tax Credits | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <style>
        select[readonly]:-moz-read-only {
            /* For Firefox */
            pointer-events: none;
        }

        select[readonly]:read-only {
            pointer-events: none;
        }
    </style>
</head>

<?php include 'layouts/body.php'; ?>

<div id="layout-wrapper">
    <?php include 'layouts/menu.php'; ?>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Tax Credits</h4>
                        <div class="page-title-right">
                            <button type="button" class="btn btn-primary waves-effect waves-light"
                                data-bs-toggle="modal" data-bs-target="#new-tax-credit-modal">
                                + Add Tax Credit
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm">
                                    <div class="search-box me-2 d-inline-block">
                                        <div class="position-relative">
                                            <input type="text" class="form-control" id="searchTableList"
                                                placeholder="Search...">
                                            <i class="bx bx-search-alt search-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table
                                    class="table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless"
                                    id="taxCreditsTable">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Credit Key</th>
                                            <th>Credit Value</th>
                                            <th>Currency</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tax_credits as $credit): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($credit['credit_key']); ?></td>
                                                <td><?= number_format($credit['credit_value'], 2); ?></td>
                                                <td><?= htmlspecialchars($credit['currency']); ?></td>
                                                <td><?= htmlspecialchars($credit['description']); ?></td>
                                                <td>
                                                    <ul class="list-inline mb-0 font-size-16">
                                                        <li class="list-inline-item">
                                                            <a href="javascript:void(0);" class="text-success p-1"
                                                                onclick="editTaxCredit(<?= $credit['id']; ?>, '<?= $credit['credit_key']; ?>', '<?= $credit['credit_value']; ?>', '<?= $credit['currency']; ?>', '<?= $credit['description']; ?>')">
                                                                <i class="bx bxs-edit-alt"></i>
                                                            </a>
                                                        </li>
                                                        <!-- <li class="list-inline-item">
                                                            <a href="javascript:void(0);" class="text-danger p-1"
                                                                onclick="deleteTaxCredit(<?= $credit['id']; ?>)">
                                                                <i class="bx bxs-trash"></i>
                                                            </a>
                                                        </li> -->
                                                    </ul>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Modal -->
                <div class="modal fade" id="new-tax-credit-modal" tabindex="-1">
                    <div class="modal-dialog">
                        <form id="addTaxCreditForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Tax Credit</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Credit Key</label>
                                        <input type="text" class="form-control" name="credit_key" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Credit Value</label>
                                        <input type="number" step="0.01" class="form-control" name="credit_value"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Currency</label>
                                        <select name="currency" class="form-select" required>
                                            <option value="USD">USD</option>
                                            <option value="ZWG">ZWG</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Credit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1">
                    <div class="modal-dialog">
                        <form id="editTaxCreditForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Tax Credit</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="editId" name="id">
                                    <div class="mb-3">
                                        <label class="form-label">Credit Key</label>
                                        <input type="text" class="form-control" id="editCreditKey" name="credit_key"
                                            readonly required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Credit Value</label>
                                        <input type="number" step="0.01" class="form-control" id="editCreditValue"
                                            name="credit_value" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Currency</label>
                                        <select name="currency" id="editCurrency" class="form-select" readonly required>
                                            <option value="USD">USD</option>
                                            <option value="ZWG">ZWG</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" id="editDescription" name="description"
                                            rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Update Credit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'layouts/footer.php'; ?>
    </div>
</div>

<?php include 'layouts/vendor-scripts.php'; ?>
<script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    $('#searchTableList').keyup(function () {
        $('#taxCreditsTable').DataTable().search($(this).val()).draw();
    });

    // Add Tax Credit
    document.getElementById('addTaxCreditForm').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);

        fetch('includes/tax-credit.inc.add.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message, 'Success');
                    this.reset();
                    location.reload();
                } else {
                    toastr.error(data.message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred', 'Error');
            });
    });

    // Edit Tax Credit
    function editTaxCredit(id, creditKey, creditValue, currency, description) {
        document.getElementById('editId').value = id;
        document.getElementById('editCreditKey').value = creditKey;
        document.getElementById('editCreditValue').value = creditValue;
        document.getElementById('editCurrency').value = currency;
        document.getElementById('editDescription').value = description;

        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();
    }

    // Update Tax Credit
    document.getElementById('editTaxCreditForm').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);

        fetch('includes/tax-credit.inc.update.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message, 'Success');
                    location.reload();
                } else {
                    toastr.error(data.message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred', 'Error');
            });
    });

    // Delete Tax Credit
    function deleteTaxCredit(id) {
        if (confirm('Are you sure you want to delete this tax credit?')) {
            fetch('includes/tax-credit.inc.delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: id })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toastr.success(data.message, 'Success');
                        location.reload();
                    } else {
                        toastr.error(data.message, 'Error');
                    }
                })
                .catch(error => {
                    toastr.error('An error occurred', 'Error');
                });
        }
    }
</script>

</body>

</html>