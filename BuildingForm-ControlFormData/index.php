<?php
    include("db_connect.php");
    
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $username = $_POST["username"];    
        $password = $_POST["password"];  
        
        $sql = "INSERT INTO users (username, password)
                    VALUES ('$username','$password')";
        if ($conn->query($sql) === TRUE) {
            echo "You Are Now Registered!";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    $conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        <h2>Welcome to KIT</h2>
        username:<br>
        <input type="text" name="username"><br>
        password:<br>
        <input type="password" name="password"><br>
        <input type="submit" name="submit" value="Register">
    </form>
</body>
</html>