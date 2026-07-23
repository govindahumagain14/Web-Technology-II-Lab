<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST Method Example</title>
</head>
<body>
    <form action = "<?php echo $_SERVER['PHP_SELF'];?>" method = "post">
        Name: <input type = "text" name = "name"/>
        Age: <input type = "number" name = "age"/>
           <input type = "submit" name = "submit"/>
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $age = $_POST["age"];

        if($name || $age)
        {
            echo "Welcome ". $name. "<br />";
            echo "You are ". $age. " years old.";
        }
        exit();
    }
    ?>
</body>
</html>