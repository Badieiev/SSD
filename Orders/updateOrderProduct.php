<?php 
session_start();
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
$show = false;
$message = "";
$orderId = $_SESSION['order_id'];
$product_order = $_SESSION['product'];
$sum = $_SESSION['sum'];

$rows = getOrder_items($orderId) ->fetchAll(PDO::FETCH_ASSOC);
$productId = $rows[$product_order]['productid'];
$productName = $rows[$product_order]['name'];
$productQuantity = $rows[$product_order]['quantity'];
$productPrice = $rows[$product_order]['price'];
$number = count($rows);

$stockQuantity = getProductQuantityById($productId) ->fetchColumn();

if(isset($_POST['updateOF'])) {
    header ('Location: updateOrderForm.php');
    exit;
}
if(isset($_POST['changeQuantity'])) {
    $quantity = (int)$_POST['cquantity'];
    if ($quantity == $productQuantity) {
        $show = true;
        $message = "Nothing updated";
    } 
    if ($quantity < $productQuantity) {
        $returnQuantity = $productQuantity - $quantity;
        $returnSum = $returnQuantity * $productPrice;
        $now_quantity_stock = $stockQuantity + $returnQuantity;
        updateProductQuantity($productId, $now_quantity_stock);
        updateOrder_itemQuantity($orderId, $productId, $quantity);
        $sum_now = $sum - $returnSum;
        updateOrderSum($orderId, $sum_now);
        $show = true;
        $message = "You just updated order details.";
        $productQuantity=$_POST['cquantity'];
    }
    if ($quantity > $productQuantity) {
        $takeMoreQuantity = $quantity - $productQuantity;
        if ($stockQuantity < $takeMoreQuantity) {
            $show=true;
            $message = "Unfortunately, this quantity ($quantity) is out of stock. Please specify a different quantity.";
        } else {
            $takeMoreSum = $takeMoreQuantity * $productPrice;
            $now_quantity_stock = $stockQuantity - $takeMoreQuantity;
            updateProductQuantity($productId, $now_quantity_stock);
            updateOrder_itemQuantity($orderId, $productId, $quantity);
            $sum_now = $sum + $takeMoreSum;
            updateOrderSum($orderId, $sum_now);
            $show = true;
            $message = "You just updated order details.";
            $productQuantity=$_POST['cquantity'];
        }

    }
}
if(isset($_POST['deleteProduct'])) {
    if ($number>1) {
        $now_quantity_stock = $stockQuantity + $productQuantity;
        updateProductQuantity($productId, $now_quantity_stock);
        deleteOrder_item($orderId, $productId);
        $returnSum = $productQuantity * $productPrice;
        $sum_now = $sum - $returnSum;
        updateOrderSum($orderId, $sum_now);
        header ('Location: updateOrderForm.php');
        exit;
    } 
    if ($number == 1) {
        $show = true;
        $message = "Unable to remove product from order. This order contains only one item. You can delete the entire order. ";
    }
}
?>

<div class="cont">
    <h2>Change the quantity of a product:</h2>
    <form action="" method="post" class="formInput">
        <label for="cname">Product:</label>
        <input type="text" id="cname" name="cname" value="<?php echo htmlspecialchars($productName) ?>" disabled>
        <label for="cquantity">Quantity:</label>
        <input type="number" name="cquantity" id="cquantity" min="1" value="<?php echo htmlspecialchars($productQuantity) ?>" required><br>
        <input type="submit" name="updateOF" value="Go back" class="btn">
        <input type="submit" name="changeQuantity" value="Change" class="btn">
        <input type="submit" name="deleteProduct" value="Delete" class="btn">
    </form>
</div>

<?php if ($show): ?>
    <div class="message">
        <?= htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php
include '../footer.html';
?>