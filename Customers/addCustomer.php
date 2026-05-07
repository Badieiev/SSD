<?php 
require_once('../pdo-conn.php');
include '../Functions/functions.php';
include '../header.html';
$show = false;
$error = false;
$message = "";

if(isset($_POST['submitdetails'])) {
    $name = $_POST['cname'];
    $surname = $_POST['csurname'];
    $email = $_POST['cemail'];
    $phone = $_POST['cphone'];
    $inputs = [$name, $surname, $email, $phone];

    if (!preg_match("/^[a-zA-Z]*$/", $name)){
        $show = true;
        $error = true;
        $message = "Failed to add user. Name should only contain letters.";
    }
    elseif (isEmpty($inputs)){
        $show = true;
        $error = true;
        $message = "Failed to add user. Fill in all fields";
    } else {
        try {
            $result = isUniqEmail($email);
            if($exist = $result->fetchColumn()){
                $show=true;
                $error = true;
                $message = "Failed to add user. This email is already in use.";
            } else {
                insertCustomer($name, $surname, $email, $phone);
                $show=true;
                $message = "Customer added successfully";
            }
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

include 'addCustomerForm.html';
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