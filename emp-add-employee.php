<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>Add Employee | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <style>
        #modal-body {
            overflow: scroll;
            max-height: 75vh;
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
                        <h4 class="mb-sm-0 font-size-18">Add Employee</h4>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Employee Information</h4>
                                <form id="addEmployeeInfo">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="firstname" class="form-label">First Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="firstname"
                                                    placeholder="Enter first name" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="surname" class="form-label">Surname <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="surname"
                                                    placeholder="Enter surname" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="nationality" class="form-label">Nationality</label>
                                                <input type="text" class="form-control" name="nationality"
                                                    placeholder="Enter nationality">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="nat_id" class="form-label">National ID <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="nat_id"
                                                    placeholder="Enter national id eg. 48-1234569Z48" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="gender" class="form-label">Gender <span
                                                        class="text-danger">*</span></label>
                                                <select name="gender" id="gender" class="form-select" required>
                                                    <option value="">Choose gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="dob" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" name="dob"
                                                    placeholder="Enter date of birth">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="nassa_number" class="form-label">NSSA Number</label>
                                                <input type="text" class="form-control" name="nassa_number"
                                                    placeholder="NSSA Number">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="marital_status" class="form-label">Marital Status</label>
                                                <select class="form-select" name="marital_status" id="marital_status">
                                                    <option value="">Choose status</option>
                                                    <option value="Single">Single</option>
                                                    <option value="Married">Married</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="home_address" class="form-label">Home Address</label>
                                                <textarea name="home_address" id="" cols="30" rows="2"
                                                    class="form-control"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="city" class="form-label">City</label>
                                                <input type="text" class="form-control" name="city"
                                                    placeholder="Enter city">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="country" class="form-label">Country </label>
                                                <input type="text" class="form-control" name="country"
                                                    placeholder="Enter country">
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="phone_number" class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" id="phone_number"
                                                    name="phone_number" placeholder="Enter phone number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="emp_email" class="form-label">Work Email Address <span
                                                        class="text-danger">*</span> <small>(To be used for
                                                        login)</small></label>
                                                <input type="email" class="form-control" id="emp_email" name="emp_email"
                                                    placeholder="Enter email address" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="personal_email_address" class="form-label">Personal Email
                                                    Address</label>
                                                <input type="email" class="form-control" name="personal_email_address"
                                                    placeholder="Enter email address">
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="religion" class="form-label">Religion</label>
                                                <input type="text" class="form-control" name="religion"
                                                    placeholder="Enter religion">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="drivers_licence_id" class="form-label">Drivers Licence
                                                    Number</label>
                                                <input type="text" class="form-control" name="drivers_licence_id"
                                                    placeholder="Enter drivers licence">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="drivers_licence_class" class="form-label">Drivers Licence
                                                    Class</label>
                                                <input type="number" class="form-control" name="drivers_licence_class"
                                                    placeholder="Enter class">
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="passport_id" class="form-label">Passport Number</label>
                                                <input type="text" class="form-control" name="passport_id"
                                                    placeholder="Enter passport number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="joining_date" class="form-label">Joining Date <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="joining_date"
                                                    placeholder="joining_date" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="department_id" class="form-label">Department <span
                                                        class="text-danger">*</span></label>
                                                <select name="department_id" id="department_id" class="form-select"
                                                    required>
                                                    <option value="">Choose Department</option>
                                                    <?php foreach ($departments as $department): ?>
                                                        <option value="<?= $department['dept_id']; ?>">
                                                            <?= $department['dept_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="position_id" class="form-label">Position <span
                                                        class="text-danger">*</span></label>
                                                <select name="position_id" id="position_id" class="form-select"
                                                    required>
                                                    <option value="">Choose postion</option>
                                                    <?php foreach ($designations as $pos): ?>
                                                        <option value="<?= $pos['position_id']; ?>">
                                                            <?= $pos['position_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="title" class="form-label">Employee Title </label>
                                                <select name="title" id="title" class="form-select">
                                                    <option value="">Choose title</option>
                                                    <option value="Hon">Hon</option>
                                                    <option value="Dr">Dr</option>
                                                    <option value="Mr">Mr</option>
                                                    <option value="Mrs">Mrs</option>
                                                    <option value="Ms">Ms</option>
                                                    <option value="Sir">Sir</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="basic_salary" class="form-label">Employee Basic
                                                    Salary(ZWG)</label>
                                                <input type="number" class="form-control" name="basic_salary"
                                                    placeholder="Enter basic salary (ZWG)" step="0.01" value="0"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="basic_salary" class="form-label">Employee Basic Salary(USD)
                                                    <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="basic_salary_usd"
                                                    placeholder="Enter basic (USD)" step="0.01" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="payment_method" class="form-label">Payment Method</label>
                                                <select name="payment_method" id="payment_method" class="form-select">
                                                    <option value="">Choose payment method</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="Transfer">Transfer</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="payment_basis " class="form-label">Payment Basis</label>
                                                <select name="payment_basis" id="payment_basis" class="form-select">
                                                    <option value="">Choose basis</option>
                                                    <option value="Daily">Daily</option>
                                                    <option value="Weekly">Weekly</option>
                                                    <option value="Fortnightly">Fortnightly</option>
                                                    <option value="Monthly">Monthly</option>
                                                    <option value="Yearly">Yearly</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="emp_role" class="form-label">System Role <span
                                                        class="text-danger">*</span></label>
                                                <select name="emp_role" id="emp_role" class="form-select" required>
                                                    <option value="EMPLOYEE">EMPLOYEE</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="average_working_days" class="form-label">Average Working
                                                    Days</label>
                                                <input type="number" class="form-control" name="average_working_days"
                                                    max="31" placeholder="0" value="22">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="leave_entitlement" class="form-label">Leave Entitlement
                                                    <input type="number" class="form-control" name="leave_entitlement"
                                                        value="0" max="30" placeholder="0" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="leave_acrrued_rate" class="form-label">Leave Accrual
                                                    Rate</label>
                                                <input type="number" class="form-control" name="leave_acrrued_rate"
                                                    max="3" step="0.01" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="rate_of_pay_usd" class="form-label">Rate of Pay
                                                    (USD)</label>
                                                <input type="number" class="form-control" name="rate_of_pay_usd"
                                                    step="0.01" placeholder="0.00">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="rate_of_pay_zwl" class="form-label">Rate of Pay
                                                    (ZWL)</label>
                                                <input type="number" class="form-control" name="rate_of_pay_zwl"
                                                    step="0.01" placeholder="0.00">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="day_working_hours" class="form-label">Day Working
                                                    Hrs</label>
                                                <input type="number" class="form-control" name="day_working_hours"
                                                    value="8" max="24" step="0.01" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- // cost center -->
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="center_id" class="form-label">Payroll <span
                                                        class="text-danger">*</span></label>
                                                <small class="text-success">(Cost center)</small>
                                                <select name="center_id" id="center_id" class="form-select" required>
                                                    <option value="">Choose center</option>
                                                    <?php foreach ($costcenters as $center): ?>
                                                        <option value="<?= $center['center_id'] ?>"
                                                            <?= ($center['center_id'] == $_SESSION['center_id']) ? 'selected' : (($_SESSION['center_id'] > 0) ? 'disabled' : ''); ?>>
                                                            <?= $center['center_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="paypoint_id" class="form-label">Paypoint</label>
                                                <select name="paypoint_id" id="paypoint_id" class="form-select">
                                                    <?php foreach ($paypoints as $point): ?>
                                                        <option value="<?= $point['paypoint_id'] ?>">
                                                            <?= $point['paypoint_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="occupation_id" class="form-label">Occupation</label>
                                                <select name="occupation_id" id="occupation_id" class="form-select">
                                                    <?php foreach ($occupations as $occ): ?>
                                                        <option value="<?= $occ['occupation_id'] ?>">
                                                            <?= $occ['occupation_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row align-items-center shadow border mb-3 p-2">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="tax_directive" class="form-label">Tax Directive
                                                    <select name="tax_directive" id="tax_directive" class="form-select">
                                                        <option value="">Choose tax directive</option>
                                                        <option value="Standard">Standard</option>
                                                        <option value="Directive">Directive</option>
                                                        <option value="Percentage">Percentage</option>
                                                    </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="tax_percentage" class="form-label">Percentage</label>
                                                <input type="number" class="form-control" name="tax_percentage"
                                                    placeholder="0.0%" step="0.01">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 d-flex flex-column align-items-center">
                                            <div class="mb-3">
                                                <div class="form-check form-checkbox-outline form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="is_blind"
                                                        name="is_blind">
                                                    <label class="form-check-label" for="is_blind">
                                                        Blind Person ?
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check form-checkbox-outline form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="is_disabled"
                                                        name="is_disabled">
                                                    <label class="form-check-label" for="is_disabled">
                                                        Is Disabled ?
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="taxable_dependants" class="form-label">Dependants
                                                    (Taxable)</label>
                                                <input type="number" class="form-control" name="taxable_dependants"
                                                    placeholder="0" value="0">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row align-items-center bg-light border mb-3 p-2">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <h4 class="card-title">Vehicle Benefits🚙</h4>
                                                <p class="card-title-desc">Enter engine capacity entitled to the
                                                    employee if any</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="vehicle_engine_capacity" class="form-label">Engine
                                                    Capacity</label>
                                                <input type="number" class="form-control" name="vehicle_engine_capacity"
                                                    placeholder="0" step="0.01" min="0">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row align-items-center bg-light border mb-3 p-2">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <h4 class="card-title">Split Amount ⚠</h4>
                                                <p class="card-title-desc">Configure rates at which the system would
                                                    split basic salaries and transactions.</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="zwl_percentage" class="form-label">ZWG/ZiG (%)</label>
                                                <input type="number" class="form-control" name="zwl_percentage"
                                                    placeholder="0.0%" value="100" step="0.01" max="100" min="0"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="usd_percentage" class="form-label">USD (%)</label>
                                                <input type="number" class="form-control" name="usd_percentage"
                                                    placeholder="0.0%" value="0" step="0.01" max="100" min="0" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="submitArea">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">
                                            <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Save
                                            Employee
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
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
    // : sent emplyoee details
    const submitBtn = `<button type="submit" class="btn btn-primary waves-effect waves-light"><i class="bx bx-check-double font-size-16 align-middle me-2"></i> Save Employee</button>`;
    document.getElementById('addEmployeeInfo').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);
        let submitArea = document.getElementById('submitArea');
        submitArea.innerHTML = waitLoader;
        fetch('includes/employee.inc.info.add.php', {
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
                    toastr.error(message, 'Requirements Error');
                    submitArea.innerHTML = submitBtn;
                }
            })
            .catch(error => {
                toastr.error('An error connecting to network, server might be busy', 'NetworkError');
                submitArea.innerHTML = submitBtn;
            });
    });
</script>
</body>

</html>