<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Gamiton ang procedure: join_product_table
$res_products = mysqli_query($con, "CALL join_product_table()");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('sidebar_template.php'); ?>
    <div class="main">
        <div class="top-bar d-flex justify-content-between">
            <strong>Manage Products</strong>
            <a href="add_product.php" class="btn btn-danger btn-sm">Add New</a>
        </div>

        <div class="card p-3 mt-4 shadow-sm">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Product Title</th>
                        <th>Category</th>
                        <th>In-Stock</th>
                        <th>Buying Price</th>
                        <th>Selling Price</th>
                        <th>Product Added</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($res_products)): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><img src="uploads/products/<?php echo $p['media_id']; ?>" width="50"></td>
                        <td><?php echo $p['name']; ?></td>
                        <td><?php echo $p['categorie']; ?></td>
                        <td><?php echo $p['quantity']; ?></td>
                        <td><?php echo $p['buy_price']; ?></td>
                        <td><?php echo $p['sale_price']; ?></td>
                        <td><?php echo $p['date']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>