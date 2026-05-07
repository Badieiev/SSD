<?php 
session_start();
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
$orderId = $_SESSION['order_id'];
$message = "";
$show = false;

$result_products = getAllProducts();
$items = getAllOrder_itemsByOrderId($orderId)->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['updateOF'])) {
    header ('Location: updateOrderForm.php');
    exit;
}
if(isset($_POST['submitdetails'])) {
    $productId = (int)$_POST['product_id'];
    $productQuantity = (int)$_POST['cquantity'];
    if (isProductInOrder($orderId, $productId) ->fetchColumn()){
        $show = true;
        $message = "You cannot select the same product multiple times.";
        }
    else {
        $stockQuantity = getProductQuantityById($productId) ->fetchColumn();
        $productPrice = getProductPriceById($productId) ->fetchColumn();
        $cost = $productPrice * $productQuantity;
        if ($productQuantity > $stockQuantity) {
            $show = true;
            $message = "Unfortunately, this quantity is out of stock. Please specify a different quantity.";
        }
        else {
            insertOrder_item($orderId, $productId, $productQuantity, $cost);
            $now_quantity_stock = $stockQuantity - $productQuantity;
            updateProductQuantity($productId, $now_quantity_stock);
            $orderSum_was = getOrderSumByOrderId($orderId) ->fetchColumn();
            $orderSum_now = $orderSum_was + $cost;
            updateOrderSum($orderId, $orderSum_now);
            header ('Location: updateOrderForm.php');
            exit;
        }
    }
}
?>

<div class="cont">
    <h2>You have already selected such products:</h2>
    <table>
        <tr><th>Order ID:</th>
            <th>Product ID:</th>
            <th>Quantity:</th>
            <th>Price:</th></tr>
    <?php
    foreach ($items as $subArray) {
        echo "<tr>";
        foreach ($subArray as $value) {
            echo "<td>" . $value . "</td>";
        }
        echo "</tr>";
    }
    ?>
    </table>
</div>

<div class="cont">
    <h2>Select Product: </h2>
    <form action="" method="post" class="formInput">
        <label for="cname">Select Product:</label>
        <select name="product_id" id="cname">
            <?php while ($product = $result_products->fetch()): ?>
                <option value="<?php echo $product['productid']; ?>">
                    <?php echo $product['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="cquantity">Quantity:</label>
        <input type="number" name="cquantity" id="cquantity" min="1" value="1" required><br>

        <input type="submit" name="updateOF" value="Go back" class="btn">
        <input type="submit" name="submitdetails" value="Continue" class="btn">
    </form>
</div>

<?php if ($show): ?>
    <div class="message">
        <?= htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php
    $result = getAllProducts();
?>
<div class="cont">
    <h2>Our products</h2>
    <table>
        <tr><th>Product ID</th>
            <th>Name:</th>
            <th>Quantity:</th>
            <th>Price:</th>
            <th>Description:</th>
        </tr>
        <?php if($result ->rowCount() >0): 
            while ($rows = $result->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?=htmlspecialchars($rows['productid']) ?></td>
                    <td><?=htmlspecialchars($rows['name']) ?></td>
                    <td><?=htmlspecialchars($rows['quantity']) ?></td>
                    <td><?=htmlspecialchars($rows['price']) ?></td>
                    <td><?=htmlspecialchars($rows['description']) ?></td>
                </tr>
            <?php endwhile; 
        else: ?>
            <tr><td colspan="5">No products found</td></tr>
        <?php endif; ?>
        </table>
</div>

<?php
include '../footer.html';
?>