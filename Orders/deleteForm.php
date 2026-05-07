<?php 
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
$message = "";
$show = false;
$error = false;
if(isset($_POST['submitdetails'])) {
    $orderId = (int)$_POST['cid'];
    try {
            $exists = isOrderActive($orderId) ->fetchColumn();
            if($exists){
                updateOrderStatus($orderId);
                $show = true;
                $message = "Deleted the order";
            } else {
                $show=true;
                $error = true;
                $message = "The order could not be deleted, the specified ID was not found or the status of this order has already been changed.";
            }
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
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