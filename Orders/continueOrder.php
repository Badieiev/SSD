<?php 
session_start();
require_once('../pdo-conn.php'); 
include '../Functions/functions.php';
include '../header.html';
$show=false;
$unique=true;
$result_products = getAllProducts();
$sum=0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['checkout'])) {
        header ('Location: continueOrderCustomer.php');
        exit;
    }
    if (isset($_POST['submitdetails'])) {
        $productId = (int)$_POST['product_id'];
        $quantity = (int)$_POST['cquantity'];

        foreach ($_SESSION['order_items'] as $subArray) {
            if ($subArray['product_id'] == $productId) {
                $show=true;
                $message = "You cannot select the same product multiple times.";
                $unique=false;
            }
        }

        if($unique){
            $stockQuantity = getProductQuantityById($productId)->fetchColumn();
            if($quantity>0 && $quantity<=$stockQuantity) {  
                $price = getProductPriceById($productId)->fetchColumn();
                $_SESSION['order_items'][]=[
                    'product_id'=>$productId, 
                    'quantity'=>$quantity,
                    'price'=>$price,
                    'total'=>$price*$quantity];
                //https://www.php.net/manual/en/function.header.php
                header ('Location: continueOrder.php');
                exit; 
            } else {
                $show=true;
                $message = "Unfortunately, this quantity is out of stock. Please specify a different quantity.";
            }
        }
    }
}
?>

<div class="cont">
    <h2>You have already selected such products.</h2>
    <table>
        <tr><th>Product ID:</th>
            <th>Quantity:</th>
            <th>Price:</th>
            <th>Total:</th></tr>
    <?php
    foreach ($_SESSION['order_items'] as $subArray) {
        echo "<tr>";
        $sum+=$subArray['total'];
        foreach ($subArray as $value) {
            echo "<td>" . $value . "</td>";
        }
        echo "</tr>";
    }
    ?>
    </table>
    <form action="" method="post" class="formInput">
        <p>Sum: <?php echo $sum ?></p>
        <input type="submit" name="checkout" value="Checkout" class="btn">
    </form>
</div>

<?php if ($show): ?>
    <div class="message">
        <p><?= htmlspecialchars($message); ?></p>
    </div>
<?php endif; ?>

<div class="cont">
    <h2>Checkout or select more items: </h2>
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
        <input type="number" name="cquantity" id="cquantity" min="1" required><br>

        <input type="submit" name="submitdetails" value="Continue" class="btn">
    </form>
</div>

<?php
    $result=getAllProducts();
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