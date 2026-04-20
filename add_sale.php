<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$msg = "";

if (isset($_POST['add_sale'])) {
    $p_id    = mysqli_real_escape_string($con, $_POST['s_id']);
    $s_qty   = (int)$_POST['quantity'];
    $s_date  = date("Y-m-d H:i:s");

    // 1. Check kung ang quantity order dili sobra sa stock
    $product_query = mysqli_query($con, "SELECT quantity, sale_price FROM products WHERE id = '$p_id' LIMIT 1");
    $product = mysqli_fetch_assoc($product_query);

    if ($product && $product['quantity'] >= $s_qty) {
        $total_price = $s_qty * $product['sale_price'];
        
        // 2. Insert sa Sales Table
        $sql = "INSERT INTO sales (product_id, qty, price, date) VALUES ('$p_id', '$s_qty', '$total_price', '$s_date')";
        
        if (mysqli_query($con, $sql)) {
            // 3. I-update ang Products Table (Minus Stock)
            mysqli_query($con, "UPDATE products SET quantity = quantity - $s_qty WHERE id = '$p_id'");
            $msg = "<div class='alert alert-success'>Sale added successfully!</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error adding sale.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>Not enough stock or product not found!</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Sale | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('sidebar_template.php'); ?>
    
    <div class="main">
        <div class="top-bar"><strong>Add New Sale</strong></div>
        
        <div class="row mt-4 justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 shadow-sm">
                    <?php echo $msg; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Select Product</label>
                            <select name="s_id" class="form-control" required>
                                <option value="">-- Choose Product --</option>
                                <?php
                                $products = mysqli_query($con, "SELECT id, name, quantity, sale_price FROM products WHERE quantity > 0");
                                while($p = mysqli_fetch_assoc($products)):
                                ?>
                                <option value="<?php echo $p['id']; ?>">
                                    <?php echo $p['name']; ?> (Stock: <?php echo $p['quantity']; ?>) - $<?php echo $p['sale_price']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" min="1" placeholder="How many to sell?" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="manage_sales.php" class="btn btn-secondary">Back</a>
                            <button type="submit" name="add_sale" class="btn btn-primary">Submit Sale</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>