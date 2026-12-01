<?php
    require_once("../libs/db.php");

    // Create connection object
    $conn = connectDB();
    $search = trim($_GET["search"] ?? "");
    $like = "%$search%";

    // Write the query to fetch all the data rows from CUSTOMERS table
    
    // Execute query and store result in $result
    if($search != ""){
        $query = 
        ('SELECT c.customer_id, c.first_name AS first_name, c.last_name AS last_name, COUNT(o.order_id) AS orders, COALESCE(SUM(o.total_price), 0) AS total, c.email AS email
        FROM customers c
        LEFT JOIN orders o
            ON c.customer_id = o.customer_id  
        WHERE c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ?
        GROUP BY c.customer_id');
        $result = executeQuery($conn, $query, [$like,$like,$like]);
    } 
    else{
        $query = 
        ('SELECT c.customer_id, c.first_name, c.last_name, COUNT(o.order_id) AS orders, COALESCE(SUM(o.total_price), 0) AS total, c.email 
        FROM customers c
        LEFT JOIN orders o
            ON c.customer_id = o.customer_id 
        GROUP BY c.customer_id');
        $result = executeQuery($conn, $query);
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
                <?php if (($_GET['error'] ?? '') === 'has_orders'): ?>
                    <p style="color: red;">
                        Cannot delete a record with orders.
                    </p>
                <?php endif; ?>
                <?php while ($row = $result->fetch()): ?>
                    <tr>
                        <td><?php echo $row["customer_id"]; ?></td>
                        <td><?php echo $row["first_name"]; ?></td>
                        <td><?php echo $row["last_name"]; ?></td>
                        <td><?php echo $row["email"]; ?></td>
                        <td><?php echo $row["orders"]; ?></td>
                        <td><?php echo $row["total"]; ?></td>
                        <td>
                            <a href="update.php?customer_id=<?php echo $row["customer_id"];?>&first_name=<?php echo ($row["first_name"]);?>&last_name=<?php echo ($row["last_name"]);?>&email=<?php echo ($row["email"]);?>">Update</a>
                            <br>
                            <form action="delete.php" method="post">
                                <input type="hidden" name="customer_id" value="<?php htmlspecialchars($row['customer_id']) ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
    </body>
</html>