<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inventory Management System</title>
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
  <style>
    body { background-color: #f1f2f7; font-family: 'Open Sans', sans-serif; margin: 0; }
    
    /* SIDEBAR */
    .sidebar { background-color: #202124; width: 250px; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000; overflow-y: auto; }
    .sidebar-header { background-color: #c0392b; padding: 15px; color: #fff; text-align: center; font-weight: bold; font-size: 18px; text-transform: uppercase; }
    
    .sidebar ul { list-style: none; padding: 0; margin: 0; }
    .sidebar ul li a { color: #b8c7ce; padding: 14px 20px; display: block; text-decoration: none; border-bottom: 1px solid #2c2c2c; font-size: 14px; transition: 0.3s; cursor: pointer; }
    .sidebar ul li a:hover { background-color: #333; color: #fff; }
    .sidebar ul li a i { margin-right: 15px; width: 20px; text-align: center; }

    /* DROPDOWN LOGIC */
    .submenu { display: none; background-color: #1a1a1a; list-style: none; padding: 0; }
    .submenu li a { padding-left: 55px !important; border-bottom: none !important; font-size: 13px !important; background-color: #2c2c2c; }
    .caret-icon { float: right; margin-top: 5px; transition: transform 0.3s; }
    .rotate { transform: rotate(180deg); }

    /* MAIN CONTENT */
    .main-content { margin-left: 250px; padding: 0; transition: all 0.3s; }
    .top-navbar { background: #fff; padding: 10px 20px; border-bottom: 1px solid #ddd; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; height: 55px; }
    .content-body { padding: 0 20px; }

    /* CARD BOXES */
    .card-box { display: flex; margin-bottom: 20px; background: #fff; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
    .card-icon { width: 80px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 35px; }
    .card-content { padding: 15px; flex: 1; text-align: center; }
    .card-content h3 { margin: 0; font-size: 28px; font-weight: bold; color: #444; }
    .card-content p { margin: 0; color: #888; text-transform: uppercase; font-size: 11px; }

    .bg-purple { background: #9b59b6; } 
    .bg-orange { background: #ed7d31; } 
    .bg-blue   { background: #4472c4; } 
    .bg-green  { background: #70ad47; }
  </style>
</head>
<body>

  <div class="sidebar">
    <div class="sidebar-header">Inventory System</div>
    <ul>
      <li><a href="dashboard.php"><i class="fa fa-tachometer"></i> Dashboard</a></li>
      
      <li>
        <a class="submenu-toggle"><i class="fa fa-user"></i> User Management <i class="fa fa-angle-down caret-icon"></i></a>
        <ul class="submenu">
          <li><a href="manage_groups.php">Manage Groups</a></li>
          <li><a href="manage_users.php">Manage Users</a></li>
        </ul>
      </li>

      <li><a href="categories.php"><i class="fa fa-list-ul"></i> Categories</a></li>

      <li>
        <a class="submenu-toggle"><i class="fa fa-th-large"></i> Products <i class="fa fa-angle-down caret-icon"></i></a>
        <ul class="submenu">
          <li><a href="manage_products.php">Manage Products</a></li>
          <li><a href="add_product.php">Add Product</a></li>
        </ul>
      </li>

      <li>
        <a class="submenu-toggle"><i class="fa fa-shopping-cart"></i> Sales <i class="fa fa-angle-down caret-icon"></i></a>
        <ul class="submenu">
          <li><a href="manage_sales.php">Manage Sales</a></li>
          <li><a href="add_sale.php">Add Sale</a></li>
        </ul>
      </li>

      <li><a href="sales_report.php"><i class="fa fa-file-text"></i> Sales Report</a></li>
    </ul>
  </div>

  <div class="main-content">
    <div class="top-navbar">
      <div class="date-time text-muted"><strong><?php echo date("F j, Y, g:i a"); ?></strong></div>
      <div class="user-profile">
        <i class="fa fa-user-circle"></i> Harry Denn <i class="fa fa-caret-down"></i>
      </div>
    </div>
    <div class="content-body">