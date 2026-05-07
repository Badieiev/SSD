<?php 
session_start();
require_once('../pdo-conn.php');
include '../Functions/functions.php'; 
include '../header.html';
$customerId=0;
$sum = 0;
$fullName="";
if(isset($_POST['submitdetails'])) {
    $customerId = (int)$_POST['customer_id'];
    foreach ($_SESSION['order_items'] as $subArray) {
        $sum+=$subArray['total'];
    }
    $result = getCustomerById($customerId);
    while ($row=$result -> fetch()){
        $fullName=$row['forename']. " ". $row['surname'];
    }
}
?>

<div class="cont">
    <h2>Order details: </h2>
    <table>
        <tr><th>Product ID:</th>
            <th>Quantity:</th>
            <th>Price:</th>
            <th>Total:</th></tr>
    <?php
    foreach ($_SESSION['order_items'] as $subArray) {
        echo "<tr>";
        foreach ($subArray as $value) {
            echo "<td>" . $value . "</td>";
        }
        echo "</tr>";
    }
    ?>
    </table>
    <form action="orderQuery.php" method="post" class="formInput">
        <p>Sum: <?php echo $sum ?></p>
        <p>Customer: <?php echo htmlspecialchars($fullName); ?> </p>
        <input type="hidden" name="ccustomerid" value="<?php echo htmlspecialchars($customerId); ?>">
        <input type="hidden" name="csum" value="<?php echo htmlspecialchars($sum); ?>">
        <input type="submit" name="checkout" value="Checkout" class="btn">
    </form>
</div>

<?php
include '../footer.html';
?>