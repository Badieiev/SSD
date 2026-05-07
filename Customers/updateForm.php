<?php 
session_start();
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
?>

<?php 
$message="";
$show=false;
$result = getCustomerById($_SESSION["customerId"]);
if ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $id = $row['customerid'];
    $forename = $row['forename'];
    $surname = $row['surname'];
    $phone = $row['phone'];
    $email = $row['email'];
} 
else {
    $message="No rows matched the query. Try again <a href='updateCustomer.php'>here</a>";
    $show=true;
}
?>

<?php if ($show): ?>
    <div class="message">
        <?php echo $message ?>
    </div>
<?php endif; ?>

<?php
include 'updateCustomerDetails.html';
include '../footer.html';
?>