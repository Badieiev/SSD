<?php
//updateCustomer.php
//deleteCustomer.php
//continueOrderCustomer.php
function getAllCustomers(){
    $sql='SELECT * FROM Customers';
    global $pdo;
    $result=$pdo->query($sql);
    return $result;
}

//addCustomer.php
function isUniqEmail($email){
    $sql = "SELECT COUNT(*) FROM Customers WHERE email = :cemail";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cemail', $email);
    $stmt->execute();
    return $stmt;
}

//updated.php
function isUniqUpdatedEmail($customerId, $email){
    $sql = "SELECT COUNT(*) FROM Customers WHERE email = :cemail AND customerid != :ccustomerid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':ccustomerid', $customerId);
    $stmt->bindValue(':cemail', $email);
    $stmt->execute();
    return $stmt;
}

//addCustomer.php
function insertCustomer($forename, $surname, $email, $phone){
    $sql = "INSERT INTO Customers (forename, surname, email, phone) VALUES (:cname, :csurname, :cemail, :cphone)";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cname', $forename);
    $stmt->bindValue(':csurname', $surname);
    $stmt->bindValue(':cemail', $email);
    $stmt->bindValue(':cphone', $phone);
    $stmt->execute();
}

//updated.php
function updateCustomer($id, $forename, $surname, $phone, $email){
    $sql = 'UPDATE customers
            SET forename = :cforename, surname = :csurname, phone = :cphone, email = :cemail
            WHERE customerid = :cid';
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cid', $id);
    $stmt->bindValue(':cforename', $forename);
    $stmt->bindValue(':csurname', $surname);
    $stmt->bindValue(':cphone', $phone);
    $stmt->bindValue(':cemail', $email);
    $stmt->execute();
    return $stmt;
}

//updateForm.php
//deleteCustomer.php
//continueOrderQuery.php
function getCustomerById($id){
    $sql = "SELECT * FROM Customers WHERE customerid = :cid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cid', $id);
    $stmt->execute();
    return $stmt;
}

//addCustomer.php
//addProduct.php
function isEmpty($arr){
    foreach ($arr as $item) {
        if (trim($item == "")){
            return true;
        }
    }
    return false;
}

//addProduct.php
function isUniqProduct($name){
    $sql = "SELECT COUNT(*) FROM Products WHERE name = :cname";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cname', $name);
    $stmt->execute();
    return $stmt;
}

//addProduct.php
function insertProduct($name, $quantity, $price, $description){
    $sql = "INSERT INTO Products (name, quantity, price, description) VALUES (:cname, :cquantity, :cprice, :cdescription)";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cname', $name);
    $stmt->bindValue(':cquantity', $quantity);
    $stmt->bindValue(':cprice', $price);
    $stmt->bindValue(':cdescription', $description);
    $stmt->execute();
}

//deleteCustomerQuery.php
function deleteCustomer($id){
    $sql = 'DELETE FROM Customers WHERE customerid = :cid';
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cid', $id);
    $stmt->execute();
}

//addOrder.php
//continueOrder.php
function getAllProducts(){
    $sql='SELECT * FROM Products';
    global $pdo;
    $stmt=$pdo->query($sql);
    return $stmt;
}

//addOrder.php
//continueOrder.php
//updateOrderProduct.php
//updateOrderProducts.php
function getProductQuantityById($productId){
    $sql = "SELECT quantity FROM Products WHERE productid = :product_id";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':product_id',$productId);
    $stmt->execute();
    return $stmt;
}

//addOrder.php
//continueOrder.php
//updateOrderProducts.php
function getProductPriceById($productId){
    $sql = "SELECT price FROM Products WHERE productid = :product_id";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':product_id',$productId);
    $stmt->execute();
    return $stmt;
}

//orderQuery.php
function insertOrder($customerId, $date, $sum, $status){
    $sql = "INSERT INTO Orders (customerid, date, sum, status) VALUES (:ccustomerid, :cdate, :csum, :cstatus)";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':ccustomerid', $customerId);
    $stmt->bindValue(':cdate', $date);
    $stmt->bindValue(':csum', $sum);
    $stmt->bindValue(':cstatus', $status);
    $stmt->execute();
}

//orderQuery.php
function getLastOrderId(){
    $sql = "SELECT Max(orderid) FROM Orders";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt;
}

//orderQuery.php
function insertOrder_item($orderId, $productId, $quantity, $cost){
    $sql = "INSERT INTO Order_items (orderid, productid, quantity, cost) VALUES (:corder_id, :cproductid, :cquantity, :ccost)";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corder_id', $orderId);
    $stmt->bindValue(':cproductid', $productId);
    $stmt->bindValue(':cquantity', $quantity);
    $stmt->bindValue(':ccost', $cost);
    $stmt->execute();
}

