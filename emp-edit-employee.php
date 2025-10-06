<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
if (!isset($_GET['emp-id']) || empty($_GET['emp-id'])) {
    header("Location: emp-list-employee.php");
    exit();
} else {
    $employee_id = $_GET['emp-id'];
    $employee_id = base64_decode($employee_id);
    $sql = "SELECT * FROM employees AS emp INNER JOIN departments AS dept ON emp.department_id = dept.dept_id INNER JOIN work_position AS pos ON emp.position_id = pos.position_id WHERE emp.employee_id = $employee_id;";
    $result = mysqli_query($link, $sql);
    $emp_data = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    if (!$emp_data) {
        header("Location: emp-list-employee.php");
        exit();
    }
}
?>

<head>
    <title>Edit Employee | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Edit Employee</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Employees</a></li>
                                <li class="breadcrumb-item active">Edit Employee</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- start row -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Employee Information</h4>
                                <form id="updateEmployeeInfo">
                                    <input type="hidden" name="employee_id" value="<?= $emp_data['employee_id']; ?>">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="firstname" class="form-label">First Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" value="<?= $emp_data['firstname']; ?>"
                                                    class="form-control" name="firstname" placeholder="Enter first name"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="surname" class="form-label">Surname <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" value="<?= $emp_data['surname']; ?>"
                                                    class="form-control" name="surname" placeholder="Enter surname"
                                                    required>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="nationality" class="form-label">Nationality <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" value="<?= $emp_data['nationality']; ?>"
                                                    class="form-control" name="nationality"
                                                    placeholder="Enter nationality" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="nat_id" class="form-label">National ID <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" value="<?= $emp_data['nat_id']; ?>"
                                                    class="form-control" name="nat_id" placeholder="Enter national id eg. 63-123456B63"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="gender" class="form-label">Gender <span
                                                        class="text-danger">*</span></label>
                                                <select name="gender" id="gender" class="form-select" required>
                                                    <option value="">Choose gender</option>
                                                    <option value="Male" <?= ($emp_data['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                                    <option value="Female" <?= ($emp_data['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="dob" class="form-label">Date of Birth <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" value="<?= $emp_data['dob']; ?>" class="form-control"
                                                    name="dob" placeholder="Enter date of birth" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="nassa_number" class="form-label">NSSA Number</label>
                                                <input type="text" value="<?= $emp_data['nassa_number']; ?>"
                                                    class="form-control" name="nassa_number" placeholder="(Optional)">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="marital_status" class="form-label">Marital Status <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-select" name="marital_status" id="marital_status"
                                                    required>
                                                    <option value="">Choose status</option>
                                                    <option value="Single" <?= ($emp_data['marital_status'] == 'Single') ? 'selected' : ''; ?>>Single</option>
                                                    <option value="Married" <?= ($emp_data['marital_status'] == 'Married') ? 'selected' : ''; ?>>Married</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="home_address" class="form-label">Home Address <span
                                                        class="text-danger">*</span></label>
                                                <textarea name="home_address" id="" cols="30" rows="2"
                                                    class="form-control"
                                                    required><?= $emp_data['home_address']; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="city" class="form-label">City <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" value="<?= $emp_data['city']; ?>"
                                                    class="form-control" name="city" placeholder="Enter city" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="country" class="form-label">Country <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" value="<?= $emp_data['country']; ?>"
                                                    class="form-control" name="country" placeholder="Enter country"
                                                    required>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="phone_number" class="form-label">Phone Number <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" value="<?= $emp_data['phone_number']; ?>"
                                                    class="form-control" id="phone_number" name="phone_number"
                                                    placeholder="Enter phone number" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="emp_email" class="form-label">Work Email Address <span
                                                        class="text-danger">*</span> <small>(To be used for
                                                        login)</small></label>
                                                <input type="email" value="<?= $emp_data['emp_email']; ?>"
                                                    class="form-control" id="emp_email" name="emp_email"
                                                    placeholder="Enter email address" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="personal_email_address" class="form-label">Personal Email
                                                    Address</label>
                                                <input type="email" value="<?= $emp_data['personal_email_address']; ?>"
                                                    class="form-control" name="personal_email_address"
                                                    placeholder="Enter email address">
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="religion" class="form-label">Religion</label>
                                                <input type="text" value="<?= $emp_data['religion']; ?>"
                                                    class="form-control" name="religion" placeholder="Enter religion">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="drivers_licence_id" class="form-label">Drivers Licence
                                                    Number</label>
                                                <input type="text" value="<?= $emp_data['drivers_licence_id']; ?>"
                                                    class="form-control" name="drivers_licence_id"
                                                    placeholder="Enter drivers licence">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="drivers_licence_class" class="form-label">Drivers Licence
                                                    Class</label>
                                                <input type="number" value="<?= $emp_data['drivers_licence_class']; ?>"
                                                    class="form-control" name="drivers_licence_class"
                                                    placeholder="Enter class">
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="passport_id" class="form-label">Passport Number</label>
                                                <input type="text" value="<?= $emp_data['passport_id']; ?>"
                                                    class="form-control" name="passport_id"
                                                    placeholder="Enter passport number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="joining_date" class="form-label">Joining Date <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" value="<?= $emp_data['joining_date']; ?>"
                                                    class="form-control" name="joining_date" placeholder="joining_date"
                                                    required>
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
                                                        <option value="<?= $department['dept_id']; ?>"
                                                            <?= ($emp_data['department_id'] == $department['dept_id']) ? 'selected' : ''; ?>><?= $department['dept_name']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="position_id" class="form-label">Designation <span
                                                        class="text-danger">*</span></label>
                                                <select name="position_id" id="position_id" class="form-select"
                                                    required>
                                                    <option value="">Choose Designation</option>
                                                    <?php foreach ($designations as $pos): ?>
                                                        <option value="<?= $pos['position_id']; ?>"
                                                            <?= ($emp_data['position_id'] == $pos['position_id']) ? 'selected' : ''; ?>><?= $pos['position_name']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="title" class="form-label">Employee Title <span
                                                        class="text-danger">*</span></label>
                                                <select name="title" id="title" class="form-select" required>
                                                    <option value="">Choose title</option>
                                                    <option value="Hon" <?= ($emp_data['title'] == 'Hon') ? 'selected' : ''; ?>>Hon</option>
                                                    <option value="Dr" <?= ($emp_data['title'] == 'Dr') ? 'selected' : ''; ?>>Dr</option>
                                                    <option value="Mr" <?= ($emp_data['title'] == 'Mr') ? 'selected' : ''; ?>>Mr</option>
                                                    <option value="Mrs" <?= ($emp_data['title'] == 'Mrs') ? 'selected' : ''; ?>>Mrs</option>
                                                    <option value="Ms" <?= ($emp_data['title'] == 'Ms') ? 'selected' : ''; ?>>Ms</option>
                                                    <option value="Sir" <?= ($emp_data['title'] == 'Sir') ? 'selected' : ''; ?>>Sir</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="basic_salary" class="form-label">Employee Basic Salary(ZWL)
                                                    <span class="text-danger">*</span></label>
                                                <input type="number" value="<?= $emp_data['basic_salary']; ?>"
                                                    class="form-control" name="basic_salary"
                                                    placeholder="Enter basic salary (ZWL)" step="0.01" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="basic_salary" class="form-label">Employee Basic Salary(USD)
                                                    <span class="text-danger">*</span></label>
                                                <input type="number" value="<?= $emp_data['basic_salary_usd']; ?>"
                                                    class="form-control" name="basic_salary_usd"
                                                    placeholder="Enter basic (USD)" step="0.01" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="payment_method" class="form-label">Payment Method <span
                                                        class="text-danger">*</span></label>
                                                <select name="payment_method" id="payment_method" class="form-select"
                                                    required>
                                                    <option value="">Choose payment method</option>
                                                    <option value="Cash" <?= ($emp_data['payment_method'] == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                                                    <option value="Cheque" <?= ($emp_data['payment_method'] == 'Cheque') ? 'selected' : ''; ?>>Cheque</option>
                                                    <option value="Transfer"
                                                        <?= ($emp_data['payment_method'] == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="payment_basis " class="form-label">Payment Basis <span
                                                        class="text-danger">*</span></label>
                                                <select name="payment_basis" id="payment_basis" class="form-select"
                                                    required>
                                                    <option value="">Choose basis</option>
                                                    <option value="Daily" <?= ($emp_data['payment_basis'] == 'Daily') ? 'selected' : ''; ?>>Daily</option>
                                                    <option value="Weekly" <?= ($emp_data['payment_basis'] == 'Weekly') ? 'selected' : ''; ?>>Weekly</option>
                                                    <option value="Monthly" <?= ($emp_data['payment_basis'] == 'Monthly') ? 'selected' : ''; ?>>Monthly</option>
                                                    <option value="Yearly" <?= ($emp_data['payment_basis'] == 'Yearly') ? 'selected' : ''; ?>>Yearly</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="emp_role" class="form-label">System Role <span
                                                        class="text-danger">*</span></label>
                                                <select name="emp_role" id="emp_role" class="form-select" required>
                                                    <option value="">Choose role</option>
                                                    <option value="ADMIN" <?= ($emp_data['emp_role'] == 'ADMIN') ? 'selected' : ''; ?>>ADMIN</option>
                                                    <option value="EMPLOYEE" <?= ($emp_data['emp_role'] == 'EMPLOYEE') ? 'selected' : ''; ?>>EMPLOYEE</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="average_working_days" class="form-label">Average Working
                                                    Days <span class="text-danger">*</span></label>
                                                <input type="number" value="<?= $emp_data['average_working_days']; ?>"
                                                    class="form-control" name="average_working_days" max="31"
                                                    placeholder="0" value="22" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="leave_entitlement" class="form-label">Leave Entitlement
                                                    <span class="text-danger">*</span></label>
                                                <input type="number" value="<?= $emp_data['leave_entitlement']; ?>"
                                                    class="form-control" name="leave_entitlement" max="30"
                                                    placeholder="0" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="leave_acrrued_rate" class="form-label">Leave Accrual Rate
                                                    <span class="text-danger">*</span></label>
                                                <input type="number" value="<?= $emp_data['leave_acrrued_rate']; ?>"
                                                    class="form-control" name="leave_acrrued_rate" max="3" step="0.01"
                                                    placeholder="0.00" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="rate_of_pay_usd" class="form-label">Rate of Pay (USD) <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" value="<?= $emp_data['rate_of_pay_usd']; ?>"
                                                    class="form-control" name="rate_of_pay_usd" step="0.01"
                                                    placeholder="0.00" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="rate_of_pay_zwl" class="form-label">Rate of Pay (ZWL) <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" value="<?= $emp_data['rate_of_pay_zwl']; ?>"
                                                    class="form-control" name="rate_of_pay_zwl" step="0.01"
                                                    placeholder="0.00" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="day_working_hours" class="form-label">Day Working Hrs <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="day_working_hours"
                                                    value="<?= $emp_data['day_working_hours']; ?>" max="24" step="0.01"
                                                    placeholder="0.00" required>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- // cost center -->
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="center_id" class="form-label">Cost Center <span
                                                        class="text-danger">*</span></label>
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
                                        </div>
                                        <div class="col-lg-4">
                                        </div>
                                    </div>
                                    <div class="row align-items-center shadow border mb-3 p-2">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="tax_directive" class="form-label">Tax Directive <span
                                                        class="text-danger">*</span></label>
                                                <select name="tax_directive" id="tax_directive" class="form-select"
                                                    required>
                                                    <option value="">Choose tax directive</option>
                                                    <option value="Standard" <?= ($emp_data['tax_directive'] == 'Standard') ? 'selected' : ''; ?>>Standard</option>
                                                    <option value="Directive"
                                                        <?= ($emp_data['tax_directive'] == 'Directive') ? 'selected' : ''; ?>>Directive</option>
                                                    <option value="Percentage"
                                                        <?= ($emp_data['tax_directive'] == 'Percentage') ? 'selected' : ''; ?>>Percentage</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="tax_percentage" class="form-label">Percentage</label>
                                                <input type="number" value="<?= $emp_data['tax_percentage']; ?>"
                                                    class="form-control" name="tax_percentage" placeholder="0.0%"
                                                    step="0.01">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 d-flex flex-column align-items-center">
                                            <div class="mb-3">
                                                <div class="form-check form-checkbox-outline form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="is_blind"
                                                        name="is_blind" <?= ($emp_data['is_blind'] == 1) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="is_blind">
                                                        Blind Person ? <span class="text-danger">*</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check form-checkbox-outline form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="is_disabled"
                                                        name="is_disabled" <?= ($emp_data['is_disabled'] == 1) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="is_disabled">
                                                        Is Disabled ? <span class="text-danger">*</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="taxable_dependants" class="form-label">Dependants
                                                    (Taxable)</label>
                                                <input type="number" value="<?= $emp_data['taxable_dependants']; ?>"
                                                    class="form-control" name="taxable_dependants" placeholder="0"
                                                    value="0">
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
                                                    placeholder="0" step="0.01"
                                                    value="<?= $emp_data['vehicle_engine_capacity'] ?? 0; ?>" min="0">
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
                                                <label for="zwl_percentage" class="form-label">ZWL/ZiG (%)</label>
                                                <input type="number" class="form-control" name="zwl_percentage"
                                                    placeholder="0.0%" step="0.01"
                                                    value="<?= $emp_data['zwl_percentage'] ?? '0'; ?>" max="100" min="0"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label for="usd_percentage" class="form-label">USD (%)</label>
                                                <input type="number" class="form-control" name="usd_percentage"
                                                    placeholder="0.0%" step="0.01"
                                                    value="<?= $emp_data['usd_percentage'] ?? '0'; ?>" max="100" min="0"
                                                    required>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="submitArea">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">
                                            <i class="bx bx-pencil font-size-16 align-middle me-2"></i> Update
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
    const submitBtn = `
            <button type="submit" class="btn btn-primary waves-effect waves-light">
                <i class="bx bx-pencil font-size-16 align-middle me-2"></i> Update Employee
            </button>
     `;
    document.getElementById('updateEmployeeInfo').addEventListener('submit', function (event) {
        event.preventDefault();
        var formData = new FormData(this);
        let submitArea = document.getElementById('submitArea');
        submitArea.innerHTML = waitLoader;
        fetch('includes/employee.inc.info.update-master.php', {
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
                toastr.error('An error connecting to network, server might be busy', 'NetworkError');
                submitArea.innerHTML = submitBtn;
            });
    });
</script>
</body>

</html>