<!--Lab 5 - Q1) PHP Program To Demonstrate Get Method.-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET Method Example</title>
</head>
<body>
    <?php
        error_reporting(0);
        if($_GET["name"] || $_GET["age"]) 
        {
            echo "Welcome ". $_GET["name"]. "<br />";
            echo "You are ". $_GET["age"]. " years old.";
            exit();
        }
    ?>
    <form action = "<?php $_PHP_SELF ?>" method = "get">
        Name: <input type = "text" name = "name"/>
        Age: <input type = "number" name = "age"/>
           <input type = "submit" name = "submit"/>
    </form>
</body>
</html>