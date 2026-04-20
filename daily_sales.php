<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Kuhaon nato ang sales para sa karong adlawa
$today = date('Y-m-d');
$sql  = "SELECT s.id, s.qty, s.price, s.date, p.name ";
$sql .= "FROM sales s ";
$sql .= "LEFT JOIN products p ON s.product_id = p.id ";
$sql .= "WHERE DATE(s.date) = '$today' ";
$sql .= "ORDER BY s.date DESC";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daily Sales | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .table-natural thead { background-color: #f8f9fa; color: #333; border-top: 3px solid #d2d6de; }
        .btn-back { background: #6c757d; color: white; margin-bottom: 15px; border-radius: 2px; }
        .btn-back:hover { background: #5a6268; color: white; }
    </style>
</head>
<body>
    <?php include('sidebar_template.php'); ?>
    <div class="main">
        <div class="top-bar d-flex justify-content-between">
            <strong>Daily Sales</strong>
            <span>Date: <?php echo date('F j, Y'); ?></span>
        </div>
        
        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-back btn-sm">← Back to Dashboard</a>
        </div>

        <div class="card p-3 shadow-sm">
            <table class="table table-bordered table-hover table-natural">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">#</th>
                        <th>Product Name</th>
                        <th class="text-center">Quantity Sold</th>
                        <th class="text-center">Total Sale</th>
                        <th class="text-center">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="text-center"><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td class="text-center"><?php echo $row['qty']; ?></td>
                            <td class="text-center">$<?php echo number_format($row['price'], 2); ?></td>
                            <td class="text-center"><?php echo date('h:i A', strtotime($row['date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No sales recorded for today.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>