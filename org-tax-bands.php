<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Tax Bands | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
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
                        <h4 class="mb-sm-0 font-size-18">Tax Bands</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">ZWG - Annual Table</h4>

                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">

                                        <thead>
                                            <tr>
                                                <th>Lower Limit</th>
                                                <th>Upper Limit</th>
                                                <th>Rate</th>
                                                <th>Deduction</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td scope="row">0</td>
                                                <td><?= number_format((getTaxBands($link, 'tax_bands_annual_zwl')[0]['min_salary'] - 0.01), 2); ?></td>
                                                <td>0%</td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                            <?php foreach (getTaxBands($link, 'tax_bands_annual_zwl') as $band) : ?>
                                                <tr>
                                                    <td scope="row"><?= number_format($band['min_salary'], 2); ?></td>
                                                    <td><?= ($band['max_salary'] == 999999999999.00) ? 'Above' : number_format($band['max_salary'], 2); ?></td>
                                                    <td><?= ($band['tax_rate'] * 100) . '%'; ?></td>
                                                    <td><?= number_format($band['tax_amount'], 2); ?></td>
                                                    <td><a href="javascript: void(0);" onclick="editMonthlyBands('tax_bands_annual_zwl', <?= $band['id']; ?>, <?= $band['min_salary']; ?>, <?= $band['max_salary']; ?>, <?= $band['tax_rate']; ?>, <?= $band['tax_amount']; ?>);" class="text-success p-1"><i class="bx bxs-edit-alt font-size-16"></i></a></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">USD - Annual Table</h4>

                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">

                                        <thead>
                                            <tr>
                                                <th>Lower Limit</th>
                                                <th>Upper Limit</th>
                                                <th>Rate</th>
                                                <th>Deduction</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td scope="row">0</td>
                                                <td><?= number_format((getTaxBands($link, 'tax_bands_annual_usd')[0]['min_salary'] - 1), 2); ?></td>
                                                <td>0%</td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                            <?php foreach (getTaxBands($link, 'tax_bands_annual_usd') as $band) : ?>
                                                <tr>
                                                    <td scope="row"><?= number_format($band['min_salary'], 2); ?></td>
                                                    <td><?= ($band['max_salary'] == 999999999999.00) ? 'Above' : number_format($band['max_salary'], 2); ?></td>
                                                    <td><?= ($band['tax_rate'] * 100) . '%'; ?></td>
                                                    <td><?= number_format($band['tax_amount'], 2); ?></td>
                                                    <td><a href="javascript: void(0);" onclick="editMonthlyBands('tax_bands_annual_usd', <?= $band['id']; ?>, <?= $band['min_salary']; ?>, <?= $band['max_salary']; ?>, <?= $band['tax_rate']; ?>, <?= $band['tax_amount']; ?>);" class="text-success p-1"><i class="bx bxs-edit-alt font-size-16"></i></a></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                </div>
                <div class="row">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">ZWG - Monthly Table</h4>

                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">

                                        <thead>
                                            <tr>
                                                <th>Lower Limit</th>
                                                <th>Upper Limit</th>
                                                <th>Rate</th>
                                                <th>Deduction</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td scope="row">0</td>
                                                <td><?= number_format((getTaxBands($link, 'tax_bands_monthly_zwl')[0]['min_salary'] - 0.01), 2); ?></td>
                                                <td>0%</td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                            <?php foreach (getTaxBands($link, 'tax_bands_monthly_zwl') as $band) : ?>
                                                <tr>
                                                    <td scope="row"><?= number_format($band['min_salary'], 2); ?></td>
                                                    <td><?= ($band['max_salary'] == 999999999999.00) ? 'Above' : number_format($band['max_salary'], 2); ?></td>
                                                    <td><?= ($band['tax_rate'] * 100) . '%'; ?></td>
                                                    <td><?= number_format($band['tax_amount'], 2); ?></td>
                                                    <td><a href="javascript: void(0);" onclick="editMonthlyBands('tax_bands_monthly_zwl', <?= $band['id']; ?>, <?= $band['min_salary']; ?>, <?= $band['max_salary']; ?>, <?= $band['tax_rate']; ?>, <?= $band['tax_amount']; ?>);" class="text-success p-1"><i class="bx bxs-edit-alt font-size-16"></i></a></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">USD - Monthly Table</h4>

                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">

                                        <thead>
                                            <tr>
                                                <th>Lower Limit</th>
                                                <th>Upper Limit</th>
                                                <th>Rate</th>
                                                <th>Deduction</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td scope="row">0</td>
                                                <td><?= number_format((getTaxBands($link, 'tax_bands_monthly_usd')[0]['min_salary'] - 0.01), 2); ?></td>
                                                <td>0%</td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                            <?php foreach (getTaxBands($link, 'tax_bands_monthly_usd') as $band) : ?>
                                                <tr>
                                                    <td scope="row"><?= number_format($band['min_salary'], 2); ?></td>
                                                    <td><?= ($band['max_salary'] == 999999999999.00) ? 'Above' : number_format($band['max_salary'], 2); ?></td>
                                                    <td><?= ($band['tax_rate'] * 100) . '%'; ?></td>
                                                    <td><?= number_format($band['tax_amount'], 2); ?></td>
                                                    <td><a href="javascript: void(0);" onclick="editMonthlyBands('tax_bands_monthly_usd', <?= $band['id']; ?>, <?= $band['min_salary']; ?>, <?= $band['max_salary']; ?>, <?= $band['tax_rate']; ?>, <?= $band['tax_amount']; ?>);" class="text-success p-1"><i class="bx bxs-edit-alt font-size-16"></i></a></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
                <!--  Tax Bands -->
                <div class="modal fade" id="editMZWLModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editMZWLBandForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel"></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="table_name" id="editMZWLBandTableName">
                                    <input type="hidden" id="editMZWLBandId" name="id">
                                    <div class="mb-3">
                                        <label for="editMZWLBandLowerLimt" class="form-label">Lower Limit</label>
                                        <input type="number" step="0.01" class="form-control" id="editMZWLBandLowerLimt" name="min_salary" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editMZWLBandUpperLimt" class="form-label">Upper Limit</label>
                                        <input type="number" step="0.01" class="form-control" id="editMZWLBandUpperLimt" name="max_salary" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editMZWLBandRate" class="form-label">Rate</label>
                                        <input type="number" step="0.01" class="form-control" id="editMZWLBandRate" name="tax_rate" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editMZWLBandDeduction" class="form-label">Deduction</label>
                                        <input type="number" step="0.01" class="form-control" id="editMZWLBandDeduction" name="tax_amount" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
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
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // : update ZWL Monthly Tax Bands
    function editMonthlyBands(table_name, id, min_salary, max_salary, tax_rate, tax_amount) {
        document.getElementById('editMZWLBandTableName').value = table_name;
        document.getElementById('editMZWLBandId').value = id;
        document.getElementById('editMZWLBandLowerLimt').value = min_salary;
        document.getElementById('editMZWLBandUpperLimt').value = max_salary;
        document.getElementById('editMZWLBandRate').value = Number(tax_rate * 100);
        document.getElementById('editMZWLBandDeduction').value = tax_amount;
        if (table_name == 'tax_bands_monthly_zwl' || table_name == 'tax_bands_annual_zwl') {
            document.getElementById('editModalLabel').innerText = 'Update ZWL Tax Band #' + id;
        } else {
            document.getElementById('editModalLabel').innerText = 'Update USD Tax Band #' + id;
        }
        // Show the modal
        var myModal = new bootstrap.Modal(document.getElementById('editMZWLModal'));
        myModal.show();
    }
    // : update ZWLBand
    document.getElementById('editMZWLBandForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        updateTaxBands(formData);
    });

    function updateTaxBands(formData) {
        fetch('includes/tax-bands.inc.update.php', {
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
                toastr.error('An error occurred while updating the tax bands', 'NetworkError');
            });
    }
</script>
</body>

</html>