<?php 
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
include 'deleteCustomerForm.html';
?>

<?php
$message="";
$show=false;
$confirm_delete=false;
if (isset($_POST['submitdetails'])) {
    try {
        $exist = getCustomerById($_POST['cid']);
        if(($exist-> fetchColumn()) > 0){
            $result = getCustomerById($_POST['cid']);
            while ($row=$result -> fetch()){
                $show=true;
                $message="Are you sure want to delete ". $row['forename']. " ". $row['surname']."?";
                $confirm_delete=true;
                $id = $row['customerid'];
            }
        }
        else {
            $show=true;
            $message="No rows matched the query.";
        }
    }
    catch (PDOException $e){
        $output='Unable to connect to the database server:'.$e->getMessage(). 'in'.$e->getFile()
        .':'.$e->getLine();
    }
}
?>

<?php if ($show):
        if (!$confirm_delete): ?>
            <div class="message">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php else: ?>
            <div class="cont">
                <?= htmlspecialchars($message); ?>
                <form action="deleteCustomerQuery.php" method="post" class="formInput">
                <input type="hidden" name="id" value=<?= $id ?>>
                <input type="submit" value="yes delete" name="delete" class="btn">
                </form>
            </div>
        <?php endif;
endif; ?>

<div class="cont">
    <table>
        <tr><th>Customer ID</th>
            <th>Forename:</th>
            <th>Surname:</th>
            <th>Phone:</th>
            <th>Email:</th></tr>
    <?php
    $result = getAllCustomers();
    //https://www.php.net/manual/en/function.mysql-fetch-array.php
    $rows = $result->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $subArray) {
        echo "<tr>";
        foreach ($subArray as $value) {
            echo "<td>" . $value . "</td>";
        }
        echo "</tr>";
    }
    ?>
    </table>
</div>

<?php
include '../footer.html';
?>