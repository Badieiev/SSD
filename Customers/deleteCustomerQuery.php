<?php
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';

$message="";
$show=false;
try {
    deleteCustomer($_POST['id']);
    $message = "You just deleted customer no: " . $_POST['id'];
    $show = true;
}
catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $show = true;
        $message = "ooops couldnt delete as that record is linked to other tables";
    }
} ?>

<?php if ($show): ?>
    <div class="cont">
        <?php echo $message ?>
    </div>
<?php endif; ?>

<?php
include '../footer.html';
?>