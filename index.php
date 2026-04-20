<?php 
include('includes/config.php'); 

// Pagkuha sa total products gamit ang imong Stored Procedure
$res_products = mysqli_query($con, "CALL count_by_id('products')");
$row_p = mysqli_fetch_assoc($res_products);
$total_products = $row_p['total'];
mysqli_next_result($con); // Importante kini aron makadagan ang sunod nga procedure

// Pagkuha sa Highest Selling Products
$res_highest = mysqli_query($con, "CALL find_higest_saleing_product(5)");
?>

<div class="row">
    <div class="col-md-3">
        <div class="card p-3">
            <h3><?php echo $total_products; ?></h3>
            <p>Products</p>
        </div>
    </div>
    </div>

<div class="row mt-4">
    <div class="col-md-6">
        <h6>Highest Selling Products</h6>
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Total Sold</th></tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res_highest)): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['totalSold']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>