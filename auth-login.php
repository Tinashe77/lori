<?php
// Initialize the session
session_start();
require_once 'includes/simple-csrf.inc.php';

// Check if the user is already logged in, if yes then redirect him to index page
if (isset($_SESSION["lori-loggedin"]) && $_SESSION["lori-loggedin"] === true && isset($_SESSION['lori-role'])) {
    $redirect_to = isset($_GET["redirect_to"]) ? $_GET['redirect_to'] : 'index.php';
    header("Location: " . $redirect_to);
    exit();
}
?>
<?php include 'layouts/head-main.php'; ?>
<?php require_once 'includes/center.inc.list.php'; ?>

<head>
    <title>Login | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
</head>

<body class="auth-body-bg">
    <div>
        <div class="container-fluid p-0">
            <div class="row g-0">

                <div class="col-xl-8">
                    <div class="auth-full-bg pt-lg-5 p-4">
                        <div class="w-100">
                        </div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-xl-4">
                    <div class="auth-full-page-content p-md-5 p-4">
                        <div class="w-100">

                            <div class="d-flex flex-column h-100">
                                <div class="mb-4 mb-md-5">
                                    <a href="index.php" class="d-block card-logo">
                                        <img src="assets/images/lorimark_recruitement_logo.png" alt="" height="125" class="card-logo-light">
                                    </a>
                                </div>
                                <div class="my-auto">

                                    <div>
                                        <h5 class="text-primary">Lorimak - HR & Payroll</h5>
                                        <p class="text-muted">Please sign in to continue.</p>
                                    </div>

                                    <div class="mt-4">
                                        <form id="login-form">
                                            <?php echo getCSRFTokenInput(); ?>

                                            <div class="mb-3">
                                                <label for="cost_center" class="form-label">Cost Center</label>
                                                <select name="center_id" id="center_id" class="form-select" required>
                                                    <option value="<?= base64_encode(0); ?>">Default</option>
                                                    <?php foreach ($costcenters as $center) : ?>
                                                        <option value="<?= base64_encode($center['center_id']); ?>"><?= $center['center_name']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email Address</label>
                                                <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
                                            </div>

                                            <div class="mb-3">
                                                <div class="float-end">
                                                    <a href="#" class="text-muted">Forgot password?</a>
                                                </div>
                                                <label class="form-label">Password</label>
                                                <div class="input-group auth-pass-inputgroup">
                                                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" aria-label="Password" aria-describedby="password-addon" required>
                                                    <button class="btn btn-light " type="button" id="password-addon"><i class="mdi mdi-eye-outline"></i></button>
                                                </div>
                                            </div>
                                            <div class="mt-3 d-grid" id="submitArea">
                                                <button class="btn btn-primary waves-effect waves-light" type="submit">Log In</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="mt-4 mt-md-5 text-center">
                                    <script>
                                        document.write('&copy; Copyright ' + new Date().getFullYear())
                                    </script> Lorimak Holdings. All rights reserved.
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container-fluid -->
    </div>

    <?php include 'layouts/vendor-scripts.php'; ?>
    <!-- App js -->
    <script src="assets/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listener to the form submission
            const submitBtn = `<button class="btn btn-primary waves-effect waves-light" type="submit">Log In</button>`;
            document.getElementById('login-form').addEventListener('submit', function(event) {
                event.preventDefault(); // Prevent the default form submission
                let submitArea = document.getElementById('submitArea');
                submitArea.innerHTML = waitLoader;
                // Retrieve center_id, username and password values
                const center_id = document.getElementById('center_id').value;
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                const csrf_token = document.querySelector('input[name="csrf_token"]').value;

                // Define the data to be sent in the request body
                const userData = {
                    center_id,
                    email,
                    password,
                    csrf_token
                };
                const urlParams = new URLSearchParams(window.location.search);
                const redirect_to = urlParams.get('redirect_to') || 'index.php'
                // Create the Fetch API request
                fetch('includes/auth.inc.access.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(userData)
                    })
                    .then(response => response.json()) // Parse the response body as JSON
                    .then(data => {
                        const {
                            success,
                            message
                        } = data;
                        if (success == true) {
                            window.location.href = redirect_to;
                        } else {
                            toastr.error(message, 'Authentication Failed');
                            submitArea.innerHTML = submitBtn;
                        }
                    })
                    .catch(error => {
                        // Handle any errors that occurred during the fetch
                        toastr.error('An error occurred connecting to network', 'Authentication Failed');
                        submitArea.innerHTML = submitBtn;
                    });
            });
        });
    </script>

</body>

</html>