<?php
require_once('../pdo-conn.php');
include '../header.html';
include '../Functions/functions.php';
?>

<?php
$message="";
$show=false;
$error= false;

$result = isUniqUpdatedEmail($_POST['ud_id'],$_POST['ud_email']);
if($exist = $result->fetchColumn()){
    $show=true;
    $error = true;
    $message = "Failed to update user. This email address is already registered to another account.";
}
else {
    $res = updateCustomer($_POST['ud_id'], $_POST['ud_forename'], $_POST['ud_surname'], $_POST['ud_phone'], $_POST['ud_email']);
    //For most databases, PDOStatement::rowCount() does not return the number of rows affected by a SELECT statement.
    if (($res->rowCount()) > 0) {
        $message = "You just updated customer : " . $_POST['ud_forename'] . " " . $_POST['ud_surname'];
        $show=true;
    } else {
        $message = "Nothing updated (either no such ID, or values were unchanged).";
        $show=true;
    }
}

?>

<?php if ($show): 
    if ($error): ?>
        <div class="message">
                <?= htmlspecialchars($message); ?>
        </div>
    <?php else: ?>
        <div class="cont">
            <?= htmlspecialchars($message); ?>
        </div>
        <?php endif;
endif; ?>

<?php
include '../footer.html';
?>