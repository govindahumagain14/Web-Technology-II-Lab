<?php
    require_once "db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
</head>
<body>
    <h1><u>CRUD Application!</u></h1>
    <a href="create.php">Add New Users</a><br>
    <h4><u>Users List</u></h4>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php
            $sql = "SELECT * FROM users";
            // Execute the SQL query
            $result = $conn->query($sql);
            // Process the result set
            if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["name"]; ?></td>
                <td><?php echo $row["email"]; ?></td>
                <td>
                    <a href="update.php?id=<?php echo $row["id"];?>">Update</a> |
                    <a href="delete.php?id=<?php echo $row["id"];?>">Delete</a>
                </td>
            </tr>
        <?php } }else { echo "<b>No Record Found. Please Add User.</b>";}?>
    </table>

</body>
</html>