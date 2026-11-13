<?php
    require_once("../libs/db.php");

    // Create connection object
    $conn = connectDB();
    $search = trim($_GET["search"] ?? '');
    $like = "%$search%";

    // Write the query to fetch all the data rows from CUSTOMERS table
    
    // Execute query and store result in $result
    if($search === ""){
        $query = ("SELECT customer_id, first_name, last_name, email FROM customers");
        $result = executeQuery($conn, $query);
    } 
    else{
        $query = ("SELECT customer_id, first_name, last_name, email FROM customers WHERE first_name = ? OR last_name = ? OR email = ?");
        $result = executeQuery($conn, $query, [$like,$like,$like]);
    }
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
                    <form method="GET" action="">
                        <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" />
                        <button type="submit">Search</button>
                    </form>
                </tr>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Orders</th>
                    <th>Total</th>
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
                                <a href="update.php?customer_id=<?php echo $row["customer_id"];?>&first_name=<?php echo ($row["first_name"]);?>&last_name=<?php echo e($row["last_name"]);?>&email=<?php echo ($row["email"]);?>">Update</a>
                                <br>
                                <form method="POST" action="/delete.php"><button type="submit">Delete</button></form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
            </tbody>
        </table>
        
    </body>
</html>