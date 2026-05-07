<?php 
session_start();
$_SESSION['product'] = 0;
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
$orderId = $_SESSION['order_id'];
try {
    $order = getOrderById($orderId);
    $row = $order->fetch(PDO::FETCH_ASSOC);
    $customer = $row['forename'] . ' ' . $row['surname'];
    $date = $row['date'];
    $sum = $row['sum'];
    $_SESSION['sum'] = $sum;

    $orderItems = getOrder_itemsByOrderId($orderId);
}
catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
}


if(isset($_POST['changeCustomer'])) {
    header ('Location: updateOrderCustomer.php');
    exit;
}
$buttons = range(0,100);
foreach ($buttons as $product) {
    if (isset($_POST[$product])) {
        $_SESSION['product'] = $product;
        header('Location: updateOrderProduct.php');
        exit;
    }
}
if(isset($_POST['addProduct'])){
    header ('Location: updateOrderProducts.php');
    exit;
}
if(isset($_POST['homePage'])){
    header ('Location: ../home.html');
    exit;
}
?>

<div class="cont">
    <h2>Change Customer or Order Date:</h2>
    <table>
        <tr><th>Order ID:</th>
            <th>Customer:</th>
            <th>Date:</th>
            <th></th>
        </tr>
        <?php if(!empty($row)): ?>
        <tr>
            <td><?=htmlspecialchars($orderId) ?></td>
            <td><?=htmlspecialchars($customer) ?></td>
            <td><?=htmlspecialchars($date) ?></td>
            <td><form action="" method="post" class="formInput">
                    <input type="submit" name="changeCustomer" value="Change">
                </form>
            </td>
        </tr>
        <?php else: ?>
            <tr><td colspan="4">No order found</td></tr>
        <?php endif; ?>
    </table>
    <br>
    <h2>Change Product or Quantity:</h2>
    <table>
        <tr><th>Order ID:</th>
            <th>Product Name:</th>
            <th>Quantity:</th>
            <th>Price:</th>
            <th></th>
        </tr>
        <?php $rows = $orderItems->fetchAll(PDO::FETCH_ASSOC);
        if($rows): 
            $count = 0;
            foreach ($rows as $subArray) {
                echo "<tr>";
                foreach ($subArray as $value) {
                    echo "<td>" . $value . "</td>";
                }
                echo '<td><form action="" method="post" class="formInput">
                            <input type="submit" name="' . $count . '" value="Change">
                          </form></td>';
                $count++;
            echo "</tr>";
            } ?>
            <tr>
                <td colspan="3">Total:</td>
                <td><?=htmlspecialchars($sum) ?></td>
                <td><form action="" method="post" class="formInput">
                        <input type="submit" name="addProduct" value="Add Product">
                    </form>
                </td>
            </tr>
        <?php else: ?>
            <tr><td colspan="5">No order found</td></tr>
        <?php endif; ?>
    </table>
    <form action="" method="post" class="formInput">
        <input type="submit" name="homePage" value="Cancel" class="btn">
    </form>
</div>

<?php
include '../footer.html';
?>