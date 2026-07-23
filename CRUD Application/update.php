<?php
    require_once "db_connect.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id = $_POST["id"];
        $name = $_POST["name"];
        $email = $_POST["email"];

        // SQL to update a record
        $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
        <?php
            $id = $_GET["id"];

            $sql = "SELECT * FROM users where id = $id";
            // Execute the SQL query
            $result = $conn->query($sql);
            // Process the result set
            if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
        ?>
     <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="id" value="<?php echo $row["id"] ?>">
        Name: <br>
        <input type="text" name="name" value = "<?php echo $row["name"] ?>" required><br><br>
        Email: <br>
        <input type="email" name="email" value = "<?php echo $row["email"] ?>" required><br><br>
        <input type="submit" value="Update">
    </form>
    <?php }} ?>
</body>
</html>