<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Logic para Add Category
if (isset($_POST['add_cat'])) {
    $cat_name = mysqli_real_escape_string($con, $_POST['category-name']);
    if (mysqli_query($con, "INSERT INTO categories (name) VALUES ('$cat_name')")) {
        $msg = "Category added!";
    }
}

$res_cats = mysqli_query($con, "CALL find_all('categories')");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Categories | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('sidebar_template.php'); ?>
    <div class="main">
        <div class="top-bar"><strong>All Categories</strong></div>
        <div class="row mt-4">
            <div class="col-md-5">
                <div class="card p-4 shadow-sm">
                    <h5>Add New Category</h5>
                    <form method="post">
                        <input type="text" class="form-control mb-3" name="category-name" placeholder="Category Name" required>
                        <button type="submit" name="add_cat" class="btn btn-primary">Add Category</button>
                    </form>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card p-3 shadow-sm">
                    <table class="table table-bordered">
                        <thead><tr><th>#</th><th>Categories</th></tr></thead>
                        <tbody>
                            <?php while($cat = mysqli_fetch_assoc($res_cats)): ?>
                            <tr><td><?php echo $cat['id']; ?></td><td><?php echo $cat['name']; ?></td></tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>