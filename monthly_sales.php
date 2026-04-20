<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Kuhaon nato ang sales para sa karong bulana
$current_month = date('m');
$current_year = date('Y');

$sql  = "SELECT s.id, p.name, SUM(s.qty) as total_qty, SUM(s.price) as total_price, DATE(s.date) as sale_date ";
$sql .= "FROM sales s ";
$sql .= "LEFT JOIN products p ON s.product_id = p.id ";
$sql .= "WHERE MONTH(s.date) = '$current_month' AND YEAR(s.date) = '$current_year' ";
$sql .= "GROUP BY DATE(s.date), p.id ";
$sql .= "ORDER BY s.date DESC";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Monthly Sales | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .table-natural thead { background-color: #f8f9fa; color: #333; border-top: 3px solid #3c8dbc; }
        .btn-back { background: #6c757d; color: white; margin-bottom: 15px; border-radius: 2px; }
    </style>
</head>
<body>
    <?php include('sidebar_template.php'); ?>
    <div class="main">
        <div class="top-bar d-flex justify-content-between">
            <strong>Monthly Sales</strong>
            <span>Month: <?php echo date('F Y'); ?></span>
        </div>

        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-back btn-sm">← Back to Dashboard</a>
        </div>

        <div class="card p-3 shadow-sm">
            <table class="table table-bordered table-striped table-natural">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product Name</th>
                        <th class="text-center">Total Quantity</th>
                        <th class="text-center">Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = 0;
                    if(mysqli_num_rows($result) > 0): 
                        while($row = mysqli_fetch_assoc($result)): 
                        $grand_total += $row['total_price'];
                    ?>
                    <tr>
                        <td><?php echo $row['sale_date']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td class="text-center"><?php echo $row['total_qty']; ?></td>
                        <td class="text-center">$<?php echo number_format($row['total_price'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <tr class="table-info" style="font-weight: bold;">
                        <td colspan="3" class="text-end">MONTHLY GRAND TOTAL:</td>
                        <td class="text-center">$<?php echo number_format($grand_total, 2); ?></td>
                    </tr>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No sales recorded for this month.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>