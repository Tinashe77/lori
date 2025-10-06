<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Vehicle Benefit Bands | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Monthly Vehicle Benefit Bands</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Setting Up</a></li>
                                <li class="breadcrumb-item active">Vehicle Benefit Bands</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Benefits</h4>

                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">

                                        <thead>
                                            <tr>
                                                <th>Min Capacity</th>
                                                <th>Max Capacity</th>
                                                <th>USD Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (getVehicleBenefitBands($link) as $band) : ?>
                                                <tr>
                                                    <td scope="row"><?= $band['min_capacity']; ?></td>
                                                    <td><?= ($band['max_capacity'] >= 999999999) ? 'Above' : $band['max_capacity']; ?></td>
                                                    <td><?= number_format($band['usd_amount'], 2); ?></td>
                                                    <td><a href="javascript: void(0);" onclick="editMonthlyBands(<?= $band['band_id']; ?>, <?= $band['min_capacity']; ?>, <?= $band['max_capacity']; ?>, <?= $band['usd_amount']; ?>);" class="text-success p-1"><i class="bx bxs-edit-alt font-size-16"></i></a></td>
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
                                    <h5 class="modal-title">Vehicle Benefit Band</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="editBandId" name="band_id">
                                    <div class="mb-3">
                                        <label for="editBandLowerCapacity" class="form-label">Minimum Capacity</label>
                                        <input type="number" step="0.01" class="form-control" id="editBandLowerCapacity" name="min_capacity" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editBandUpperCapacity" class="form-label">Maximum Capacity</label>
                                        <input type="number" step="0.01" class="form-control" id="editBandUpperCapacity" name="max_capacity" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editBandUSDAmount" class="form-label">USD Amount</label>
                                        <input type="number" step="0.01" class="form-control" id="editBandUSDAmount" name="usd_amount" required>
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
    function editMonthlyBands(band_id, min_capacity, max_capacity, usd_amount) {
        document.getElementById('editBandId').value = band_id;
        document.getElementById('editBandLowerCapacity').value = min_capacity;
        document.getElementById('editBandUpperCapacity').value = max_capacity;
        document.getElementById('editBandUSDAmount').value = usd_amount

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
        fetch('includes/vehicle-benefits-bands.inc.update.php', {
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
                toastr.error('An error occurred while updating vehicle benefit bands.', 'NetworkError');
            });
    }
</script>
</body>

</html>