<?php
    require_once("../libs/db.php");

    // Create connection object
    $conn = connectDB();

    // Write the query to fetch all the data rows from CUSTOMERS table
    $query = "SELECT customer_id, first_name, last_name, email FROM customers";

    // Execute query and store result in $result
    $result = executeQuery($conn, $query);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Pizza Shop Admin</title>
    </head>
    <body>
        <h1>Customers</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch()): ?>
                        <tr>
                            <td><?php echo $row["customer_id"]; ?></td>
                            <td><?php echo $row["first_name"]; ?></td>
                            <td><?php echo $row["last_name"]; ?></td>
                            <td><?php echo $row["email"]; ?></td>
                            <td>
                                <a href="update.php?customer_id=<?php echo $row["customer_id"];?>&first_name=<?php echo $row["first_name"];?>&last_name=<?php echo $row["last_name"];?>&email=<?php echo $row["email"];?>">Update</a>
                                <br>
                                <a href="delete.php?customer_id=<?php echo $row["customer_id"] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
            </tbody>
        </table>
        
    </body>
</html>