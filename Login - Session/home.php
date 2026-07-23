<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    This is Home page. <br>
    <form action="" method="post">
        <input type="submit" name="logout" value="Logout">
    </form>
</body>
</html>
<?php
    
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: login.php");
    } 
?>