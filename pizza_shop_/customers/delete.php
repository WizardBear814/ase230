<?php
    require_once("../libs/db.php");

    if($_REQUEST !== 'POST'){
        header('Location: index.php');
        exit;
    }
    $customer_id = $_POST["customer_id"] ?? "";
    
    $conn = connectDB();

    $query = ('SELECT COUNT(*) FROM orders WHERE customer_id = ?');

    $result1 = executeQuery($conn,$query,[$customer_id]);

    if($result1->fetchColumn() > 0){
        header('Location: index.php?error=has_orders');
        exit;
    }

    $query = "DELETE FROM customers WHERE customer_id = ?";
    $result2 = executeQuery($conn, $query, [$customer_id]);

    header("Location: index.php");
?>