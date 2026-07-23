<!--Lab 4 - Q9) PHP Program to Generate a random number beween 10 to 100.-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>rand() Function</title>
</head>
<body>
    <h2>The rand() Function</h2>
    <?php
        $num = rand(10, 100);
        echo $num;
        echo "<br>";
        $a = random_int(10, 20);
        echo $a;
        echo "<br>";
        echo(rand());
    ?>
</body>
</html>