//orderQuery.php
//updateOrderProduct.php
//updateOrderProducts.php
function updateProductQuantity($productId, $quantity){
    $sql = "UPDATE Products SET quantity = :cquantity WHERE productid = :cproductid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':cproductid', $productId);
    $stmt->bindValue(':cquantity', $quantity);
    $stmt->execute();
}

//updateOrder.php
function getAllActiveOrders(){
    $sql = "SELECT * FROM Orders WHERE status LIKE 'N'";
    global $pdo;
    $stmt = $pdo->query($sql);
    return $stmt;
}

//updateOrderForm.php
function getOrderById($orderId){
    $sql = "SELECT orderid, forename, surname, date, sum 
            FROM Orders o
            JOIN Customers c ON o.customerid = c.customerid
            WHERE orderid LIKE :corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid',$orderId);
    $stmt->execute();
    return $stmt;
}

//updateOrderForm.php
function getOrder_itemsByOrderId($orderId){
    $sql = "SELECT orderid, name, o.quantity, price
            FROM Order_items o
            JOIN Products p ON p.productid = o.productid
            WHERE orderid LIKE :corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid',$orderId);
    $stmt->execute();
    return $stmt;
}

//updateOrderCustomer.php
function getAllCustomerNames(){
    $sql = "SELECT customerid, forename, surname FROM Customers";
    global $pdo;
    $stmt = $pdo->query($sql);
    return $stmt ;
}

//updateOrderCustomer.php
function updateOrderDetails($orderId, $customerId, $date){
    $sql = "UPDATE Orders SET customerid =:ccustomerid, date=:cdate WHERE orderid =:corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue('corderid', $orderId);
    $stmt->bindValue('ccustomerid', $customerId);
    $stmt->bindValue('cdate', $date);
    $stmt->execute();
    return $stmt;
}

//updateOrderProduct.php
function getOrder_items($orderId){
    $sql = "SELECT orderid, o.productid, name, o.quantity, price
            FROM Order_items o
            JOIN Products p ON p.productid = o.productid
            WHERE orderid LIKE :corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid',$orderId);
    $stmt->execute();
    return $stmt;
}

//updateOrderProduct.php
function deleteOrder_item ($orderId, $productId) {
    $sql = "DELETE FROM Order_items WHERE orderid = :corderid AND productid = :cproductid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid', $orderId);
    $stmt->bindValue(':cproductid', $productId);
    $stmt->execute();
}

//updateOrderProduct.php
function updateOrder_itemQuantity($orderId, $productId, $quantity){
    $sql = "UPDATE Order_items SET quantity = :cquantity WHERE orderid = :corderid AND productid = :cproductid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid', $orderId);
    $stmt->bindValue(':cproductid', $productId);
    $stmt->bindValue(':cquantity', $quantity);
    $stmt->execute();
}

//updateOrderProduct.php
//updateOrderProducts.php
function updateOrderSum($orderId, $sum) {
    $sql = "UPDATE Orders SET sum = :csum WHERE orderid = :corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid', $orderId);
    $stmt->bindValue(':csum', $sum);
    $stmt->execute();
}

//updateOrderProducts.php
function getOrderSumByOrderId($orderId){
    $sql = "SELECT sum FROM Orders WHERE orderid = :corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid',$orderId);
    $stmt->execute();
    return $stmt;
}

//updateOrderProducts.php
function isProductInOrder($orderId, $productId){
    $sql = "SELECT COUNT(*) FROM Order_items WHERE orderid = :corderid AND productid = :product_id";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid',$orderId);
    $stmt->bindValue(':product_id',$productId);
    $stmt->execute();
    return $stmt;
}

//updateOrderProducts.php
function getAllOrder_itemsByOrderId($orderId){
    $sql = "SELECT * FROM Order_items WHERE orderid = :corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid',$orderId);
    $stmt->execute();
    return $stmt;
}

//deleteForm.php
function updateOrderStatus($orderId){
    $sql = "UPDATE Orders SET status = 'C' WHERE orderid = :corderid";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid', $orderId);
    $stmt->execute();
}

//deleteForm
function isOrderActive($orderId){
    $sql = "SELECT COUNT(*) FROM Orders WHERE orderid = :corderid AND status LIKE 'N'";
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':corderid',$orderId);
    $stmt->execute();
    return $stmt;
}
?>