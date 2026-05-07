<?php 
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
include 'deleteOrderForm.html';
$orders = getAllActiveOrders();
?>

<div class="cont">
    <table>
        <tr><th>Order ID:</th>
            <th>Customer ID:</th>
            <th>Date:</th>
            <th>Sum:</th>
        </tr>
        <?php if($orders ->rowCount() >0): 
            while ($rows = $orders->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?=htmlspecialchars($rows['orderid']) ?></td>
                    <td><?=htmlspecialchars($rows['customerid']) ?></td>
                    <td><?=htmlspecialchars($rows['date']) ?></td>
                    <td><?=htmlspecialchars($rows['sum']) ?></td>
                </tr>
            <?php endwhile; 
        else: ?>
            <tr><td colspan="4">No orders found</td></tr>
        <?php endif; ?>
        </table>
</div>

<?php
include '../footer.html';
?>