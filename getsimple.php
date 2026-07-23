<!--Lab 5 - Q1) PHP Program To Demonstrate Get Method.-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="getsimple.php" method="get">
        <label>Username:</label><br>
        <input type="text" name="username"><br>
        <label>Password:</label><br>
        <input type="password" name="password"><br>
        <input type="submit" value="Log in">
    </form>
</body>
</html>

<?php
    error_reporting(0);
    echo $_GET["username"] ."<br>";
    echo $_GET["password"] . "<br>";
?>
