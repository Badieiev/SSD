<?php 
require_once('../pdo-conn.php');
include '../functions/functions.php';
include '../header.html';
$show=false;
$error = false;
$message="";

if(isset($_POST['submitdetails'])) {
    $name = $_POST['cname'];
    $quantity = $_POST['cquantity'];
    $price = $_POST['cprice'];
    $description = $_POST['cdescription'];
    $inputs = [$name, $quantity, $price, $description];

    if (!preg_match("/^[a-zA-Z0-9]*$/", $name)){ 
        $show = true;
        $error = true;
        $message =  "Failed to add product. Product name cannot contains special characters.";
    }
    elseif (isEmpty($inputs)){
        $show = true;
        $error = true;
        $message = "Failed to add product. Fill in all fields";
    } else {
        try {
            $result = isUniqProduct($name);
            if($result->fetchColumn()){
                $show=true;
                $error = true;
                $message = "Failed to add product. This product is already in the system.";
            } else {
                insertProduct($name, $quantity, $price, $description);
                $show = true;
                $message = "Product added successfully";
            }
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

include 'addProductForm.html';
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

<?php 
$pdo=null;
?>