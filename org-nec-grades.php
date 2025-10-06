<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
// Fetch transaction codes with NEC_CODE constant
$sql = "SELECT * FROM transaction_codes WHERE code_number = ?";
$stmt = $link->prepare($sql);
$nec_code = NEC_CODE;
$stmt->bind_param("s", $nec_code);
$stmt->execute();
$transaction_codes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


// Fetch all NEC grades with employee counts
$sql = "SELECT g.*, 
        COUNT(ge.employee_id) as employee_count,
        tc.code_number
        FROM nec_grades g
        LEFT JOIN nec_grades_employees ge ON g.grade_id = ge.grade_id
        LEFT JOIN transaction_codes tc ON g.t_code_id = tc.code_id
        GROUP BY g.grade_id";
$grades = $link->query($sql)->fetch_all(MYSQLI_ASSOC);
?>

<head>
    <title>NEC Grades | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <style>
        #gradesTable_length,
        #gradesTable_filter,
        #gradesTable_paginate {
            display: none;
        }
    </style>
</head>

<?php include 'layouts/body.php'; ?>

<div id="layout-wrapper">
    <?php include 'layouts/menu.php'; ?>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- Page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">NEC Grades</h4>
                            <div class="page-title-right">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addGradeModal">
                                    + Add New Grade
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main content -->
                <div class="row">
                    <div class="col-12">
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
                                    <table class="table align-middle table-nowrap" id="gradesTable">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Grade</th>
                                                <th>Code</th>
                                                <th>Contribution Type</th>
                                                <th>Employee Amount (USD)</th>
                                                <th>Employer Amount (USD)</th>
                                                <th>Employee %</th>
                                                <th>Employer %</th>
                                                <th>Min Threshold</th>
                                                <th>Max Threshold</th>
                                                <th>Automatic</th>
                                                <th>Employees Tagged</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($grades as $grade): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($grade['grade_name']) ?></td>
                                                    <td><?= htmlspecialchars($grade['code_number']) ?></td>
                                                    <td><?= htmlspecialchars($grade['contribution']) ?></td>
                                                    <td><?= $grade['employee_contr_amount'] ? number_format($grade['employee_contr_amount'], 2) : '-' ?>
                                                    </td>
                                                    <td><?= $grade['employer_contr_amount'] ? number_format($grade['employer_contr_amount'], 2) : '-' ?>
                                                    </td>
                                                    <td><?= $grade['employee_contr_percentage'] ? number_format($grade['employee_contr_percentage'], 2) : '-' ?>
                                                    </td>
                                                    <td><?= $grade['employer_contr_percentage'] ? number_format($grade['employer_contr_percentage'], 2) : '-' ?>
                                                    </td>
                                                    <td><?= $grade['min_threshold'] ? number_format($grade['min_threshold'], 2) : '-' ?>
                                                    </td>
                                                    <td><?= $grade['max_threshold'] ? number_format($grade['max_threshold'], 2) : '-' ?>
                                                    </td>
                                                    <td><?= $grade['is_automatic'] ? 'Yes' : 'No' ?></td>
                                                    <td>
                                                        <a href="javascript:void(0);"
                                                            onclick="viewEmployees(<?= $grade['grade_id'] ?>)"
                                                            class="btn btn-link">
                                                            <?= $grade['employee_count'] ?> employees
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <ul class="list-inline mb-0 font-size-16">
                                                            <li class="list-inline-item">
                                                                <a href="javascript:void(0);" class="text-success p-1"
                                                                    onclick="editGrade(<?= $grade['grade_id'] ?>)">
                                                                    <i class="bx bxs-edit-alt"></i>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item">
                                                                <a href="javascript:void(0);" class="text-danger p-1"
                                                                    onclick="deleteGrade(<?= $grade['grade_id'] ?>)">
                                                                    <i class="bx bxs-trash"></i>
                                                                </a>
                                                            </li>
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
                </div>

                <!-- Add Grade Modal -->
                <div class="modal fade" id="addGradeModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <form id="addGradeForm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add NEC Grade</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Grade Name</label>
                                            <input type="text" class="form-control" name="grade_name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Transaction Code</label>
                                            <select class="form-select" name="t_code_id" required>
                                                <?php foreach ($transaction_codes as $code): ?>
                                                    <option value="<?= $code['code_id'] ?>">
                                                        <?= $code['code_number'] . ' - ' . $code['code_name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Contribution Type</label>
                                            <select class="form-select" name="contribution" id="addContributionType"
                                                required>
                                                <option value="Amount">Amount</option>
                                                <option value="Percentage">Percentage</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row amount-fields">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employee Amount (USD)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employee_contr_amount">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employer Amount (USD)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employer_contr_amount">
                                        </div>
                                    </div>

                                    <div class="row percentage-fields" style="display:none;">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employee Percentage (%)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employee_contr_percentage">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employer Percentage (%)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employer_contr_percentage">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Minimum Threshold (USD)</label>
                                            <input type="number" step="0.01" class="form-control" name="min_threshold">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Maximum Threshold (USD)</label>
                                            <input type="number" step="0.01" class="form-control" name="max_threshold">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Insert Automatically</label>
                                            <select class="form-select" name="is_automatic">
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Employees</label>
                                        <select class="select2-multiple" name="employees[]" multiple required>
                                            <option value="all">All Employees</option>
                                            <?php foreach ($employees as $emp): ?>
                                                <option value="<?= $emp['employee_id'] ?>">
                                                    <?= htmlspecialchars($emp['firstname'] . ' ' . $emp['surname']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Grade</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <!-- Employees View Modal -->
                <div class="modal fade" id="employeesModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tagged Employees</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table" id="employeesTable">
                                    <thead>
                                        <tr>
                                            <th>Employee ID</th>
                                            <th>Name</th>
                                        </tr>
                                    </thead>
                                    <tbody id="employeesTableBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Grade Modal -->
                <div class="modal fade" id="editGradeModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <form id="editGradeForm">
                            <input type="hidden" name="grade_id" id="editGradeId">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit NEC Grade</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Grade Name</label>
                                            <input type="text" class="form-control" name="grade_name" id="editGradeName"
                                                required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Transaction Code</label>
                                            <select class="form-select" name="t_code_id" id="editTCodeId" required>
                                                <?php foreach ($transaction_codes as $code): ?>
                                                    <option value="<?= $code['code_id'] ?>">
                                                        <?= $code['code_number'] . ' - ' . $code['code_name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Contribution Type</label>
                                            <select class="form-select" name="contribution" id="editContributionType"
                                                required>
                                                <option value="Amount">Amount</option>
                                                <option value="Percentage">Percentage</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row amount-fields">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employee Amount (USD)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employee_contr_amount" id="editEmployeeContrAmount">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employer Amount (USD)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employer_contr_amount" id="editEmployerContrAmount">
                                        </div>
                                    </div>

                                    <div class="row percentage-fields" style="display:none;">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employee Percentage (%)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employee_contr_percentage" id="editEmployeeContrPercentage">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Employer Percentage (%)</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="employer_contr_percentage" id="editEmployerContrPercentage">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Minimum Threshold (USD)</label>
                                            <input type="number" step="0.01" class="form-control" name="min_threshold"
                                                id="editMinThreshold">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Maximum Threshold (USD)</label>
                                            <input type="number" step="0.01" class="form-control" name="max_threshold"
                                                id="editMaxThreshold">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Insert Automatically</label>
                                            <select class="form-select" name="is_automatic" id="editIsAutomatic">
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Employees</label>
                                        <select class="select2-multiple" name="employees[]" id="editEmployees" multiple
                                            required>
                                            <option value="all">All Employees</option>
                                            <?php foreach ($employees as $emp): ?>
                                                <option value="<?= $emp['employee_id'] ?>">
                                                    <?= htmlspecialchars($emp['firstname'] . ' ' . $emp['surname']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Update Grade</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'layouts/vendor-scripts.php'; ?>
<script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/libs/select2/js/select2.min.js"></script>

<!-- App js -->
<script src="assets/js/app.js"></script>

<script>
    $(document).ready(function () {
        // Initialize Select2
        function initializeSelect2(modalId) {
            $(`${modalId} .select2-multiple`).select2({
                dropdownParent: $(modalId),
                width: '100%',
                placeholder: "Choose all employees or search manually"
            });
        }

        // Initialize DataTable
        $('#gradesTable').DataTable();

        // Modal Event Handlers
        $('#addGradeModal, #editGradeModal').on({
            'shown.bs.modal': function () {
                initializeSelect2(`#${this.id}`);
            },
            'hidden.bs.modal': function () {
                $(this).find('select').select2('destroy');
            }
        });

        // Contribution Type Change Handlers
        $('#addContributionType, #editContributionType').change(function () {
            const modalId = $(this).closest('.modal').attr('id');
            const isAmount = $(this).val() === 'Amount';

            $(`#${modalId} .amount-fields`).toggle(isAmount);
            $(`#${modalId} .percentage-fields`).toggle(!isAmount);
        });

        // Form Submit Handlers
        $('#addGradeForm').submit(function (e) {
            e.preventDefault();
            submitForm(this, 'includes/nec-grade.inc.add.php');
        });

        $('#editGradeForm').submit(function (e) {
            e.preventDefault();
            submitForm(this, 'includes/nec-grade.inc.update.php');
        });

        function submitForm(form, url) {
            const formData = new FormData(form);
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        toastr.success(data.message);
                        location.reload();
                    } else {
                        toastr.error(data.message);
                    }
                }
            });
        }
    });

    // Grade Management Functions
    function editGrade(gradeId) {
        $.ajax({
            url: 'includes/nec-grade.inc.get.php',
            type: 'POST',
            data: { grade_id: gradeId },
            success: function (response) {
                const data = JSON.parse(response);
                if (data.success) {
                    const grade = data.data;

                    // Populate form fields
                    $('#editGradeId').val(grade.grade_id);
                    $('#editGradeName').val(grade.grade_name);
                    $('#editTCodeId').val(grade.t_code_id);
                    $('#editContributionType').val(grade.contribution);
                    $('#editEmployeeContrAmount').val(grade.employee_contr_amount);
                    $('#editEmployerContrAmount').val(grade.employer_contr_amount);
                    $('#editEmployeeContrPercentage').val(grade.employee_contr_percentage);
                    $('#editEmployerContrPercentage').val(grade.employer_contr_percentage);
                    $('#editMinThreshold').val(grade.min_threshold);
                    $('#editMaxThreshold').val(grade.max_threshold);
                    $('#editIsAutomatic').val(grade.is_automatic);

                    // Handle contribution type fields visibility
                    const isAmount = grade.contribution === 'Amount';
                    $('#editGradeModal .amount-fields').toggle(isAmount);
                    $('#editGradeModal .percentage-fields').toggle(!isAmount);

                    // Set selected employees
                    $('#editEmployees').val(data.employees).trigger('change');

                    $('#editGradeModal').modal('show');
                }
            }
        });
    }

    function viewEmployees(gradeId) {
        $.ajax({
            url: 'includes/nec-grade.inc.get-employees.php',
            type: 'POST',
            data: { grade_id: gradeId },
            success: function (response) {
                const data = JSON.parse(response);
                if (data.success) {
                    const tbody = data.data.map(emp =>
                        `<tr>
                        <td>${emp.modified_employee_id}</td>
                        <td>${emp.firstname} ${emp.surname}</td>
                    </tr>`
                    ).join('');

                    $('#employeesTableBody').html(tbody);
                    $('#employeesModal').modal('show');
                }
            }
        });
    }

    function deleteGrade(gradeId) {
        if (confirm('Are you sure you want to delete this grade?')) {
            $.ajax({
                url: 'includes/nec-grade.inc.delete.php',
                type: 'POST',
                data: { grade_id: gradeId },
                success: function (response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        toastr.success(data.message);
                        location.reload();
                    } else {
                        toastr.error(data.message);
                    }
                }
            });
        }
    }
</script>

</body>

</html>