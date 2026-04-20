<div class="sidebar">
    <div class="sidebar-header" style="background: #c0392b; color: white; text-align: center; padding: 15px;">
        <h2 style="margin:0; font-size: 20px; font-weight: bold;">INVENTORY SYSTEM</h2>
    </div>
    
    <div class="sidebar-menu">
        <a href="dashboard.php" class="nav-link"><i class="fa fa-tachometer-alt"></i> Dashboard</a>
        
        <div class="nav-item">
            <button class="dropdown-btn">
                <i class="fa fa-user"></i> User Management 
                <i class="fa fa-chevron-down arrow"></i>
            </button>
            <ul class="sub-menu">
                <li><a href="manage_groups.php">Manage Groups</a></li>
                <li><a href="manage_users.php">Manage Users</a></li>
            </ul>
        </div>

        <a href="categories.php" class="nav-link"><i class="fa fa-list"></i> Categories</a>

        <div class="nav-item">
            <button class="dropdown-btn">
                <i class="fa fa-th-large"></i> Products
                <i class="fa fa-chevron-down arrow"></i>
            </button>
            <ul class="sub-menu">
                <li><a href="manage_products.php">Manage Products</a></li>
                <li><a href="add_product.php">Add Product</a></li>
            </ul>
        </div>

        <div class="nav-item">
            <button class="dropdown-btn">
                <i class="fa fa-shopping-cart"></i> Sales
                <i class="fa fa-chevron-down arrow"></i>
            </button>
            <ul class="sub-menu">
                <li><a href="manage_sales.php">Manage Sales</a></li>
                <li><a href="add_sale.php">Add Sale</a></li>
            </ul>
        </div>
        
        <div class="nav-item">
            <button class="dropdown-btn">
                <i class="fa fa-file-invoice"></i> Sales Report
                <i class="fa fa-chevron-down arrow"></i>
            </button>
            <ul class="sub-menu">
                <li><a href="sales_by_date.php"><i class="fa fa-calendar-alt me-2"></i> Sales by dates</a></li>
                <li><a href="monthly_sales.php"><i class="fa fa-calendar-check me-2"></i> Monthly sales</a></li>
                <li><a href="daily_sales.php"><i class="fa fa-calendar-day me-2"></i> Daily sales</a></li>
            </ul>
        </div>
        
        <a href="logout.php" class="nav-link logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<style>
    /* Sidebar Styles */
    .sidebar { width: 250px; background: #1a1a1a; height: 100vh; position: fixed; color: #fff; overflow-y: auto; }
    .nav-link, .dropdown-btn {
        display: block; width: 100%; padding: 12px 20px;
        color: #bdc3c7; text-decoration: none; background: none;
        border: none; text-align: left; font-size: 16px; cursor: pointer;
        transition: 0.3s; outline: none;
    }
    .nav-link:hover, .dropdown-btn:hover { background: #333; color: white; }
    .nav-item { border-bottom: 1px solid #2c3e50; }
    
    /* Sub-menu Styles */
    .sub-menu { display: none; background: #262626; list-style: none; padding: 0; margin: 0; }
    .sub-menu li a {
        display: block; padding: 10px 40px; color: #bdc3c7;
        text-decoration: none; font-size: 14px;
    }
    .sub-menu li a:hover { color: white; background: #444; }
    
    .arrow { float: right; font-size: 12px; margin-top: 5px; transition: 0.3s; }
    .active .arrow { transform: rotate(180deg); }
    /* Gi-remove ang .active + .sub-menu CSS kay ang JS na ang mo-handle sa display: block/none */
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var dropdowns = document.getElementsByClassName("dropdown-btn");
        
        for (var i = 0; i < dropdowns.length; i++) {
            dropdowns[i].addEventListener("click", function() {
                // I-toggle ang active class sa button para sa arrow rotation
                this.classList.toggle("active");
                
                // Kuhaon ang sub-menu
                var panel = this.nextElementSibling;
                
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                } else {
                    panel.style.display = "block";
                }
            });
        }

        // AUTO-OPEN: Para mahibalo ang sidebar kung unsa nga page ang gi-open
        var currentUrl = window.location.href;
        var links = document.querySelectorAll('.sidebar a');
        links.forEach(function(link) {
            var href = link.getAttribute('href');
            if (href && currentUrl.includes(href)) {
                link.style.color = "white";
                link.style.fontWeight = "bold";
                
                // Kung ang link naa sa sulod sa sub-menu, i-open ang parent dropdown
                var parentMenu = link.closest('.sub-menu');
                if (parentMenu) {
                    parentMenu.style.display = "block";
                    parentMenu.previousElementSibling.classList.add("active");
                }
            }
        });
    });
</script>