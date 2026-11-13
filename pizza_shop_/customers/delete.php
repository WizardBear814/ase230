<?php
    require_once("../libs/db.php");

    if($_REQUEST != 'POST'){
        header('index.php');
        exit;
    }
    $customer_id = $_POST["customer_id"];

    $conn = connectDB();
    $query = "DELETE FROM customers WHERE customer_id = ?";
    $result = executeQuery($conn, $query, [$customer_id]);

    header("Location: index.php");
?>