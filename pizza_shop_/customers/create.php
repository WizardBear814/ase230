<?php
    require_once("../libs/db.php");

    // Handle POST request
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Gather data
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];

        $conn = connectDB();

        // prepare query
        $query = "INSERT INTO customers (first_name, last_name, email) VALUES (?, ?, ?)";
        $result = executeQuery($conn, $query, [$first_name, $last_name, $email]);
        header("Location: index.php");
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Create Customer</title>
    </head>
    <body>
        <h1>Create Customer</h1>
        <form method="post" action="create.php">
            <input type="text" name="first_name" placeholder="First Name">
            <input type="text" name="last_name" placeholder="Last Name">
            <input type="email" name="email" placeholder="Email">
            <button type="submit">Create</button>
        </form>
    </body>
</html>