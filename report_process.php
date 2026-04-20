<?php
session_start();
require_once('includes/config.php'); 

if (isset($_POST['submit'])) {
    $s_date = mysqli_real_escape_string($con, $_POST['start-date']);
    $e_date = mysqli_real_escape_string($con, $_POST['end-date']);
    
    // SQL Query
    $sql = "SELECT s.date, p.name, p.buy_price, p.sale_price, s.qty 
            FROM sales s 
            LEFT JOIN products p ON s.product_id = p.id 
            WHERE DATE(s.date) BETWEEN '$s_date' AND '$e_date'
            ORDER BY s.date ASC";
            
    $result = mysqli_query($con, $sql);
} else {
    // Flow Protection: Kung gi-access ni nga way submit, balik sa input page
    header("Location: sales_report.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; }
        .report-container { width: 95%; margin: 20px auto; }
        .report-header { text-align: center; border: 1px solid #000; padding: 15px; margin-bottom: 20px; }
        .report-header h2 { margin: 0; font-weight: bold; font-size: 22px; }
        
        /* Natural Table Look */
        .table-report { width: 100%; border-collapse: collapse; border: 1px solid #000; }
        .table-report th { background-color: #f2f2f2; border: 1px solid #000; padding: 8px; text-align: center; }
        .table-report td { border: 1px solid #000; padding: 8px; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bg-total { background-color: #f9f9f9; font-weight: bold; }
        
        @media print { 
            .no-print { display: none; } 
            .report-container { width: 100%; margin: 0; }
        }
    </style>
</head>
<body>

<div class="report-container">
    <div class="no-print mb-3">
        <button onclick="window.history.back();" class="btn btn-secondary btn-sm">← Back</button>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Print Report</button>
    </div>

    <div class="report-header">
        <h2>Inventory Management System - Sales Report</h2>
        <p class="mb-0"><strong><?php echo date("F j, Y", strtotime($s_date)); ?> TILL DATE <?php echo date("F j, Y", strtotime($e_date)); ?></strong></p>
    </div>

    <table class="table-report">
        <thead>
            <tr>
                <th>Date</th>
                <th>Product Title</th>
                <th>Buying Price</th>
                <th>Selling Price</th>
                <th>Total Qty</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_qty = 0;
            $grand_total = 0;
            $total_buying_cost = 0;

            if(mysqli_num_rows($result) > 0):
                while($row = mysqli_fetch_assoc($result)): 
                    $qty = (int)$row['qty'];
                    $buy = (float)$row['buy_price'];
                    $sale = (float)$row['sale_price'];
                    
                    $row_total = $qty * $sale;
                    $row_buying_cost = $qty * $buy;

                    $grand_qty += $qty;
                    $grand_total += $row_total;
                    $total_buying_cost += $row_buying_cost;
            ?>
            <tr>
                <td class="text-center"><?php echo $row['date']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td class="text-right"><?php echo number_format($buy, 2); ?></td>
                <td class="text-right"><?php echo number_format($sale, 2); ?></td>
                <td class="text-center"><?php echo $qty; ?></td>
                <td class="text-right"><?php echo number_format($row_total, 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr class="bg-total">
                <td colspan="4" class="text-right">GRAND TOTAL</td>
                <td class="text-center"><?php echo $grand_qty; ?></td>
                <td class="text-right">$ <?php echo number_format($grand_total, 2); ?></td>
            </tr>
            <tr class="bg-total">
                <td colspan="5" class="text-right">PROFIT</td>
                <td class="text-right text-success">$ <?php echo number_format($grand_total - $total_buying_cost, 2); ?></td>
            </tr>
        </tfoot>
        <?php else: ?>
            <tr><td colspan="6" class="text-center p-4">No sales records found for these dates.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>