<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// 1. Tawgon ang bag-ong procedure (find_all_sales)
$sql = "CALL find_all_sales()";
$result = mysqli_query($con, $sql);

if(!$result){
    die("Procedure Error: " . mysqli_error($con));
}

// Kuhaon ang data sa array
$sales = mysqli_fetch_all($result, MYSQLI_ASSOC);

// 2. Clear buffer para sa sunod nga queries
mysqli_next_result($con); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('sidebar_template.php'); ?>
    <div class="main p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">All Sales Records</h3>
            <a href="add_sale.php" class="btn btn-primary btn-sm shadow-sm">+ Add New Sale</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 80px;">#</th>
                            <th>Product Name</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Total Price</th>
                            <th class="text-center">Date Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($sales) > 0): ?>
                            <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td class="text-center"><?php echo (int)$sale['id']; ?></td>
                                <td class="fw-semibold"><?php echo $sale['product_name']; ?></td>
                                <td class="text-center"><?php echo (int)$sale['qty']; ?></td>
                                <td class="text-center text-success fw-bold">
                                    ₱<?php echo number_format($sale['price'], 2); ?>
                                </td>
                                <td class="text-center text-muted">
                                    <?php echo date("M d, Y", strtotime($sale['date'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center p-5 text-muted">
                                    No sales records found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>