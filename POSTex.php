<!--Lab 5 - Q2) PHP Program To Demonstrate Post Method.-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST Method Example</title>
</head>
<body>
    <?php
        error_reporting(0);
        if($_POST["name"] || $_POST["age"]) 
        {
            echo "Welcome ". $_POST["name"]. "<br />";
            echo "You are ". $_POST["age"]. " years old.";
            exit();
        }
    ?>
    <form action = "<?php $_PHP_SELF ?>" method = "post">
        Name: <input type = "text" name = "name"/>
        Age: <input type = "number" name = "age"/>
           <input type = "submit" name = "submit"/>
    </form>
</body>
</html>