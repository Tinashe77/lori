<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Company | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Company Details</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6">
                        <div class="card">
                            <div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="p-4">
                                            <h5 class="text-primary">Lorimak Holdings</h5>
                                            <p>HR & Payroll System</p>

                                            <div class="text-muted">
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>Payroll Management</p>
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>HR Management</p>
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>Leave Management</p>
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>Tasks Management</p>
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>Notices and Communication</p>
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>Reporting and Analytics</p>
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>Security and Access Control</p>
                                                <p class="mb-1"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>User-Friendly Interface</p>
                                                <p class="mb-0"><i class="mdi mdi-circle-medium align-middle text-primary me-1"></i>Integration and Scalability</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 align-self-center">
                                        <div>
                                            <img src="assets/images/img-1.png" alt="" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Company Information</h4>

                                <form id="AddCompanyDetailsForm">
                                    <div class="row mb-4">
                                        <label for="company_name" class="col-sm-3 col-form-label">Company name</label>
                                        <div class="col-sm-9">
                                            <input value="<?= $company_details['company_name'] ?? ''; ?>" type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter company name" required>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <label for="company_email_address" class="col-sm-3 col-form-label">Email</label>
                                        <div class="col-sm-9">
                                            <input value="<?= $company_details['company_email_address'] ?? ''; ?>" type="email" class="form-control" id="company_email_address" name="company_email_address" placeholder="Enter Your company email address" required>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <label for="phone_number" class="col-sm-3 col-form-label">Phone Number</label>
                                        <div class="col-sm-9">
                                            <input value="<?= $company_details['phone_number'] ?? ''; ?>" type="number" class="form-control" id="phone_number" name="phone_number" placeholder="Enter phone number" required>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <label for="telephone_number" class="col-sm-3 col-form-label">Telephone Number</label>
                                        <div class="col-sm-9">
                                            <input value="<?= $company_details['telephone_number'] ?? ''; ?>" type="tel" class="form-control" id="telephone_number" name="telephone_number" placeholder="Enter telephone number">
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <label for="physical_address" class="col-sm-3 col-form-label">Physical Address</label>
                                        <div class="col-sm-9">
                                            <textarea name="physical_address" id="physical_address" cols="30" rows="5" class="form-control" placeholder="Enter your address"><?= $company_details['physical_address'] ?? ''; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="row justify-content-end">
                                        <div class="col-sm-9">
                                            <div>
                                                <button type="submiit" class="btn btn-primary waves-effect waves-light">
                                                    <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Save Company Details
                                                </button>
                                            </div>
                                        </div>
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
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // : add company details
    document.getElementById('AddCompanyDetailsForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/company.inc.add.php', {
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
</script>
</body>

</html>