<!-- Write a program to create a login form having username and password and then connect it with database. -->
<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
</head>
<body>
    <form action="login1.php" method="post">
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

        if(!$conn){
            die ("Connection Failed: ".mysqli_connect_error());
        }
        if(isset($_POST["submit"])){
            $username = $_POST["username"];
            $password = $_POST["password"];

            $sql = "SELECT username, password FROM users WHERE username = '$username' AND password = '$password'";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0 ){
                echo "Login Successful!<br>";
                while ($row = mysqli_fetch_assoc($result)){
                    echo "Welcome ".$row["username"];
                }
            }
            else{
                echo "Invalid Username or Password";
            }
        }
        $conn->close();
?>