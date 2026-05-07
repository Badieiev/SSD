<?php 
session_start();
$_SESSION["customerId"]=0;
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
include 'updateCustomerForm.html';
$show = false;
$message ="";
?>

<?php
if (isset($_POST['submitdetails'])) {
    $result = getCustomerById($_POST['cid']);
    if ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION["customerId"]=$_POST['cid'];
        header ('Location: updateForm.php');
    }
    else {
    $message="No rows matched the query. Try again.";
    $show=true;
    }
}
?>

<?php if ($show): ?>
    <div class="message">
        <?php echo $message ?>
    </div>
<?php endif; ?>

<?php
    $result = getAllCustomers();
?>
<div class="cont">
    <table>
        <tr><th>Customer ID</th>
            <th>Forename:</th>
            <th>Surname:</th>
            <th>Phone:</th>
            <th>Email:</th>
        </tr>
        <?php if($result ->rowCount() >0): 
            while ($rows = $result->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?=htmlspecialchars($rows['customerid']) ?></td>
                    <td><?=htmlspecialchars($rows['forename']) ?></td>
                    <td><?=htmlspecialchars($rows['surname']) ?></td>
                    <td><?=htmlspecialchars($rows['phone']) ?></td>
                    <td><?=htmlspecialchars($rows['email']) ?></td>
                </tr>
            <?php endwhile; 
        else: ?>
            <tr><td colspan="5">No customers found</td></tr>
        <?php endif; ?>
        </table>
</div>

<?php
include '../footer.html';
?>