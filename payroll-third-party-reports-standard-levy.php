<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
// : fetch distinct quarters
if (count($payrolls) > 0) {
    $payroll_id = $payrolls[count($payrolls) - 1]['payroll_id'];
    $sql = "SELECT DISTINCT QUARTER(period_start) AS quarter, YEAR(period_start) AS year FROM payroll_accounting_periods WHERE payroll_id = $payroll_id ORDER BY year, quarter";
    $result = $link->query($sql);
    $quarterOptions = "";
    // : 
    while ($row = $result->fetch_assoc()) {
        $quarter = $row['quarter'];
        $year = $row['year'];
        $start_month = ($quarter - 1) * 3 + 1; // : calculate the start month of the quarter
        $start_date = date('Y-m-d', strtotime("$year-$start_month-01"));
        $end_date = date('Y-m-t', strtotime("$start_date + 2 months"));
        // : quarter option text
        $quarter_text = date('F', strtotime($start_date)) . " - " . date('F', strtotime($end_date));
        // : quarter option value
        $option_value = $start_date . "_" . $end_date;
        $quarterOptions .= "<option value=\"$option_value\">$quarter_text</option>";
    }
}
?>

<head>
    <title>Standard Levy | Third Party Reports | Lorimak - HR & Payroll</title>
    <?php include 'layouts/head.php'; ?>
    <?php include 'layouts/head-style.php'; ?>
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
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
                        <h4 class="mb-sm-0 font-size-18">Standard Levy</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                <li class="breadcrumb-item">Third Party Reports</li>
                                <li class="breadcrumb-item active">Standard Levy</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form id="sLForm">
                                    <div class="row g-3">
                                        <div class="col-xxl-4 col-lg-6">
                                            <select class="form-select" name="payroll_id" id="payroll_id" aria-label="Payroll" required>
                                                <?php foreach ($payrolls as $roll) : ?>
                                                    <option value="<?= base64_encode($roll['payroll_id']); ?>"><?= $roll['payroll_name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xxl-2 col-lg-6">
                                            <select class="form-select" name="currency" id="currency" aria-label="Currency" required>
                                                <option value="">Choose Currency</option>
                                                <option value="ZWL">ZWG</option>
                                                <option value="USD">USD</option>
                                            </select>
                                        </div>
                                        <div class="col-xxl-4 col-lg-8">
                                            <select class="form-select" name="period" id="Period" aria-label="Period" required>
                                                <option value="">Select Quarter</option>
                                                <?= $quarterOptions; ?>
                                            </select>
                                        </div>
                                        <div class="col-xxl-2 col-lg-4">
                                            <button type="submit" class="btn btn-primary w-100">Download SL File</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- end col -->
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
    // : switch quarters
    document.getElementById("payroll_id").addEventListener("change", function() {
        const payrollId = this.value;
        fetch("includes/payroll.fetch.quarters.php?payroll_id=" + payrollId)
            .then(response => {
                if (!response.ok) {
                    toastr.error('An error occurred, server busy, try again', 'NetworkError');
                }
                return response.text();
            })
            .then(quarterOptions => {
                document.getElementById("Period").innerHTML = quarterOptions;
            })
            .catch(error => {
                toastr.error('There was a problem with the fetch operation', 'Operation Error');
            });
    });
    // : look up for standard levy
    document.getElementById('sLForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('includes/payroll.inc.sl.lookup.php', {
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
                    const {
                        payroll_id,
                        period_start,
                        period_end,
                        currency
                    } = message;
                    // : open
                    window.open('<?= BASE_URL; ?>' + '/payroll-third-party-reports-standard-levy-view.php?payroll-id=' + payroll_id + '&period-start=' + period_start + '&period-end=' + period_end + '&currency=' + currency, '_blank');
                } else {
                    toastr.error(message, 'Error');
                }
            })
            .catch(error => {
                toastr.error('An error occurred, server busy, try again', 'NetworkError');
            });
    });
</script>

</body>

</html>