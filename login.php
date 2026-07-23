<!-- Write a program to create a login form having username and password and then connect it with database. -->
<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
</head>
<body>
    <form action="login.php" method="post">
        Username:
        <input type="text" name="username"> <br><br>
        Password:
        <input type="password" name="password"><br><br>

        <input type="submit" name="submit" value="Login">
    </form>
</body>
</html>
<?php
        $conn = mysqli_connect("localhost", "root","","login_db");

        if($conn){
            echo "Database Connected Successfully.";
        }
        else{
            echo "Connection Failed.";
        }
        
        $conn->close();
?>