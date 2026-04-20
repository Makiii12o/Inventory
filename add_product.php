<?php
  $page_title = 'Add New Product';
  session_start();
  require_once('includes/config.php');

  // 1. Pagkuha sa Categories ug Photos gamit ang Procedure
  $all_categories = mysqli_query($con, "CALL get_all_categories()");
  mysqli_next_result($con); // Importante kini aron makadagan ang sunod nga query human sa procedure

  $all_photo = mysqli_query($con, "CALL get_all_media()");
  mysqli_next_result($con);

  $msg = "";

  if(isset($_POST['add_product'])){
    // Basic Validation
    if(empty($_POST['product-title']) || empty($_POST['product-categorie'])){
        $msg = "<div class='alert alert-danger'>Please fill in the required fields.</div>";
    } else {
        // Inputs
        $p_name  = mysqli_real_escape_string($con, $_POST['product-title']);
        $p_cat   = (int)$_POST['product-categorie'];
        $p_qty   = (int)$_POST['product-quantity'];
        $p_buy   = $_POST['buying-price'];
        $p_sale  = $_POST['saleing-price'];
        $media_id = empty($_POST['product-photo']) ? 0 : (int)$_POST['product-photo'];
        $date    = date('Y-m-d H:i:s');

        // 2. Pag-SAVE gamit ang Stored Procedure
        $sql = "CALL add_product('{$p_name}', {$p_qty}, {$p_buy}, {$p_sale}, {$p_cat}, {$media_id}, '{$date}')";

        if(mysqli_query($con, $sql)){
            $_SESSION['success_msg'] = "Product added successfully!";
            header("Location: add_product.php");
            exit();
        } else {
            $msg = "<div class='alert alert-danger'>Error: Failed to save product.</div>";
        }
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css"/>
    <style>
        body { padding-top: 50px; background: #f9f9f9; }
        .panel { border-radius: 0; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .panel-heading { background: #fff !important; font-weight: bold; font-size: 16px; border-bottom: 2px solid #f4f4f4; }
    </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <?php 
                if(!empty($msg)) echo $msg; 
                if(isset($_SESSION['success_msg'])){
                    echo "<div class='alert alert-success'>".$_SESSION['success_msg']."</div>";
                    unset($_SESSION['success_msg']);
                }
            ?>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <span class="glyphicon glyphicon-th"></span> Add New Product
                </div>
                <div class="panel-body">
                    <form method="post">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-th-large"></i></span>
                                <input type="text" class="form-control" name="product-title" placeholder="Product Title" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control" name="product-categorie" required>
                                        <option value="">Select Category</option>
                                        <?php while($cat = mysqli_fetch_assoc($all_categories)): ?>
                                          <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control" name="product-photo">
                                        <option value="0">No Photo</option>
                                        <?php while($photo = mysqli_fetch_assoc($all_photo)): ?>
                                          <option value="<?php echo $photo['id']; ?>"><?php echo $photo['file_name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-shopping-cart"></i></span>
                                        <input type="number" class="form-control" name="product-quantity" placeholder="Qty" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-addon">$</span>
                                        <input type="number" step="0.01" class="form-control" name="buying-price" placeholder="Buying" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-addon">$</span>
                                        <input type="number" step="0.01" class="form-control" name="saleing-price" placeholder="Selling" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="add_product" class="btn btn-danger btn-block">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>