<?php 
session_start();
$_SESSION['order_id'] = 0;
require_once('../pdo-conn.php');
include '../Functions/functions.php'; 
include '../header.html';
$show = false;
$message = "";

$rows = getAllActiveOrders() ->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $orderID = (int)$_POST['cid'];
    foreach ($rows as $row) {
        if ($row['orderid'] == $orderID) {
            $_SESSION['order_id'] = $orderID;
            header('Location: updateOrderForm.php');
            exit;
        } else {
            $show = true;
            $message = "The specified order ID was not found or the status of this order has already been changed.";
        }
    }
}
?>

<?php 
include 'updateOrderForm.html';
?>

<?php if ($show): ?>
    <div class="message">
        <?= htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="cont">
    <table>
        <tr><th>Order ID:</th>
            <th>Customer ID:</th>
            <th>Date:</th>
            <th>Sum:</th>
        </tr>
        <?php 
        $orderList = getAllActiveOrders();
        if($orderList ->rowCount() >0): 
            while ($row = $orderList ->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?=htmlspecialchars($row['orderid']) ?></td>
                    <td><?=htmlspecialchars($row['customerid']) ?></td>
                    <td><?=htmlspecialchars($row['date']) ?></td>
                    <td><?=htmlspecialchars($row['sum']) ?></td>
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