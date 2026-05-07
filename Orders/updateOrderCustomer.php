<?php 
session_start();
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
$show=false;
$message="";

$customers = getAllCustomerNames() ->fetchAll();
$customerId =0;
$orderId = $_SESSION['order_id'];
$date="";

$orders = getAllActiveOrders() ->fetchAll(PDO::FETCH_ASSOC);
foreach ($orders as $order) {
    if ($order['orderid'] == $orderId){
        $date = $order['date'];
        $customerId = $order['customerid'];
    }
}

if(isset($_POST['updateOF'])) {
    header ('Location: updateOrderForm.php');
    exit;
}
if(isset($_POST['submitdetails'])) {
    $res = updateOrderDetails($orderId, $_POST['customer_id'], $_POST['date_order']);
    if ($res->rowCount() >0) {
        $customerId = $_POST['customer_id'];
        $date=$_POST['date_order'];
        $message = "You just updated order details";//
        $show=true;
    } else {
        $message = "Nothing updated.";
        $show=true;
    }
}
?>

<div class="cont">
    <h2>Order #<?php echo $orderId?><br>
    Change Customer or Date:</h2>
    <form action="" method="post" class="formInput">
        <label for="cname">Select Customer:</label>
        <select name="customer_id" id="cname">
            <?php foreach ($customers as $customer): ?>
                <option value="<?php echo $customer['customerid']; ?>"
                    <?php if ($customer['customerid'] == $customerId) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($customer['forename']) . " " . htmlspecialchars($customer['surname']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <label for="date_order">Choose Date:</label>
        <input type="date" id="date_order" name="date_order" value="<?php echo $date; ?>"></input>
        <br>
        <input type="submit" name="updateOF" value="Go back" class="btn">
        <input type="submit" name="submitdetails" value="Change" class="btn">
    </form>
</div>

<?php if ($show): ?>
    <div class="cont">
        <?php echo $message ?>
    </div>
<?php endif; ?>

<?php
include '../footer.html';
?>