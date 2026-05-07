<?php 
$dbname = "CustomerSaleSystem";
$dbuser = "root";
$dbpass = "";
$dbhost = "localhost";
$dbcharset = "utf8";

try{
    $pdo = new PDO("mysql:host=" . $dbhost . ";dbname=" . $dbname . ";charset=" . $dbcharset, $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
catch(PDOException $e) {
    $output = 'Unable to connect to the database server: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();
    exit();
}
?>