<?php

$host = "127.0.0.1";
$db = "pizza_shop";
$charset = "utf8";

$user = "root";
$pwd = "";

function connectDB() {
    global $host, $db, $charset, $user, $pwd;

    // Use PDO to create a reusable connection
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pwd);

    return $conn;
}

function executeQuery ($conn, $query, $data=[]) {
    // Prepare the statement
    $stmt = $conn->prepare($query);

    // Executing on the actual DB server
    $stmt->execute($data);
    return $stmt;
}

?>