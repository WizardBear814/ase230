<?php
    require_once("../libs/db.php");

    $customer_id = $_GET["customer_id"];

    $conn = connectDB();
    $query = "DELETE FROM customers WHERE customer_id = ?";
    $result = executeQuery($conn, $query, [$customer_id]);

    header("Location: index.php");
?>