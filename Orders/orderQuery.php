<?php
session_start();
require_once('../pdo-conn.php'); 
include '../Functions/functions.php'; 
include '../header.html';
$show=false;
$message="";
$date = date("Y-m-d");
$status = 'N';
if(isset($_POST['checkout'])) {
    $customerId=(int)$_POST['ccustomerid'];
    $sum = (float)$_POST['csum'];
    insertOrder($customerId, $date, $sum, $status);
    $orderId = getLastOrderId()->fetchColumn();

    foreach ($_SESSION['order_items'] as $subArray) {
        $productId = $subArray['product_id'];
        $quantity = $subArray['quantity'];
        $cost = $subArray['price'] * $quantity;
        insertOrder_item($orderId, $productId, $quantity, $cost);
        $was_quantity = getProductQuantityById($productId)->fetchColumn();
        $now_quantity = $was_quantity - $quantity;
        updateProductQuantity($productId, $now_quantity);
    }
    $show=true;
    $message = "Order added successfully";
}
?>

<?php if ($show): ?>
    <div class="cont">
        <?= htmlspecialchars($message); ?>
    </div>
<?php endif;  ?>

<?php
include '../footer.html';
?>