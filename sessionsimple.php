<!--Lab 5 - Q4) PHP Program To Demonstrate Sessions.-->
<?php
    //Start the session
    session_start();

    //Storing Data in Sessions
    $_SESSION["username"] = "Govinda";
    $_SESSION["password"] = "hi123";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Example</title>
</head>
<body>
    This is Session page. <br>
    <a href = "sessionhome.php">Go To Session Home Page</a><br>
</body>
</html>

<?php
    //Retrieving Session Data
    echo "Hello ". $_SESSION["username"] . "<br>";
?>
