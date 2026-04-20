<?php
  session_start();
  require_once('includes/config.php');
  
  // 1. Siguroha nga naka-login ang user
  if (!isset($_SESSION['user_id'])) { 
      header("Location: login.php"); 
      exit(); 
  }

  // 2. Function para sa pagtawag sa count_by_id Procedure
  function get_total($con, $table) {
    $res = mysqli_query($con, "CALL count_by_id('$table')");
    $data = mysqli_fetch_assoc($res);
    mysqli_next_result($con);
    return $data['total'] ?? 0;
  }

  // 3. Kuhaon ang counts para sa Top 4 Cards
  $u_count = get_total($con, 'users');
  $c_count = get_total($con, 'categories');
  $p_count = get_total($con, 'products');

  // Para sa Sales Total: I-sum ang halin gikan sa sales table
  $res_s_total = mysqli_query($con, "SELECT SUM(price) AS total_sales FROM sales");
  $s_data = mysqli_fetch_assoc($res_s_total);
  $s_total = $s_data['total_sales'] ?? 0;
  mysqli_next_result($con);

  // 4. Kuhaon ang Data para sa Ubos nga Tables (Gamit ang Procedures)
  
  // Highest Selling Products
  $res_h = mysqli_query($con, "CALL get_highest_selling()");
  $highest_selling = mysqli_fetch_all($res_h, MYSQLI_ASSOC);
  mysqli_next_result($con);

  // Latest Sales
  $res_rs = mysqli_query($con, "CALL get_recent_sales()");
  $recent_sales = mysqli_fetch_all($res_rs, MYSQLI_ASSOC);
  mysqli_next_result($con);

  // Recently Added Products
  $res_rp = mysqli_query($con, "CALL get_recent_products()");
  $recent_products = mysqli_fetch_all($res_rp, MYSQLI_ASSOC);
  mysqli_next_result($con);
?>

<?php include_once('layouts/header.php'); ?>

<?php if(isset($_SESSION['welcome_msg'])): ?>
  <div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    Welcome to Inventory Management System
  </div>
  <?php unset($_SESSION['welcome_msg']); ?>
<?php endif; ?>

<div class="row">
  <div class="col-md-3">
    <div class="card-box">
      <div class="card-icon bg-purple"><i class="fa fa-user"></i></div>
      <div class="card-content">
          <h3><?php echo $u_count; ?></h3>
          <p>Users</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card-box">
      <div class="card-icon bg-orange"><i class="fa fa-th-large"></i></div>
      <div class="card-content">
          <h3><?php echo $c_count; ?></h3>
          <p>Categories</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card-box">
      <div class="card-icon bg-blue"><i class="fa fa-shopping-cart"></i></div>
      <div class="card-content">
          <h3><?php echo $p_count; ?></h3>
          <p>Products</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card-box">
      <div class="card-icon bg-green"><i class="fa fa-usd"></i></div>
      <div class="card-content">
          <h3>$<?php echo number_format($s_total, 2); ?></h3>
          <p>Sales</p>
      </div>
    </div>
  </div>
</div>

<div class="row" style="margin-top: 20px;">
  
  <div class="col-md-4">
    <div class="panel panel-default">
      <div class="panel-heading">
          <strong><i class="fa fa-th"></i> HIGHEST SELLING PRODUCTS</strong>
      </div>
      <table class="table table-striped table-bordered table-condensed">
        <thead>
          <tr>
            <th>Title</th>
            <th class="text-center">Total Sold</th>
            <th class="text-center">Total Qty</th>
          </tr>
        </thead>
        <tbody>
          <?php if($highest_selling): ?>
            <?php foreach($highest_selling as $hs): ?>
              <tr>
                <td><?php echo $hs['name']; ?></td>
                <td class="text-center"><?php echo $hs['totalSold']; ?></td>
                <td class="text-center"><?php echo $hs['quantity']; ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="3" class="text-center">No sales records yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-md-4">
    <div class="panel panel-default">
      <div class="panel-heading">
          <strong><i class="fa fa-th"></i> LATEST SALES</strong>
      </div>
      <table class="table table-striped table-bordered table-condensed">
        <thead>
          <tr>
            <th class="text-center" style="width: 50px;">#</th>
            <th>Product Name</th>
            <th>Date</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php if($recent_sales): ?>
            <?php foreach($recent_sales as $index => $rs): ?>
              <tr>
                <td class="text-center"><?php echo $index + 1; ?></td>
                <td><?php echo $rs['name']; ?></td>
                <td><?php echo date('Y-m-d', strtotime($rs['date'])); ?></td>
                <td>$<?php echo number_format($rs['price'] ?? 0, 2); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center">No recent sales.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-md-4">
    <div class="panel panel-default">
      <div class="panel-heading">
          <strong><i class="fa fa-th"></i> RECENTLY ADDED PRODUCTS</strong>
      </div>
      <div class="list-group">
        <?php if($recent_products): ?>
          <?php foreach($recent_products as $rp): ?>
            <a href="edit_product.php?id=<?php echo $rp['id']; ?>" class="list-group-item clearfix">
                <h4 class="list-group-item-heading">
                   <?php echo $rp['name']; ?>
                   <span class="label label-warning pull-right">
                     $<?php echo number_format($rp['sale_price'], 2); ?>
                   </span>
                </h4>
                <p class="list-group-item-text">
                  <span class="text-muted">Category: <?php echo $rp['categorie'] ?? 'General'; ?></span>
                </p>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="list-group-item">No products recently added.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div>

<?php include_once('layouts/footer.php'); ?>