<?php 
session_start();
require_once('../pdo-conn.php'); 
include '../Functions/functions.php';
include '../header.html';
$result_customers = getAllCustomers();
?>

<div class="cont">
    <h2>New Order, select customer: </h2>
    <form action="continueOrderQuery.php" method="post" class="formInput">
        <label for="cname">Select Customer:</label>
        <select name="customer_id" id="cname">
            <?php while ($customer = $result_customers->fetch()): ?>
                <option value="<?php echo $customer['customerid']; ?>">
                    <?php echo htmlspecialchars($customer['forename']) . " " . htmlspecialchars($customer['surname']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="submit" name="submitdetails" value="Continue" class="btn">
    </form>
</div>

<?php
include '../footer.html';
?>