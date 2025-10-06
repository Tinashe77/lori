<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
if (isset($_GET['notice-download'])) {

    $sql = "SELECT * FROM notices WHERE notice_id = {$_GET['notice-download']};";
    $result = mysqli_query($link, $sql);
    $file = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    // downlaod
    $filepath = 'assets/uploads/notices/' . $file['file_name'];
    if (file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($filepath));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        ob_clean();
        flush();
        readfile($filepath);
        exit();
    }
}

?>

<head>
    <title>Dashboard | Lorimak - HR & Payroll</title>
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
                        <h4 class="mb-sm-0 font-size-18">Dashboard</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4">
                        <div class="card overflow-hidden">
                            <div class="bg-primary-subtle">
                                <div class="row">
                                    <div class="col-7">
                                        <div class="text-primary p-3">
                                            <h5 class="text-primary">Lorimak Dashboard</h5>
                                            <p>HR & Payroll</p>
                                        </div>
                                    </div>
                                    <div class="col-5 align-self-end">
                                        <img src="assets/images/profile-img.png" alt="" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="avatar-md profile-user-wid mb-4">
                                            <img src="assets/images/users/<?php echo empty($my_info['avatar']) ? 'user-dummy-img.jpg' : $my_info['avatar']; ?>" alt="" class="img-thumbnail rounded-circle">
                                        </div>
                                        <h5 class="font-size-15 text-truncate"><?php echo ucwords($my_info['firstname'] . ' ' . $my_info['surname']) ?></h5>
                                        <p class="text-muted mb-0 text-truncate"><?php echo ucwords($my_info['position_name']) ?></p>
                                    </div>

                                    <div class="col-sm-6 justify-content-end align-content-end">
                                        <div class="p-4">
                                           <a href="my-profile.php" class="btn btn-primary waves-effect waves-light btn-sm">View Profile <i class="mdi mdi-arrow-right ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Tasks</h4>
                                <div class="mt-4">
                                    <div data-simplebar="init" style="max-height: 250px;" class="simplebar-scrollable-y">
                                        <div class="simplebar-wrapper" style="margin: 0px;">
                                            <div class="simplebar-height-auto-observer-wrapper">
                                                <div class="simplebar-height-auto-observer"></div>
                                            </div>
                                            <div class="simplebar-mask">
                                                <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                                                    <div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: auto; overflow: hidden scroll;">
                                                        <div class="simplebar-content" style="padding: 0px;">

                                                            <div class="table-responsive">
                                                                <table class="table table-nowrap align-middle table-hover mb-0">
                                                                    <tbody>
                                                                        <?php foreach ($emp_tasks as $task) : ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <div class="form-check">
                                                                                        <input class="form-check-input task-checkbox" type="checkbox" data-taskid="<?= $task['task_id']; ?>" <?= ($task['is_completed'] == '1') ? 'checked' : ''; ?>>
                                                                                        <label class="form-check-label" for="tasklistCheck07"></label>
                                                                                    </div>
                                                                                </td>
                                                                                <td class="task-target <?= ($task['is_completed'] == '1') ? 'text-decoration-line-through' : ''; ?>">
                                                                                    <p class="text-truncate text-muted font-size-14 mb-1"><a href="javascript: void(0);" class="text-dark"><?= $task['task_name']; ?></a></p>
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
                                            <div class="simplebar-placeholder" style="width: 337px; height: 456px;"></div>
                                        </div>
                                        <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
                                            <div class="simplebar-scrollbar" style="width: 0px; display: none;"></div>
                                        </div>
                                        <div class="simplebar-track simplebar-vertical" style="visibility: visible;">
                                            <div class="simplebar-scrollbar" style="height: 137px; transform: translate3d(0px, 0px, 0px); display: block;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer bg-transparent border-top">
                                <div class="input-group">
                                    <input placeholder="Add new task" class="form-control" id="taskInput" aria-describedby="taskInput" aria-label="taskInput" type="text">
                                    <button class="btn btn-primary" type="button" id="taskInputBtn"><i class='bx bx-plus-circle font-size-16 align-middle'></i></button>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Employees</p>
                                                <h4 class="mb-0"><?= (CENTER_NAME == 'DEFAULT') ? getEmpDefaultCount($link) : getEmpCenterCount($link, $_SESSION['center_id']); ?></h4>
                                            </div>

                                            <div class="flex-shrink-0 align-self-center ">
                                                <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-group font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Projects</p>
                                                <h4 class="mb-0">0</h4>
                                            </div>

                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-briefcase-alt font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Departments</p>
                                                <h4 class="mb-0"><?= (CENTER_NAME == 'DEFAULT') ?  getDataCount($link, 'departments') : getDeptCenterCount($link, $_SESSION['center_id']); ?></h4>
                                            </div>

                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-buildings font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Notices</p>
                                                <h4 class="mb-0"><?= getDataCount($link, 'notices'); ?></h4>
                                            </div>

                                            <div class="flex-shrink-0 align-self-center ">
                                                <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-chalkboard font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Leave Applications</p>
                                                <h4 class="mb-0">0</h4>
                                            </div>

                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class="bx bx-rocket font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Discharged Employees</p>
                                                <h4 class="mb-0"><?= getExEmployeesCount($link); ?></h4>
                                            </div>

                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                    <span class="avatar-title rounded-circle bg-primary">
                                                        <i class='bx bx-user-minus font-size-24'></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="card">
                            <div class="card-body">
                                <div class="d-sm-flex flex-wrap">
                                    <h4 class="card-title mb-4">Notice Board</h4>
                                </div>
                                <?php if (empty($emp_notices)) : ?>
                                    <div class="text-center">Nothing to see here</div>
                                <?php else : ?>
                                    <div class="table-responsive">
                                        <table class="table project-list-table align-middle table-nowrap dt-responsive nowrap w-100 table-borderless" id="projectList-table">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th scope="col">Title</th>
                                                    <th scope="col">File</th>
                                                    <th scope="col">Date Published</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($emp_notices as $notice) : ?>
                                                    <tr>
                                                        <td><?= $notice['notice_title']; ?></td>
                                                        <td><a href="<?= $_SERVER['PHP_SELF'] . '?notice-download=' . $notice['notice_id']; ?>"><?= truncate_text($notice['file_name'], 50); ?></a>&nbsp;<span class="badge badge-soft-success"><?= formatSizeUnits($notice['file_size']); ?></span></td>
                                                        <td><?= date('d, M Y H:i:a', strtotime($notice['datecreated'])); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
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

