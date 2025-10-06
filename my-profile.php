<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>

<head>
    <title>My Profile | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>

    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <?php include 'layouts/vendor-scripts.php'; ?>
    <!-- Importing libraries for jquery signature.... -->
    <script type="text/javascript" src="vendor/jsignature/js/jquery.signature.min.js"></script>
    <link rel="stylesheet" type="text/css" href="vendor/jsignature/css/jquery.signature.css">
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
                        <h4 class="mb-sm-0 font-size-18">My Profile</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title"><?php echo ucwords($my_info['firstname'] . ' ' . $my_info['surname']) ?></h4>
                                <p class="card-title-desc"><?php echo ucwords($my_info['position_name']); ?> · <span class="text-success"><?php echo $my_info['emp_role']; ?></span> · <span class="text-info">Edit Profile</span></p>

                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#personal-info" role="tab" aria-selected="true">
                                            <span class="d-block d-sm-none"><i class="fas fa-user-edit"></i></span>
                                            <span class="d-none d-sm-block">Personal Info</span>
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" href="#bank-details" role="tab" aria-selected="false" tabindex="-1">
                                            <span class="d-block d-sm-none"><i class="fas fa-money-bill-alt"></i></span>
                                            <span class="d-none d-sm-block">Bank Details</span>
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" href="#avatar" role="tab" aria-selected="false" tabindex="-1">
                                            <span class="d-block d-sm-none"><i class="fas fa-user-circle"></i></span>
                                            <span class="d-none d-sm-block">Profile Picture</span>
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" href="#change-passwords" role="tab" aria-selected="false" tabindex="-1">
                                            <span class="d-block d-sm-none"><i class="fas fa-lock"></i></span>
                                            <span class="d-none d-sm-block">Passwords & Signature</span>
                                        </a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="personal-info" role="tabpanel">
                                        <form class="mt-4" id="updatePersonalInfoForm">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="firstname" class="form-label">First Name</label>
                                                        <input type="text" class="form-control" id="firstname" placeholder="Enter first name" name="firstname" value="<?= $my_info['firstname']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="surname" class="form-label">Surname</label>
                                                        <input type="text" class="form-control" id="surname" placeholder="Enter surname" name="surname" value="<?= $my_info['surname']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="nationality" class="form-label">Nationality</label>
                                                        <input type="text" class="form-control" id="nationality" name="nationality" value="<?= $my_info['nationality']; ?>" placeholder="Enter nationality" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="nat_id" class="form-label">National ID</label>
                                                        <input type="text" class="form-control" name="nat_id" value="<?= $my_info['nat_id']; ?>" placeholder="Enter national id" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="gender" class="form-label">Gender</label>
                                                        <select name="gender" id="gender" class="form-control" required>
                                                            <option value="">Choose gender</option>
                                                            <option value="Male" <?= ($my_info['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                                            <option value="Female" <?= ($my_info['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="dob" class="form-label">Date of Birth</label>
                                                        <input type="date" class="form-control" name="dob" value="<?= $my_info['dob']; ?>" placeholder="Enter date of birth" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="nassa_number" class="form-label">Nassa Number</label>
                                                        <input type="text" class="form-control" name="nassa_number" value="<?= $my_info['nassa_number']; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="marital_status" class="form-label">Marital Status</label>
                                                        <select class="form-control" name="marital_status" id="marital_status">
                                                            <option value="">Choose status</option>
                                                            <option value="Single" <?= ($my_info['marital_status'] == 'Single') ? 'selected' : ''; ?>>Single</option>
                                                            <option value="Married" <?= ($my_info['marital_status'] == 'Married') ? 'selected' : ''; ?>>Married</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="home_address" class="form-label">Home Address</label>
                                                        <textarea name="home_address" id="" cols="30" rows="2" class="form-control" required><?= $my_info['home_address']; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="city" class="form-label">City</label>
                                                        <input type="text" class="form-control" name="city" placeholder="Enter city" value="<?= $my_info['city']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="country" class="form-label">Country</label>
                                                        <input type="text" class="form-control" name="country" placeholder="Enter country" value="<?= $my_info['country']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="phone_number" class="form-label">Phone Number</label>
                                                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?= $my_info['phone_number']; ?>" placeholder="Enter phone number" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="emp_email" class="form-label">Work Email Address <small>(To be used for login)</small></label>
                                                        <input type="email" class="form-control" id="emp_email" name="emp_email" value="<?= $my_info['emp_email']; ?>" placeholder="Enter email address" readonly required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="personal_email_address" class="form-label">Personal Email Address</label>
                                                        <input type="email" class="form-control" name="personal_email_address" value="<?= $my_info['personal_email_address']; ?>" placeholder="Enter email address">
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="religion" class="form-label">Religion</label>
                                                        <input type="text" class="form-control" name="religion" value="<?= $my_info['religion']; ?>" placeholder="Enter religion">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="drivers_licence_id" class="form-label">Drivers Licence Number</label>
                                                        <input type="text" class="form-control" name="drivers_licence_id" value="<?= $my_info['drivers_licence_id']; ?>" placeholder="Enter drivers licence">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="drivers_licence_class" class="form-label">Drivers Licence Class</label>
                                                        <input type="number" class="form-control" name="drivers_licence_class" value="<?= $my_info['drivers_licence_id']; ?>" placeholder="Enter class">
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="passport_id" class="form-label">Passport Number</label>
                                                        <input type="text" class="form-control" name="passport_id" value="<?= $my_info['passport_id']; ?>" placeholder="Enter passport number">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="joining_date" class="form-label">Joining Date</label>
                                                        <input type="date" class="form-control" name="joining_date" value="<?= $my_info['joining_date']; ?>" placeholder="joining_date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="department_id" class="form-label">Department</label>
                                                        <select name="department_id" id="department_id" class="form-control" required>
                                                            <?php foreach ($departments as $department) : ?>
                                                                <option value="<?= $department['dept_id']; ?>" <?= ($my_info['department_id'] == $department['dept_id']) ? 'selected' : ''; ?>><?= $department['dept_name']; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="position_id" class="form-label">Designation</label>
                                                        <select name="position_id" id="position_id" class="form-control">
                                                            <?php foreach ($designations as $pos) : ?>
                                                                <option value="<?= $pos['position_id']; ?>" <?= ($my_info['position_id'] == $pos['position_id']) ? 'selected' : ''; ?>><?= $pos['position_name']; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="payment_method" class="form-label">Payment Method</label>
                                                        <select name="payment_method" id="payment_method" class="form-control">
                                                            <option value="Cash" <?= ($my_info['payment_method'] == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                                                            <option value="Cheque" <?= ($my_info['payment_method'] == 'Cheque') ? 'selected' : ''; ?>>Cheque</option>
                                                            <option value="Transfer" <?= ($my_info['payment_method'] == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="payment_basis" class="form-label">Payment Basis</label>
                                                        <select name="payment_basis" id="payment_basis" class="form-control" required>
                                                            <option value="Daily" <?= ($my_info['payment_basis'] == 'Daily') ? 'selected' : ''; ?>>Daily</option>
                                                            <option value="Weekly" <?= ($my_info['payment_basis'] == 'Weekly') ? 'selected' : ''; ?>>Weekly</option>
                                                            <option value="Monthly" <?= ($my_info['payment_basis'] == 'Monthly') ? 'selected' : ''; ?>>Monthly</option>
                                                            <option value="Yearly" <?= ($my_info['payment_basis'] == 'Yearly') ? 'selected' : ''; ?>>Yearly</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="emp_role" class="form-label">System Role</label>
                                                        <input type="text" name="emp_role" id="emp_role" value="<?= $my_info['emp_role']; ?>" class="form-control" required readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="title" class="form-label">Employee Title</label>
                                                        <select name="title" id="title" class="form-control" required>
                                                            <option value="">Choose title</option>
                                                            <option value="Hon" <?= ($my_info['title'] == 'Hon') ? 'selected' : ''; ?>>Hon</option>
                                                            <option value="Dr" <?= ($my_info['title'] == 'Dr') ? 'selected' : ''; ?>>Dr</option>
                                                            <option value="Mr" <?= ($my_info['title'] == 'Mr') ? 'selected' : ''; ?>>Mr</option>
                                                            <option value="Mrs" <?= ($my_info['title'] == 'Mrs') ? 'selected' : ''; ?>>Mrs</option>
                                                            <option value="Ms" <?= ($my_info['title'] == 'Ms') ? 'selected' : ''; ?>>Ms</option>
                                                            <option value="Sir" <?= ($my_info['title'] == 'Sir') ? 'selected' : ''; ?>>Sir</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="basic_salary" class="form-label">Employee Basic Salary (ZWG)</label>
                                                        <input type="number" class="form-control" name="basic_salary" value="<?= $my_info['basic_salary']; ?>" placeholder="Enter basic salary zwl" readonly required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="basic_salary" class="form-label">Employee Basic Salary (USD)</label>
                                                        <input type="number" class="form-control" name="basic_salary_usd" value="<?= $my_info['basic_salary_usd']; ?>" placeholder="Enter basic salary usd" readonly required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="leave_entitlement" class="form-label">Leave Entitlement</label>
                                                        <input type="number" class="form-control" name="leave_entitlement" max="30" value="<?= $my_info['leave_entitlement']; ?>" placeholder="0" required readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label for="leave_acrrued_rate" class="form-label">Leave Accrual Rate</label>
                                                        <input type="number" class="form-control" name="leave_acrrued_rate" max="3"  value="<?= $my_info['leave_acrrued_rate']; ?>"  step="0.01" placeholder="0.00" required readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                </div>
                                            </div>
                                            <div id="submitArea">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">
                                                    <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Update Information
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="tab-pane" id="bank-details" role="tabpanel">
                                        <div class="row">
                                            <div class="">
                                                <div class="">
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
                                                    <!-- start bank details -->
                                                    <div class="">
                                                        <?php if (empty($my_bank_details)) : ?>
                                                            <div class="text-center">Bank details not found</div>
                                                        <?php else : ?>
                                                            <div class="table-responsive">
                                                                <table class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless" id="projectList-table">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th scope="col">Employee Name</th>
                                                                            <th scope="col">Bank Name</th>
                                                                            <th scope="col">Account Number</th>
                                                                            <th scope="col">Account Type</th>
                                                                            <th scope="col">Currency</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php foreach ($my_bank_details as $emp_bank) : ?>
                                                                            <tr>
                                                                                <td><?= ucwords($emp_bank['firstname'] . ' ' . $emp_bank['surname']); ?></td>
                                                                                <td><?= $emp_bank['bank_name'] . ' - ' . $emp_bank['branch_name']; ?></td>
                                                                                <td><?= maskAccountNumber(decryptData($emp_bank['account_number'], ENCRYPTION_KEY)); ?></td>
                                                                                <td><?= $emp_bank['account_type']; ?></td>
                                                                                <td><?= $emp_bank['account_currency']; ?></td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <!-- end bank details -->
                                                </div>
                                            </div>
                                            <!-- end card -->
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="avatar" role="tabpanel">
                                        <form id="updateProfileAvatarForm" enctype="multipart/form-data">
                                            <?php
                                            if (!empty($my_info['avatar'])) {
                                                echo <<<EOT
                                            <div class="row">
                                                <div class="mb-3">
                                                    <label for="basicpill-firstname-input">Current Profile Picture</label>
                                                    <img src="assets/images/users/{$my_info['avatar']}" alt="" width="100" height="100">
                                                </div>
                                            </div>
            EOT;
                                            }

                                            ?>
                                            <div class="row">
                                                <div class="mb-3">
                                                    <label for="basicpill-firstname-input">Update Profile Picture</label>
                                                    <input type="file" class="form-control" size="80" name="fileImage" id="profilePic" accept="image/png, image/jpeg, image/jpg" required>
                                                    <small>Supported files: .jpg, .png, .jpeg, .JPG, .PNG < 128kb</small>
                                                            <p class="img-fluid text-center">
                                                                <img alt="Profile Picture Preview" src="" id="thumbnail" width="100" height="100">
                                                            </p>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary" name="update_profile"> <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Update Profile Picture</button>
                                        </form>
                                    </div>
                                    <div class="tab-pane" id="change-passwords" role="tabpanel">
                                        <div class="row">
                                            <div class="col-xl-4">
                                                <h4 class="card-title mb-4">System Password</h4>
                                                <form id="changePasswordsForm">
                                                    <div class="row">
                                                        <div class="mb-3">
                                                            <label for="basicpill-firstname-input">Enter Old Password</label>
                                                            <input type="password" class="form-control" id="basicpill-firstname-input" name="old_password" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="mb-3">
                                                            <label for="basicpill-firstname-input">Enter New Password</label>
                                                            <input type="password" class="form-control" id="basicpill-firstname-input" name="new_password" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="mb-3">
                                                            <label for="basicpill-firstname-input">Re-Enter New Password</label>
                                                            <input type="password" class="form-control" id="basicpill-firstname-input" name="new_password_confirm" required>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Change System Password</button>
                                                </form>
                                            </div>
                                            <div class="col-xl-4">
                                                <h4 class="card-title mb-4">Payslip Password</h4>
                                                <form id="changePayslipPasswordForm">
                                                    <div class="row">
                                                        <div class="mb-3">
                                                            <label for="basicpill-firstname-input">Enter Old Password</label>
                                                            <input type="password" class="form-control" id="basicpill-firstname-input" name="old_password" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="mb-3">
                                                            <label for="basicpill-firstname-input">Enter New Password</label>
                                                            <input type="password" class="form-control" id="basicpill-firstname-input" name="new_password" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="mb-3">
                                                            <label for="basicpill-firstname-input">Re-Enter New Password</label>
                                                            <input type="password" class="form-control" id="basicpill-firstname-input" name="new_password_confirm" required>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Change Payslip Password</button>
                                                </form>
                                            </div>
                                            <div class="col-xl-4">
                                                <h4 class="card-title mb-4">Signature</h4>
                                                <form id="updateSignatureForm">
                                                    <?php
                                                    if (!empty($my_info['signature'])) {
                                                        echo <<<EOT
                                            <div class="row">
                                            <div class="mb-3">
                                                <label for="basicpill-firstname-input">Current Signature</label>
                                                <img src="assets/signatures/users/{$my_info['signature']}" alt="" width="200">
                                            </div>
                                        </div>
EOT;
                                                    }
                                                    ?>
                                                    <div class="row">
                                                        <div class="mb-3">
                                                            <label for="basicpill-firstname-input"><?php echo empty($my_info['signature']) ? 'Please provide ' : 'Update ' ?> your signature below...</label>
                                                            <div id="sig"></div>
                                                            <textarea id="signature64" name="signed" style="display: none" required></textarea>
                                                        </div>
                                                    </div>
                                                    <button id="clear" class="btn btn-danger">Clear Signature</button>
                                                    <button type="submit" class="btn btn-primary">Update Signature</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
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
<!-- Script for signature jquery -->
<script type="text/javascript">
    var sig = $('#sig').signature({
        syncField: '#signature64',
        syncFormat: 'PNG'
    });
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature64").val('');
    });
</script>
<!-- Script for showing image thumbnail -->
<script>
    $(document).ready(function() {
        $('#profilePic').change(function() {
            showImageThumbnail(this);
        });

        function showImageThumbnail(fileInput) {
            file = fileInput.files[0];
            reader = new FileReader();
            reader.onload = function(e) {
                $('#thumbnail').attr('src', e.target.result)
            };
            reader.readAsDataURL(file);
        }
    });
    document.getElementById('profilePic').onchange = () => {
        var fileInput = document.getElementById('profilePic');
        var filePath = fileInput.value;
        var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
        if (!allowedExtensions.exec(filePath)) {
            alert('Please upload file having extensions .jpeg/.jpg/.png only.');
            fileInput.value = '';
            return false;
        }
    }
    // :
    // : submit change passwords form
    document.getElementById('changePasswordsForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/employee.inc.password.update.php', {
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
                    this.reset();
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred while updating the system password', 'NetworkError');
            });
    });
    // submit changePayslip passwords form
    document.getElementById('changePayslipPasswordForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/employee.inc.payslip.password.update.php', {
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
                    this.reset();
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred while updating payslip password', 'NetworkError');
            });
    });
    // submit update signature form
    document.getElementById('updateSignatureForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/employee.inc.signature.update.php', {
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
                toastr.error('An error occurred while updating the signature', 'NetworkError');
            });
    });
    // submit updateProfileAvatarForm multpart data
    document.getElementById('updateProfileAvatarForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/employee.inc.avatar.update.php', {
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
                toastr.error('An error occurred while updating the signature', 'NetworkError');
            });
    });
    // : sent emplyoee details
    const loader =
        `
            <div class="text-center justify-content-center">
                 <div class="spinner-border text-primary m-1" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            `;
    const submitBtn = `
            <button type="submit" class="btn btn-primary waves-effect waves-light">
                <i class="bx bx-check-double font-size-16 align-middle me-2"></i> Update Employee
            </button>
     `;
    document.getElementById('updatePersonalInfoForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        let submitArea = document.getElementById('submitArea');
        submitArea.innerHTML = loader;
        fetch('includes/employee.inc.info.update.php', {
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
                    submitArea.innerHTML = submitBtn;
                }
            })
            .catch(error => {
                toastr.error('An error occurred, while uploading', 'NetworkError');
                submitArea.innerHTML = submitBtn;
            });
    });
</script>


</body>

</html>