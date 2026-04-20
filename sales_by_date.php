<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Report | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('sidebar_template.php'); ?>
    <div class="main">
        <div class="top-bar"><strong>Sales Report by Date</strong></div>
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card p-4 shadow-sm">
                    <form method="post" action="report_process.php">
                        <div class="mb-3">
                            <label>Start Date</label>
                            <input type="date" name="start-date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>End Date</label>
                            <input type="date" name="end-date" class="form-control" required>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary w-100">Generate Report</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>