<?php include 'layouts/vendor-scripts.php'; ?>
<!-- App js -->
<script src="assets/js/app.js"></script>
<script>
    // :  post the task
    document.getElementById('taskInputBtn').onclick = () => {
        const taskInput = document.getElementById('taskInput');
        if (!taskInput.value) {
            toastr.error('Please enter a task', 'Error');
        } else {
            //  post the task to an endpoint if successful so success toast
            fetch('includes/tasks.inc.add.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        task_name: taskInput.value
                    })
                })
                .then(response => response.json()) // Parse the response body as JSON
                .then(data => {
                    const {
                        success,
                        message
                    } = data;
                    if (success == true) {
                        toastr.success(message, 'Success');
                        taskInput.value = '';
                        refreshData();
                    } else {
                        toastr.error(message, 'Error');
                    }
                })
                .catch(error => {
                    // Handle any errors that occurred during the fetch
                    toastr.error('An error occurred connecting to network', 'Error');
                });
        }
    }

    function toggleTaskCheck(taskId, isCompleted) {
        fetch('includes/tasks.inc.update.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    task_id: taskId,
                    is_completed: isCompleted
                })
            })
            .then(response => response.json())
            .then(data => {
                // Update the task text based on the response from the server
                const {
                    success,
                    message
                } = data;
                const taskElement = document.querySelector(`[data-taskid="${taskId}"]`).closest('tr').querySelector('.task-target');
                if (success == true) {
                    if (isCompleted == 1) {
                        taskElement.style.textDecoration = 'line-through';
                    } else {
                        taskElement.classList.remove('text-decoration-line-through');
                    }
                    toastr.success(message, 'Success');
                    refreshData();
                } else {
                    toastr.error(message, 'Error');
                }

            })
            .catch(error => {
                toastr.error('Error updating the task', 'Error');
            });
    }
    // Add event listener to checkboxes
    const checkboxes = document.querySelectorAll('.task-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const taskId = this.getAttribute('data-taskid');
            const isCompleted = this.checked ? 1 : 0;
            toggleTaskCheck(taskId, isCompleted);
        });
    });
</script>
</body>

</html>