<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Home</title>
</head>
<body>
    This is Home page. <br>
    <a href = "sessionsimple.php">Go To Session Main Page</a><br>
</body>
</html>
<?php
    //Checking if Session Variables Exist
    if (isset($_SESSION['username'])) {
        echo "Welcome, " . $_SESSION['username'];
    } else {
        echo "Please log in.";
    }
?>