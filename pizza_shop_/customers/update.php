<?php
    require_once("../libs/db.php");

    // Process customer_id from $_GET

    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        if (!isset($_GET["customer_id"])) {
            echo "Bad request";
            exit;
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $customer_id = $_POST["customer_id"];
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];

        $conn = connectDB();
        $query = "UPDATE customers SET first_name = ?, last_name = ?, email = ? WHERE customer_id = ?";
        $result = executeQuery($conn, $query, [$first_name, $last_name, $email, $customer_id]);
        header("Location: index.php");
    }
?>

<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <h1>Update Information</h1>

        <form action="update.php" method="post">
            <input name="customer_id" value="<?php echo $_GET["customer_id"]; ?>" disable>
            <input name="first_name" value="<?php echo $_GET["first_name"]; ?>">
            <input name="last_name" value="<?php echo $_GET["last_name"]; ?>">
            <input name="email" value="<?php echo $_GET["email"]; ?>">
            <button type="submit">Update</button>
        </form>
    </body>
</html>


